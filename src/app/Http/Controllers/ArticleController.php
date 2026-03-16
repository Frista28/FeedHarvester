<?php

namespace App\Http\Controllers;

use App\Exceptions\FileSystemException;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Services\ArticleActionService;
use App\Services\ArticleService;
use App\Services\ArticleViewerService;
use App\Services\PopularArticlesService;
use Throwable;

class ArticleController extends Controller
{
    public function __construct(
        protected ArticleViewerService $viewerService,
        protected PopularArticlesService $popularService,
        protected ArticleService $articleService,
        protected ArticleActionService $articleActionService,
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

    public function edit(string $slug)
    {
        $article = $this->articleActionService->getArticleForUpdate($slug);

        return view('dashboard.article.edit', compact('article'));
    }

    /**
     * @throws Throwable
     * @throws FileSystemException
     */
    public function update(UpdateArticleRequest $request, string $slug)
    {
        $this->articleActionService->updateArticle($slug, $request);

        return redirect()->route('dashboard.index')->with('success', 'Обновлено!');
    }

    /**
     * @throws Throwable
     */
    public function destroy(string $slug)
    {
        $this->articleActionService->deleteArticle($slug);

        return redirect()->route('dashboard.index')->with('success', 'Удалено!');
    }

    public function create()
    {
        return view('dashboard.article.create');
    }

    /**
     * @throws Throwable
     */
    public function store(StoreArticleRequest $request)
    {
        $this->articleActionService->storeNewArticle($request);

        return redirect()->route('dashboard.index')->with('success', 'Создано!');
    }

    public function publish(string $slug)
    {
        $this->articleActionService->publishArticle($slug);

        return redirect()->route('dashboard.index')->with('success', 'Опубликовано!');
    }
}
