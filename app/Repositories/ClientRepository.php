<?php

namespace App\Repositories;

use App\DTO\UserCreateDTO;
use App\DTO\UserUpdateDTO;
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

    public function update(User $user, UserUpdateDTO $userUpdateDTO): User
    {
        $user->name = $userUpdateDTO->name;
        $user->save();
        return $user;
    }
}
