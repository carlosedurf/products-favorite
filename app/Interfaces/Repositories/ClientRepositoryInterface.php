<?php

namespace App\Interfaces\Repositories;

use App\DTO\UserCreateDTO;
use App\DTO\UserUpdateDTO;
use App\Models\FavoriteProduct;
use App\Models\User;

interface ClientRepositoryInterface
{
    public function create(UserCreateDTO $userCreateDTO): User;

    public function update(User $user, UserUpdateDTO $userUpdateDTO): User;

    public function addProductFavorite(User $user, int $productId): FavoriteProduct;

    public function delete(User $user): bool;

    public function removeProductFavoriteUser(User $user, int $productId): bool;
}
