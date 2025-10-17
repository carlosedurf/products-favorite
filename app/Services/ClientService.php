<?php

namespace App\Services;

use App\DTO\UserCreateDTO;
use App\DTO\UserUpdateDTO;
use App\Entities\Product;
use App\Enum\ClientProductEnum;
use App\Exceptions\ProductException;
use App\Http\Requests\Clients\ClientUpdateRequest;
use App\Http\Requests\Clients\CreateClientRequest;
use App\Interfaces\Adapters\ClientProductCacheAdapterInterface;
use App\Interfaces\Adapters\ProductAdapterInterface;
use App\Interfaces\Repositories\ClientRepositoryInterface;
use App\Interfaces\Repositories\ProductRepositoryInterface;
use App\Interfaces\Services\ClientServiceInterface;
use App\Models\User;
use App\Types\Email;
use Illuminate\Support\Collection;

readonly class ClientService implements ClientServiceInterface
{
    public function __construct(
        private ClientRepositoryInterface $clientRepository,
        private ProductAdapterInterface $productAdapter,
        private ProductRepositoryInterface $productRepository,
        private ClientProductCacheAdapterInterface $clientProductCacheAdapter,
    ) {}

    public function create(CreateClientRequest $clientRequest): User
    {
        $input = new UserCreateDTO($clientRequest->name, new Email($clientRequest->email), $clientRequest->password);
        $user = $this->clientRepository->create($input);
        $this->clientProductCacheAdapter->addCache(ClientProductEnum::USER->value.':'.$user->id, $user->toArray());
        return $user;
    }

    public function getLoggedUser(): User
    {
        return auth()->user();
    }

    public function update(User $user, ClientUpdateRequest $clientUpdateRequest): User
    {
        $input = new UserUpdateDTO($clientUpdateRequest->name);
        $user = $this->clientRepository->update($user, $input);
        $this->clientProductCacheAdapter->clear(ClientProductEnum::USER->value.':'.$user->id);
        $this->clientProductCacheAdapter->addCache(ClientProductEnum::USER->value.':'.$user->id, $user->toArray());
        return $user;
    }

    /**
     * @throws ProductException
     */
    public function addFavoriteProduct(int $productId): Product
    {
        $user = auth()->user();
        $favorite = $this->productRepository->getProductById($user, $productId);
        if ($favorite) {
            throw new ProductException('Favorite product already exists');
        }
        $product = $this->productAdapter->getById($productId);
        $this->clientRepository->addProductFavorite($user, $productId);
        return $product;
    }

    public function delete(): bool
    {
        $user = auth()->user();
        return $this->clientRepository->delete($user);
    }

    public function getFavoriteLoggedUser(): Collection
    {
        $result = new Collection();
        $user = auth()->user();
        $favorites = $this->productRepository->getFavoriteProductByUser($user);
        foreach ($favorites as $favorite) {
            $product = $this->productAdapter->getById($favorite->product_id);
            $result->push($product);
        }
        return $result;
    }

    public function removeFavoriteProductByLoggedUser(int $productId): bool
    {
        $user = auth()->user();
        return $this->clientRepository->removeProductFavoriteUser($user, $productId);
    }
}
