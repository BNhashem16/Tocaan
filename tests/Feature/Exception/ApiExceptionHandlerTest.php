<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

test('returns 404 for non-existent route', function () {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->getJson('/api/v1/non-existent-route');

    $response->assertStatus(404)
        ->assertJson([
            'success' => false,
            'message' => 'The requested resource was not found.',
            'error_code' => 'RESOURCE_NOT_FOUND',
        ]);
});

test('returns 404 for non-existent model via route binding', function () {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->getJson('/api/v1/orders/99999');

    $response->assertStatus(404)
        ->assertJson([
            'success' => false,
            'error_code' => 'RESOURCE_NOT_FOUND',
        ]);
});

test('returns 401 for unauthenticated requests', function () {
    $response = $this->getJson('/api/v1/auth/me');

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'message' => 'Unauthenticated. Please login to continue.',
            'error_code' => 'UNAUTHENTICATED',
        ]);
});

test('returns 403 for unauthorized actions', function () {
    $owner = User::factory()->create();
    $otherUser = User::factory()->create();

    $order = Order::factory()
        ->for($owner)
        ->create(['status' => OrderStatus::Pending]);

    Sanctum::actingAs($otherUser);

    $response = $this->getJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(403)
        ->assertJson([
            'success' => false,
            'error_code' => 'UNAUTHORIZED',
        ]);
});

test('returns 422 for validation errors', function () {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->postJson('/api/v1/orders', []);

    $response->assertStatus(422)
        ->assertJson([
            'success' => false,
            'message' => 'The given data was invalid.',
            'error_code' => 'VALIDATION_ERROR',
        ])
        ->assertJsonStructure(['errors']);
});

test('returns 405 for method not allowed', function () {
    Sanctum::actingAs(User::factory()->create());

    $response = $this->deleteJson('/api/v1/auth/login');

    $response->assertStatus(405)
        ->assertJson([
            'success' => false,
            'message' => 'The HTTP method is not allowed for this endpoint.',
            'error_code' => 'METHOD_NOT_ALLOWED',
        ]);
});

test('business exception returns proper error format', function () {
    $user = User::factory()->create();
    $order = Order::factory()
        ->for($user)
        ->create(['status' => OrderStatus::Confirmed]);

    Payment::factory()->for($order)->create();

    Sanctum::actingAs($user);

    $response = $this->deleteJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(422)
        ->assertJson([
            'success' => false,
            'message' => 'Cannot delete order with existing payments.',
            'error_code' => 'ORDER_HAS_PAYMENTS',
        ]);
});
