<?php

namespace Tests\Academic;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Order;
use App\Models\PrintJob;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\User;
use App\Services\Orders\OrderWorkflowService;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class OrderTicketTest extends TestCase
{
    use RefreshDatabase;

    public function test_comandas_preservam_os_dados_de_cada_pedido(): void
    {
        // Arrange: preparação da empresa e do usuário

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

        // Preparação de dois clientes independentes

        $customerA = Customer::query()->create([
            'company_id' => $company->id,
            'name' => 'Cliente Ana',
        ]);

        $customerB = Customer::query()->create([
            'company_id' => $company->id,
            'name' => 'Cliente Bruno',
        ]);

        $category = ProductCategory::query()->create([
            'company_id' => $company->id,
            'name' => 'Refeições',
            'slug' => 'refeicoes',
            'category_type' => ProductCategory::TYPE_MARMITAS,
            'is_active' => true,
        ]);

        // Preparação de dois produtos diferentes

        $productA = Product::query()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'name' => 'Refeição A',
            'slug' => 'refeicao-a',
            'product_type' => Product::TYPE_PRODUCT,
            'base_price_cents' => 1500,
            'currency' => 'BRL',
            'is_active' => true,
            'is_available_by_default' => true,
        ]);

        $productB = Product::query()->create([
            'company_id' => $company->id,
            'category_id' => $category->id,
            'name' => 'Refeição B',
            'slug' => 'refeicao-b',
            'product_type' => Product::TYPE_PRODUCT,
            'base_price_cents' => 2000,
            'currency' => 'BRL',
            'is_active' => true,
            'is_available_by_default' => true,
        ]);

        // Preparação dos pedidos

        $orders = app(OrderWorkflowService::class);

        $orderA = $orders->createDraft($company, [
            'payer_customer_id' => $customerA->id,
            'created_by_user_id' => $user->id,
            'fulfillment_type' => Order::FULFILLMENT_PICKUP,
        ]);

        $orderB = $orders->createDraft($company, [
            'payer_customer_id' => $customerB->id,
            'created_by_user_id' => $user->id,
            'fulfillment_type' => Order::FULFILLMENT_PICKUP,
        ]);

        $orders->addItem($orderA, $productA, [
            'quantity' => 1,
            'item_notes' => 'Sem cebola.',
        ]);

        $orders->addItem($orderB, $productB, [
            'quantity' => 1,
            'item_notes' => 'Sem tomate.',
        ]);

        $this->actingAs($user);

        // Act e Assert: geração da comanda A

        $this->get("/orders/{$orderA->id}/ticket/preview")
            ->assertOk()
            ->assertSee('Cliente Ana')
            ->assertSee('Refeição A')
            ->assertSee('Sem cebola.')
            ->assertDontSee('Cliente Bruno')
            ->assertDontSee('Refeição B')
            ->assertDontSee('Sem tomate.');

        // Act e Assert: geração da comanda B

        $this->get("/orders/{$orderB->id}/ticket/preview")
            ->assertOk()
            ->assertSee('Cliente Bruno')
            ->assertSee('Refeição B')
            ->assertSee('Sem tomate.')
            ->assertDontSee('Cliente Ana')
            ->assertDontSee('Refeição A')
            ->assertDontSee('Sem cebola.');

        // Verificação dos registros de impressão

        $this->assertDatabaseCount('print_jobs', 2);

        $this->assertDatabaseHas('print_jobs', [
            'company_id' => $company->id,
            'order_id' => $orderA->id,
            'requested_by_user_id' => $user->id,
            'status' => PrintJob::STATUS_PREVIEWED,
            'printed_at' => null,
        ]);

        $this->assertDatabaseHas('print_jobs', [
            'company_id' => $company->id,
            'order_id' => $orderB->id,
            'requested_by_user_id' => $user->id,
            'status' => PrintJob::STATUS_PREVIEWED,
            'printed_at' => null,
        ]);

        // Geração da prévia não confirma impressão física

        $this->assertNull($orderA->refresh()->printed_at);
        $this->assertNull($orderB->refresh()->printed_at);
    }
}
