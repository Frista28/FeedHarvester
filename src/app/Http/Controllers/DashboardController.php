<?php

namespace App\Http\Controllers;

use App\Models\Setting;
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

        $parser_enabled_setting = Setting::get('parser_enabled');

        return view('dashboard.index', compact('latestArticles', 'parser_enabled_setting'));
    }
}
