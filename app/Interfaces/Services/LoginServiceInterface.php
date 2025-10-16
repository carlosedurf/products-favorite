<?php

namespace App\Interfaces\Services;

use App\Exceptions\LoginException;
use App\Http\Requests\Auth\LoginRequest;
use App\Types\Token;

interface LoginServiceInterface
{
    /**
     * @throws LoginException
     */
    public function login(LoginRequest $loginRequest): Token;
}
