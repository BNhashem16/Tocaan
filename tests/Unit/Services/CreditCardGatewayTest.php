<?php

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\PaymentGateways\CreditCardGateway;
use App\Services\PaymentGateways\PaymentResult;

test('credit card gateway implements interface correctly', function () {
    $gateway = new CreditCardGateway;

    expect($gateway->getName())->toBe('Credit Card')
        ->and($gateway->getPaymentMethod())->toBe(PaymentMethod::CreditCard);
});

test('credit card gateway processes payment and returns result', function () {
    $gateway = new CreditCardGateway;

    $payment = new Payment([
        'order_id' => 1,
        'payment_method' => PaymentMethod::CreditCard,
        'amount' => 100.00,
        'status' => PaymentStatus::Pending,
    ]);

    $result = $gateway->process($payment);

    expect($result)->toBeInstanceOf(PaymentResult::class)
        ->and($result->status)->toBeInstanceOf(PaymentStatus::class)
        ->and($result->gatewayResponse)->toBeArray()
        ->and($result->gatewayResponse)->toHaveKey('gateway')
        ->and($result->gatewayResponse['gateway'])->toBe('Credit Card');
});

test('credit card gateway result has transaction id on success', function () {
    $gateway = new CreditCardGateway;

    $payment = new Payment([
        'order_id' => 1,
        'payment_method' => PaymentMethod::CreditCard,
        'amount' => 100.00,
        'status' => PaymentStatus::Pending,
    ]);

    // Run multiple times to ensure at least one success (90% success rate)
    $hasSuccess = false;
    for ($i = 0; $i < 20; $i++) {
        $result = $gateway->process($payment);
        if ($result->isSuccessful()) {
            $hasSuccess = true;
            expect($result->transactionId)->toStartWith('CC_')
                ->and(strlen($result->transactionId))->toBe(19);
            break;
        }
    }

    expect($hasSuccess)->toBeTrue();
});
