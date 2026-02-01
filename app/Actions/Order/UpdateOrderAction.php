<?php

namespace App\Actions\Order;

use App\Data\OrderItemData;
use App\Data\UpdateOrderData;
use App\Models\Order;
use Illuminate\Support\Facades\DB;

class UpdateOrderAction
{
    public function execute(Order $order, UpdateOrderData $data): Order
    {
        return DB::transaction(function () use ($order, $data) {
            $this->updateStatus($order, $data);
            $this->updateItems($order, $data);

            return $order->freshWithDetails();
        });
    }

    private function updateStatus(Order $order, UpdateOrderData $data): void
    {
        if ($data->hasStatusUpdate()) {
            $order->update(['status' => $data->status]);
        }
    }

    private function updateItems(Order $order, UpdateOrderData $data): void
    {
        if (! $data->hasItemsUpdate()) {
            return;
        }

        $this->deleteExistingItems($order);
        $this->createNewItems($order, $data);
        $this->recalculateTotal($order, $data);
    }

    private function deleteExistingItems(Order $order): void
    {
        $order->items()->delete();
    }

    private function createNewItems(Order $order, UpdateOrderData $data): void
    {
        $data->items->each(function (OrderItemData $item) use ($order) {
            $order->items()->create($item->toArray());
        });
    }

    private function recalculateTotal(Order $order, UpdateOrderData $data): void
    {
        $order->update(['total' => $data->calculateTotal()]);
    }
}
