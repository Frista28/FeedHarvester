<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Repositories\ArticleRepository;
use App\Services\ArticleViewerService;
use App\Services\PopularArticlesService;
use Illuminate\Http\Request;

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
        $popularArticles = $this->popularService->getPopular();

        $latestArticles = $this->articleRepository->getLatestPaginated();

        return view('article.index', compact('popularArticles', 'latestArticles'));
    }

    public function show(Article $article, Request $request)
    {
        $this->viewerService->logView($article, $request);

        return view('article.show', compact('article'));
    }
}
