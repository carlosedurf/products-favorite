<?php

namespace App\Http\Controllers\Clients;

use App\Http\Controllers\Controller;
use App\Http\Requests\Clients\ClientUpdateRequest;
use App\Http\Resources\Clients\ClientResource;
use App\Interfaces\Services\ClientServiceInterface;
use App\Models\User;
use Illuminate\Http\Request;

class ClientUpdateController extends Controller
{
    public function __construct(private readonly ClientServiceInterface $service) {}

    public function __invoke(ClientUpdateRequest $request, User $user)
    {
        $result = $this->service->update($user, $request);
        return new ClientResource($result);
    }
}
