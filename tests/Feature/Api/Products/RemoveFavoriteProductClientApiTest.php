<?php

use App\Models\FavoriteProduct;
use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\assertDatabaseMissing;
use function Pest\Laravel\deleteJson;

it('should remove favorite product with success', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    $favorite = FavoriteProduct::factory()->createOne(['user_id' => $user->id]);
    $response = deleteJson(route('clients.remove-favorite-product', $favorite->product_id));
    $response->assertNoContent();
    assertDatabaseMissing('favorite_products', ['product_id' => $favorite->id]);
});

it('should remove favorite product with error when product not found', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    $response = deleteJson(route('clients.remove-favorite-product', fake()->numberBetween(1, 100)));
    $response->assertNotFound();
});

it('should failed remove favorite product without token', function () {
    $productId = 1;
    $response = deleteJson(route('clients.remove-favorite-product', $productId));
    $response->assertUnauthorized();
});
