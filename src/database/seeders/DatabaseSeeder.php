<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Добавление ролей
        $this->call(RoleSeeder::class);

        // Добавление system админа
        $this->call(AdminUserSeeder::class);

        // Добавление настроек
        $this->call(SettingSeeder::class);

        if (app()->environment('local')) {
            $this->call([
                ArticleSeeder::class,
                ArticleViewSeeder::class,
            ]);
        }
    }
}
