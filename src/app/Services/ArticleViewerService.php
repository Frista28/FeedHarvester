<?php

namespace App\Services;

use App\Models\Article;
use App\Jobs\LogArticleView;
use Illuminate\Http\Request;

class ArticleViewerService
{
    public function logView(Article $article, Request $request): void
    {
        $userId = $request->user()?->id;

        LogArticleView::dispatch(
            $article->id,
            $userId,
            $request->ip(),
            $request->userAgent(),
            now()->toDateTimeString(),
        );
    }
}
