<?php

namespace Database\Seeders;

use App\Models\AiAutomationSetting;
use App\Models\Company;
use App\Models\ConversationQuickReply;
use App\Models\User;
use Illuminate\Database\Seeder;

class SolRestaurantConversationConfigurationSeeder extends Seeder
{
    public function run(): void
    {
        $company = Company::query()->where('slug', 'restaurante-sol')->firstOrFail();
        $actor = User::query()->where('company_id', $company->id)->orderBy('id')->first();

        foreach ($this->quickReplies() as $index => $attributes) {
            $reply = ConversationQuickReply::query()->firstOrNew([
                'company_id' => $company->id,
                'shortcut' => $attributes['shortcut'],
            ]);

            $reply->fill([
                ...$attributes,
                'is_active' => true,
                'display_order' => ($index + 1) * 10,
                'updated_by' => $actor?->id,
            ]);

            if (! $reply->exists) {
                $reply->created_by = $actor?->id;
            }

            $reply->save();
        }

        $this->configureAiStyle($company);
    }

    /** @return list<array{title: string, shortcut: string, body: string, category: string}> */
    public function quickReplies(): array
    {
        return [
            [
                'shortcut' => 'ola',
                'title' => 'Saudação',
                'category' => ConversationQuickReply::CATEGORY_GREETING,
                'body' => 'Olá, tudo bem? Em que podemos ajudar? ☀️',
            ],
            [
                'shortcut' => 'valores',
                'title' => 'Informativo de valores',
                'category' => ConversationQuickReply::CATEGORY_MENU,
                'body' => 'Consulte os preços no cardápio de demonstração do dia.',
            ],
            [
                'shortcut' => 'pix',
                'title' => 'Pagamento via PIX',
                'category' => ConversationQuickReply::CATEGORY_PAYMENT,
                'body' => 'Demonstração de Pix. Não faça transferências. O comprovante requer conferência da equipe.',
            ],
            [
                'shortcut' => 'delivery',
                'title' => 'Dados para delivery',
                'category' => ConversationQuickReply::CATEGORY_ADDRESS,
                'body' => 'Para simular uma entrega, use um endereço fictício e confirme a taxa antes de concluir.',
            ],
            [
                'shortcut' => 'marmitas',
                'title' => 'Opções de marmitex',
                'category' => ConversationQuickReply::CATEGORY_MENU,
                'body' => 'Consulte as opções de marmitas e os adicionais disponíveis hoje.',
            ],
            [
                'shortcut' => 'orientacoes',
                'title' => 'Orientações das marmitex',
                'category' => ConversationQuickReply::CATEGORY_INFORMATION,
                'body' => 'Informe as escolhas e as observações de preparo. Em caso de dúvida, a equipe confirmará o pedido.',
            ],
        ];
    }

    private function configureAiStyle(Company $company): void
    {
        $provider = (string) config('chatbotcrm.ai.provider', 'fake');
        $setting = AiAutomationSetting::query()->firstOrNew([
            'company_id' => $company->id,
            'provider' => $provider,
        ]);
        $settings = $setting->settings ?? [];
        $settings['conversation_style'] = [
            'establishment_name' => 'Vértice Demo',
            'preferred_greeting' => 'Olá, tudo bem? Em que podemos ajudar?',
            'tone' => 'warm',
            'formality' => 'balanced',
            'emoji_usage' => 'moderate',
            'preferred_words' => ['por favor', 'vamos confirmar', 'agradecemos'],
            'forbidden_words' => ['pagamento confirmado automaticamente', 'entrega garantida sem cálculo'],
            'human_transfer_message' => 'Vou chamar uma atendente para confirmar essas informações com você.',
            'payment_proof_received_message' => 'Recebemos seu comprovante. Vamos conferir o pagamento e avisaremos assim que ele for confirmado.',
            'closing_message' => 'Agradecemos por escolher o Vértice!',
        ];

        $setting->fill([
            'default_mode' => 'assisted',
            'automation_enabled' => false,
            'allow_auto_send' => false,
            'require_human_confirmation_for_ambiguous' => true,
            'require_human_confirmation_for_payments' => true,
            'status' => AiAutomationSetting::STATUS_ACTIVE,
            'settings' => $settings,
        ])->save();
    }
}
