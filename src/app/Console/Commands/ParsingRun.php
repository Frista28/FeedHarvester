<?php

namespace App\Console\Commands;

use App\Jobs\ParseHabrJob;
use App\Services\ArticleParserService;
use Illuminate\Console\Command;
use Symfony\Component\Console\Command\Command as CommandAlias;
use Throwable;

class ParsingRun extends Command
{
    protected $signature = 'parsing:run {--force : Запустить парсинг, игнорируя настройки администратора}';
    protected $description = 'Запуск парсинга новостей с Хабра';

    /**
     * @throws Throwable
     */
    public function handle(ArticleParserService $service): int
    {
        $force = $this->option('force');

        $this->info('Отправляю задачу парсинга в очередь...');

        ParseHabrJob::dispatch($force);
        $this->info('Задача добавлена в очередь');
        $this->info('Проверьте статус в Horizon: /horizon');

        return CommandAlias::SUCCESS;
    }
}
