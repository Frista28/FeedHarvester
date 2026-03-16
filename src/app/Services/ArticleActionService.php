<?php

namespace App\Services;

use App\DTOs\ArticleDTO;
use App\Exceptions\FileSystemException;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Models\Article;
use App\Repositories\ArticleRepository;
use App\Services\Interfaces\StoreFileInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Throwable;

class ArticleActionService
{
    public function __construct(
        protected ArticleRepository $repository,
        protected StoreFileInterface $fileService,
    ) {
    }

    private function authorizeValidate(string $slug, string $action = 'update'): ArticleDTO
    {
        $articleDto = $this->repository->findBySlugForDashboard($slug);

        Gate::authorize($action, $articleDto);

        return $articleDto;
    }

    public function getArticleForUpdate(string $slug): ArticleDTO
    {
        return $this->authorizeValidate($slug, 'update');
    }

    /**
     * @throws FileSystemException
     * @throws Throwable
     */
    public function updateArticle(string $slug, UpdateArticleRequest $request): void
    {
        $oldFile = null;

        DB::transaction(function () use ($slug, $request, &$oldFile) {
            $articleDto = $this->authorizeValidate($slug, 'update');
            $articleModel = Article::findOrFail($articleDto->id);

            $data = [
                'title' => $request->getArticleTitle(),
                'excerpt' => $request->getArticleExcerpt(),
                'content' => $request->getArticleContent(),
            ];

            if ($request->hasFile('image')) {
                $newFile = $this->fileService->store($request->getImage());
                $data['image_id'] = $newFile->id;

                if ($articleModel->image) {
                    $oldFile = $articleModel->image;
                }
            }

            $articleModel->update($data);
        });

        if ($oldFile) {
            $this->fileService->delete($oldFile);
        }
    }

    /**
     * @throws Throwable
     */
    public function deleteArticle(string $slug): void
    {
        $fileToDelete = null;

        DB::transaction(function () use ($slug, &$fileToDelete) {
            $articleDto = $this->authorizeValidate($slug, 'delete');

            $articleModel = Article::findOrFail($articleDto->id);

            if ($articleModel->image) {
                $fileToDelete = $articleModel->image;
            }

            $articleModel->delete();
        });

        if ($fileToDelete) {
            $this->fileService->delete($fileToDelete);
        }
    }

    /**
     * @throws Throwable
     */
    public function storeNewArticle(StoreArticleRequest $request): void
    {
        DB::transaction(function () use ($request) {
            $data = [
                'title' => $request->getArticleTitle(),
                'excerpt' => $request->getArticleExcerpt(),
                'content' => $request->getArticleContent(),
                'author_id' => auth()->id(),
            ];

            if ($request->hasFile('image')) {
                $newFile = $this->fileService->store($request->getImage());
                $data['image_id'] = $newFile->id;
            }

            Article::create($data);
        });
    }

    public function publishArticle(string $slug): void
    {
        $articleDto = $this->authorizeValidate($slug, 'publish');
        Article::findOrFail($articleDto->id)->publish();
    }
}
