<?php

use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\getJson;

it('should get information client logged with success!', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    $response = getJson(route('clients.detail'));
    $response->assertOk();
    $response->assertJson(fn (AssertableJson $json) => $json->has('data')
        ->where('data.id', $user->id)
        ->where('data.name', $user->name)
        ->where('data.email', $user->email)
        ->etc()
    );
});

it('failed get my information without token', function () {
    $response = getJson(route('clients.detail'));
    $response->assertUnauthorized();
});
