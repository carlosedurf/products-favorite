<?php

namespace App\Repositories;

use App\Enum\ClientProductEnum;
use App\Interfaces\Adapters\ClientProductCacheAdapterInterface;
use App\Interfaces\Repositories\ProductRepositoryInterface;
use App\Models\FavoriteProduct;
use App\Models\User;
use Illuminate\Support\Collection;

readonly class ProductRepository implements ProductRepositoryInterface
{
    public function __construct(private ClientProductCacheAdapterInterface $clientProductCacheAdapter) {}

    public function getProductById(User $user, int $productId): ?FavoriteProduct
    {
        $exists = $this->clientProductCacheAdapter->exists(
            ClientProductEnum::FAVORITE->value.':'.$productId.':user:'.$user->id
        );
        if ($exists) {
            $result = $this->clientProductCacheAdapter->getMyCache(
                ClientProductEnum::FAVORITE->value.':'.$productId.':user:'.$user->id
            );
            return $result['data'];
        }
        $result = FavoriteProduct::query()
            ->where('product_id', $productId)
            ->where('user_id', $user->id)
            ->first();
        $this->clientProductCacheAdapter->addCache(
            ClientProductEnum::FAVORITE->value.':'.$productId.':user:'.$user->id,
            ['data' => $result]
        );
        return $result;
    }

    public function getFavoriteProductByUser(User $user): Collection
    {
        if ($this->clientProductCacheAdapter->exists(ClientProductEnum::FAVORITES->value.':'.$user->id)) {
            $result = $this->clientProductCacheAdapter->getMyCache(
                ClientProductEnum::FAVORITES->value.':'.$user->id
            );
            return new Collection($result)->map(fn (array $item) => new FavoriteProduct($item));
        }
        $result = $user->favorite()->get();
        $this->clientProductCacheAdapter->addCache(
            ClientProductEnum::FAVORITES->value.':'.$user->id,
            $result->toArray()
        );
        return $result;
    }
}
