<?php

namespace App\Interfaces\Repositories;

use App\DTO\UserCreateDTO;
use App\DTO\UserUpdateDTO;
use App\Models\User;

interface ClientRepositoryInterface
{
    public function create(UserCreateDTO $userCreateDTO): User;

    public function update(User $user, UserUpdateDTO $userUpdateDTO): User;
}
