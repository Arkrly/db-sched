<?php

declare(strict_types=1);

if (!function_exists('env')) {
    /**
     * Fetch an environment variable with optional default fallback.
     */
    function env(string $key, ?string $default = null): ?string
    {
        $value = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
        if ($value === false || $value === null) {
            return $default;
        }
        return (string) $value;
    }
}

if (!function_exists('now_utc')) {
    function now_utc(): string
    {
        return gmdate('c');
    }
}
