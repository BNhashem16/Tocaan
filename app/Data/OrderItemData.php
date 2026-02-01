<?php

namespace App\Data;

readonly class OrderItemData
{
    public function __construct(
        public string $productName,
        public int $quantity,
        public float $price,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            productName: $data['product_name'],
            quantity: $data['quantity'],
            price: (float) $data['price'],
        );
    }

    public function toArray(): array
    {
        return [
            'product_name' => $this->productName,
            'quantity' => $this->quantity,
            'price' => $this->price,
        ];
    }

    public function calculateSubtotal(): float
    {
        return $this->price * $this->quantity;
    }
}
