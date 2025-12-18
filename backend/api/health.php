<?php

declare(strict_types=1);

require_once __DIR__ . '/../core/bootstrap.php';

use Core\Database;
use Core\Response;

try {
    $db = Database::connection();
    $db->query('SELECT 1');
    Response::success(['status' => 'ok', 'service' => 'backend']);
} catch (Throwable $exception) {
    Response::error('UNHEALTHY', 'Backend health check failed', [
        'exception' => $exception->getMessage(),
    ], 500);
}
