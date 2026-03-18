<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Models\Article;
use App\Models\Setting;
use App\Models\User;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class ArticleParserService
{
    private const HABR_FEED_URL = 'https://habr.com/ru/feed/';

    public function __construct(
        protected ArticleActionService $articleActionService,
    ) {
    }

    /**
     * @throws Throwable
     */
    public function parseHabr(bool $force = false): void
    {
        $isEnable = Setting::get('parser_enabled');

        if (!$isEnable && !$force) {
            Log::info("Парсинг Хабра пропущен: отключено в настройках.");
            return;
        }

        $driver = RemoteWebDriver::create(
            'http://host.docker.internal:4444/wd/hub',
            DesiredCapabilities::chrome(),
        );

        try {
            $driver->get(self::HABR_FEED_URL);

            $driver->wait(10)->until(
                WebDriverExpectedCondition::presenceOfAllElementsLocatedBy(
                    WebDriverBy::cssSelector('article.tm-articles-list__item'),
                ),
            );

            $items = $driver->findElements(WebDriverBy::cssSelector('article.tm-articles-list__item'));

            foreach ($items as $item) {
                try {
                    $title = $item->findElement(WebDriverBy::cssSelector('h2[data-test-id="articleTitle"]'))->getText();

                    if (Article::where('title', $title)->exists()) {
                        continue;
                    }

                    $content = "";
                    try {
                        $content = $item->findElement(
                            WebDriverBy::cssSelector('.article-formatted-body'),
                        )->getText();
                    } catch (\Exception $e) {
                    }

                    $imageSrc = null;
                    try {
                        $imageSrc = $item->findElement(WebDriverBy::cssSelector('img.lead-image'))->getAttribute('src');
                    } catch (\Exception $e) {
                    }

                    $data = [
                        'title' => $title,
                        'author_id' => User::getSystemUser()->id,
                        'status' => ArticleStatus::PUBLISHED,
                        'published_at' => now(),
                        'content' => $content,
                    ];

                    $uploadedFile = null;
                    if ($imageSrc) {
                        try {
                            $uploadedFile = $this->downloadAsUploadedFile($imageSrc);
                        } catch (\Exception $e) {
                            \Log::warning(
                                "Не удалось скачать изображение для статьи: {$title}. Ошибка: " . $e->getMessage(),
                            );
                        }
                    }

                    $this->articleActionService->createNewSystemArticle($data, $uploadedFile);
                } catch (\Exception $e) {
                    \Log::error("Ошибка при парсинге отдельной новости: " . $e->getMessage());
                    continue;
                }
            }
        } catch (\Exception $e) {
            \Log::critical("Глобальная ошибка парсера: " . $e->getMessage());
        } finally {
            $driver->quit();
        }
    }

    private function downloadAsUploadedFile(string $url): ?UploadedFile
    {
        $response = Http::get($url);

        if (!$response->successful()) {
            return null;
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'parser_');
        file_put_contents($tempFile, $response->body());

        $filename = basename(parse_url($url, PHP_URL_PATH)) ?: Str::random(10) . '.jpg';

        return new UploadedFile(
            $tempFile,
            $filename,
            $response->header('Content-Type'),
            null,
            true,
        );
    }
}
