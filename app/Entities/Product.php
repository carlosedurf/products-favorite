<?php

namespace App\Entities;

readonly class Product
{
    public function __construct(
        public int $id,
        public string $title,
        public float $price,
        public string $image,
        public float $review
    ) {}

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'price' => $this->price,
            'image' => $this->image,
            'review' => $this->review,
        ];
    }
}
