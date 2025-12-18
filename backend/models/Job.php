<?php

declare(strict_types=1);

namespace Models;

final class Job
{
    public function __construct(
        public readonly int $id,
        public readonly string $jobName,
        public readonly string $queryText,
        public readonly string $queryType,
        public readonly int $priority,
        public readonly ?int $targetNodeId,
        public readonly ?int $assignedNodeId,
        public readonly string $status,
        public readonly ?string $errorMessage,
        public readonly int $retryCount,
        public readonly int $maxRetries,
        public readonly string $createdAt,
        public readonly ?string $scheduledAt,
        public readonly ?string $startedAt,
        public readonly ?string $completedAt,
        public readonly ?int $executionTimeMs,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'job_name' => $this->jobName,
            'query_text' => $this->queryText,
            'query_type' => $this->queryType,
            'priority' => $this->priority,
            'target_node_id' => $this->targetNodeId,
            'assigned_node_id' => $this->assignedNodeId,
            'status' => $this->status,
            'error_message' => $this->errorMessage,
            'retry_count' => $this->retryCount,
            'max_retries' => $this->maxRetries,
            'created_at' => $this->createdAt,
            'scheduled_at' => $this->scheduledAt,
            'started_at' => $this->startedAt,
            'completed_at' => $this->completedAt,
            'execution_time_ms' => $this->executionTimeMs,
        ];
    }
}
