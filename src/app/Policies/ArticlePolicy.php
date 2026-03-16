<?php

namespace App\Policies;

use App\DTOs\ArticleDTO;
use App\Models\User;

class ArticlePolicy
{
    public function before(User $user): ?bool
    {
        if ($user->hasRole('admin')) {
            return true;
        }

        return null;
    }

    public function viewAny(User $user): bool
    {
        return false;
    }

    public function update(User $user, ArticleDTO $article): bool
    {
        return $user->id === $article->authorId;
    }

    public function delete(User $user, ArticleDTO $article): bool
    {
        return $this->update($user, $article);
    }

    public function publish(User $user, ArticleDTO $article): bool
    {
        return $this->update($user, $article);
    }

    public function updateImage(User $user, ArticleDTO $article): bool
    {
        return $this->update($user, $article);
    }
}
