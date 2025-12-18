<?php

declare(strict_types=1);

namespace Core;

use PDO;

final class JobDispatcher
{
    public function __construct(private readonly PDO $db)
    {
    }

    public static function fromDefaultConnection(): self
    {
        return new self(Database::connection());
    }

    public function startJob(int $jobId): bool
    {
        $stmt = $this->db->prepare('UPDATE job_queue SET status = "RUNNING", started_at = NOW() WHERE id = :id AND status = "SCHEDULED"');
        return $stmt->execute(['id' => $jobId]);
    }

    public function completeJob(int $jobId, bool $success, ?string $errorMessage = null, ?int $executionTimeMs = null): bool
    {
        $status = $success ? 'COMPLETED' : 'FAILED';

        $stmt = $this->db->prepare('UPDATE job_queue SET status = :status, completed_at = NOW(), execution_time_ms = :execution_time, error_message = :error WHERE id = :id');
        $result = $stmt->execute([
            'status' => $status,
            'execution_time' => $executionTimeMs,
            'error' => $errorMessage,
            'id' => $jobId,
        ]);

        if ($result) {
            $nodeStmt = $this->db->prepare('UPDATE cluster_nodes SET active_connections = GREATEST(active_connections - 1, 0) WHERE id = (SELECT assigned_node_id FROM job_queue WHERE id = :job_id)');
            $nodeStmt->execute(['job_id' => $jobId]);
        }

        return $result;
    }

    public function cancelJob(int $jobId): bool
    {
        $stmt = $this->db->prepare('UPDATE job_queue SET status = "CANCELLED", completed_at = NOW() WHERE id = :id AND status IN ("QUEUED", "SCHEDULED")');
        return $stmt->execute(['id' => $jobId]);
    }
}
