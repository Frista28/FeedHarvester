<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Services\ArticleViewerService;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function show(Article $article, Request $request, ArticleViewerService $service)
    {
        $service->logView($article, $request);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $article->id,
                'title' => $article->title,
                'content' => $article->content,
                'author' => $article->author->name,
                'published_at' => $article->published_at,
            ],
        ]);
    }
}
