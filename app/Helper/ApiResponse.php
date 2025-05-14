<?php

namespace App\Helper;

class ApiResponse
{
    public static function success($data = null, ?string $message = null, int $code = 200): array
    {
        return [
            'status' => 'success',
            'code' => $code,
            'message' => $message,
            'data' => $data
        ];
    }

    public static function error(string $message, int $code = 400, $data = null): array
    {
        return [
            'status' => 'error',
            'code' => $code,
            'message' => $message,
            'data' => $data
        ];
    }
}
