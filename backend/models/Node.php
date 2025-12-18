<?php

declare(strict_types=1);

namespace Models;

final class Node
{
    public function __construct(
        public readonly int $id,
        public readonly string $hostname,
        public readonly string $role,
        public readonly string $status,
        public readonly float $cpuLoad,
        public readonly int $memoryUsedMb,
        public readonly float $diskUsedGb,
        public readonly int $activeConnections,
        public readonly string $lastHeartbeat,
        public readonly int $consecutiveFailures,
        public readonly float $healthScore,
        public readonly string $createdAt,
        public readonly string $updatedAt,
    ) {
    }

    public function toArray(): array
    {
        return [
            'id' => $this->id,
            'hostname' => $this->hostname,
            'role' => $this->role,
            'status' => $this->status,
            'cpu_load' => $this->cpuLoad,
            'memory_used_mb' => $this->memoryUsedMb,
            'disk_used_gb' => $this->diskUsedGb,
            'active_connections' => $this->activeConnections,
            'last_heartbeat' => $this->lastHeartbeat,
            'consecutive_failures' => $this->consecutiveFailures,
            'health_score' => $this->healthScore,
            'created_at' => $this->createdAt,
            'updated_at' => $this->updatedAt,
        ];
    }
}
