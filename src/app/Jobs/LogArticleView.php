<?php

namespace App\Jobs;

use App\Models\ArticleView;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class LogArticleView implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(
        public int $articleId,
        public ?int $userId,
        public ?string $ip,
        public ?string $userAgent,
        public string $viewedAt,
    ) {
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        ArticleView::create([
            'article_id' => $this->articleId,
            'user_id' => $this->userId,
            'ip' => $this->ip,
            'user_agent' => $this->userAgent,
            'viewed_at' => $this->viewedAt,
        ]);
    }
}
