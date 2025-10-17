<?php

namespace App\Interfaces\Services;

use App\Entities\Product;
use App\Http\Requests\Clients\ClientUpdateRequest;
use App\Http\Requests\Clients\CreateClientRequest;
use App\Models\User;
use Illuminate\Support\Collection;

interface ClientServiceInterface
{
    public function create(CreateClientRequest $clientRequest): User;

    public function update(User $user, ClientUpdateRequest $clientUpdateRequest): User;

    public function getLoggedUser(): User;

    public function addFavoriteProduct(int $productId): Product;

    public function delete(): bool;

    public function getFavoriteLoggedUser(): Collection;

    public function removeFavoriteProductByLoggedUser(int $productId): bool;
}
