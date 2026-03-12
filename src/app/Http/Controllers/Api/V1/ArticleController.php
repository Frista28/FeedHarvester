<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ArticleResource;
use App\Services\ArticleService;
use App\Services\ArticleViewerService;
use App\Services\PopularArticlesService;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleViewerService $viewerService,
        protected PopularArticlesService $popularService,
        protected ArticleService $articleService,
    ) {
    }

    public function index()
    {
        $latestArticles = $this->articleService->getLatestArticles();

        return ArticleResource::collection($latestArticles);
    }

    public function popular()
    {
        $articles = $this->popularService->getPopular();

        return ArticleResource::collection($articles);
    }

    public function show(string $slug)
    {
        $article = $this->articleService->getArticleBySlug($slug);

        return new ArticleResource($article);
    }
}
