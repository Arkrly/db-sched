<?php

declare(strict_types=1);

use ErrorException;
use Throwable;

spl_autoload_register(static function (string $class): void {
    $prefix = 'Core\\';
    $baseDir = __DIR__ . DIRECTORY_SEPARATOR;

    $modelsPrefix = 'Models\\';
    $modelsDir = dirname(__DIR__) . DIRECTORY_SEPARATOR . 'models' . DIRECTORY_SEPARATOR;

    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $path = $baseDir . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
        if (file_exists($path)) {
            require_once $path;
        }
        return;
    }

    if (str_starts_with($class, $modelsPrefix)) {
        $relative = substr($class, strlen($modelsPrefix));
        $path = $modelsDir . str_replace('\\', DIRECTORY_SEPARATOR, $relative) . '.php';
        if (file_exists($path)) {
            require_once $path;
        }
    }
});

require_once __DIR__ . '/helpers.php';

set_exception_handler(static function (Throwable $throwable): void {
    http_response_code(500);
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'error' => [
            'code' => 'UNHANDLED_EXCEPTION',
            'message' => $throwable->getMessage(),
        ],
        'timestamp' => now_utc(),
    ]);
});

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    throw new ErrorException($message, 0, $severity, $file, $line);
});
