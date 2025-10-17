<?php

namespace App\Interfaces\Adapters;

use App\Entities\Product;
use Illuminate\Support\Collection;

interface ProductAdapterInterface
{
    public function listAll(): Collection;

    public function getById(int $id): Product;
}
