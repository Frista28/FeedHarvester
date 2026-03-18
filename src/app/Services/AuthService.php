<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService
{
    protected function getValidatedUser(array $credentials): User
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => __('auth.failed'),
            ]);
        }

        //        if ($user->id === 1) {
        //            throw ValidationException::withMessages([
        //                'email' => 'Доступ для этой учетной записи запрещен.',
        //            ]);
        //        }

        return $user;
    }

    public function attemptLogin(array $credentials): void
    {
        $user = $this->getValidatedUser($credentials);

        Auth::login($user);

        request()->session()->regenerate();
    }

    public function createToken(array $credentials): string
    {
        $user = $this->getValidatedUser($credentials);

        return $user->createToken('api-token')->plainTextToken;
    }

    public function logout(): void
    {
        Auth::logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();
    }
}
