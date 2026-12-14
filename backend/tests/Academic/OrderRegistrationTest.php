<?php

namespace Tests\Academic;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\User;
use App\Models\WeeklyMenu;
use App\Models\WeeklyMenuItem;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrderRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registro_de_pedido_e_calculo_do_total(): void
    {
        // Arrange: preparação dos dados

        Http::preventStrayRequests();

        $this->seed(RoleAndPermissionSeeder::class);

        $company = Company::query()->create([
            'name' => 'Restaurante Acadêmico',
            'slug' => 'restaurante-academico',
        ]);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'is_active' => true,
        ]);

        $user->assignRole(Role::ATENDENTE);

        $customer = Customer::query()->create([
            'company_id' => $company->id,
            'name' => 'Cliente Acadêmico',
        ]);

        $category = ProductCategory::query()->create([
            'company_id' => $company->id,
            'name' => 'Refeições',
            'slug' => 'refeicoes',
            'category_type' => ProductCategory::TYPE_MARMITAS,
            'is_active' => true,
        ]);

        $product = Product::query()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'name' => 'Refeição de teste',
            'slug' => 'refeicao-teste',
            'product_type' => Product::TYPE_PRODUCT,
            'base_price_cents' => 1500,
            'currency' => 'BRL',
            'is_active' => true,
            'is_available_by_default' => true,
        ]);

        $menu = WeeklyMenu::query()->create([
            'company_id' => $company->id,
            'name' => 'Cardápio Acadêmico',
            'slug' => 'cardapio-academico',
            'is_active' => true,
        ]);

        WeeklyMenuItem::query()->create([
            'weekly_menu_id' => $menu->id,
            'product_id' => $product->id,
            'service_day' => WeeklyMenuItem::DAY_EVERYDAY,
            'is_available_by_default' => true,
        ]);

        $this->actingAs($user);

        // Act: criação do pedido

        $response = $this->postJson('/api/app/orders/drafts', [
            'payer_customer_id' => $customer->id,
            'origin_channel' => Order::CHANNEL_MANUAL,
            'fulfillment_type' => Order::FULFILLMENT_PICKUP,
        ])->assertCreated();

        $orderId = $response->json('data.id');

        // Assert: pedido registrado corretamente

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'company_id' => $company->id,
            'payer_customer_id' => $customer->id,
            'status' => Order::STATUS_DRAFT,
        ]);

        // Act: inclusão de duas unidades do produto

        $this->postJson("/api/app/orders/{$orderId}/items", [
            'product_id' => $product->id,
            'quantity' => 2,
            'item_notes' => 'Separar as refeições.',
        ])
            ->assertOk()
            ->assertJsonPath('data.items.0.name', $product->name)
            ->assertJsonPath('data.items.0.quantity', 2)
            ->assertJsonCount(1, 'data.items');

        // Assert: persistência do item

        $this->assertDatabaseHas('order_items', [
            'order_id' => $orderId,
            'product_id' => $product->id,
            'quantity' => 2,
            'unit_price_cents' => 1500,
            'total_price_cents' => 3000,
            'item_notes' => 'Separar as refeições.',
        ]);

        // Assert: cálculo e integridade do pedido

        $this->assertDatabaseHas('orders', [
            'id' => $orderId,
            'subtotal_cents' => 3000,
            'total_cents' => 3000,
            'amount_paid_cents' => 0,
            'amount_due_cents' => 3000,
        ]);

        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('order_items', 1);
    }
}
