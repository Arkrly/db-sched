<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\NodeManager;
use Core\Response;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('METHOD_NOT_ALLOWED', 'Only POST supported', [], 405);
}

try {
    $input = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    Response::error('INVALID_JSON', 'Body must be valid JSON', ['message' => $exception->getMessage()], 400);
}
$nodeId = isset($input['id']) ? (int) $input['id'] : null;

if ($nodeId === null) {
    Response::error('VALIDATION_ERROR', 'Node id is required', ['id' => 'Node id is required'], 400);
}

$nodeManager = NodeManager::fromDefaultConnection();

try {
    $promoted = $nodeManager->promoteReplica($nodeId);
    if ($promoted === null) {
        Response::error('INVALID_STATE', 'Node is not a replica or does not exist', ['id' => $nodeId], 409);
    }

    Response::success(['node' => $promoted], 'Replica promoted to master');
} catch (Throwable $exception) {
    Response::error('SERVER_ERROR', 'Unable to promote node', [
        'exception' => $exception->getMessage(),
    ], 500);
}
