<?php

declare(strict_types=1);

namespace Core;

use PDO;

final class MetricsCollector
{
    public function __construct(private readonly PDO $db)
    {
    }

    public static function fromDefaultConnection(): self
    {
        return new self(Database::connection());
    }

    public function getClusterSnapshot(): array
    {
        $nodeStats = $this->db->query('SELECT COUNT(*) as total, SUM(role = "MASTER") as masters, SUM(status = "ONLINE") as online, SUM(status = "OFFLINE") as offline FROM cluster_nodes')->fetch();
        $jobStats = $this->db->query('SELECT 
            COUNT(*) as total,
            SUM(status = "QUEUED") as queued,
            SUM(status = "SCHEDULED") as scheduled,
            SUM(status = "RUNNING") as running,
            SUM(status = "COMPLETED") as completed,
            SUM(status = "FAILED") as failed
        FROM job_queue')->fetch();

        $resourceStats = $this->db->query('SELECT AVG(cpu_load) as avg_cpu, SUM(active_connections) as total_connections, SUM(memory_used_mb) / 1024 as total_memory_gb FROM cluster_nodes')->fetch();

        $healthPercentage = 0.0;
        if ((int) $nodeStats['total'] > 0) {
            $healthPercentage = (1 - ((int) $nodeStats['offline'] / (int) $nodeStats['total'])) * 100;
        }

        return [
            'cluster_health' => $healthPercentage > 80 ? 'HEALTHY' : ($healthPercentage > 50 ? 'DEGRADED' : 'CRITICAL'),
            'health_percentage' => round($healthPercentage, 2),
            'nodes' => [
                'total' => (int) $nodeStats['total'],
                'online' => (int) $nodeStats['online'],
                'offline' => (int) $nodeStats['offline'],
                'master_count' => (int) $nodeStats['masters'],
            ],
            'jobs' => [
                'total_processed_today' => $this->getJobsProcessedToday(),
                'currently_running' => (int) $jobStats['running'],
                'queue_size' => (int) $jobStats['queued'],
                'avg_execution_time_ms' => $this->getAverageExecutionTime(),
            ],
            'resources' => [
                'avg_cpu_load' => round((float) ($resourceStats['avg_cpu'] ?? 0), 2),
                'total_connections' => (int) ($resourceStats['total_connections'] ?? 0),
                'total_memory_used_gb' => round((float) ($resourceStats['total_memory_gb'] ?? 0), 2),
            ],
        ];
    }

    public function getNodeMetrics(): array
    {
        $stmt = $this->db->query('SELECT id, hostname, cpu_load, memory_used_mb, active_connections, health_score, last_heartbeat FROM cluster_nodes ORDER BY hostname');
        return $stmt->fetchAll() ?: [];
    }

    public function getHistory(int $limit = 50): array
    {
        $stmt = $this->db->prepare('SELECT * FROM metrics_history ORDER BY recorded_at DESC LIMIT :limit');
        $stmt->bindValue('limit', $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll() ?: [];
    }

    public function recordSnapshot(int $nodeId, float $cpuLoad, int $memoryMb, int $connections): void
    {
        $stmt = $this->db->prepare('INSERT INTO metrics_history (node_id, cpu_load, memory_used_mb, active_connections) VALUES (:node_id, :cpu, :memory, :connections)');
        $stmt->execute([
            'node_id' => $nodeId,
            'cpu' => $cpuLoad,
            'memory' => $memoryMb,
            'connections' => $connections,
        ]);
    }

    private function getJobsProcessedToday(): int
    {
        $stmt = $this->db->query('SELECT COUNT(*) as processed FROM job_queue WHERE DATE(completed_at) = CURRENT_DATE AND status = "COMPLETED"');
        $row = $stmt->fetch();
        return (int) ($row['processed'] ?? 0);
    }

    private function getAverageExecutionTime(): int
    {
        $stmt = $this->db->query('SELECT AVG(execution_time_ms) as avg_time FROM job_queue WHERE execution_time_ms IS NOT NULL');
        $row = $stmt->fetch();
    return (int) round((float) ($row['avg_time'] ?? 0));
    }
}
