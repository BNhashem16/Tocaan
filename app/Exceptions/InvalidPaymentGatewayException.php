<?php

namespace App\Exceptions;

class InvalidPaymentGatewayException extends BusinessException
{
    protected string $errorCode = 'INVALID_PAYMENT_GATEWAY';

    public function __construct(string $gateway)
    {
        parent::__construct("The payment gateway '{$gateway}' is not supported.");
    }
}
