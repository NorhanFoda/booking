<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;

class InsuffecientSeatsCountException extends Exception
{
    public function __construct(string $message = 'Insuffecient seats Ccount')
    {
        parent::__construct($message);
    }

    public function render(): JsonResponse
    {
        return response()->json([
            'message' => $this->getMessage()
        ], 422);
    }
}
