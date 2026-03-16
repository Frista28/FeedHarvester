<?php

namespace App\Http\Requests;

use App\Rules\ArticleCreationLimit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rules\File;

class StoreArticleRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:128', 'unique:articles,title', new ArticleCreationLimit()],
            'excerpt' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'image' => [
                'nullable',
                File::image()
                    ->types(['jpg', 'jpeg', 'png', 'webp'])
                    ->max(5 * 1024),
            ],
        ];
    }

    public function getArticleTitle(): string
    {
        return $this->validated('title');
    }

    public function getArticleExcerpt(): ?string
    {
        return $this->validated('excerpt');
    }

    public function getArticleContent(): string
    {
        return (string)$this->validated('content');
    }

    public function getImage(): ?UploadedFile
    {
        return $this->file('image');
    }
}
