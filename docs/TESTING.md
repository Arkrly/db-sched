# Testing Guide

## API Smoke Tests

Use the bundled script once containers are running:

```sh
cd backend/tests
./test_endpoints.sh
```

Set `BASE_URL` to override the default `http://localhost:8080`.

## Manual Checks

1. **Nodes**
   - `POST /api/nodes/add.php` to add replica.
   - `POST /api/nodes/promote.php` to promote failover candidate.
2. **Jobs**
   - Submit a mix of read/write jobs.
   - Poll `GET /api/jobs/list.php` for status progression.
3. **Metrics**
   - `GET /api/metrics/cluster.php` to verify aggregate values.
   - `GET /api/metrics/history.php` to confirm historical data storage.

## Frontend

- Run `npm run lint` (after installing dev tooling) for static analysis.
- Use browser devtools to confirm polling cadence and network responses.
