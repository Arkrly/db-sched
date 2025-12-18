<?php

declare(strict_types=1);

namespace Core;

final class Config
{
    /**
     * Load configuration values sourced from environment variables.
     * This keeps the codebase twelve-factor friendly.
     */
    public static function getDatabaseConfig(): array
    {
        return [
            'host' => env('DB_HOST', 'db'),
            'port' => (int) env('DB_PORT', '3306'),
            'database' => env('DB_NAME', 'scheduler'),
            'username' => env('DB_USER', 'cluster_user'),
            'password' => env('DB_PASSWORD', 'secure_password_123'),
            'charset' => 'utf8mb4',
        ];
    }

    public static function getCorsOrigin(): string
    {
        return env('CORS_ORIGIN', 'http://localhost:3000') ?? 'http://localhost:3000';
    }
}
