<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ArticleResource;
use App\Models\Article;
use App\Repositories\ArticleRepository;
use App\Services\ArticleViewerService;
use App\Services\PopularArticlesService;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleViewerService $viewerService,
        protected PopularArticlesService $popularService,
        protected ArticleRepository $articleRepository,
    ) {
    }

    public function index()
    {
        $latestArticles = $this->articleRepository->getLatestPaginated();

        return ArticleResource::collection($latestArticles);
    }

    public function popular()
    {
        $articles = $this->popularService->getPopular();

        return ArticleResource::collection($articles);
    }

    public function show(Article $article)
    {
        $this->viewerService->logView($article, request());

        return new ArticleResource($article->load('author'));
    }
}
