<?php

return [
    'default' => env('PAYMENT_GATEWAY_DEFAULT', 'credit_card'),

    /*
    |--------------------------------------------------------------------------
    | Credit Card Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the credit card payment gateway. In production,
    | you would configure your payment provider API credentials here.
    |
    */

    'credit_card' => [
        'api_key' => env('CREDIT_CARD_API_KEY'),
        'api_secret' => env('CREDIT_CARD_API_SECRET'),
        'sandbox' => env('CREDIT_CARD_SANDBOX', true),
        'currency' => env('CREDIT_CARD_CURRENCY', 'USD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | PayPal Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the PayPal payment gateway.
    |
    */

    'paypal' => [
        'client_id' => env('PAYPAL_CLIENT_ID'),
        'client_secret' => env('PAYPAL_CLIENT_SECRET'),
        'sandbox' => env('PAYPAL_SANDBOX', true),
        'currency' => env('PAYPAL_CURRENCY', 'USD'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Bank Transfer Gateway Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for the bank transfer payment gateway.
    |
    */

    'bank_transfer' => [
        'bank_name' => env('BANK_TRANSFER_BANK_NAME', 'Demo Bank'),
        'account_number' => env('BANK_TRANSFER_ACCOUNT_NUMBER'),
        'account_name' => env('BANK_TRANSFER_ACCOUNT_NAME'),
        'swift_code' => env('BANK_TRANSFER_SWIFT_CODE'),
        'currency' => env('BANK_TRANSFER_CURRENCY', 'USD'),
    ],

];
