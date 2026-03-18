<?php

namespace App\Jobs;

use App\Services\ArticleParserService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;
use Throwable;

class ParseHabrJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public int $timeout = 1800;
    public int $tries = 3;
    public array $backoff = [60, 300, 600];

    public function __construct(
        public bool $force = false,
    ) {
    }

    /**
     * @throws Throwable
     */
    public function handle(ArticleParserService $parserService): void
    {
        Log::info('Запуск парсинга Хабра');

        try {
            $parserService->parseHabr($this->force);

            Log::info('Парсинг Хабра завершён успешно');
        } catch (Throwable $e) {
            Log::error('Ошибка в парсинге Хабра: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
            ]);
            throw $e;
        }
    }

    /**
     * Обработка неудачной попытки.
     */
    public function failed(Throwable $e): void
    {
        Log::critical('🔥 Парсинг Хабра провален после всех попыток: ' . $e->getMessage());
    }
}
