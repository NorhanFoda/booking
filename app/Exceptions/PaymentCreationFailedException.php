<?php

namespace App\Exceptions;

use Exception;

class PaymentCreationFailedException extends Exception
{
    public function __construct(string $message = 'Unable to create payment for this booking')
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
