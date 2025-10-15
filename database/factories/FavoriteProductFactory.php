<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class FavoriteProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->createOne()->id,
            'product_id' => $this->faker->numberBetween(1, 100),
        ];
    }
}
