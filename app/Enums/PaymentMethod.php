<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CreditCard = 'credit_card';
    case PayPal = 'paypal';
    case BankTransfer = 'bank_transfer';

    public function label(): string
    {
        return match ($this) {
            self::CreditCard => 'Credit Card',
            self::PayPal => 'PayPal',
            self::BankTransfer => 'Bank Transfer',
        };
    }
}
