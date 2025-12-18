<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\MetricsCollector;
use Core\Response;

try {
    $collector = MetricsCollector::fromDefaultConnection();
    $snapshot = $collector->getClusterSnapshot();
    Response::success($snapshot);
} catch (Throwable $exception) {
    Response::error('SERVER_ERROR', 'Unable to load cluster metrics', [
        'exception' => $exception->getMessage(),
    ], 500);
}
