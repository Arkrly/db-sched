<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\NodeManager;
use Core\Response;

$nodeManager = NodeManager::fromDefaultConnection();

$status = $_GET['status'] ?? null;
$role = $_GET['role'] ?? null;
$sort = $_GET['sort'] ?? null;

try {
    $result = $nodeManager->listNodes($status, $role, $sort);
    Response::success($result);
} catch (Throwable $exception) {
    Response::error('SERVER_ERROR', 'Unable to list nodes', [
        'exception' => $exception->getMessage(),
    ], 500);
}
