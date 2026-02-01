<?php

use App\Enums\PaymentMethod;
use App\Services\PaymentGateways\BankTransferGateway;
use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use App\Services\PaymentGateways\CreditCardGateway;
use App\Services\PaymentGateways\PaymentGatewayFactory;
use App\Services\PaymentGateways\PayPalGateway;

test('factory creates credit card gateway', function () {
    $gateway = PaymentGatewayFactory::make(PaymentMethod::CreditCard);

    expect($gateway)->toBeInstanceOf(CreditCardGateway::class)
        ->and($gateway)->toBeInstanceOf(PaymentGatewayInterface::class);
});

test('factory creates paypal gateway', function () {
    $gateway = PaymentGatewayFactory::make(PaymentMethod::PayPal);

    expect($gateway)->toBeInstanceOf(PayPalGateway::class)
        ->and($gateway)->toBeInstanceOf(PaymentGatewayInterface::class);
});

test('factory creates bank transfer gateway', function () {
    $gateway = PaymentGatewayFactory::make(PaymentMethod::BankTransfer);

    expect($gateway)->toBeInstanceOf(BankTransferGateway::class)
        ->and($gateway)->toBeInstanceOf(PaymentGatewayInterface::class);
});

test('factory returns available methods', function () {
    $methods = PaymentGatewayFactory::availableMethods();

    expect($methods)->toBeArray()
        ->and($methods)->toContain(PaymentMethod::CreditCard)
        ->and($methods)->toContain(PaymentMethod::PayPal)
        ->and($methods)->toContain(PaymentMethod::BankTransfer);
});

test('factory can check if method is supported', function () {
    expect(PaymentGatewayFactory::supports(PaymentMethod::CreditCard))->toBeTrue()
        ->and(PaymentGatewayFactory::supports(PaymentMethod::PayPal))->toBeTrue()
        ->and(PaymentGatewayFactory::supports(PaymentMethod::BankTransfer))->toBeTrue();
});
