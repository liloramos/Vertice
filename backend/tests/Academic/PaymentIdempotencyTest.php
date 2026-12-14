<?php

namespace Tests\Academic;

use App\Models\Company;
use App\Models\Customer;
use App\Models\Payment;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Role;
use App\Models\User;
use App\Services\Orders\OrderWorkflowService;
use App\Services\Payments\PaymentWorkflowService;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PaymentIdempotencyTest extends TestCase
{
    use RefreshDatabase;

    public function test_confirmacao_de_pagamento_nao_duplica_recebimento(): void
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

        $user->assignRole(Role::ADMIN_GERENTE);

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
            'base_price_cents' => 1600,
            'currency' => 'BRL',
            'is_active' => true,
            'is_available_by_default' => true,
        ]);

        $orders = app(OrderWorkflowService::class);

        $order = $orders->createDraft($company, [
            'payer_customer_id' => $customer->id,
            'created_by_user_id' => $user->id,
        ]);

        $orders->addItem($order, $product, [
            'quantity' => 1,
        ]);

        $payment = app(PaymentWorkflowService::class)
            ->recordPayment($order->refresh(), [
                'method' => Payment::METHOD_PIX,
                'status' => Payment::STATUS_PENDING,
                'amount_cents' => 1600,
            ]);

        // Cobrança registrada, mas ainda não recebida

        $this->assertDatabaseCount('payments', 1);

        $this->assertSame(
            0,
            $order->refresh()->amount_paid_cents
        );

        $this->actingAs($user);

        $endpoint = "/api/app/orders/{$order->id}/payments/confirm";

        $payload = [
            'method' => Payment::METHOD_PIX,
            'amount_cents' => 1600,
        ];

        // Act: primeira confirmação

        $this->postJson($endpoint, $payload)
            ->assertOk()
            ->assertJsonPath('data.paymentStatus', 'pago');

        // Assert: cobrança original confirmada

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'order_id' => $order->id,
            'status' => Payment::STATUS_CONFIRMED,
            'confirmed_amount_cents' => 1600,
            'confirmed_by_user_id' => $user->id,
        ]);

        // Act: repetição da mesma confirmação

        $this->postJson($endpoint, $payload)
            ->assertOk()
            ->assertJsonPath('data.paymentStatus', 'pago');

        // Assert: nenhuma duplicação financeira

        $this->assertDatabaseCount('payments', 1);

        $this->assertDatabaseHas('payments', [
            'id' => $payment->id,
            'order_id' => $order->id,
            'status' => Payment::STATUS_CONFIRMED,
            'confirmed_amount_cents' => 1600,
        ]);

        $this->assertDatabaseHas('orders', [
            'id' => $order->id,
            'total_cents' => 1600,
            'amount_paid_cents' => 1600,
            'amount_due_cents' => 0,
            'payment_status' => Payment::ORDER_STATUS_PAID,
        ]);
    }
}
