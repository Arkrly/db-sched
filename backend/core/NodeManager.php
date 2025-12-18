<?php

declare(strict_types=1);

namespace Core;

use PDO;
use RuntimeException;

final class NodeManager
{
    public function __construct(private readonly PDO $db)
    {
    }

    public static function fromDefaultConnection(): self
    {
        return new self(Database::connection());
    }

    public function getNodeById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM cluster_nodes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $node = $stmt->fetch();
        return $node === false ? null : $node;
    }

    public function listNodes(?string $status, ?string $role, ?string $sort): array
    {
        $validSort = ['cpu_load', 'health_score', 'hostname'];
        $orderBy = in_array($sort, $validSort, true) ? $sort : 'hostname';
        $query = 'SELECT * FROM cluster_nodes WHERE 1=1';
        $params = [];

        if ($status !== null) {
            $query .= ' AND status = :status';
            $params['status'] = $status;
        }
        if ($role !== null) {
            $query .= ' AND role = :role';
            $params['role'] = $role;
        }
        $query .= " ORDER BY $orderBy";

        $stmt = $this->db->prepare($query);
        $stmt->execute($params);
        $nodes = $stmt->fetchAll();

        $summary = [
            'online' => 0,
            'offline' => 0,
            'avg_cpu' => 0.0,
            'total_connections' => 0,
        ];

        if ($nodes) {
            $cpuTotal = 0.0;
            foreach ($nodes as $node) {
                if ($node['status'] === 'ONLINE') {
                    $summary['online']++;
                }
                if ($node['status'] === 'OFFLINE') {
                    $summary['offline']++;
                }
                $cpuTotal += (float) $node['cpu_load'];
                $summary['total_connections'] += (int) $node['active_connections'];
            }
            $summary['avg_cpu'] = round($cpuTotal / max(count($nodes), 1), 2);
        }

        return [
            'nodes' => $nodes,
            'total' => count($nodes),
            'summary' => $summary,
        ];
    }

    public function addNode(array $payload): array
    {
        $this->db->beginTransaction();
        try {
            $stmt = $this->db->prepare('INSERT INTO cluster_nodes (
                hostname, ip_address, port, role, status,
                cpu_load, memory_used_mb, disk_used_gb,
                active_connections, last_heartbeat, consecutive_failures, health_score
            ) VALUES (
                :hostname, :ip_address, :port, :role, :status,
                :cpu_load, :memory_used_mb, :disk_used_gb,
                :active_connections, NOW(), 0, 1.0
            )');

            $stmt->execute([
                'hostname' => $payload['hostname'],
                'ip_address' => $payload['ip_address'] ?? '127.0.0.1',
                'port' => $payload['port'] ?? 3306,
                'role' => $payload['role'],
                'status' => 'ONLINE',
                'cpu_load' => 0.0,
                'memory_used_mb' => 0,
                'disk_used_gb' => 0.0,
                'active_connections' => 0,
            ]);

            $id = (int) $this->db->lastInsertId();
            $node = $this->getNodeById($id);
            $this->db->commit();

            if ($node === null) {
                throw new RuntimeException('Failed to fetch newly created node');
            }

            return $node;
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }
    }

    public function updateNode(int $id, array $payload): ?array
    {
        $node = $this->getNodeById($id);
        if ($node === null) {
            return null;
        }

        $stmt = $this->db->prepare('UPDATE cluster_nodes SET
            status = :status,
            cpu_load = :cpu_load,
            memory_used_mb = :memory_used_mb,
            disk_used_gb = :disk_used_gb,
            active_connections = :active_connections,
            last_heartbeat = :last_heartbeat,
            consecutive_failures = :consecutive_failures,
            updated_at = NOW()
         WHERE id = :id');

        $stmt->execute([
            'status' => $payload['status'] ?? $node['status'],
            'cpu_load' => $payload['cpu_load'] ?? $node['cpu_load'],
            'memory_used_mb' => $payload['memory_used_mb'] ?? $node['memory_used_mb'],
            'disk_used_gb' => $payload['disk_used_gb'] ?? $node['disk_used_gb'],
            'active_connections' => $payload['active_connections'] ?? $node['active_connections'],
            'last_heartbeat' => $payload['last_heartbeat'] ?? $node['last_heartbeat'],
            'consecutive_failures' => $payload['consecutive_failures'] ?? $node['consecutive_failures'],
            'id' => $id,
        ]);

        return $this->getNodeById($id);
    }

    public function promoteReplica(int $replicaId): ?array
    {
        $replica = $this->getNodeById($replicaId);
        if ($replica === null || $replica['role'] !== 'REPLICA') {
            return null;
        }

        $this->db->beginTransaction();
        try {
            $this->db->prepare('UPDATE cluster_nodes SET role = "REPLICA" WHERE role = "MASTER"')->execute();

            $stmt = $this->db->prepare('UPDATE cluster_nodes SET role = "MASTER", status = "ONLINE", updated_at = NOW() WHERE id = :id');
            $stmt->execute(['id' => $replicaId]);

            $this->db->commit();
        } catch (\Throwable $exception) {
            $this->db->rollBack();
            throw $exception;
        }

        return $this->getNodeById($replicaId);
    }

    public function deleteNode(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM cluster_nodes WHERE id = :id');
        $stmt->execute(['id' => $id]);
        return $stmt->rowCount() > 0;
    }

    public function updateNodeHealth(int $nodeId): ?array
    {
        $node = $this->getNodeById($nodeId);
        if ($node === null) {
            return null;
        }

        $healthScore = 1.0;

        $lastHeartbeat = strtotime($node['last_heartbeat']);
        if ($lastHeartbeat !== false && (time() - $lastHeartbeat) > 30) {
            $healthScore -= 0.2;
        }
        if ((float) $node['cpu_load'] > 0.8) {
            $healthScore -= 0.3;
        }
        if ((int) $node['consecutive_failures'] > 0) {
            $healthScore -= 0.2;
        }
        if ((int) $node['active_connections'] > 80) {
            $healthScore -= 0.3;
        }

        $healthScore = max(0.0, round($healthScore, 2));
        $status = $healthScore < 0.3 ? 'OFFLINE' : $node['status'];

        $stmt = $this->db->prepare('UPDATE cluster_nodes SET health_score = :health_score, status = :status, updated_at = NOW() WHERE id = :id');
        $stmt->execute([
            'health_score' => $healthScore,
            'status' => $status,
            'id' => $nodeId,
        ]);

        if ($status === 'OFFLINE' && $node['role'] === 'MASTER') {
            $this->handleMasterFailure();
        }

        return $this->getNodeById($nodeId);
    }

    public function handleMasterFailure(): void
    {
        $mastersStmt = $this->db->query('SELECT id FROM cluster_nodes WHERE role = "MASTER"');
        $masters = $mastersStmt->fetchAll();
        $masterIds = array_map(static fn (array $row): int => (int) $row['id'], $masters ?: []);

        $stmt = $this->db->query('SELECT * FROM cluster_nodes WHERE role = "REPLICA" AND status = "ONLINE" ORDER BY health_score DESC, cpu_load ASC LIMIT 1');
        $candidate = $stmt->fetch();

        if ($candidate === false) {
            return;
        }

        $newMaster = $this->promoteReplica((int) $candidate['id']);
        if ($newMaster === null) {
            return;
        }

        if ($masterIds !== []) {
            $inPlaceholders = implode(',', array_fill(0, count($masterIds), '?'));
            $update = $this->db->prepare("UPDATE job_queue SET assigned_node_id = ? WHERE assigned_node_id IN ($inPlaceholders) AND status IN ('SCHEDULED', 'RUNNING')");
            $update->execute(array_merge([$newMaster['id']], $masterIds));
        }

        if ($masterIds !== []) {
            $inPlaceholders = implode(',', array_fill(0, count($masterIds), '?'));
            $markOffline = $this->db->prepare("UPDATE cluster_nodes SET role = 'REPLICA', status = 'OFFLINE', updated_at = NOW() WHERE id IN ($inPlaceholders)");
            $markOffline->execute($masterIds);
        }
    }
}
