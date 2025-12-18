INSERT INTO cluster_nodes (hostname, ip_address, port, role, status, cpu_load, memory_used_mb, disk_used_gb, active_connections, last_heartbeat, consecutive_failures, health_score)
VALUES
    ('master-db', '127.0.0.1', 3306, 'MASTER', 'ONLINE', 0.25, 2048, 120.5, 32, NOW(), 0, 0.95),
    ('replica-1', '127.0.0.1', 3307, 'REPLICA', 'ONLINE', 0.35, 1536, 98.2, 24, NOW(), 0, 0.9),
    ('replica-2', '127.0.0.1', 3308, 'REPLICA', 'ONLINE', 0.18, 1024, 87.4, 18, NOW(), 0, 0.97);

INSERT INTO job_queue (
    job_name, query_text, query_type, priority, target_node_id, assigned_node_id, status, retry_count, max_retries, scheduled_at, started_at, completed_at, execution_time_ms
) VALUES
    ('Daily Sales Report', 'SELECT * FROM sales WHERE created_at >= CURDATE()', 'SELECT', 7, NULL, 2, 'COMPLETED', 0, 3, NOW() - INTERVAL 2 HOUR, NOW() - INTERVAL 110 MINUTE, NOW() - INTERVAL 109 MINUTE, 54000),
    ('User Cleanup', 'DELETE FROM users WHERE active = 0', 'DELETE', 8, 1, 1, 'COMPLETED', 0, 3, NOW() - INTERVAL 3 HOUR, NOW() - INTERVAL 178 MINUTE, NOW() - INTERVAL 176 MINUTE, 120000),
    ('Inventory Snapshot', 'SELECT * FROM inventory', 'SELECT', 5, NULL, 3, 'COMPLETED', 0, 3, NOW() - INTERVAL 90 MINUTE, NOW() - INTERVAL 85 MINUTE, NOW() - INTERVAL 84 MINUTE, 60000),
    ('Sync Customers', 'UPDATE customers SET synced = 1 WHERE synced = 0', 'UPDATE', 6, 1, 1, 'FAILED', 2, 3, NOW() - INTERVAL 70 MINUTE, NOW() - INTERVAL 65 MINUTE, NOW() - INTERVAL 64 MINUTE, 90000),
    ('Reindex Orders', 'ALTER TABLE orders ADD INDEX idx_status (status)', 'DDL', 9, 1, 1, 'COMPLETED', 0, 3, NOW() - INTERVAL 50 MINUTE, NOW() - INTERVAL 45 MINUTE, NOW() - INTERVAL 44 MINUTE, 75000),
    ('Marketing Insights', 'SELECT * FROM campaigns WHERE active = 1', 'SELECT', 6, NULL, 2, 'RUNNING', 0, 3, NOW() - INTERVAL 20 MINUTE, NOW() - INTERVAL 19 MINUTE, NULL, NULL),
    ('Cache Warmup', 'SELECT * FROM products WHERE updated_at >= NOW() - INTERVAL 1 DAY', 'SELECT', 4, NULL, 3, 'SCHEDULED', 0, 3, NOW() - INTERVAL 10 MINUTE, NULL, NULL, NULL),
    ('Daily Aggregation', 'INSERT INTO aggregates SELECT * FROM raw_events', 'INSERT', 8, 1, 1, 'QUEUED', 0, 3, NULL, NULL, NULL, NULL),
    ('Customer Audit', 'SELECT * FROM customers WHERE last_login >= NOW() - INTERVAL 30 DAY', 'SELECT', 5, NULL, NULL, 'QUEUED', 0, 3, NULL, NULL, NULL, NULL),
    ('Purge Logs', 'DELETE FROM logs WHERE created_at < NOW() - INTERVAL 30 DAY', 'DELETE', 3, 1, NULL, 'QUEUED', 0, 3, NULL, NULL, NULL, NULL);

INSERT INTO metrics_history (node_id, cpu_load, memory_used_mb, active_connections, recorded_at)
VALUES
    (1, 0.28, 2100, 35, NOW() - INTERVAL 20 MINUTE),
    (1, 0.30, 2150, 33, NOW() - INTERVAL 10 MINUTE),
    (2, 0.40, 1600, 27, NOW() - INTERVAL 20 MINUTE),
    (2, 0.38, 1580, 25, NOW() - INTERVAL 10 MINUTE),
    (3, 0.22, 1090, 19, NOW() - INTERVAL 20 MINUTE),
    (3, 0.20, 1085, 18, NOW() - INTERVAL 10 MINUTE);
