<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    /**
     * Determine whether the user can view any payments.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the payment.
     */
    public function view(User $user, Payment $payment): bool
    {
        return $this->isOwner($user, $payment);
    }

    /**
     * Check if the user owns the order associated with this payment.
     */
    private function isOwner(User $user, Payment $payment): bool
    {
        return $user->id === $payment->order->user_id;
    }
}
