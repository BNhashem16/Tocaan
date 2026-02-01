<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class UnauthorizedOrderAccessException extends Exception
{
    protected $message = 'You are not authorized to access this order.';

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->message,
        ], 403);
    }
}
