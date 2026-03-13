<?php

use App\Http\Controllers\Api\V1\ArticleController;
use App\Http\Controllers\Api\V1\AuthController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:api')->group(function () {
    Route::prefix('v1')->group(function () {
        Route::get('/articles', [ArticleController::class, 'index']);      // Список
        Route::get('/articles/popular', [ArticleController::class, 'popular']); // Популярные
        Route::get('/articles/{slug}', [ArticleController::class, 'show']); // Деталка по slug

        Route::post('/login', [AuthController::class, 'login']); // Получение токена

        Route::middleware('auth:sanctum')->group(function () {
            Route::post('/articles', [ArticleController::class, 'store']);             // Создать
            Route::put('/articles/{article:slug}', [ArticleController::class, 'update']); // Обновить
            Route::delete('/articles/{article:slug}', [ArticleController::class, 'destroy']); // Удалить

            // Загрузка изображения
            Route::post('/articles/{article:slug}/image', [ArticleController::class, 'uploadImage']);
        });
    });
});
