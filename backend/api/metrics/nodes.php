<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\MetricsCollector;
use Core\Response;

try {
    $collector = MetricsCollector::fromDefaultConnection();
    $nodes = $collector->getNodeMetrics();
    Response::success(['nodes' => $nodes]);
} catch (Throwable $exception) {
    Response::error('SERVER_ERROR', 'Unable to load node metrics', [
        'exception' => $exception->getMessage(),
    ], 500);
}
