<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class UnauthorizedPaymentAccessException extends Exception
{
    protected $message = 'You are not authorized to access this payment.';

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->message,
        ], 403);
    }
}
