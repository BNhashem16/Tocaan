<?php

namespace App\Data;

use App\Enums\OrderStatus;
use App\Http\Requests\Order\UpdateOrderRequest;
use Illuminate\Support\Collection;

readonly class UpdateOrderData
{
    public function __construct(
        public ?OrderStatus $status,
        public ?Collection $items,
    ) {}

    public static function fromRequest(UpdateOrderRequest $request): self
    {
        $items = null;
        if ($request->has('items')) {
            $items = collect($request->validated('items'))
                ->map(fn (array $item) => OrderItemData::fromArray($item));
        }

        $status = null;
        if ($request->has('status')) {
            $statusValue = $request->validated('status');
            $status = $statusValue instanceof OrderStatus
                ? $statusValue
                : OrderStatus::from($statusValue);
        }

        return new self(
            status: $status,
            items: $items,
        );
    }

    public function hasStatusUpdate(): bool
    {
        return $this->status !== null;
    }

    public function hasItemsUpdate(): bool
    {
        return $this->items !== null;
    }

    public function calculateTotal(): float
    {
        if ($this->items === null) {
            return 0;
        }

        return $this->items->sum(fn (OrderItemData $item) => $item->calculateSubtotal());
    }
}
