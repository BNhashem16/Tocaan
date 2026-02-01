<?php

namespace App\Exceptions;

class OrderHasPaymentsException extends BusinessException
{
    protected string $errorCode = 'ORDER_HAS_PAYMENTS';

    public function __construct()
    {
        parent::__construct('Cannot delete order with existing payments.');
    }
}
