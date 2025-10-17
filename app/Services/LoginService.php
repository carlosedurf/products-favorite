<?php

namespace App\Services;

use App\Exceptions\LoginException;
use App\Http\Requests\Auth\LoginRequest;
use App\Interfaces\Services\LoginServiceInterface;
use App\Types\Token;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;

class LoginService implements LoginServiceInterface
{
    public function login(LoginRequest $loginRequest): Token
    {
        $key = 'login.' . $loginRequest->ip();
        if (RateLimiter::tooManyAttempts($key, 100)) {
            throw new TooManyRequestsHttpException(message: 'Too many login attempts. Please try again later.');
        }
        if (!auth()->attempt($loginRequest->validated())) {
            RateLimiter::hit($key);
            throw new LoginException('Invalid credentials');
        }
        RateLimiter::clear($key);
        $token = auth()->user()->createToken('auth_token')->plainTextToken;
        return new Token($token);
    }
}
