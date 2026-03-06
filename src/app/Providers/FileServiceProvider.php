<?php

namespace App\Providers;

use App\Models\File;
use App\Observers\FileObserver;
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
        File::observe(FileObserver::class);
    }
}
