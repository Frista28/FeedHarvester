<?php

namespace App\Observers;

use App\Models\Article;
use Illuminate\Support\Str;

class ArticleObserver
{
    public function saving(Article $article): void
    {
        if (empty($article->slug) || $article->isDirty('title')) {
            $slug = Str::slug($article->title);
            $originalSlug = $slug;
            $count = 1;

            while (Article::where('slug', $slug)
                ->where('id', '!=', $article->id)
                ->exists()) {
                $slug = "{$originalSlug}-" . $count++;
            }

            $article->slug = $slug;
        }
    }
}
