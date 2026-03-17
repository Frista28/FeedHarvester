<?php

namespace App\Services;

use App\DTOs\ArticleDTO;
use App\Exceptions\FileSystemException;
use App\Http\Requests\StoreArticleRequest;
use App\Http\Requests\UpdateArticleRequest;
use App\Http\Requests\UploadImageRequest;
use App\Models\Article;
use App\Repositories\ArticleRepository;
use App\Services\Interfaces\StoreFileInterface;
use Illuminate\Http\UploadedFile;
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
    public function updateArticle(string $slug, UpdateArticleRequest $request): ArticleDTO
    {
        $oldFile = null;
        $articleModel = null;

        DB::transaction(function () use ($slug, $request, &$oldFile, &$articleModel) {
            $articleDto = $this->authorizeValidate($slug, 'update');
            $articleModel = Article::with('author', 'image')->findOrFail($articleDto->id);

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

        $articleModel = $articleModel->fresh(['author', 'image']);

        return ArticleDTO::fromModel($articleModel);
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
    public function storeNewArticle(StoreArticleRequest $request): ArticleDTO
    {
        $article = null;

        DB::transaction(function () use ($request, &$article) {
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

            $article = Article::create($data);
        });

        $article = $article->fresh(['author', 'image']);

        return ArticleDTO::fromModel($article);
    }

    public function publishArticle(string $slug): void
    {
        $articleDto = $this->authorizeValidate($slug, 'publish');
        Article::findOrFail($articleDto->id)->publish();
    }

    public function updateArticleImage(string $slug, UploadImageRequest $request): ArticleDTO
    {
        $oldFile = null;
        $articleModel = null;

        DB::transaction(function () use ($slug, $request, &$oldFile, &$articleModel) {
            $articleDto = $this->authorizeValidate($slug, 'updateImage');

            $articleModel = Article::findOrFail($articleDto->id);

            $newFile = $this->fileService->store($request->file('image'));

            if ($articleModel->image) {
                $oldFile = $articleModel->image;
            }

            $articleModel->update([
                'image_id' => $newFile->id,
            ]);
        });

        if ($oldFile) {
            $this->fileService->delete($oldFile);
        }

        return ArticleDTO::fromModel($articleModel->fresh(['image', 'author']));
    }

    /**
     * @throws Throwable
     */
    public function createNewSystemArticle(array $data, ?UploadedFile $externalImageUrl = null): Article
    {
        return DB::transaction(function () use ($data, $externalImageUrl) {
            if ($externalImageUrl) {
                $file = $this->fileService->store($externalImageUrl);
                $data['image_id'] = $file->id;
            }

            return Article::create($data);
        });
    }
}
