<?php

namespace App\Interfaces\Services;

use App\Http\Requests\Clients\CreateClientRequest;
use App\Models\User;

interface ClientServiceInterface
{
    public function create(CreateClientRequest $clientRequest): User;

    public function getLoggedUser(): User;
}
