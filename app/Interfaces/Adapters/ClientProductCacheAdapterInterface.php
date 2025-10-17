<?php

namespace App\Interfaces\Adapters;

interface ClientProductCacheAdapterInterface
{
    public function clear(string $key): void;

    public function addCache(string $key, array $data): bool;

    public function getMyCache(string $key): array;

    public function exists(string $key): bool;
}
