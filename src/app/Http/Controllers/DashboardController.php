<?php

namespace App\Http\Controllers;

use App\Services\ArticleService;

class DashboardController extends Controller
{
    public function __construct(
        protected ArticleService $articleService,
    ) {
    }

    public function index()
    {
        $user = auth()->user();

        $latestArticles = $this->articleService->getArticlesForDashboard($user);

        return view('dashboard.index', compact('latestArticles'));
    }
}
