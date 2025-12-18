# API Reference

All responses follow:

```json
{
  "success": true,
  "data": {},
  "message": "Operation successful",
  "timestamp": "2024-01-15T10:30:00Z"
}
```

Errors follow:

```json
{
  "success": false,
  "error": {
    "code": "VALIDATION_ERROR",
    "message": "Validation failed",
    "details": {}
  },
  "timestamp": "2024-01-15T10:30:00Z"
}
```

## Nodes

### `POST /api/nodes/add.php`
Create a new node.

Request:
```json
{
  "hostname": "replica-3",
  "ip_address": "192.168.1.25",
  "port": 3306,
  "role": "REPLICA"
}
```

### `GET /api/nodes/list.php`
List nodes with optional filters (`status`, `role`, `sort`).

### `PUT /api/nodes/update.php`
Update metrics/status. Provide `id` in the body.

### `POST /api/nodes/promote.php`
Promote a replica to master. Body: `{ "id": 3 }`.

### `DELETE /api/nodes/delete.php`
Delete a node. Body: `{ "id": 5 }`.

## Jobs

### `POST /api/jobs/submit.php`
Submit job payload:
```json
{
  "job_name": "Daily Report",
  "query_text": "SELECT * FROM ...",
  "query_type": "SELECT",
  "priority": 7,
  "target_node_id": null
}
```

### `GET /api/jobs/list.php`
Supports `status`, `limit`, `offset`, `node_id`.

### `GET /api/jobs/status.php?id=15`
Fetch job details.

### `POST /api/jobs/cancel.php`
Cancel queued or scheduled job. Body: `{ "id": 10 }`.

## Metrics

- `GET /api/metrics/cluster.php` – overall cluster status.
- `GET /api/metrics/nodes.php` – per-node metrics.
- `GET /api/metrics/history.php?limit=50` – recent timeseries samples.

## Health

- `GET /api/health.php` – readiness probe.
