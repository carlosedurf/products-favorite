<?php

namespace App\DTO;

use App\Types\Email;

readonly class UserCreateDTO
{
    public function __construct(
        public string $name,
        public Email  $email,
        public string $password
    ) {}
}
