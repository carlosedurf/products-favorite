<?php

namespace App\Http\Controllers\Auth;

use App\Exceptions\LoginException;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Resources\ErrorResource;
use App\Http\Resources\LoginResource;
use App\Interfaces\Services\LoginServiceInterface;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

class LoginController extends Controller
{
    public function __construct(private readonly LoginServiceInterface $service) {}

    public function __invoke(LoginRequest $request): LoginResource|LoginException|ErrorResource
    {
        try {
            $token = $this->service->login($request);
            return new LoginResource($token);
        } catch (LoginException $exception) {
            return new ErrorResource($exception->getMessage(), Response::HTTP_UNAUTHORIZED);
        } catch (Throwable $error) {
            return new ErrorResource($error->getMessage(), Response::HTTP_BAD_REQUEST);
        }
    }
}
