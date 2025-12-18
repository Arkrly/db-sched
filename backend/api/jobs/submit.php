<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\Response;
use Core\Scheduler;
use Core\Validator;
use Core\Database;
use PDO;

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    Response::error('METHOD_NOT_ALLOWED', 'Only POST is supported', [], 405);
}

try {
    $input = json_decode(file_get_contents('php://input'), true, 512, JSON_THROW_ON_ERROR);
} catch (JsonException $exception) {
    Response::error('INVALID_JSON', 'Body must be valid JSON', ['message' => $exception->getMessage()], 400);
}

$errors = [];
if ($message = Validator::string('job_name', $input['job_name'] ?? null, 3, 255)) {
    $errors['job_name'] = $message;
}
if ($message = Validator::enum('query_type', $input['query_type'] ?? null, ['SELECT', 'INSERT', 'UPDATE', 'DELETE', 'DDL'])) {
    $errors['query_type'] = $message;
}
if ($message = Validator::required('query_text', $input['query_text'] ?? null)) {
    $errors['query_text'] = $message;
}
$priority = isset($input['priority']) ? (int) $input['priority'] : 5;
if ($priority < 1 || $priority > 10) {
    $errors['priority'] = 'Priority must be between 1 and 10';
}

if ($errors !== []) {
    Response::error('VALIDATION_ERROR', 'Invalid job payload', $errors, 400);
}

$db = Database::connection();
$db->beginTransaction();

try {
    $stmt = $db->prepare('INSERT INTO job_queue (
        job_name, query_text, query_type, priority, target_node_id, status
    ) VALUES (
        :job_name, :query_text, :query_type, :priority, :target_node_id, "QUEUED"
    )');

    $stmt->execute([
        'job_name' => $input['job_name'],
        'query_text' => $input['query_text'],
        'query_type' => $input['query_type'],
        'priority' => $priority,
        'target_node_id' => $input['target_node_id'] ?? null,
    ]);

    $jobId = (int) $db->lastInsertId();
    $db->commit();

    $scheduler = Scheduler::fromDefaultConnection();
    $node = $scheduler->assignJobToBestNode($jobId);

    $position = getQueuePosition($db, $jobId);

    Response::success([
        'job_id' => $jobId,
        'status' => $node === null ? 'QUEUED' : 'SCHEDULED',
        'assigned_node' => $node,
        'estimated_wait_seconds' => $node === null ? 30 : 5,
        'queue_position' => $position,
    ], 'Job submitted successfully', 201);
} catch (Throwable $exception) {
    $db->rollBack();
    Response::error('SERVER_ERROR', 'Unable to submit job', [
        'exception' => $exception->getMessage(),
    ], 500);
}

function getQueuePosition(PDO $db, int $jobId): int
{
    $stmt = $db->prepare('SELECT COUNT(*) + 1 AS position FROM job_queue WHERE status = "QUEUED" AND priority >= (SELECT priority FROM job_queue WHERE id = :id) AND id <> :id');
    $stmt->execute(['id' => $jobId]);
    $row = $stmt->fetch();
    return (int) ($row['position'] ?? 1);
}
