<?php

namespace App\Services;

use App\Repositories\ArticleRepository;
use Illuminate\Support\Facades\Cache;
use Illuminate\Database\Eloquent\Collection;

class PopularArticlesService
{
    private const CACHE_KEY = 'articles:popular_weekly';
    private const TTL = 3600; // 1 час

    public function __construct(
        protected ArticleRepository $repository,
    ) {
    }

    public function getPopular(): Collection
    {
        return Cache::remember(self::CACHE_KEY, self::TTL, function () {
            return $this->repository->getPopular();
        });
    }

    public function refreshCache(): void
    {
        Cache::put(self::CACHE_KEY, $this->repository->getPopular(), self::TTL);
    }
}
