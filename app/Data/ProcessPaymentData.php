<?php

namespace App\Data;

use App\Enums\PaymentMethod;
use App\Http\Requests\Payment\ProcessPaymentRequest;
use App\Models\Order;

readonly class ProcessPaymentData
{
    public function __construct(
        public Order $order,
        public PaymentMethod $paymentMethod,
        public float $amount,
    ) {}

    public static function fromRequest(ProcessPaymentRequest $request, Order $order): self
    {
        return new self(
            order: $order,
            paymentMethod: PaymentMethod::from($request->validated('payment_method')),
            amount: (float) $request->validated('amount', $order->total),
        );
    }
}
