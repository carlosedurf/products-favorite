<?php

namespace App\Repositories;

use App\DTO\UserCreateDTO;
use App\DTO\UserUpdateDTO;
use App\Interfaces\Repositories\ClientRepositoryInterface;
use App\Models\FavoriteProduct;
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

    public function addProductFavorite(User $user, int $productId): FavoriteProduct
    {
        return FavoriteProduct::query()->create([
            'user_id' => $user->id,
            'product_id' => $productId,
        ]);
    }

    public function delete(User $user): bool
    {
        return $user->delete();
    }

    public function removeProductFavoriteUser(User $user, int $productId): bool
    {
        return $user->favorite()->where('product_id', $productId)->delete();
    }
}
