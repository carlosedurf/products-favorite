<?php

use App\Models\FavoriteProduct;
use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

it('should get my favorite products with success!', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    FavoriteProduct::factory()->createOne(['user_id' => $user->id, 'product_id' => 1]);
    FavoriteProduct::factory()->createOne(['user_id' => $user->id, 'product_id' => 2]);
    FavoriteProduct::factory()->createOne(['user_id' => $user->id, 'product_id' => 3]);
    $response = getJson(route('clients.my-favorite-products'));
    $response->assertOk();
    $response->assertJson(fn (AssertableJson $json) => $json->has('data')
        ->count('data', 3)
        ->where('data.0.id', 1)
        ->whereNotNull('data.0.title')
        ->whereNotNull('data.0.image')
        ->whereNotNull('data.0.price')
        ->whereNotNull('data.0.review')
        ->where('data.1.id', 2)
        ->whereNotNull('data.1.title')
        ->whereNotNull('data.1.image')
        ->whereNotNull('data.1.price')
        ->whereNotNull('data.1.review')
        ->where('data.2.id', 3)
        ->whereNotNull('data.2.title')
        ->whereNotNull('data.2.image')
        ->whereNotNull('data.2.price')
        ->whereNotNull('data.2.review')
        ->etc()
    );
});

it('failed get my favorite products without token', function () {
    $response = getJson(route('clients.my-favorite-products'));
    $response->assertUnauthorized();
});
