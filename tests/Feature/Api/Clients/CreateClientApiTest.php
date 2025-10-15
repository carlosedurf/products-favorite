<?php

use App\Models\User;
use Illuminate\Testing\Fluent\AssertableJson;
use function Pest\Laravel\postJson;

it('should create client with success!', function () {
    $user = User::factory()->makeOne();
    $payload = $user->only(['email', 'name', 'password']);
    $payload['password_confirmation'] = $payload['password'];
    $response = postJson(route('clients.create'), $payload);
    $response->assertCreated();
    $response->assertJson(fn (AssertableJson $json) => $json->has('data')
        ->whereNotNull('data.id')
        ->where('data.name', $user->name)
        ->where('data.email', $user->email)
    );
});

it('failed create client with email existent', function () {
    $user = User::factory()->create();
    $payload = $user->only(['email', 'name', 'password']);
    $payload['password_confirmation'] = $payload['password'];
    $response = postJson(route('clients.create'), $payload);
    $response->assertUnprocessable();
    $response->assertJson(fn (AssertableJson $json) => $json->has('errors')
        ->where('errors.email.0', __('validation.unique', ['attribute' => 'email']))
        ->etc()
    );
});

it('failed create client without data required', function () {
    $response = postJson(route('clients.create'), []);
    $response->assertUnprocessable();
    $response->assertJson(fn (AssertableJson $json) => $json->has('errors')
        ->where('errors.email.0', __('validation.required', ['attribute' => 'email']))
        ->where('errors.name.0', __('validation.required', ['attribute' => 'name']))
        ->where('errors.password.0', __('validation.required', ['attribute' => 'password']))
        ->etc()
    );
});

it('failed create client with invalid email', function () {
    $user = User::factory()->makeOne();
    $payload = $user->only(['email', 'name', 'password']);
    $payload['password_confirmation'] = $payload['password'];
    $payload['email'] = 'invalid-email';
    $response = postJson(route('clients.create'), $payload);
    $response->assertUnprocessable();
    $response->assertJson(fn (AssertableJson $json) => $json->has('errors')
        ->where('errors.email.0', __('validation.email', ['attribute' => 'email']))
        ->etc()
    );
});
