<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Requests\UploadImageRequest;
use App\Http\Resources\V1\ArticleResource;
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
        $latestArticles = $this->articleService->getLatestArticles();

        return ArticleResource::collection($latestArticles);
    }

    public function popular()
    {
        $articles = $this->popularService->getPopular();

        return ArticleResource::collection($articles);
    }

    public function show(string $slug)
    {
        $article = $this->articleService->getArticleBySlug($slug);

        return new ArticleResource($article);
    }

    /**
     * @throws Throwable
     */
    public function store(StoreArticleRequest $request)
    {
        $article = $this->articleActionService->storeNewArticle($request);

        return new ArticleResource($article);
    }

    /**
     * @throws Throwable
     */
    public function destroy(string $slug)
    {
        $this->articleActionService->deleteArticle($slug);

        return response()->noContent();
    }

    public function update(UpdateArticleRequest $request, string $slug)
    {
        $article = $this->articleActionService->updateArticle($slug, $request);

        return new ArticleResource($article);
    }

    public function uploadImage(string $slug, UploadImageRequest $request)
    {
        $article = $this->articleActionService->updateArticleImage($slug, $request);

        return new ArticleResource($article);
    }


}
