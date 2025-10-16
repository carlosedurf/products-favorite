<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\CreateClientRequest;
use App\Http\Resources\Clients\ClientResource;
use App\Models\User;

class CreateClientController extends Controller
{
    public function __invoke(CreateClientRequest $request)
    {
        $validated = $request->validated();
        $user = User::query()->create($validated);
        return new ClientResource($user);
    }
}
