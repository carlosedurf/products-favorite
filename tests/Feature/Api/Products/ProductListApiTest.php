<?php

use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

it('should return a list of products', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    $response = getJson(route('products.list'));
    $response->assertOk();
    $response->assertJson(fn (AssertableJson $json) => $json->has('data')
        ->whereNotNull('data.0.id')
        ->whereNotNull('data.0.title')
        ->whereNotNull('data.0.image')
        ->whereNotNull('data.0.price')
        ->whereNotNull('data.0.rating.rate')
        ->etc()
    );
});

it('should failed list products without token', function () {
    $response = getJson(route('products.list'));
    $response->assertUnauthorized();
});
