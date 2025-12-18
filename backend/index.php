<?php

declare(strict_types=1);

require_once __DIR__ . '/core/bootstrap.php';

use Core\Response;

Response::json([
    'success' => true,
    'data' => [
        'service' => 'Database Cluster Scheduler API',
        'version' => '0.1.0',
        'endpoints' => [
            '/api/nodes/list.php',
            '/api/jobs/list.php',
            '/api/metrics/cluster.php'
        ]
    ],
    'message' => 'API is running',
]);
