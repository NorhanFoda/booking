<?php

namespace App\Exceptions;

use Exception;

class HoldingBookingException extends Exception
{
    public function __construct(string $message = 'There is another booking in hold for the same event')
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
