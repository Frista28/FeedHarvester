<?php

namespace App\Repositories;

use App\DTOs\ArticleDTO;
use App\Models\Article;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ArticleRepository
{
    public function getPopular(int $limit = 6, int $days = 7): Collection
    {
        return Article::published()
            ->with(['author', 'image'])
            ->withPopularViews($days)
            ->orderByDesc('unique_views')
            ->latest('published_at')
            ->limit($limit)
            ->get()
            ->map(fn (Article $article) => ArticleDTO::fromModel($article));
    }

    public function getLatestPaginated(int $perPage = 24): LengthAwarePaginator
    {
        $paginator = Article::published()
            ->latest('published_at')
            ->paginate($perPage);

        return $paginator->through(fn (Article $article) => ArticleDTO::fromModel($article));
    }

    public function findBySlug(string $slug): ArticleDTO
    {
        /** @var Article $article */
        $article = Article::published()
            ->withPopularViews()
            ->with(['author', 'image'])
            ->where('slug', $slug)
            ->firstOrFail();

        return ArticleDTO::fromModel($article);
    }

    public function getRelated(ArticleDTO $article, int $limit = 4): Collection
    {
        return Article::published()
            ->where('id', '!=', $article->id)
            ->latest()
            ->take($limit)
            ->get()
            ->map(fn (Article $article) => ArticleDTO::fromModel($article));
    }
}
