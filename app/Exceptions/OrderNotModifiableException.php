<?php

namespace App\Exceptions;

class OrderNotModifiableException extends BusinessException
{
    protected string $errorCode = 'ORDER_NOT_MODIFIABLE';

    public function __construct()
    {
        parent::__construct('This order cannot be modified in its current state.');
    }
}
