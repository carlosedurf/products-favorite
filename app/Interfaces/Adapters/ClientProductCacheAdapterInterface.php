<?php

namespace App\Interfaces\Adapters;

use App\Enum\ClientProductEnum;
use Illuminate\Support\Collection;

interface ClientProductCacheAdapterInterface
{
    public function clear(string $key): void;

    public function addCache(string $key, array $data): bool;

    public function getMyCache(string $key): array;

    public function exists(string $key): bool;
}
