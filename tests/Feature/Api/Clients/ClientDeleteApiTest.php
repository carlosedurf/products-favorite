<?php

use App\Models\User;
use function Pest\Laravel\actingAs;
use function Pest\Laravel\deleteJson;

it('should delete client with success!', function () {
    $user = User::factory()->createOne();
    actingAs($user);
    $response = deleteJson(route('clients.delete'));
    $response->assertNoContent();
});

it('should delete client without token', function () {
    $response = deleteJson(route('clients.delete'));
    $response->assertUnauthorized();
});
