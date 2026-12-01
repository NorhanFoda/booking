<?php

namespace App\Exceptions;

use Exception;

class ConfirmedBookingException extends Exception
{
    public function __construct(string $message = 'This booking is already confirmed')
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
