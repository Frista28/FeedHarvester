<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Role;

class RolesAndSystemUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $userRole = Role::firstOrCreate(['name' => 'user']);

        $systemUser = User::firstOrCreate(
            ['email' => 'system@local'],
            [
                'name' => 'system',
                'password' => Hash::make('system')
            ]
        );

        if (!$systemUser->hasRole('admin')) {
            $systemUser->assignRole($adminRole);
        }
    }
}
