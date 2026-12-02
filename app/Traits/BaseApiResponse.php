<?php

namespace App\Traits;

use App\Constants\ResponseStatusConstants;
use Symfony\Component\HttpFoundation\Response;

trait BaseApiResponse
{
    public function success(
        string $status = ResponseStatusConstants::SUCCESS->value,
        int $code = Response::HTTP_OK,
        ?string $message = '',
        ?array $data = []
    ) {
        return response()->json([
            'status' => $status,
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }

    public function error(
        string $status = ResponseStatusConstants::ERROR->value,
        int $code = Response::HTTP_INTERNAL_SERVER_ERROR,
        ?string $message = '',
        ?array $data = []
    ) {
        return response()->json([
            'status' => $status,
            'code' => $code,
            'message' => $message,
            'data' => $data,
        ], $code);
    }
}
