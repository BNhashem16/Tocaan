<?php

namespace App\Actions\Order;

use App\Data\CreateOrderData;
use App\Data\OrderItemData;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class CreateOrderAction
{
    public function execute(CreateOrderData $data): Order
    {
        return DB::transaction(function () use ($data) {
            $order = $this->createOrder($data);
            $this->createOrderItems($order, $data);
            $this->updateOrderTotal($order, $data);

            return $order->loadWithDetails();
        });
    }

    private function createOrder(CreateOrderData $data): Order
    {
        return Order::create([
            'user_id' => $data->userId,
            'status' => $data->status,
            'total' => 0,
        ]);
    }

    private function createOrderItems(Order $order, CreateOrderData $data): void
    {
        $data->items->each(function (OrderItemData $item) use ($order) {
            $order->items()->create($item->toArray());
        });
    }

    private function updateOrderTotal(Order $order, CreateOrderData $data): void
    {
        $order->update(['total' => $data->calculateTotal()]);
    }
}
