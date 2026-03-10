<?php

namespace App\Services;

use App\Models\Article;
use App\Jobs\LogArticleView;
use Illuminate\Http\Request;

class ArticleService
{
    public function logView(Article $article, Request $request): void
    {
        LogArticleView::dispatch(
            $article->id,
            auth('web')->id() ?? null,
            $request->ip(),
            $request->userAgent(),
            now()->toDateTimeString(),
        );
    }
}
