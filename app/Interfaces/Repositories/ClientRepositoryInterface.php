<?php

namespace App\Interfaces\Repositories;

use App\DTO\UserCreateDTO;
use App\Models\User;

interface ClientRepositoryInterface
{
    public function create(UserCreateDTO $userCreateDTO): User;
}
