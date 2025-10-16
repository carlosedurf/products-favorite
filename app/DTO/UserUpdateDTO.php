<?php

namespace App\DTO;

readonly class UserUpdateDTO
{
    public function __construct(public string $name) {}
}
