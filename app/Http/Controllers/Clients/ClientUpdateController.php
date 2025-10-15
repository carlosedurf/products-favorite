<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\ClientUpdateRequest;
use App\Http\Resources\Clients\ClientResource;
use App\Models\User;
use Illuminate\Http\Request;

class ClientUpdateController extends Controller
{
    public function __invoke(ClientUpdateRequest $request, User $user)
    {
        $user->update($request->validated());
        return new ClientResource($user);
    }
}
