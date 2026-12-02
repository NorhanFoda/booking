<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class ExpiredBookingException extends Exception
{
    public function __construct(string $message = 'This booking is either expired or not found')
    {
        parent::__construct($message);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage(),
        ], 422);
    }
}
