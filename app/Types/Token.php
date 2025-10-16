<?php

namespace App\Types;

readonly class Token
{
    public function __construct(public string $value) {}

    public function __toString()
    {
        return $this->value;
    }
}
