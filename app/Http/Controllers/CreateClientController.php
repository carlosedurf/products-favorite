<?php

namespace App\Http\Controllers;

use App\Http\Requests\Clients\CreateClientRequest;
use App\Http\Resources\Clients\ClientResource;
use App\Models\User;
use Illuminate\Http\Request;

class CreateClientController extends Controller
{
    public function __invoke(CreateClientRequest $request)
    {
        $validated = $request->validated();
        $user = User::query()->create($validated);
        return new ClientResource($user);
    }
}
