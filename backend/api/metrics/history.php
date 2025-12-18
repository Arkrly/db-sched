<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\MetricsCollector;
use Core\Response;

$limit = isset($_GET['limit']) ? max(1, min(500, (int) $_GET['limit'])) : 100;

try {
    $collector = MetricsCollector::fromDefaultConnection();
    $history = $collector->getHistory($limit);
    Response::success(['records' => $history]);
} catch (Throwable $exception) {
    Response::error('SERVER_ERROR', 'Unable to load metrics history', [
        'exception' => $exception->getMessage(),
    ], 500);
}
