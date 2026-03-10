<?php

namespace Database\Seeders;

use App\Models\Article;
use Illuminate\Database\Seeder;

class ArticleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Опубликованные
        Article::factory(30)->published()->create();
        // Новые
        Article::factory(10)->create();
        // Удалённые
        Article::factory(5)->trashed()->create();
        // Удалённые, но когда-то опубликованные
        Article::factory(5)->published()->trashed()->create();
    }
}
