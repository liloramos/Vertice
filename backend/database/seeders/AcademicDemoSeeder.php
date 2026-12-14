<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AcademicDemoSeeder extends Seeder
{
    public static function assertLocalDatabase(): void
    {
        if (! app()->environment('local') || config('database.default') !== 'pgsql'
            || config('database.connections.pgsql.database') !== 'vertice_tcc'
            || config('database.connections.pgsql.url')
            || ! in_array(config('database.connections.pgsql.host'), ['127.0.0.1', 'localhost', '::1'], true)) {
            throw new RuntimeException('A demonstração exige o PostgreSQL local vertice_tcc.');
        }
    }

    public function run(): void
    {
        self::assertLocalDatabase();

        foreach (['whatsapp.provider', 'ai.provider', 'ai.copilot.provider', 'delivery.maps.provider'] as $key) {
            if (config("chatbotcrm.$key") !== 'fake') {
                throw new RuntimeException('Use apenas provedores simulados na demonstração.');
            }
        }

        if (config('chatbotcrm.ai.allow_auto_send') !== false || config('chatbotcrm.ai.copilot.act_safe_enabled') !== false) {
            throw new RuntimeException('Desative o envio automático e ACT_SAFE.');
        }

        Http::preventStrayRequests();
        DB::transaction(function (): void {
            foreach (['companies', 'users', 'orders', 'customers', 'products', 'payments', 'whatsapp_accounts', 'conversations'] as $table) {
                if (DB::table($table)->exists()) {
                    throw new RuntimeException('Demonstração cancelada para preservar os registros existentes.');
                }
            }

            $this->call([
                DatabaseSeeder::class,
                SolRestaurantStructuredMenuSeeder::class,
                SolRestaurantMenuAdminBaselineSeeder::class,
                // RestaurantBaseSeeder restabelece a semana fechada durante a carga estruturada.
                SolRestaurantOperatingHoursSeeder::class,
                SolRestaurantConversationConfigurationSeeder::class,
                AcademicMenuSeeder::class,
            ]);
        });
    }
}
