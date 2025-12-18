<?php

declare(strict_types=1);

namespace Core;

final class Response
{
    public static function json(array $payload, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json');
        header('Access-Control-Allow-Origin: ' . Config::getCorsOrigin());
        header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
        header('Access-Control-Allow-Headers: Content-Type, Authorization');

        if (!isset($payload['timestamp'])) {
            $payload['timestamp'] = now_utc();
        }

        echo json_encode($payload, JSON_THROW_ON_ERROR);
        exit;
    }

    public static function success(array $data = [], string $message = 'Operation successful', int $status = 200): void
    {
        self::json([
            'success' => true,
            'data' => $data,
            'message' => $message,
        ], $status);
    }

    public static function error(string $code, string $message, array $details = [], int $status = 400): void
    {
        self::json([
            'success' => false,
            'error' => [
                'code' => $code,
                'message' => $message,
                'details' => $details,
            ],
        ], $status);
    }
}
