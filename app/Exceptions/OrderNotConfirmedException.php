<?php

namespace App\Exceptions;

class OrderNotConfirmedException extends BusinessException
{
    protected string $errorCode = 'ORDER_NOT_CONFIRMED';

    public function __construct()
    {
        parent::__construct('Payment can only be processed for confirmed orders.');
    }
}
