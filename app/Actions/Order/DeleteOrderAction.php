<?php

namespace App\Actions\Order;

use App\Exceptions\OrderHasPaymentsException;
use App\Models\Order;

class DeleteOrderAction
{
    public function execute(Order $order): void
    {
        $this->ensureOrderHasNoPayments($order);

        $order->delete();
    }

    private function ensureOrderHasNoPayments(Order $order): void
    {
        if ($order->payments()->exists()) {
            throw new OrderHasPaymentsException;
        }
    }
}
