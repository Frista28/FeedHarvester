<?php

namespace App\Services;

use App\DTOs\ArticleDTO;
use App\Models\Article;
use App\Models\User;
use App\Repositories\ArticleRepository;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;

class ArticleService
{
    public function __construct(
        protected ArticleRepository $repository,
        protected ArticleViewerService $viewerService,
    ) {
    }

    public function getLatestArticles(): LengthAwarePaginator
    {
        return $this->repository->getLatestPaginated();
    }

    public function getArticleBySlug(string $slug): ArticleDTO
    {
        $articleDto = $this->repository->findBySlug($slug);

        $this->viewerService->logView($articleDto->id, request());

        return $articleDto;
    }

    public function getRelatedArticles(ArticleDTO $article): Collection
    {
        return $this->repository->getRelated($article);
    }

    public function getAllArticles(): LengthAwarePaginator
    {
        return $this->repository->getAllArticlesPaginated();
    }

    public function getUserArticles(User $user): LengthAwarePaginator
    {
        return $this->repository->getArticlesByUserPaginated($user);
    }

    public function getArticlesForDashboard(User $user): LengthAwarePaginator
    {
        if ($user->can('viewAny', Article::class)) {
            return $this->getAllArticles();
        }

        return $this->getUserArticles($user);
    }
}
