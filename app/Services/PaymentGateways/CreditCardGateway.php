<?php

namespace App\Services\PaymentGateways;

use App\Enums\PaymentMethod;
use App\Models\Payment;
use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Str;

class CreditCardGateway implements PaymentGatewayInterface
{
    public function process(Payment $payment): PaymentResult
    {
        $config = config('payment_gateways.credit_card');

        $isSuccessful = $this->simulatePaymentProcessing($payment);

        if ($isSuccessful) {
            return PaymentResult::success(
                transactionId: $this->generateTransactionId(),
                gatewayResponse: [
                    'gateway' => $this->getName(),
                    'amount' => $payment->amount,
                    'currency' => $config['currency'] ?? 'USD',
                    'processed_at' => now()->toIso8601String(),
                ],
            );
        }

        return PaymentResult::failure(
            errorMessage: 'Credit card payment declined',
            gatewayResponse: [
                'gateway' => $this->getName(),
                'amount' => $payment->amount,
                'decline_code' => 'insufficient_funds',
            ],
        );
    }

    public function getName(): string
    {
        return $this->getPaymentMethod()->label();
    }

    public function getPaymentMethod(): PaymentMethod
    {
        return PaymentMethod::CreditCard;
    }

    private function simulatePaymentProcessing(Payment $payment): bool
    {
        // For demonstration, payments succeed 90% of the time
        return random_int(1, 10) <= 9;
    }

    private function generateTransactionId(): string
    {
        return 'CC_'.Str::upper(Str::random(16));
    }
}
