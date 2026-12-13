<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserAccessSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('local', 'testing')) {
            throw new \RuntimeException('Contas de demonstração restritas ao ambiente local ou de testes.');
        }

        $password = app()->environment('testing')
            ? bin2hex(random_bytes(24))
            : (getenv('VERTICE_DEMO_PASSWORD') ?: $this->command?->secret('Defina a senha local das contas de demonstração (mínimo de 12 caracteres)'));
        if (! is_string($password) || mb_strlen($password) < 12) {
            throw new \RuntimeException('A senha local precisa de pelo menos 12 caracteres.');
        }

        $company = Company::query()->firstOrCreate(
            ['slug' => 'restaurante-sol'],
            ['name' => 'Vértice Demo'],
        );

        $users = [
            [
                'name' => 'Administrador Vértice',
                'email' => 'super.admin@example.test',
                'company_id' => null,
                'role' => Role::SUPER_ADMIN,
            ],
            [
                'name' => 'Admin Gerente Demo',
                'email' => 'admin.gerente@example.test',
                'company_id' => $company->id,
                'role' => Role::ADMIN_GERENTE,
            ],
            [
                'name' => 'Atendente Demo',
                'email' => 'atendente@example.test',
                'company_id' => $company->id,
                'role' => Role::ATENDENTE,
            ],
        ];

        foreach ($users as $userData) {
            $roleName = $userData['role'];
            unset($userData['role']);

            $user = User::query()->updateOrCreate(
                ['email' => $userData['email']],
                [
                    ...$userData,
                    'email_verified_at' => now(),
                    'password' => Hash::make($password),
                ],
            );

            $user->assignRole($roleName);
        }
    }
}
