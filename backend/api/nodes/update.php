<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\NodeManager;
use Core\Response;

if (!in_array($_SERVER['REQUEST_METHOD'], ['PUT', 'POST'], true)) {
    Response::error('METHOD_NOT_ALLOWED', 'Use PUT for updates', [], 405);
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
$node = $nodeManager->getNodeById($nodeId);

if ($node === null) {
    Response::error('NOT_FOUND', 'Node not found', ['id' => $nodeId], 404);
}

try {
    $updated = $nodeManager->updateNode($nodeId, $input);
    Response::success(['node' => $updated], 'Node updated successfully');
} catch (Throwable $exception) {
    Response::error('SERVER_ERROR', 'Unable to update node', [
        'exception' => $exception->getMessage(),
    ], 500);
}
