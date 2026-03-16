<?php

namespace App\Providers;

use App\DTOs\ArticleDTO;
use App\Models\Article;
use App\Observers\ArticleObserver;
use App\Policies\ArticlePolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class ArticleServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        Article::observe(ArticleObserver::class);
        Gate::policy(ArticleDTO::class, ArticlePolicy::class);
    }
}
