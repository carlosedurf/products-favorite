<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\CreateClientRequest;
use App\Http\Resources\Clients\ClientResource;
use App\Interfaces\Services\ClientServiceInterface;

class CreateClientController extends Controller
{
    public function __construct(private readonly ClientServiceInterface $service) {}

    public function __invoke(CreateClientRequest $request)
    {
        $user = $this->service->create($request);
        return new ClientResource($user);
    }
}
