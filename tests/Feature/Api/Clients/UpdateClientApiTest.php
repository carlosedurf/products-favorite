<?php

use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\putJson;

it('should update name client with success!', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    $payload = ['name' => fake()->name()];
    $response = putJson(route('clients.update', $user->id), $payload);
    $response->assertOk();
    $response->assertJson(fn ($json) => $json->has('data')
        ->where('data.name', $payload['name'])
        ->etc()
    );
});

it('should failed update name other client', function () {
    $user = User::factory()->createOne();
    $otherUser = User::factory()->createOne();
    actingAs($user);
    $payload = ['name' => fake()->name()];
    $response = putJson(route('clients.update', $otherUser->id), $payload);
    $response->assertForbidden();
});

it('should failed update without token', function () {
    $user = User::factory()->createOne();
    $payload = ['name' => fake()->name()];
    $response = putJson(route('clients.update', $user->id), $payload);
    $response->assertUnauthorized();
});
