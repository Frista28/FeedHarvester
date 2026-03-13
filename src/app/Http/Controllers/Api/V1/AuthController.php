<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\V1\LoginResource;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function __construct(
        protected AuthService $authService,
    ) {
    }

    public function login(LoginRequest $request): LoginResource
    {
        $token = $this->authService->createToken(
            $request->only('email', 'password'),
        );

        return new LoginResource($token);
    }
}
