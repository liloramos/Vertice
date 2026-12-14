<?php

namespace Database\Seeders;

use App\Enums\ProductServiceDay;
use App\Enums\WeeklyMenuServiceDay;
use App\Models\Company;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AcademicMenuSeeder extends Seeder
{
    public function run(): void
    {
        AcademicDemoSeeder::assertLocalDatabase();

        DB::transaction(function (): void {
            $company = Company::where('slug', 'restaurante-sol')->firstOrFail();
            $setting = $company->setting()->lockForUpdate()->firstOrFail();

            // Repete a oferta regular, preservando produtos exclusivos de sábado.
            $regularProducts = $company->products()
                ->active()
                ->whereHas('serviceDays', fn ($days) => $days
                    ->where('company_id', $company->id)
                    ->where('service_day', ProductServiceDay::Monday->value)
                    ->where('is_active', true))
                ->pluck('id');

            foreach ($regularProducts as $productId) {
                $company->productServiceDays()->firstOrCreate([
                    'product_id' => $productId,
                    'service_day' => ProductServiceDay::Sunday->value,
                ], ['is_active' => true]);
            }

            // A grade semanal de componentes só possui modelos de segunda a sábado.
            $setting->settings = ($setting->settings ?? []) + [
                'sunday_component_template' => WeeklyMenuServiceDay::Monday->value,
            ];
            $setting->save();
        });
    }
}
