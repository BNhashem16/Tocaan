<?php

namespace App\Services\PaymentGateways\Contracts;

use App\Enums\PaymentMethod;
use App\Models\Payment;
use App\Services\PaymentGateways\PaymentResult;

interface PaymentGatewayInterface
{
    public function process(Payment $payment): PaymentResult;

    public function getName(): string;

    public function getPaymentMethod(): PaymentMethod;
}
