<?php

namespace Database\Factories;

use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ArticleView>
 */
class ArticleViewFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            // Берем случайную статью из уже существующих
            'article_id' => Article::inRandomOrder()->first()->id ?? Article::factory(),

            // В 70% случаев это будет авторизованный пользователь, в 30% — гость (null)
            'user_id' => $this->faker->boolean(70)
                ? (User::inRandomOrder()->first()->id ?? User::factory())
                : null,

            'ip' => $this->faker->ipv4,
            'user_agent' => $this->faker->userAgent,

            // Генерируем случайную дату за последний месяц
            'viewed_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ];
    }
}
