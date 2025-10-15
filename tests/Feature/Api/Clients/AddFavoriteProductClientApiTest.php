<?php

use App\Models\FavoriteProduct;
use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\postJson;

it('should add favorite product per client with success!', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    $productId = 1;
    $response = postJson(route('clients.add-favorite-product', $productId));
    $response->assertOk();
    $response->assertJson(fn (AssertableJson $json) => $json->has('data')
        ->whereNotNull('data.id')
        ->whereNotNull('data.title')
        ->whereNotNull('data.image')
        ->whereNotNull('data.price')
        ->whereNotNull('data.review')
        ->etc()
    );
    $this->assertDatabaseHas('favorite_products', ['user_id' => $user->id, 'product_id' => $productId]);
});

it('failed add favorite product per client when exists', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    $favoriteProduct = FavoriteProduct::factory()->createOne(['user_id' => $user->id]);
    $response = postJson(route('clients.add-favorite-product', $favoriteProduct->product_id));
    $response->assertBadRequest();
});

it('failed add favorite product without token', function () {
    $productId = 1;
    $response = postJson(route('clients.add-favorite-product', $productId));
    $response->assertUnauthorized();
});

