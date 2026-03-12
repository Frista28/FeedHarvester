<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\V1\ArticleResource;
use App\Models\Article;
use App\Services\ArticleViewerService;
use App\Services\PopularArticlesService;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleViewerService $viewerService,
        protected PopularArticlesService $popularService,
    ) {
    }

    public function index()
    {
        $articles = Article::where('status', 'published')
            ->with('author')
            ->latest('published_at')
            ->paginate(24);

        return ArticleResource::collection($articles);
    }

    public function popular()
    {
        $articles = $this->popularService->getPopular();
        dd($articles);

        return ArticleResource::collection($articles);
    }

    public function show(Article $article)
    {
        $this->viewerService->logView($article, request());

        return new ArticleResource($article->load('author'));
    }
}
