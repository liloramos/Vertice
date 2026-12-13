<?php

namespace Tests\Feature\Auth;

use App\Models\Company;
use App\Models\Conversation;
use App\Models\Customer;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use App\Services\Orders\OrderWorkflowService;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RolePermissionTest extends TestCase
{
    use RefreshDatabase;

    public function test_default_roles_and_permissions_can_be_seeded(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $this->assertDatabaseHas('roles', ['name' => Role::SUPER_ADMIN]);
        $this->assertDatabaseHas('roles', ['name' => Role::ADMIN_GERENTE]);
        $this->assertDatabaseHas('roles', ['name' => Role::ATENDENTE]);
        $this->assertDatabaseHas('permissions', ['name' => 'users.view']);

        $adminRole = Role::query()->where('name', Role::ADMIN_GERENTE)->firstOrFail();

        $this->assertTrue(
            $adminRole->permissions()->where('name', 'users.manage')->exists(),
        );
    }

    public function test_user_can_have_company_role_and_permissions(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $company = Company::query()->create([
            'name' => 'Empresa Teste',
            'slug' => 'empresa-teste',
        ]);

        $user = User::factory()->create(['company_id' => $company->id]);

        $user->assignRole(Role::ADMIN_GERENTE);

        $this->assertTrue($user->company->is($company));
        $this->assertTrue($user->hasRole(Role::ADMIN_GERENTE));
        $this->assertTrue($user->hasPermissionTo('users.view'));
        $this->assertFalse($user->hasPermissionTo('roles.manage'));
    }

    public function test_super_admin_has_all_default_permissions(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);

        $user = User::factory()->create();

        $user->assignRole(Role::SUPER_ADMIN);

        foreach (array_keys(Permission::defaults()) as $permission) {
            $this->assertTrue($user->hasPermissionTo($permission));
        }
    }

    public function test_individual_overrides_extend_and_reduce_role_permissions_without_changing_the_role(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $user = User::factory()->create();
        $user->assignRole(Role::ATENDENTE);
        $usersManage = Permission::query()->where('name', 'users.manage')->firstOrFail();
        $ordersManage = Permission::query()->where('name', 'orders.manage')->firstOrFail();

        $user->permissionOverrides()->sync([
            $usersManage->id => ['granted' => true],
            $ordersManage->id => ['granted' => false],
        ]);

        $this->assertTrue($user->hasRole(Role::ATENDENTE));
        $this->assertTrue($user->hasPermissionTo('users.manage'));
        $this->assertFalse($user->hasPermissionTo('orders.manage'));
        $this->assertContains('users.manage', $user->permissionNames());
        $this->assertNotContains('orders.manage', $user->permissionNames());
    }

    public function test_company_selection_requires_a_global_super_admin_for_unassigned_accounts(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $company = Company::query()->create(['name' => 'Empresa de teste', 'slug' => 'restaurante-sol']);
        $user = User::factory()->create(['company_id' => null]);

        $this->actingAs($user)->getJson('/api/app/customers')->assertForbidden();
        $this->getJson('/api/app/account/company')->assertForbidden();
        $user->assignRole(Role::ADMIN_GERENTE);
        $this->getJson('/api/app/customers?company=restaurante-sol')->assertForbidden();
        $this->getJson("/settings/ai/status?company_id={$company->id}")->assertForbidden();
        $this->getJson('/settings/whatsapp/status')->assertForbidden();
        $this->postJson('/api/app/integrations/whatsapp/check')->assertForbidden();

        $global = User::factory()->create(['company_id' => null]);
        $global->assignRole(Role::SUPER_ADMIN);
        $this->actingAs($global)->getJson('/api/app/customers?company=restaurante-sol')->assertOk();
        $this->getJson('/settings/ai/status')->assertOk();
    }

    public function test_bound_administrators_cannot_operate_on_another_company_resources(): void
    {
        $this->seed(RoleAndPermissionSeeder::class);
        $company = Company::query()->create(['name' => 'Matriz', 'slug' => 'matriz']);
        $other = Company::query()->create(['name' => 'Filial', 'slug' => 'filial']);
        $customer = Customer::query()->create(['company_id' => $other->id, 'name' => 'Cliente teste']);
        $conversation = Conversation::query()->create(['company_id' => $other->id, 'customer_id' => $customer->id]);
        $order = app(OrderWorkflowService::class)->createDraft($other);
        $actor = User::factory()->create(['company_id' => $company->id]);
        $actor->assignRole(Role::SUPER_ADMIN);

        $this->actingAs($actor)->getJson('/api/app/customers?company=filial')->assertOk()->assertJsonCount(0, 'data');
        $this->postJson("/orders/{$order->id}/print-jobs")->assertNotFound();
        $this->postJson("/conversations/{$conversation->id}/automation/mode", ['mode' => 'manual'])->assertNotFound();
        $this->assertDatabaseCount('print_jobs', 0);
        $this->assertDatabaseCount('automation_events', 0);
    }
}
