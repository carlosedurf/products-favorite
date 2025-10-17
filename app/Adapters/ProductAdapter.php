<?php

namespace App\Adapters;

use App\Entities\Product;
use App\Interfaces\Adapters\ProductAdapterInterface;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Http;

class ProductAdapter implements ProductAdapterInterface
{
    private PendingRequest $request;

    public function __construct()
    {
        $this->request = Http::baseUrl(config('services.fakestoreapi.url'). '/products');
    }

    /**
     * @throws ConnectionException
     */
    public function listAll(): Collection
    {
        $response = $this->request->get('/');
        $result = new Collection();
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
        return $result;
    }

    /**
     * @throws ConnectionException
     */
    public function getById(int $id): Product
    {
        $response = $this->request->get('/'.$id);
        $response->failed();
        return new Product(
            id: $response->json('id'),
            title: $response->json('title'),
            price: $response->json('price'),
            image: $response->json('image'),
            review: $response->json('rating.rate')
        );
    }
}
