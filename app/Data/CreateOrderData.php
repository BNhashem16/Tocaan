<?php

namespace App\Data;

use App\Enums\OrderStatus;
use App\Http\Requests\Order\StoreOrderRequest;
use Illuminate\Support\Collection;

readonly class CreateOrderData
{
    public function __construct(
        public int $userId,
        public OrderStatus $status,
        public Collection $items,
    ) {}

    public static function fromRequest(StoreOrderRequest $request): self
    {
        $items = collect($request->validated('items'))
            ->map(fn (array $item) => OrderItemData::fromArray($item));

        $statusValue = $request->validated('status', 'pending');
        $status = $statusValue instanceof OrderStatus
            ? $statusValue
            : OrderStatus::from($statusValue);

        return new self(
            userId: $request->user()->id,
            status: $status,
            items: $items,
        );
    }

    public function calculateTotal(): float
    {
        return $this->items->sum(fn (OrderItemData $item) => $item->calculateSubtotal());
    }
}
