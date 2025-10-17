<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Interfaces\Services\ClientServiceInterface;

class ClientDeleteController extends Controller
{
    public function __construct(private readonly ClientServiceInterface $service) {}

    public function __invoke()
    {
        $this->service->delete();
        return response()->noContent();
    }
}
