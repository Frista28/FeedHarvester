<?php

namespace App\Providers;

use App\Services\Interfaces\StoreFileInterface;
use App\Services\LocalFileService;
use Illuminate\Support\ServiceProvider;

class FileServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public array $bindings = [
        // Регистрация обратной зависимости для сервиса сохранения с методом сохранения
        StoreFileInterface::class => LocalFileService::class,
    ];

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        // Регистрация наблюдателя для модели File
        \App\Models\File::observe(\App\Observers\FileObserver::class);
    }
}
