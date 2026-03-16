<?php

namespace App\DTOs;

use App\Models\Article;
use App\Enums\ArticleStatus;
use Illuminate\Support\Carbon;

readonly class ArticleDTO
{
    public function __construct(
        public int $id,
        public string $title,
        public string $slug,
        public ?string $excerpt,
        public string $content,
        public ?string $imageUrl,
        public int $authorId,
        public string $authorName,
        public bool $isPublished,
        public ?Carbon $publishedAt,
        public ArticleStatus $status,
        public int $uniqueViews = 0,
    ) {
    }

    public static function fromModel(Article $article): self
    {
        return new self(
            id: $article->id,
            title: $article->title,
            slug: $article->slug,
            excerpt: $article->excerpt,
            content: $article->content,
            imageUrl: $article->image ? $article->image->getUrl() : null,
            authorId: $article->author->id,
            authorName: $article->author->name,
            isPublished: ($article->status === ArticleStatus::PUBLISHED),
            publishedAt: $article->published_at ?? null,
            status: $article->status,
            uniqueViews: (int)($article->unique_views ?? 0),
        );
    }
}
