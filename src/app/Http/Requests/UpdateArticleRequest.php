<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;

class UpdateArticleRequest extends FormRequest
{
    public function rules(): array
    {
        $slug = $this->route('slug');

        return [
            'title' => ['required', 'string', 'max:128', Rule::unique('articles', 'title')->ignore($slug, 'slug')],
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
