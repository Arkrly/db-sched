<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\NodeManager;
use Core\Response;
use Core\Validator;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('METHOD_NOT_ALLOWED', 'Only POST is allowed', [], 405);
}

try {
    $input = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    Response::error('INVALID_JSON', 'Body must be valid JSON', ['message' => $exception->getMessage()], 400);
}

$errors = [];
if ($message = Validator::hostname('hostname', $input['hostname'] ?? null)) {
    $errors['hostname'] = $message;
}
if ($message = Validator::enum('role', $input['role'] ?? null, ['MASTER', 'REPLICA'])) {
    $errors['role'] = $message;
}
if (array_key_exists('port', $input) && $input['port'] !== null) {
    $portError = Validator::integer('port', (int) $input['port'], 1024, 65535);
    if ($portError !== null) {
        $errors['port'] = $portError;
    }
}
if (array_key_exists('ip_address', $input)) {
    $ipError = Validator::ipAddress('ip_address', $input['ip_address']);
    if ($ipError !== null) {
        $errors['ip_address'] = $ipError;
    }
}

if ($errors !== []) {
    Response::error('VALIDATION_ERROR', 'Invalid input', $errors, 400);
}

try {
    $nodeManager = NodeManager::fromDefaultConnection();
    $node = $nodeManager->addNode($input);

    Response::success([
        'id' => $node['id'],
        'hostname' => $node['hostname'],
        'role' => $node['role'],
        'status' => $node['status'],
        'created_at' => $node['created_at'],
    ], 'Node added successfully', 201);
} catch (Throwable $exception) {
    if (str_contains($exception->getMessage(), 'Duplicate entry')) {
        Response::error('CONFLICT', 'Hostname already exists', ['hostname' => $input['hostname']], 409);
    }

    Response::error('SERVER_ERROR', 'Unable to add node', [
        'exception' => $exception->getMessage(),
    ], 503);
}
