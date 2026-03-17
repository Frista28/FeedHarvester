<?php

namespace App\Console\Commands;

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

        $this->info("Начинаю парсинг");

        $service->parseHabr($force);
        $this->info('Парсинг завершен успешно!');

        return CommandAlias::SUCCESS;
    }
}
