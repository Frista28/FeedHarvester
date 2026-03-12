<?php

namespace App\Http\Controllers;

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
        $popularArticles = $this->popularService->getPopular();

        $latestArticles = $this->articleService->getLatestArticles();

        return view('article.index', compact('popularArticles', 'latestArticles'));
    }

    public function show(string $slug)
    {
        $article = $this->articleService->getArticleBySlug($slug);
        $related = $this->articleService->getRelatedArticles($article);

        return view('article.show', compact('article', 'related'));
    }
}
