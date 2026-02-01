<?php

namespace App\Exceptions;

class PaymentAlreadyProcessedException extends BusinessException
{
    protected string $errorCode = 'PAYMENT_ALREADY_PROCESSED';

    public function __construct()
    {
        parent::__construct('This order has already been fully paid.');
    }
}
