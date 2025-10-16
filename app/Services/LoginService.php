<?php

namespace App\Services;

use App\Exceptions\LoginException;
use App\Http\Requests\Auth\LoginRequest;
use App\Interfaces\Services\LoginServiceInterface;
use App\Types\Token;

class LoginService implements LoginServiceInterface
{
    /**
     * @throws LoginException
     */
    public function login(LoginRequest $loginRequest): Token
    {
        if (!auth()->attempt($loginRequest->validated())) {
            throw new LoginException('Invalid credentials');
        }
        $token = auth()->user()->createToken('auth_token')->plainTextToken;
        return new Token($token);
    }
}
