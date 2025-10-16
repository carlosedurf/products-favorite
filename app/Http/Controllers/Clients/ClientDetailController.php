<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Resources\Clients\ClientResource;

class ClientDetailController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();
        return new ClientResource($user);
    }
}
