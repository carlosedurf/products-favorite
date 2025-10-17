<?php

namespace App\Repositories;

use App\DTO\UserCreateDTO;
use App\DTO\UserUpdateDTO;
use App\Enum\ClientProductEnum;
use App\Interfaces\Adapters\ClientProductCacheAdapterInterface;
use App\Interfaces\Repositories\ClientRepositoryInterface;
use App\Models\FavoriteProduct;
use App\Models\User;

readonly class ClientRepository implements ClientRepositoryInterface
{
    public function __construct(private ClientProductCacheAdapterInterface $clientProductCacheAdapter) {}

    public function create(UserCreateDTO $userCreateDTO): User
    {
        $user = User::query()->create([
            'name' => $userCreateDTO->name,
            'email' => $userCreateDTO->email->value,
            'password' => $userCreateDTO->password,
        ]);
        $this->clientProductCacheAdapter->addCache(ClientProductEnum::USER->value.':'.$user->id, $user->toArray());
        return $user;
    }

    public function update(User $user, UserUpdateDTO $userUpdateDTO): User
    {
        $user->name = $userUpdateDTO->name;
        $user->save();
        $this->clientProductCacheAdapter->clear(ClientProductEnum::USER->value.':'.$user->id);
        $this->clientProductCacheAdapter->addCache(ClientProductEnum::USER->value.':'.$user->id, $user->toArray());
        return $user;
    }

    public function addProductFavorite(User $user, int $productId): FavoriteProduct
    {
        $favorite = FavoriteProduct::query()->create([
            'user_id' => $user->id,
            'product_id' => $productId,
        ]);
        $this->clientProductCacheAdapter->clear(ClientProductEnum::FAVORITES->value.':'.$user->id);
        $this->clientProductCacheAdapter->clear(ClientProductEnum::FAVORITE->value.':'.$productId);
        return $favorite;
    }

    public function delete(User $user): bool
    {
        $this->clientProductCacheAdapter->clear(ClientProductEnum::USER->value.':'.$user->id);
        return $user->delete();
    }

    public function removeProductFavoriteUser(User $user, int $productId): bool
    {
        $this->clientProductCacheAdapter->clear(
            ClientProductEnum::FAVORITE->value.':'.$productId.':user:'.$user->id
        );
        $this->clientProductCacheAdapter->clear(ClientProductEnum::FAVORITES->value.':'.$user->id);
        return $user->favorite()->where('product_id', $productId)->delete();
    }
}
