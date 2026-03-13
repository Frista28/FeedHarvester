<?php

namespace App\Http\Controllers;

use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
    ) {}

    public function login(LoginRequest $request): RedirectResponse
    {
        $this->authService->attemptLogin(
            $request->only('email', 'password'),
        );

        return redirect()->intended('/dashboard');
    }

    public function logout(): RedirectResponse
    {
        $this->authService->logout();

        return redirect('/');
    }

    public function showLoginForm()
    {
        return view('auth.login');
    }
}
