<?php

namespace App\Rules;

use App\Models\Article;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Facades\Auth;

class ArticleCreationLimit implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $userId = Auth::id();

        // Считаем новости пользователя за последние 24 часа
        $count = Article::where('author_id', $userId)
            ->where('created_at', '>=', now()->subDay())
            ->count();

        if ($count >= 5) {
            $fail('Вы достигли лимита: нельзя создавать более 5 новостей за последние 24 часа.');
        }
    }
}
