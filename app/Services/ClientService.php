<?php

namespace App\Services;

use App\DTO\UserCreateDTO;
use App\DTO\UserUpdateDTO;
use App\Entities\Product;
use App\Exceptions\ProductException;
use App\Http\Requests\Clients\ClientUpdateRequest;
use App\Http\Requests\Clients\CreateClientRequest;
use App\Interfaces\Adapters\ProductAdapterInterface;
use App\Interfaces\Repositories\ClientRepositoryInterface;
use App\Interfaces\Repositories\ProductRepositoryInterface;
use App\Interfaces\Services\ClientServiceInterface;
use App\Models\User;
use App\Types\Email;

readonly class ClientService implements ClientServiceInterface
{
    public function __construct(
        private ClientRepositoryInterface $clientRepository,
        private ProductAdapterInterface $productAdapter,
        private ProductRepositoryInterface $productRepository
    ) {}

    public function create(CreateClientRequest $clientRequest): User
    {
        $input = new UserCreateDTO($clientRequest->name, new Email($clientRequest->email), $clientRequest->password);
        return $this->clientRepository->create($input);
    }

    public function getLoggedUser(): User
    {
        return auth()->user();
    }

    public function update(User $user, ClientUpdateRequest $clientUpdateRequest): User
    {
        $input = new UserUpdateDTO($clientUpdateRequest->name);
        return $this->clientRepository->update($user, $input);
    }

    /**
     * @throws ProductException
     */
    public function addFavoriteProduct(int $productId): Product
    {
        $favorite = $this->productRepository->getProductById($productId);
        if ($favorite) {
            throw new ProductException('Favorite product already exists');
        }
        $product = $this->productAdapter->getById($productId);
        $user = auth()->user();
        $this->clientRepository->addProductFavorite($user, $productId);
        return $product;
    }

    public function delete(): bool
    {
        $user = auth()->user();
        return $this->clientRepository->delete($user);
    }
}
