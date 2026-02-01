<?php

namespace App\Actions\Payment;

use App\Data\ProcessPaymentData;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\PaymentGateways\Contracts\PaymentGatewayInterface;
use App\Services\PaymentGateways\PaymentGatewayFactory;
use App\Services\PaymentGateways\PaymentResult;

class ProcessPaymentAction
{
    public function execute(ProcessPaymentData $data): array
    {
        $payment = $this->createPendingPayment($data);
        $gateway = $this->resolveGateway($data->paymentMethod);
        $result = $this->processPayment($gateway, $payment);

        $this->updatePaymentWithResult($payment, $result);

        return [
            'payment' => $payment,
            'result' => $result,
        ];
    }

    private function createPendingPayment(ProcessPaymentData $data): Payment
    {
        return $data->order->payments()->create([
            'payment_method' => $data->paymentMethod,
            'status' => PaymentStatus::Pending,
            'amount' => $data->amount,
        ]);
    }

    private function resolveGateway(PaymentMethod $paymentMethod): PaymentGatewayInterface
    {
        return PaymentGatewayFactory::make($paymentMethod);
    }

    private function processPayment(PaymentGatewayInterface $gateway, Payment $payment): PaymentResult
    {
        return $gateway->process($payment);
    }

    private function updatePaymentWithResult(Payment $payment, PaymentResult $result): void
    {
        $payment->update([
            'status' => $result->status,
            'transaction_id' => $result->transactionId,
            'gateway_response' => $result->gatewayResponse,
        ]);
    }
}
