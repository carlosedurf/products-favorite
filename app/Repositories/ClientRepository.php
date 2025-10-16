<?php

namespace App\Repositories;

use App\DTO\UserCreateDTO;
use App\Interfaces\Repositories\ClientRepositoryInterface;
use App\Models\User;

class ClientRepository implements ClientRepositoryInterface
{
    public function create(UserCreateDTO $userCreateDTO): User
    {
        return User::query()->create([
            'name' => $userCreateDTO->name,
            'email' => $userCreateDTO->email->value,
            'password' => $userCreateDTO->password,
        ]);
    }
}
