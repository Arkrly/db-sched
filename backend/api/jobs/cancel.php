<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\JobDispatcher;
use Core\Response;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('METHOD_NOT_ALLOWED', 'Only POST supported', [], 405);
}

try {
    $input = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    Response::error('INVALID_JSON', 'Body must be valid JSON', ['message' => $exception->getMessage()], 400);
}
$jobId = isset($input['id']) ? (int) $input['id'] : null;

if ($jobId === null) {
    Response::error('VALIDATION_ERROR', 'Job id is required', ['id' => 'Job id is required'], 400);
}

$dispatcher = JobDispatcher::fromDefaultConnection();

try {
    $cancelled = $dispatcher->cancelJob($jobId);
    if (!$cancelled) {
        Response::error('INVALID_STATE', 'Job cannot be cancelled', ['id' => $jobId], 409);
    }

    Response::success(['id' => $jobId], 'Job cancelled successfully');
} catch (Throwable $exception) {
    Response::error('SERVER_ERROR', 'Unable to cancel job', [
        'exception' => $exception->getMessage(),
    ], 500);
}
