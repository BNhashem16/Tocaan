<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

test('user can list their orders', function () {
    $user = User::factory()->create();
    Order::factory()->count(3)->for($user)->create();
    Order::factory()->count(2)->create(); // Other user's orders

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/v1/orders');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');
});

test('user can filter orders by status', function () {
    $user = User::factory()->create();
    Order::factory()->count(2)->pending()->for($user)->create();
    Order::factory()->count(3)->confirmed()->for($user)->create();

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/v1/orders?status=confirmed');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');
});

test('user can create an order with items', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/orders', [
        'items' => [
            [
                'product_name' => 'Product 1',
                'quantity' => 2,
                'price' => 25.99,
            ],
            [
                'product_name' => 'Product 2',
                'quantity' => 1,
                'price' => 15.50,
            ],
        ],
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'message',
            'order' => [
                'id',
                'user_id',
                'status',
                'total',
                'items',
                'created_at',
            ],
        ]);

    $this->assertDatabaseHas('orders', [
        'user_id' => $user->id,
        'status' => 'pending',
    ]);

    $this->assertDatabaseCount('order_items', 2);

    // Check total calculation: (2 * 25.99) + (1 * 15.50) = 67.48
    $order = Order::first();
    expect($order->total)->toBe('67.48');
});

test('user cannot create order without items', function () {
    $user = User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/v1/orders', [
        'items' => [],
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['items']);
});

test('user can view their own order', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();

    Sanctum::actingAs($user);

    $response = $this->getJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'order' => ['id', 'user_id', 'status', 'total', 'items', 'payments'],
        ]);
});

test('user cannot view another users order', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $order = Order::factory()->for($otherUser)->create();

    Sanctum::actingAs($user);

    $response = $this->getJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(403);
});

test('user can update their order status', function () {
    $user = User::factory()->create();
    $order = Order::factory()->pending()->for($user)->create();

    Sanctum::actingAs($user);

    $response = $this->putJson("/api/v1/orders/{$order->id}", [
        'status' => 'confirmed',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('order.status', 'confirmed');

    $this->assertDatabaseHas('orders', [
        'id' => $order->id,
        'status' => 'confirmed',
    ]);
});

test('user can update order items', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->has(
        \App\Models\OrderItem::factory()->count(2), 'items'
    )->create();

    Sanctum::actingAs($user);

    $response = $this->putJson("/api/v1/orders/{$order->id}", [
        'items' => [
            [
                'product_name' => 'New Product',
                'quantity' => 5,
                'price' => 10.00,
            ],
        ],
    ]);

    $response->assertStatus(200)
        ->assertJsonCount(1, 'order.items');

    $this->assertDatabaseCount('order_items', 1);
    $this->assertDatabaseHas('order_items', [
        'order_id' => $order->id,
        'product_name' => 'New Product',
    ]);
});

test('user can delete order without payments', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();

    Sanctum::actingAs($user);

    $response = $this->deleteJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(200)
        ->assertJson(['message' => 'Order deleted successfully.']);

    $this->assertDatabaseMissing('orders', ['id' => $order->id]);
});

test('user cannot delete order with payments', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();
    Payment::factory()->for($order)->create();

    Sanctum::actingAs($user);

    $response = $this->deleteJson("/api/v1/orders/{$order->id}");

    $response->assertStatus(422)
        ->assertJson(['message' => 'Cannot delete order with existing payments.']);

    $this->assertDatabaseHas('orders', ['id' => $order->id]);
});

test('unauthenticated user cannot access orders', function () {
    $response = $this->getJson('/api/v1/orders');

    $response->assertStatus(401);
});
