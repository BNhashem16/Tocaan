<?php

namespace App\Services\PaymentGateways;

use App\Enums\PaymentMethod;
use App\Models\Payment;
use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use Illuminate\Support\Str;

class BankTransferGateway implements PaymentGatewayInterface
{
    public function process(Payment $payment): PaymentResult
    {
        $config = config('payment_gateways.bank_transfer');

        return PaymentResult::pending(
            transactionId: $this->generateTransactionId(),
            gatewayResponse: [
                'gateway' => $this->getName(),
                'amount' => $payment->amount,
                'currency' => $config['currency'] ?? 'USD',
                'bank_name' => $config['bank_name'] ?? 'Demo Bank',
                'account_number' => $config['account_number'] ?? 'XXXX-XXXX-1234',
                'reference' => $this->generateReference($payment),
                'instructions' => 'Please transfer the amount to the bank account above with the reference number.',
                'created_at' => now()->toIso8601String(),
            ],
        );
    }

    public function getName(): string
    {
        return $this->getPaymentMethod()->label();
    }

    public function getPaymentMethod(): PaymentMethod
    {
        return PaymentMethod::BankTransfer;
    }

    private function generateTransactionId(): string
    {
        return 'BT_'.Str::upper(Str::random(16));
    }

    private function generateReference(Payment $payment): string
    {
        return 'REF-'.strtoupper(Str::random(8)).'-'.$payment->order_id;
    }
}
