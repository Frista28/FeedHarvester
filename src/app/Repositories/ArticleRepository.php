<?php

namespace App\Repositories;

use App\DTOs\ArticleDTO;
use App\Models\Article;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ArticleRepository
{
    /**
     * @return Builder<Article>
     */
    private function basePublishedQuery(): Builder
    {
        return Article::published()
            ->with(['author', 'image']);
    }

    /**
     * @return Builder<Article>
     */
    private function baseAllQuery(): Builder
    {
        return Article::query()
            ->with(['author', 'image']);
    }

    public function getPopular(int $limit = 6, int $days = 7): Collection
    {
        return $this
            ->basePublishedQuery()
            ->withPopularViews($days)
            ->orderByDesc('unique_views')
            ->latest('published_at')
            ->limit($limit)
            ->get()
            ->map(fn (Article $article) => ArticleDTO::fromModel($article));
    }

    public function getLatestPaginated(int $perPage = 24): LengthAwarePaginator
    {
        $paginator = $this
            ->basePublishedQuery()
            ->latest('published_at')
            ->paginate($perPage);

        return $paginator->through(fn (Article $article) => ArticleDTO::fromModel($article));
    }

    public function findBySlug(string $slug): ArticleDTO
    {
        /** @var Article $article */
        $article = $this
            ->basePublishedQuery()
            ->withPopularViews()
            ->where('slug', $slug)
            ->firstOrFail();

        return ArticleDTO::fromModel($article);
    }

    public function findBySlugForDashboard(string $slug): ArticleDTO
    {
        /** @var Article $article */
        $article = $this
            ->baseAllQuery()
            ->withPopularViews()
            ->where('slug', $slug)
            ->firstOrFail();

        return ArticleDTO::fromModel($article);
    }

    public function getRelated(ArticleDTO $article, int $limit = 4): Collection
    {
        return $this
            ->basePublishedQuery()
            ->where('id', '!=', $article->id)
            ->latest()
            ->take($limit)
            ->get()
            ->map(fn (Article $article) => ArticleDTO::fromModel($article));
    }

    public function getAllArticlesPaginated(int $perPage = 24): LengthAwarePaginator
    {
        /** @var LengthAwarePaginator<Article> $paginator */
        $paginator = $this
            ->baseAllQuery()
            ->latest('created_at')
            ->paginate($perPage);

        return $paginator->through(fn ($article) => ArticleDTO::fromModel($article));
    }

    public function getArticlesByUserPaginated(User $user, int $perPage = 24): LengthAwarePaginator
    {
        /** @var LengthAwarePaginator<Article> $paginator */
        $paginator = $this
            ->baseAllQuery()
            ->where('author_id', $user->id)
            ->latest('created_at')
            ->paginate($perPage);

        return $paginator->through(fn ($article) => ArticleDTO::fromModel($article));
    }
}
