<?php

declare(strict_types=1);

namespace Core;

use PDO;

final class Scheduler
{
    private const MAX_CONNECTIONS = 100;

    public function __construct(private readonly PDO $db, private readonly NodeManager $nodeManager)
    {
    }

    public static function fromDefaultConnection(): self
    {
        $db = Database::connection();
        return new self($db, new NodeManager($db));
    }

    public function assignJobToBestNode(int $jobId): ?array
    {
        $job = $this->getJobById($jobId);
        if ($job === null) {
            return null;
        }

        $candidates = $this->getCandidateNodesForJob($job);
        if ($candidates === []) {
            return null;
        }

        $scored = [];
        foreach ($candidates as $node) {
            $connectionsAvailable = max(self::MAX_CONNECTIONS - (int) $node['active_connections'], 0) / self::MAX_CONNECTIONS;
            $score = (
                ((float) $node['health_score'] * 0.4) +
                ((1 - (float) $node['cpu_load']) * 0.3) +
                ($connectionsAvailable * 0.3)
            );
            $scored[] = [
                'node' => $node,
                'score' => round($score, 4),
            ];
        }

        usort($scored, static fn (array $a, array $b): int => $b['score'] <=> $a['score']);
        $winner = $scored[0]['node'];

        $this->db->prepare('UPDATE job_queue SET assigned_node_id = :node_id, status = "SCHEDULED", scheduled_at = NOW() WHERE id = :id')
            ->execute([
                'node_id' => $winner['id'],
                'id' => $jobId,
            ]);

        $this->db->prepare('UPDATE cluster_nodes SET active_connections = active_connections + 1 WHERE id = :id')
            ->execute(['id' => $winner['id']]);

        return $this->nodeManager->getNodeById((int) $winner['id']);
    }

    private function getJobById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM job_queue WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $job = $stmt->fetch();
        return $job === false ? null : $job;
    }

    private function getCandidateNodesForJob(array $job): array
    {
        if (!empty($job['target_node_id'])) {
            $stmt = $this->db->prepare('SELECT * FROM cluster_nodes WHERE id = :id AND status = "ONLINE"');
            $stmt->execute(['id' => $job['target_node_id']]);
            $node = $stmt->fetch();
            return $node === false ? [] : [$node];
        }

        $queryType = $job['query_type'];
        $nodes = [];

        if (in_array($queryType, ['INSERT', 'UPDATE', 'DELETE', 'DDL'], true)) {
            $stmt = $this->db->prepare('SELECT * FROM cluster_nodes WHERE role = "MASTER" AND status = "ONLINE"');
            $stmt->execute();
            $nodes = $stmt->fetchAll() ?: [];
        } else {
            $stmt = $this->db->prepare('SELECT * FROM cluster_nodes WHERE role = "REPLICA" AND status = "ONLINE"');
            $stmt->execute();
            $nodes = $stmt->fetchAll() ?: [];

            if ($nodes === []) {
                $stmt = $this->db->prepare('SELECT * FROM cluster_nodes WHERE role = "MASTER" AND status = "ONLINE"');
                $stmt->execute();
                $nodes = $stmt->fetchAll() ?: [];
            }
        }

        $nodes = array_filter($nodes, static function (array $node): bool {
            if ((int) $node['active_connections'] >= self::MAX_CONNECTIONS) {
                return false;
            }
            return (float) $node['health_score'] >= 0.3;
        });

        return array_values($nodes);
    }
}
