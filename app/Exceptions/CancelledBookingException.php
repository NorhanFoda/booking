<?php

namespace App\Exceptions;

use Exception;

class CancelledBookingException extends Exception
{
    public function __construct(string $message = 'This booking is cancelled')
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
