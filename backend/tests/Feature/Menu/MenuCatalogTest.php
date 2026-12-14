<?php

namespace Tests\Feature\Menu;

use App\Models\Company;
use App\Models\DailyMenuComponentAdjustment;
use App\Models\DailyMenuOverride;
use App\Models\Product;
use App\Models\ProductOption;
use App\Services\Menu\DailyStructuredMenuService;
use App\Services\Menu\MenuAvailabilityService;
use App\Services\Operational\OperationalCrmPresenter;
use Carbon\CarbonImmutable;
use Database\Seeders\CompanySeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\SolRestaurantStructuredMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MenuCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_menu_seed_creates_official_products_and_rules(): void
    {
        $this->seed([CompanySeeder::class, MenuSeeder::class]);

        $this->assertDatabaseHas('products', [
            'slug' => 'n5-casa',
            'base_price_cents' => 800,
            'menu_rule_code' => 'n5_casa',
        ]);

        $this->assertDatabaseHas('products', [
            'slug' => 'n8-casa',
            'base_price_cents' => 1300,
            'menu_rule_code' => 'n8_casa',
        ]);

        $this->assertDatabaseHas('products', [
            'slug' => 'n8-tradicional',
            'base_price_cents' => 1600,
            'menu_rule_code' => 'n8_tradicional',
        ]);

        $this->assertDatabaseHas('products', [
            'slug' => 'n9-tradicional',
            'base_price_cents' => 1800,
            'menu_rule_code' => 'n9_tradicional',
        ]);

        $this->assertDatabaseHas('product_options', [
            'slug' => 'ovo-frito',
            'option_type' => ProductOption::TYPE_ADDON,
            'price_delta_cents' => 200,
        ]);
    }

    public function test_available_menu_excludes_daily_unavailable_items(): void
    {
        $this->seed([CompanySeeder::class, MenuSeeder::class]);

        $company = Company::query()->where('slug', 'restaurante-sol')->firstOrFail();
        $product = Product::query()->where('slug', 'n8-casa')->firstOrFail();
        $date = CarbonImmutable::create(2026, 7, 6);

        DailyMenuOverride::query()->create([
            'company_id' => $company->id,
            'product_id' => $product->id,
            'availability_date' => $date,
            'status' => DailyMenuOverride::STATUS_UNAVAILABLE,
            'reason' => 'Item esgotado no dia.',
        ]);

        $availableSlugs = app(MenuAvailabilityService::class)
            ->availableProducts($company, $date)
            ->pluck('slug')
            ->all();

        $this->assertNotContains('n8-casa', $availableSlugs);
        $this->assertContains('n5-casa', $availableSlugs);
    }

    public function test_available_menu_endpoint_uses_only_active_available_products(): void
    {
        $this->seed([CompanySeeder::class, MenuSeeder::class]);

        Product::query()->where('slug', 'latinha')->update(['is_active' => false]);

        $response = $this->getJson('/api/restaurants/restaurante-sol/menu/available?date=2026-07-06');

        $response->assertOk();
        $response->assertJsonMissing(['slug' => 'latinha']);
        $response->assertJsonFragment(['slug' => 'n5-casa']);
    }

    public function test_snapshot_respects_service_days_and_explicit_daily_release(): void
    {
        $this->seed(MenuSeeder::class);
        $company = Company::where('slug', 'restaurante-sol')->firstOrFail();
        $product = $company->products()->where('slug', 'n8-casa')->firstOrFail();
        $product->serviceDays()->create(['company_id' => $company->id, 'service_day' => 'monday', 'is_active' => true]);
        $this->travelTo(CarbonImmutable::parse('2026-12-13 12:00:00'));

        $presenter = app(OperationalCrmPresenter::class);
        $this->assertFalse($presenter->snapshot($company)['products']->contains('id', (string) $product->id));

        $product->update(['is_available_by_default' => false]);
        $product->dailyMenuOverrides()->create([
            'company_id' => $company->id,
            'availability_date' => today(),
            'status' => DailyMenuOverride::STATUS_AVAILABLE,
        ]);

        $released = $presenter->snapshot($company)['products']->firstWhere('id', (string) $product->id);
        $this->assertTrue($released['available']);
    }

    public function test_sunday_component_template_keeps_adjustments_on_the_sale_date(): void
    {
        $this->seed(SolRestaurantStructuredMenuSeeder::class);
        $company = Company::where('slug', 'restaurante-sol')->firstOrFail();
        $company->setting->update(['settings' => ['sunday_component_template' => 'monday']]);
        $menu = app(DailyStructuredMenuService::class);
        $sunday = CarbonImmutable::parse('2026-12-13');
        $monday = $menu->day($company, $sunday->addDay());
        $meats = array_column($monday['sections']['meat'], 'component');
        $excluded = array_shift($meats);

        DailyMenuComponentAdjustment::create([
            'company_id' => $company->id,
            'availability_date' => $sunday,
            'section' => 'meat',
            'menu_component_id' => $excluded['id'],
            'action' => 'exclude',
        ]);

        $day = $menu->day($company, $sunday);
        $this->assertSame('sunday', $day['service_day']);
        $this->assertNotEmpty($meats);
        $this->assertSame($meats, array_column($day['sections']['meat'], 'component'));
    }
}
