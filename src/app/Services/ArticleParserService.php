<?php

namespace App\Services;

use App\Enums\ArticleStatus;
use App\Exceptions\Parser\ImageDownloadException;
use App\Exceptions\Parser\ParsingFailedException;
use App\Models\Article;
use App\Models\Setting;
use App\Models\User;
use Facebook\WebDriver\Remote\RemoteWebDriver;
use Facebook\WebDriver\Remote\DesiredCapabilities;
use Facebook\WebDriver\WebDriverBy;
use Facebook\WebDriver\WebDriverExpectedCondition;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Throwable;

class ArticleParserService
{
    private const HABR_FEED_URL = 'https://habr.com/ru/feed/';

    public function __construct(
        protected ArticleActionService $articleActionService,
        protected ParserLogger $logger,
    ) {
    }

    /**
     * @throws Throwable
     */
    public function parseHabr(bool $force = false): void
    {
        $isEnable = Setting::get('parser_enabled');

        if (!$isEnable && !$force) {
            $this->logger->info('Парсинг пропущен (выключен)');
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

            $items = $driver->findElements(
                WebDriverBy::cssSelector('article.tm-articles-list__item'),
            );

            foreach ($items as $item) {
                $this->parseItem($item);
            }
        } catch (Throwable $e) {
            $this->logger->error('Глобальная ошибка парсера', [
                'exception' => $e->getMessage(),
            ]);

            throw new ParsingFailedException($e->getMessage());
        } finally {
            $driver->quit();
        }
    }

    private function parseItem($item): void
    {
        try {
            $title = $item->findElement(
                WebDriverBy::cssSelector('h2[data-test-id="articleTitle"]'),
            )->getText();

            if (Article::where('title', $title)->exists()) {
                $this->logger->info('Статья уже существует', [
                    'title' => $title,
                ]);
                return;
            }

            $content = $this->safeGetText($item, '.article-formatted-body');

            $imageSrc = $this->safeGetAttribute($item, 'img.lead-image', 'src');

            $uploadedFile = null;

            if ($imageSrc) {
                try {
                    $uploadedFile = $this->downloadAsUploadedFile($imageSrc);
                } catch (ImageDownloadException $e) {
                    $this->logger->warning('Ошибка загрузки изображения', [
                        'title' => $title,
                        'url' => $imageSrc,
                    ]);
                }
            }

            $this->articleActionService->createNewSystemArticle([
                'title' => $title,
                'author_id' => User::getSystemUser()->id,
                'status' => ArticleStatus::PUBLISHED,
                'published_at' => now(),
                'content' => $content,
            ], $uploadedFile);

            $this->logger->info('Статья создана', [
                'title' => $title,
            ]);
        } catch (Throwable $e) {
            $this->logger->error('Ошибка парсинга статьи', [
                'exception' => $e->getMessage(),
            ]);
        }
    }

    private function safeGetText($item, string $selector): string
    {
        try {
            return $item->findElement(WebDriverBy::cssSelector($selector))->getText();
        } catch (\Exception) {
            return '';
        }
    }

    private function safeGetAttribute($item, string $selector, string $attr): ?string
    {
        try {
            return $item->findElement(WebDriverBy::cssSelector($selector))->getAttribute($attr);
        } catch (\Exception) {
            return null;
        }
    }


    /**
     * @throws ConnectionException
     * @throws ImageDownloadException
     */
    private function downloadAsUploadedFile(string $url): UploadedFile
    {
        $response = Http::get($url);

        if (!$response->successful()) {
            throw new ImageDownloadException("Ошибка загрузки: {$url}");
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'parser_');
        file_put_contents($tempFile, $response->body());

        $filename = basename(parse_url($url, PHP_URL_PATH))
            ?: Str::random(10) . '.jpg';

        return new UploadedFile(
            $tempFile,
            $filename,
            $response->header('Content-Type'),
            null,
            true,
        );
    }
}
