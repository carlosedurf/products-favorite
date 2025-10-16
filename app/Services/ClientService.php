<?php

namespace App\Services;

use App\DTO\UserCreateDTO;
use App\DTO\UserUpdateDTO;
use App\Http\Requests\Clients\ClientUpdateRequest;
use App\Http\Requests\Clients\CreateClientRequest;
use App\Interfaces\Repositories\ClientRepositoryInterface;
use App\Interfaces\Services\ClientServiceInterface;
use App\Models\User;
use App\Types\Email;

readonly class ClientService implements ClientServiceInterface
{
    public function __construct(private ClientRepositoryInterface $clientRepository) {}

    public function create(CreateClientRequest $clientRequest): User
    {
        $input = new UserCreateDTO($clientRequest->name, new Email($clientRequest->email), $clientRequest->password);
        return $this->clientRepository->create($input);
    }

    public function getLoggedUser(): User
    {
        return auth()->user();
    }

    public function update(User $user, ClientUpdateRequest $clientUpdateRequest): User
    {
        $input = new UserUpdateDTO($clientUpdateRequest->name);
        return $this->clientRepository->update($user, $input);
    }
}
