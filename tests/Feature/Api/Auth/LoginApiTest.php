<?php

use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use function Pest\Laravel\postJson;

it('should login success', function () {
    $user = User::factory()->createOne();
    $payload = $user->only(['email']);
    $payload['password'] = 'password';
    $response = postJson(route('login'), $payload);
    $response->assertOk();
    $response->assertJson(fn (AssertableJson $json) => $json->has('data.token')
        ->whereNotNull('data.token')
        ->etc()
    );
});

it('should login fail with incorrect email', function () {
    $user = User::factory()->createOne();
    $payload = $user->only(['email']);
    $payload['email'] = 'email@not-exists.com';
    $payload['password'] = 'password';
    $response = postJson(route('login'), $payload);
    $response->assertUnauthorized();
    $response->assertJson(fn (AssertableJson $json) => $json->has('message')
        ->where('message', 'Invalid credentials')
        ->etc()
    );
});

it('should login fail with incorrect password', function () {
    $user = User::factory()->createOne();
    $payload = $user->only(['email']);
    $payload['password'] = 'invalid-password';
    $response = postJson(route('login'), $payload);
    $response->assertUnauthorized();
    $response->assertJson(fn (AssertableJson $json) => $json->has('message')
        ->where('message', 'Invalid credentials')
        ->etc()
    );
});
