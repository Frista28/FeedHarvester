<?php

namespace App\Services;

use App\DTOs\ArticleDTO;
use App\Repositories\ArticleRepository;

class ArticleService
{
    public function __construct(
        protected ArticleRepository $repository,
        protected ArticleViewerService $viewerService,
    ) {
    }

    public function getLatestArticles()
    {
        return $this->repository->getLatestPaginated();
    }

    public function getArticleBySlug(string $slug): ArticleDTO
    {
        $articleDto = $this->repository->findBySlug($slug);

        $this->viewerService->logView($articleDto->id, request());

        return $articleDto;
    }
}
