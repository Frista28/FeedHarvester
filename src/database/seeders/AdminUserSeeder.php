<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Spatie\Permission\Models\Role;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $adminRole = Role::where('name', 'admin')->first();

        if (!$adminRole) {
            $this->command->error('Роль "admin" не найдена! Сначала запусти RoleSeeder.');
            return;
        }

        $admin = User::firstOrCreate(
            ['email' => 'system@example.com'],
            [
                'name' => 'system',
                'password' => Hash::make('system'),
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ],
        );

        if (!$admin->roles()->where('role_id', $adminRole->id)->exists()) {
            $admin->roles()->attach($adminRole->id);
        }

        $this->command->info('Админ успешно создан/проверен.');
    }
}
