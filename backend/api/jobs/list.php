<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/core/bootstrap.php';

use Core\Database;
use Core\Response;

$db = Database::connection();

$status = $_GET['status'] ?? null;
$limit = isset($_GET['limit']) ? min(200, max(1, (int) $_GET['limit'])) : 50;
$offset = isset($_GET['offset']) ? max(0, (int) $_GET['offset']) : 0;
$nodeId = isset($_GET['node_id']) ? (int) $_GET['node_id'] : null;

$query = 'SELECT * FROM job_queue WHERE 1=1';
$countQuery = 'SELECT COUNT(*) as total FROM job_queue WHERE 1=1';
$params = [];

if ($status !== null) {
    $query .= ' AND status = :status';
    $countQuery .= ' AND status = :status';
    $params['status'] = $status;
}
if ($nodeId !== null) {
    $query .= ' AND assigned_node_id = :node_id';
    $countQuery .= ' AND assigned_node_id = :node_id';
    $params['node_id'] = $nodeId;
}

$query .= ' ORDER BY created_at DESC LIMIT :limit OFFSET :offset';

try {
    $stmt = $db->prepare($query);
    foreach ($params as $key => $value) {
        $stmt->bindValue(is_string($key) && $key[0] !== ':' ? ':' . $key : $key, $value);
    }
    $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset, \PDO::PARAM_INT);
    $stmt->execute();
    $jobs = $stmt->fetchAll();

    $countStmt = $db->prepare($countQuery);
    $countStmt->execute($params);
    $total = (int) $countStmt->fetchColumn();

    $stats = $db->query('SELECT 
        SUM(status = "QUEUED") as queued,
        SUM(status = "RUNNING") as running,
        SUM(status = "COMPLETED") as completed,
        SUM(status = "FAILED") as failed
    FROM job_queue')->fetch();

    Response::success([
        'jobs' => $jobs,
        'pagination' => [
            'total' => $total,
            'limit' => $limit,
            'offset' => $offset,
            'has_more' => ($offset + $limit) < $total,
        ],
        'stats' => [
            'queued' => (int) ($stats['queued'] ?? 0),
            'running' => (int) ($stats['running'] ?? 0),
            'completed' => (int) ($stats['completed'] ?? 0),
            'failed' => (int) ($stats['failed'] ?? 0),
        ],
    ]);
} catch (Throwable $exception) {
    Response::error('SERVER_ERROR', 'Unable to list jobs', [
        'exception' => $exception->getMessage(),
    ], 500);
}
