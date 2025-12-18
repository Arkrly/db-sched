CREATE TABLE IF NOT EXISTS cluster_nodes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hostname VARCHAR(255) NOT NULL UNIQUE,
    ip_address VARCHAR(45) DEFAULT '127.0.0.1',
    port INT DEFAULT 3306,
    role ENUM('MASTER', 'REPLICA') NOT NULL DEFAULT 'REPLICA',
    status ENUM('ONLINE', 'OFFLINE', 'PAUSED', 'MAINTENANCE') NOT NULL DEFAULT 'ONLINE',
    cpu_load FLOAT DEFAULT 0.0 CHECK (cpu_load >= 0 AND cpu_load <= 1),
    memory_used_mb INT DEFAULT 0,
    disk_used_gb FLOAT DEFAULT 0.0,
    active_connections INT DEFAULT 0,
    last_heartbeat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    consecutive_failures INT DEFAULT 0,
    health_score FLOAT DEFAULT 1.0 CHECK (health_score >= 0 AND health_score <= 1),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_status (status),
    INDEX idx_health (health_score)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS job_queue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_name VARCHAR(255) NOT NULL,
    query_text TEXT NOT NULL,
    query_type ENUM('SELECT', 'INSERT', 'UPDATE', 'DELETE', 'DDL') NOT NULL,
    priority INT DEFAULT 5 CHECK (priority >= 1 AND priority <= 10),
    target_node_id INT NULL,
    assigned_node_id INT NULL,
    status ENUM('QUEUED', 'SCHEDULED', 'RUNNING', 'COMPLETED', 'FAILED', 'CANCELLED') NOT NULL DEFAULT 'QUEUED',
    error_message TEXT NULL,
    retry_count INT DEFAULT 0,
    max_retries INT DEFAULT 3,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    scheduled_at TIMESTAMP NULL,
    started_at TIMESTAMP NULL,
    completed_at TIMESTAMP NULL,
    execution_time_ms INT NULL,
    FOREIGN KEY (target_node_id) REFERENCES cluster_nodes(id) ON DELETE SET NULL,
    FOREIGN KEY (assigned_node_id) REFERENCES cluster_nodes(id) ON DELETE SET NULL,
    INDEX idx_status (status),
    INDEX idx_priority (priority DESC),
    INDEX idx_created (created_at),
    INDEX idx_target (target_node_id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

CREATE TABLE IF NOT EXISTS metrics_history (
    id INT AUTO_INCREMENT PRIMARY KEY,
    node_id INT NOT NULL,
    cpu_load FLOAT,
    memory_used_mb INT,
    active_connections INT,
    recorded_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (node_id) REFERENCES cluster_nodes(id) ON DELETE CASCADE,
    INDEX idx_node_time (node_id, recorded_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
