<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;

uses(RefreshDatabase::class);

test('user can list all their payments', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();
    Payment::factory()->count(3)->for($order)->create();

    // Other user's payments
    $otherOrder = Order::factory()->create();
    Payment::factory()->count(2)->for($otherOrder)->create();

    Sanctum::actingAs($user);

    $response = $this->getJson('/api/v1/payments');

    $response->assertStatus(200)
        ->assertJsonCount(3, 'data');
});

test('user can list payments for a specific order', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();
    Payment::factory()->count(2)->for($order)->create();

    Sanctum::actingAs($user);

    $response = $this->getJson("/api/v1/orders/{$order->id}/payments");

    $response->assertStatus(200)
        ->assertJsonCount(2, 'data');
});

test('user can process payment for confirmed order', function () {
    $user = User::factory()->create();
    $order = Order::factory()->confirmed()->for($user)->create(['total' => 100.00]);

    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/orders/{$order->id}/payments", [
        'payment_method' => 'credit_card',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'message',
            'payment' => [
                'id',
                'order_id',
                'payment_method',
                'status',
                'amount',
                'gateway_response',
            ],
        ]);

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'payment_method' => 'credit_card',
        'amount' => '100.00',
    ]);
});

test('user cannot process payment for pending order', function () {
    $user = User::factory()->create();
    $order = Order::factory()->pending()->for($user)->create();

    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/orders/{$order->id}/payments", [
        'payment_method' => 'credit_card',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['order']);
});

test('user cannot process payment for cancelled order', function () {
    $user = User::factory()->create();
    $order = Order::factory()->cancelled()->for($user)->create();

    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/orders/{$order->id}/payments", [
        'payment_method' => 'paypal',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['order']);
});

test('user can process payment with custom amount', function () {
    $user = User::factory()->create();
    $order = Order::factory()->confirmed()->for($user)->create(['total' => 100.00]);

    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/orders/{$order->id}/payments", [
        'payment_method' => 'paypal',
        'amount' => 50.00,
    ]);

    $response->assertStatus(201);

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'amount' => '50.00',
    ]);
});

test('user cannot process payment with invalid payment method', function () {
    $user = User::factory()->create();
    $order = Order::factory()->confirmed()->for($user)->create();

    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/orders/{$order->id}/payments", [
        'payment_method' => 'invalid_method',
    ]);

    $response->assertStatus(422)
        ->assertJsonValidationErrors(['payment_method']);
});

test('bank transfer payment returns pending status', function () {
    $user = User::factory()->create();
    $order = Order::factory()->confirmed()->for($user)->create(['total' => 100.00]);

    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/orders/{$order->id}/payments", [
        'payment_method' => 'bank_transfer',
    ]);

    $response->assertStatus(200)
        ->assertJsonPath('payment.status', 'pending');

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'status' => 'pending',
    ]);
});

test('user can view payment details', function () {
    $user = User::factory()->create();
    $order = Order::factory()->for($user)->create();
    $payment = Payment::factory()->for($order)->create();

    Sanctum::actingAs($user);

    $response = $this->getJson("/api/v1/payments/{$payment->id}");

    $response->assertStatus(200)
        ->assertJsonStructure([
            'payment' => [
                'id',
                'order_id',
                'payment_method',
                'status',
                'amount',
            ],
        ]);
});

test('user cannot view another users payment', function () {
    $user = User::factory()->create();
    $otherUser = User::factory()->create();
    $order = Order::factory()->for($otherUser)->create();
    $payment = Payment::factory()->for($order)->create();

    Sanctum::actingAs($user);

    $response = $this->getJson("/api/v1/payments/{$payment->id}");

    $response->assertStatus(403);
});

test('all available payment methods work', function (string $method) {
    $user = User::factory()->create();
    $order = Order::factory()->confirmed()->for($user)->create(['total' => 50.00]);

    Sanctum::actingAs($user);

    $response = $this->postJson("/api/v1/orders/{$order->id}/payments", [
        'payment_method' => $method,
    ]);

    $response->assertSuccessful();

    $this->assertDatabaseHas('payments', [
        'order_id' => $order->id,
        'payment_method' => $method,
    ]);
})->with(['credit_card', 'paypal', 'bank_transfer']);
