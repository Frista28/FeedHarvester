<?php

namespace App\Repositories;

use App\Models\Article;
use Illuminate\Support\Collection;

class ArticleRepository
{
    public function getPopular(int $limit = 6, int $days = 7): Collection
    {
        return Article::query()
            ->published()
            ->withPopularViews($days)
            ->orderByDesc('unique_views')
            ->orderByDesc('published_at')
            ->limit($limit)
            ->get();
    }
}
