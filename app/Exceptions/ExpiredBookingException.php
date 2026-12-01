<?php

namespace App\Exceptions;

use Exception;

class ExpiredBookingException extends Exception
{
    public function __construct(string $message = 'This booking is either expired or not found')
    {
        parent::__construct($message);
    }

    public function render(): \Illuminate\Http\JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], 422);
    }
}
