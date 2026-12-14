<?php

namespace Tests\Academic;

use App\Models\AutomationEvent;
use App\Models\Company;
use App\Models\Conversation;
use App\Models\ConversationAlert;
use App\Models\Customer;
use App\Models\Message;
use App\Models\Role;
use App\Models\User;
use App\Services\Ai\ConversationCopilotService;
use App\Services\Ai\CopilotAutomationAuthorityPolicy;
use App\Services\Ai\CopilotAutomationService;
use App\Services\Ai\CopilotAutomationSettings;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Http;
use Mockery;
use Tests\TestCase;

class AiHumanHandoffTest extends TestCase
{
    use RefreshDatabase;

    public function test_falha_da_ia_exige_intervencao_humana(): void
    {
        // Arrange: preparação dos dados

        Http::preventStrayRequests();

        Config::set('chatbotcrm.whatsapp.provider', 'fake');
        Config::set('chatbotcrm.ai.provider', 'fake');
        Config::set('chatbotcrm.ai.copilot.act_safe_enabled', true);

        $this->seed(RoleAndPermissionSeeder::class);

        $company = Company::query()->create([
            'name' => 'Restaurante Acadêmico',
            'slug' => 'restaurante-academico',
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'is_active' => true,
        ]);

        $user->assignRole(Role::ADMIN_GERENTE);

        $customer = Customer::query()->create([
            'company_id' => $company->id,
            'name' => 'Cliente Acadêmico',
            'phone' => '15550100001',
            'whatsapp_id' => '15550100001',
            'source_channel' => 'whatsapp',
        ]);

        $conversation = Conversation::query()->create([
            'company_id' => $company->id,
            'customer_id' => $customer->id,
            'channel' => 'whatsapp',
            'whatsapp_identifier' => '15550100001',
            'status' => 'open',
            'automation_mode' => Conversation::AUTOMATION_MODE_AUTOMATIC,
            'automation_status' => Conversation::AUTOMATION_STATUS_ACTIVE,
            'automation_version' => 0,
            'human_review_required' => false,
            'started_at' => now(),
        ]);

        $message = Message::query()->create([
            'conversation_id' => $conversation->id,
            'sender' => 'customer',
            'sender_type' => 'customer',
            'direction' => 'inbound',
            'content' => 'Mensagem que exige interpretação.',
            'type' => 'text',
            'provider' => 'fake',
            'external_message_id' => 'wamid.academic-test',
            'received_at' => now(),
        ]);

        // Habilitação da automação no ambiente isolado

        app(CopilotAutomationSettings::class)->updateRollout(
            $company,
            CopilotAutomationAuthorityPolicy::ROLLOUT_ACT_SAFE
        );

        // Simulação de uma análise sem resposta segura

        $copilot = Mockery::mock(ConversationCopilotService::class);

        $copilot->shouldReceive('analyze')
            ->once()
            ->andReturn([
                'intent' => 'UNKNOWN',
                'confidence' => 0.0,
                'suggested_reply' => '',
                'requires_human_review' => true,
                'draft_order' => [
                    'items' => [],
                    'fulfillment' => null,
                    'address' => null,
                    'payment_method' => null,
                ],
                'missing_information' => [],
                'warnings' => [
                    [
                        'code' => 'PROVIDER_UNAVAILABLE',
                        'message' => 'Falha simulada na análise.',
                    ],
                ],
                'metadata' => [
                    'provider_failure' => true,
                ],
            ]);

        $this->app->instance(
            ConversationCopilotService::class,
            $copilot
        );

        // Act: processamento automático da mensagem

        $event = app(CopilotAutomationService::class)->handle(
            $message->id,
            (int) $conversation->automation_version
        );

        // Assert: decisão de revisão humana

        $this->assertNotNull($event);

        $this->assertSame(
            CopilotAutomationAuthorityPolicy::DECISION_HUMAN_REVIEW,
            data_get($event->payload, 'decision')
        );

        $this->assertTrue(
            $conversation->refresh()->human_review_required
        );

        $this->assertDatabaseHas('automation_events', [
            'id' => $event->id,
            'conversation_id' => $conversation->id,
            'event_type' => AutomationEvent::TYPE_COPILOT_AUTOMATION_DECISION,
            'requires_human_confirmation' => true,
        ]);

        $this->assertDatabaseHas('conversation_alerts', [
            'company_id' => $company->id,
            'conversation_id' => $conversation->id,
            'type' => ConversationAlert::TYPE_LOW_CONFIDENCE_AI,
            'status' => ConversationAlert::STATUS_OPEN,
        ]);

        // Nenhuma ação comercial indevida

        $this->assertDatabaseCount('orders', 0);
        $this->assertDatabaseCount('payments', 0);

        $this->assertDatabaseMissing('messages', [
            'conversation_id' => $conversation->id,
            'direction' => 'outbound',
        ]);

        // Act: operador assume o atendimento

        $this->actingAs($user)
            ->postJson(
                "/api/app/conversations/{$conversation->id}/mode",
                [
                    'mode' => Conversation::AUTOMATION_MODE_MANUAL,
                    'reason' => 'Falha na análise automática.',
                ]
            )
            ->assertOk()
            ->assertJsonPath('data.automationMode', 'manual')
            ->assertJsonPath(
                'data.automationStatus',
                'manual_takeover'
            );

        // Assert: transferência registrada corretamente

        $this->assertDatabaseHas('conversations', [
            'id' => $conversation->id,
            'automation_mode' => Conversation::AUTOMATION_MODE_MANUAL,
            'automation_status' => Conversation::AUTOMATION_STATUS_MANUAL_TAKEOVER,
            'assigned_user_id' => $user->id,
            'manual_takeover_by_user_id' => $user->id,
            'automation_version' => 1,
        ]);

        $this->assertDatabaseHas('conversation_alerts', [
            'conversation_id' => $conversation->id,
            'type' => ConversationAlert::TYPE_LOW_CONFIDENCE_AI,
            'status' => ConversationAlert::STATUS_RESOLVED,
        ]);
    }
}
