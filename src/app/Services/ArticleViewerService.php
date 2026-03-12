<?php

namespace App\Services;

use App\Jobs\LogArticleView;
use Illuminate\Http\Request;

class ArticleViewerService
{
    public function logView(int $article_id, Request $request): void
    {
        $userId = $request->user()?->id;

        LogArticleView::dispatch(
            $article_id,
            $userId,
            $request->ip(),
            $request->userAgent(),
            now()->toDateTimeString(),
        );
    }
}
