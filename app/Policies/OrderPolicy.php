<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;

class OrderPolicy
{
    /**
     * Determine whether the user can view any orders.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the order.
     */
    public function view(User $user, Order $order): bool
    {
        return $this->isOwner($user, $order);
    }

    /**
     * Determine whether the user can create orders.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the order.
     */
    public function update(User $user, Order $order): bool
    {
        return $this->isOwner($user, $order);
    }

    /**
     * Determine whether the user can delete the order.
     */
    public function delete(User $user, Order $order): bool
    {
        return $this->isOwner($user, $order);
    }

    /**
     * Determine whether the user can process payment for the order.
     */
    public function processPayment(User $user, Order $order): bool
    {
        return $this->isOwner($user, $order);
    }

    /**
     * Check if the user is the owner of the order.
     */
    private function isOwner(User $user, Order $order): bool
    {
        return $user->id === $order->user_id;
    }
}
