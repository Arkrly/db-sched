<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\Database;
use Core\Response;

$jobId = isset($_GET['id']) ? (int) $_GET['id'] : null;
if ($jobId === null) {
    Response::error('VALIDATION_ERROR', 'Job id is required', ['id' => 'Job id is required'], 400);
}

$db = Database::connection();

$stmt = $db->prepare('SELECT jq.*, cn.hostname AS assigned_hostname FROM job_queue jq LEFT JOIN cluster_nodes cn ON jq.assigned_node_id = cn.id WHERE jq.id = :id');
$stmt->execute(['id' => $jobId]);
$job = $stmt->fetch();

if ($job === false) {
    Response::error('NOT_FOUND', 'Job not found', ['id' => $jobId], 404);
}

Response::success(['job' => $job]);
