# Architecture Overview

## Components

- **PHP Backend** – Runs on Apache inside Docker. Implements REST endpoints, scheduling logic, and health monitoring.
- **MySQL Database** – Stores cluster node metadata, job queue, and metrics history. Seed data simulates a live system.
- **React Frontend** – Vite-based dashboard polling APIs for real-time updates.

## Backend Layers

- `core/` – Infrastructure services (configuration, database access, scheduling, health, metrics).
- `models/` – Lightweight value objects for nodes and jobs.
- `api/` – Route handlers mapping HTTP requests to domain services.

### Scheduling Flow

1. Job submitted via `POST /api/jobs/submit.php`.
2. Scheduler fetches eligible nodes based on query type and health.
3. Highest score node receives the job. Active connections incremented.
4. Dispatcher transitions status to `RUNNING`/`COMPLETED` with timing metrics.

### Failover

- `NodeManager::updateNodeHealth` recalculates health on metric updates.
- Masters falling below 0.3 health trigger `handleMasterFailure`.
- Best replica (highest health, lowest CPU) promoted to master.

### Metrics

- `MetricsCollector` aggregates node/job/resource stats for dashboard.
- Periodic `recordSnapshot` calls (cron-ready) populate `metrics_history`.

## Docker Runtime

- `cluster_backend` – PHP container mounted with source for hot reload.
- `cluster_db` – MySQL container seeded on first startup.
- Shared `cluster_net` network and dedicated volumes for persistence.

## Frontend UI

- Layout: header + sidebar + routed content.
- Hooks: `useNodes`, `useJobs`, `useMetrics` wrap data fetching.
- Components: modular cards, tables, charts using Tailwind and Recharts.
