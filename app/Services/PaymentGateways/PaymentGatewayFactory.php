<?php

namespace App\Services\PaymentGateways;

use App\Enums\PaymentMethod;
use App\Exceptions\InvalidPaymentGatewayException;
use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;

class PaymentGatewayFactory
{

    protected static array $gateways = [
        PaymentMethod::CreditCard->value => CreditCardGateway::class,
        PaymentMethod::PayPal->value => PayPalGateway::class,
        PaymentMethod::BankTransfer->value => BankTransferGateway::class,
    ];

    public static function make(PaymentMethod $paymentMethod): PaymentGatewayInterface
    {
        if (! isset(self::$gateways[$paymentMethod->value])) {
            throw new InvalidPaymentGatewayException($paymentMethod->value);
        }

        $gatewayClass = self::$gateways[$paymentMethod->value];

        return new $gatewayClass;
    }

    public static function register(PaymentMethod $paymentMethod, string $gatewayClass): void
    {
        self::$gateways[$paymentMethod->value] = $gatewayClass;
    }

    public static function availableMethods(): array
    {
        return array_map(
            fn (string $value) => PaymentMethod::from($value),
            array_keys(self::$gateways)
        );
    }
	
    public static function supports(PaymentMethod $paymentMethod): bool
    {
        return isset(self::$gateways[$paymentMethod->value]);
    }
}
