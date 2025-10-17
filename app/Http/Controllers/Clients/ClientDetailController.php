<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Resources\Clients\ClientResource;
use App\Interfaces\Services\ClientServiceInterface;

class ClientDetailController extends Controller
{
    public function __construct(private readonly ClientServiceInterface $service) {}

    public function __invoke()
    {
        $client = $this->service->getLoggedUser();
        return new ClientResource($client);
    }
}
