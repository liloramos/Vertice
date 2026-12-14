<?php

namespace Tests\Academic;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleAndPermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_autenticacao_e_encerramento_da_sessao(): void
    {
        // Arrange: preparação dos dados

        Http::preventStrayRequests();

        $this->seed(RoleAndPermissionSeeder::class);

        $company = Company::query()->create([
            'name' => 'Empresa Acadêmica',
            'slug' => 'empresa-academica',
        ]);

        $password = Str::random(20);

        $user = User::factory()->create([
            'company_id' => $company->id,
            'name' => 'Operador Acadêmico',
            'email' => 'operador@example.test',
            'password' => Hash::make($password),
            'is_active' => true,
        ]);

        $user->assignRole(Role::ATENDENTE);

        $this->assertGuest();

        // Act e Assert: autenticação válida

        $this->postJson('/api/app/login', [
            'email' => $user->email,
            'password' => $password,
        ])
            ->assertOk()
            ->assertJsonPath('authenticated', true)
            ->assertJsonPath('user.email', $user->email)
            ->assertJsonPath('user.company.slug', $company->slug);

        $this->assertAuthenticatedAs($user);

        // Verificação da sessão

        $this->getJson('/api/app/session')
            ->assertOk()
            ->assertJsonPath('authenticated', true)
            ->assertJsonPath('user.email', $user->email);

        // Encerramento da sessão

        $this->postJson('/api/app/logout')
            ->assertOk()
            ->assertJsonPath('authenticated', false);

        $this->assertGuest();

        // Tentativa com credenciais inválidas

        $this->postJson('/api/app/login', [
            'email' => $user->email,
            'password' => 'senha-incorreta',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');

        $this->assertGuest();

        // Verificação final de acesso não autenticado

        $this->getJson('/api/app/session')
            ->assertUnauthorized()
            ->assertJsonPath('authenticated', false);
    }
}
