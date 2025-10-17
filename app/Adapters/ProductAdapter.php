<?php

namespace App\Adapters;

use App\Entities\Product;
use App\Enum\ClientProductEnum;
use App\Interfaces\Adapters\ClientProductCacheAdapterInterface;
use App\Interfaces\Adapters\ProductAdapterInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class ProductAdapter implements ProductAdapterInterface
{
    private PendingRequest $request;

    public function __construct(private readonly ClientProductCacheAdapterInterface $clientProductCacheAdapter)
    {
        $this->request = Http::baseUrl(config('services.fakestoreapi.url'). '/products');
    }

    /**
     * @throws ConnectionException
     */
    public function listAll(): Collection
    {
        if ($this->clientProductCacheAdapter->exists(ClientProductEnum::PRODUCT->value)) {
            $cached = $this->clientProductCacheAdapter->getMyCache(ClientProductEnum::PRODUCT->value);
            return new Collection($cached);
        }
        $result = new Collection();
        $response = $this->request->get('/');
        $response->failed();
        foreach ($response->json() as $product) {
            $result->push(
                new Product(
                    id: $product['id'],
                    title: $product['title'],
                    price: $product['price'],
                    image: $product['image'],
                    review: $product['rating']['rate']
                )
            );
        }
        $this->clientProductCacheAdapter->addCache(ClientProductEnum::PRODUCT->value, $result->toArray());
        return $result;
    }

    /**
     * @throws ConnectionException
     */
    public function getById(int $id): Product
    {
        if ($this->clientProductCacheAdapter->exists(ClientProductEnum::PRODUCT->value.':'.$id)) {
            $product = $this->clientProductCacheAdapter->getMyCache(ClientProductEnum::PRODUCT->value.':'.$id);
            return new Product(
                id: $product['id'],
                title: $product['title'],
                price: $product['price'],
                image: $product['image'],
                review: $product['review']
            );
        }
        $response = $this->request->get('/'.$id);
        $response->failed();
        $product = new Product(
            id: $response->json('id'),
            title: $response->json('title'),
            price: $response->json('price'),
            image: $response->json('image'),
            review: $response->json('rating.rate')
        );
        $this->clientProductCacheAdapter->addCache(ClientProductEnum::PRODUCT->value.':'.$id, $product->toArray());
        return $product;
    }
}
