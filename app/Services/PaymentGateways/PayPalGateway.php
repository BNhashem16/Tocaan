<?php

namespace App\Services\PaymentGateways;

use App\Enums\PaymentMethod;
use App\Models\Payment;
use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Str;

class PayPalGateway implements PaymentGatewayInterface
{
    public function process(Payment $payment): PaymentResult
    {
        $config = config('payment_gateways.paypal');

        $isSuccessful = $this->simulatePaymentProcessing($payment);

        if ($isSuccessful) {
            return PaymentResult::success(
                transactionId: $this->generateTransactionId(),
                gatewayResponse: [
                    'gateway' => $this->getName(),
                    'amount' => $payment->amount,
                    'currency' => $config['currency'] ?? 'USD',
                    'paypal_email' => 'buyer@example.com',
                    'processed_at' => now()->toIso8601String(),
                ],
            );
        }

        return PaymentResult::failure(
            errorMessage: 'PayPal payment could not be processed',
            gatewayResponse: [
                'gateway' => $this->getName(),
                'amount' => $payment->amount,
                'error_code' => 'PAYMENT_DENIED',
            ],
        );
    }

    public function getName(): string
    {
        return $this->getPaymentMethod()->label();
    }

    public function getPaymentMethod(): PaymentMethod
    {
        return PaymentMethod::PayPal;
    }

    private function simulatePaymentProcessing(Payment $payment): bool
    {
        return random_int(1, 10) <= 9;
    }

    private function generateTransactionId(): string
    {
        return 'PP_'.Str::upper(Str::random(16));
    }
}
