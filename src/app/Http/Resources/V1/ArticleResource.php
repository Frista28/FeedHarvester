<?php

namespace App\Http\Resources\V1;

use App\DTOs\ArticleDTO;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin ArticleDTO
 */
class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'slug' => $this->slug,
            'excerpt' => $this->excerpt,
            'content' => $this->content,
            'image' => $this->imageUrl,
            'status' => $this->status,
            'published_at' => $this->publishedAt?->toDateTimeString(),

            'author' => [
                'id' => $this->authorId,
                'name' => $this->authorName,
            ],
        ];
    }
}
