<?php

use App\Jobs\ParseHabrJob;
use App\Jobs\UpdatePopularArticlesCache;
use App\Services\PopularArticlesService;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Artisan::command('articles:refresh-popular', function (PopularArticlesService $service) {
    $this->info('Обновляю кэш популярных статей...');
    $service->refreshCache();
    $this->info('Готово!');
})->purpose('Принудительно обновляет кэш популярных статей');

Schedule::job(new UpdatePopularArticlesCache())->hourly();
Schedule::job(new ParseHabrJob())->hourly();
