<?php

namespace App\Observers;

use App\Models\User;
use Spatie\Permission\Models\Role;

class UserObserver
{
    public function created(User $user): void
    {
        if (Role::where('name', 'user')->exists()) {
            // Защита от повторных присвоений
            if ($user->roles()->count() === 0) {
                $user->assignRole('user');
            }
        }
    }
}
