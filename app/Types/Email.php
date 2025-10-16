<?php

namespace App\Types;

use InvalidArgumentException;

class Email
{
    public string $value;

    public function __construct(string $value)
    {
        if (!filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('Invalid email address');
        }
        $this->value = $value;
    }

    public function __toString()
    {
        return $this->value;
    }
}
