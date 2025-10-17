<?php

namespace App\Adapters;

use App\Interfaces\Adapters\ClientProductCacheAdapterInterface;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Cache;

class ClientProductCacheAdapter implements ClientProductCacheAdapterInterface
{
    private int $cacheTime = 10;

    public function clear(string $key): void
    {
        Cache::forget($key);
    }

    public function addCache(string $key, array $data): bool
    {
        return Cache::put($key, $data, now()->addHours($this->cacheTime));
    }

    public function getMyCache(string $key): array
    {
        return Cache::get($key);
    }

    public function exists(string $key): bool
    {
        return Cache::has($key);
    }
}
