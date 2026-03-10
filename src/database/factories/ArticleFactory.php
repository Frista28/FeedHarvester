<?php

namespace Database\Factories;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Article>
 */
class ArticleFactory extends Factory
{
    public function definition(): array
    {
        return [
            'title' => $this->faker->unique()->sentence(6),
            'excerpt' => $this->faker->sentence(15),
            'content' => $this->faker->paragraphs(5, true),
            'author_id' => User::factory(),
            'image_id' => null,
            'status' => ArticleStatus::DRAFT,
            'published_at' => null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes)
            => [
            'status' => ArticleStatus::PUBLISHED,
            'published_at' => $this->faker->dateTimeBetween('-1 year', 'now'),
        ]);
    }

    public function trashed(): static
    {
        return $this->state(fn (array $attributes)
            => [
            'deleted_at' => $this->faker->dateTimeBetween('-1 month', 'now'),
        ]);
    }
}
