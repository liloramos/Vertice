<?php

namespace Tests\Academic;

use App\Models\Company;
use App\Models\Conversation;
use App\Models\Customer;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CompanyIsolationTest extends TestCase
{
    use RefreshDatabase;

    public function test_usuario_acessa_apenas_conversas_da_propria_empresa(): void
    {
        // Arrange: preparação dos dados

        Http::preventStrayRequests();

        $this->seed(RoleAndPermissionSeeder::class);

        $companyA = Company::query()->create([
            'name' => 'Restaurante A',
            'slug' => 'restaurante-a',
        ]);

        $companyB = Company::query()->create([
            'name' => 'Restaurante B',
            'slug' => 'restaurante-b',
        ]);

        $user = User::factory()->create([
            'company_id' => $companyA->id,
            'is_active' => true,
        ]);

        $user->assignRole(Role::ADMIN_GERENTE);

        $customerA = Customer::query()->create([
            'company_id' => $companyA->id,
            'name' => 'Cliente A',
            'phone' => '15550100001',
            'source_channel' => 'whatsapp',
        ]);

        $customerB = Customer::query()->create([
            'company_id' => $companyB->id,
            'name' => 'Cliente B',
            'phone' => '15550100002',
            'source_channel' => 'whatsapp',
        ]);

        $conversationA = Conversation::query()->create([
            'company_id' => $companyA->id,
            'customer_id' => $customerA->id,
            'channel' => 'whatsapp',
            'status' => 'open',
            'automation_mode' => Conversation::AUTOMATION_MODE_MANUAL,
            'automation_status' => Conversation::AUTOMATION_STATUS_MANUAL_TAKEOVER,
            'started_at' => now(),
        ]);

        $conversationB = Conversation::query()->create([
            'company_id' => $companyB->id,
            'customer_id' => $customerB->id,
            'channel' => 'whatsapp',
            'status' => 'open',
            'automation_mode' => Conversation::AUTOMATION_MODE_MANUAL,
            'automation_status' => Conversation::AUTOMATION_STATUS_MANUAL_TAKEOVER,
            'started_at' => now(),
        ]);

        $this->actingAs($user);

        // Act e Assert: acesso à própria empresa

        $this->getJson(
            "/api/app/conversations/{$conversationA->id}"
        )
            ->assertOk()
            ->assertJsonPath('data.id', (string) $conversationA->id);

        // Act e Assert: tentativa de acesso à outra empresa

        $this->getJson(
            "/api/app/conversations/{$conversationB->id}"
        )
            ->assertNotFound()
            ->assertJsonMissingPath('data');

        // Verifica que o recurso bloqueado realmente existe

        $this->assertDatabaseHas('conversations', [
            'id' => $conversationB->id,
            'company_id' => $companyB->id,
        ]);
    }
}
