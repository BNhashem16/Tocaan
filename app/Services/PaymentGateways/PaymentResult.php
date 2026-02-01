<?php

namespace App\Services\PaymentGateways;

use App\Enums\PaymentStatus;

readonly class PaymentResult
{

    public function __construct(
        public PaymentStatus $status,
        public ?string $transactionId = null,
        public array $gatewayResponse = [],
        public ?string $errorMessage = null,
    ) {}

    public static function success(string $transactionId, array $gatewayResponse = []): self
    {
        return new self(
            status: PaymentStatus::Successful,
            transactionId: $transactionId,
            gatewayResponse: array_merge(['success' => true], $gatewayResponse),
        );
    }

    public static function failure(string $errorMessage, array $gatewayResponse = []): self
    {
        return new self(
            status: PaymentStatus::Failed,
            gatewayResponse: array_merge(['success' => false, 'error' => $errorMessage], $gatewayResponse),
            errorMessage: $errorMessage,
        );
    }

    public static function pending(?string $transactionId = null, array $gatewayResponse = []): self
    {
        return new self(
            status: PaymentStatus::Pending,
            transactionId: $transactionId,
            gatewayResponse: array_merge(['success' => true, 'pending' => true], $gatewayResponse),
        );
    }

    public function isSuccessful(): bool
    {
        return $this->status === PaymentStatus::Successful;
    }

    public function isFailed(): bool
    {
        return $this->status === PaymentStatus::Failed;
    }

    public function isPending(): bool
    {
        return $this->status === PaymentStatus::Pending;
    }
}
