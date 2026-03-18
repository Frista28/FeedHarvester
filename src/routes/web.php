<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ParsingLogController;
use App\Http\Controllers\SettingsController;
use Illuminate\Support\Facades\Route;

Route::middleware(['throttle:web'])->group(function () {
    Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
    Route::get('/articles/{slug}', [ArticleController::class, 'show'])->name('articles.show');

    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('/login', [AuthController::class, 'login']);
    });

    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    });

    Route::middleware(['auth', 'block_system_user'])->prefix('dashboard')->name('dashboard.')->group(
        function () {
            Route::get('/', [DashboardController::class, 'index'])->name('index');

            Route::prefix('articles')->name('articles.')->group(
                function () {
                    Route::get('/create', [ArticleController::class, 'create'])->name('create');
                    Route::post('/', [ArticleController::class, 'store'])->name('store');

                    Route::get('/{slug}/edit', [ArticleController::class, 'edit'])->name('edit');
                    Route::put('/{slug}', [ArticleController::class, 'update'])->name('update');

                    Route::patch('/{slug}/publish', [ArticleController::class, 'publish'])->name('publish');

                    Route::delete('/{slug}', [ArticleController::class, 'destroy'])->name('destroy');
                },
            );

            Route::patch('/toggle/parser_enabled', [SettingsController::class, 'toggle_parser_enabled'])->name(
                'settings.toggle',
            );

            Route::get('/parsing-logs', [ParsingLogController::class, 'index'])
                ->name('parsing-logs.index');
        },
    );
});
