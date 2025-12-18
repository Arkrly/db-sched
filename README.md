# Local Database Cluster Scheduler

Production-grade demo environment featuring a PHP 8.2 backend, MySQL 8.0 replica set simulation, and a React 18 + Vite dashboard. Everything runs locally inside Docker containers for consistent, reproducible development.

## Quick Start

1. Copy environment defaults:
   ```sh
   cp .env.example .env
   ```
2. Start backend + database:
   ```sh
   docker compose up --build -d
   ```
3. Wait for health checks, then hit the API:
   ```sh
   curl http://localhost:8080/api/metrics/cluster.php
   ```
4. Boot the frontend:
   ```sh
   cd frontend
   npm install
   npm run dev
   ```

Backend is available at `http://localhost:8080`, frontend at `http://localhost:3000`.

## Demo: Add a Node from the CLI

With the containers running you can register a demo node from your terminal, then see it appear instantly on the frontend `Nodes` page.

```powershell
Invoke-RestMethod -Uri "http://localhost:8080/api/nodes/add.php" `
   -Method Post `
   -ContentType 'application/json' `
   -Body (@{
      hostname   = 'demo-node'
      role       = 'REPLICA'
      ip_address = '192.168.99.10'
      port       = 3310
   } | ConvertTo-Json)
```

Refresh `http://localhost:3000/nodes` after running the command to show the new node in your presentation.

## Project Layout

- `backend/` – Pure PHP REST API, scheduling engine, and database migrations.
- `frontend/` – React dashboard with TailwindCSS, Recharts, and React Router.
- `docs/` – API, architecture, and testing guides.
- `docker-compose.yml` – Spins up MySQL and Apache/PHP services.

Each service is fully isolated and ready for iterative feature development. Refer to `docs/` for deeper design notes and testing workflows.
