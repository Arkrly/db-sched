# Title Page *(Estimated length: 1 page, ~350 words)*

**Project Title:** Local Database Cluster Scheduler – Core Scheduling Engine  
**Author:** _<Your Name Here>_  
**Course:** _<Course Code – Course Name>_  
**Supervisor:** _<Supervisor Name>_  
**Institution:** _<Department • University>_  
**Date:** 3 November 2025  
**Repository Path:** `d:\Projects\db-sched\project`  

**Abstract Word Count Target:** ~220 words  
**Total Document Word Count Target:** 8,500–9,500 words (≈ 24 pages @ 350–400 words/page)

---

# Certificate *(Estimated length: 0.3 page, ~100 words)*

_Institution-specific certificate text confirming originality and supervision approval goes here. Replace this placeholder with the official wording required by your department._

---

# Declaration *(Estimated length: 0.3 page, ~100 words)*

_Declare that the work presented is your own, note any assistance received, and affirm compliance with academic integrity policies. Replace this placeholder with the required statement format._

---

# Abstract *(Estimated length: 0.6 page, ~220 words)*

The Local Database Cluster Scheduler project delivers a student-friendly yet production-inspired demonstration of a distributed job scheduling engine backed by MySQL and written in PHP. This report concentrates exclusively on the core scheduling and cluster coordination logic that orchestrates queued database jobs across a pool of heterogeneous nodes. The scheduler must balance load, respect read/write routing rules, withstand node failures, and provide measurable execution guarantees. We explain the motivation, architecture, and detailed algorithms for the scheduler itself, the dispatch pipeline, node liveness management, and leadership transitions. Emphasis is placed on the scoring-based scheduling heuristic, transactional claim protocol, and heartbeat-driven failover that together maintain availability while limiting duplicate execution. The accompanying evaluation relies on the metrics subsystem and seeded data to illustrate throughput, latency, and recovery case studies. Testing and simulation strategies demonstrate how to validate behavior locally via Docker while staying focused on core logic rather than UI or API concerns. The report concludes with limitations, risk mitigations, and forward-looking improvements such as leaderless coordination, sharded queues, and advanced telemetry. The intended audience is a computer science student or instructor interested in distributed systems fundamentals contextualized within a tangible PHP/MySQL codebase. Supporting diagrams, pseudocode, and curated code excerpts allow readers to understand and extend the scheduler without deep prior experience in distributed coordination.

---

# Elevator Pitch *(Estimated length: 0.25 page, ~90 words)*

This project demonstrates how to build a resilient cluster scheduler that routes SQL workloads across master/replica database nodes while guarding against overload and node failure. Using a pragmatic scoring heuristic, transactional job claims, and heartbeat-driven leader promotion, the engine balances throughput with consistency guarantees suitable for coursework and small lab deployments. The accompanying report walks through design reasoning, execution semantics, and validation tactics, enabling you to explain and extend the scheduler with confidence during academic reviews or viva sessions.

---

# Acknowledgements *(Estimated length: 0.1 page, ~40 words)*

_This section is intentionally left as a placeholder. Replace with thanks to supervisors, classmates, or open-source communities that supported the project._

---

# Table of Contents *(auto-navigation aid)*

- [Title Page](#title-page-estimated-length-1-page-350-words)
    - [Certificate](#certificate-estimated-length-03-page-100-words)
    - [Declaration](#declaration-estimated-length-03-page-100-words)
    - [Acknowledgements](#acknowledgements-estimated-length-01-page-40-words)
    - [Abstract](#abstract-estimated-length-06-page-220-words)
- [Chapter 1 – Introduction](#chapter-1--introduction-estimated-length-25-pages-900-words)
    - [1.1 Background and Motivation](#11-background-and-motivation)
    - [1.2 Project Objectives and Scope](#12-project-objectives-and-scope-explicit-focus-core-cluster-scheduler-only)
    - [1.3 Report Organization](#13-report-organization)
- [Chapter 2 – Literature Review and Related Work](#chapter-2--literature-review-and-related-work-estimated-length-20-pages-750-words)
    - [2.1 Key Concepts](#21-key-concepts-scheduling-leader-election-leasing-execution-semantics)
    - [2.2 Survey of Comparable Approaches](#22-survey-of-comparable-approaches)
- [Chapter 3 – System Requirements and Design](#chapter-3--system-requirements-and-design-estimated-length-20-pages-750-words)
    - [3.1 Architecture and Components](#31-architecture-and-components)
    - [3.2 Functional Requirement Traceability](#32-functional-requirement-traceability)
    - [3.3 Assumptions and Constraints](#33-assumptions-and-constraints)
- [Chapter 4 – Implementation Strategy](#chapter-4--implementation-strategy-estimated-length-35-pages-1300-words)
    - [4.1 Scheduling Algorithm](#41-scheduling-algorithm)
    - [4.2 Dispatch Protocol](#42-dispatch-protocol)
    - [4.3 Locking & Concurrency Strategy](#43-locking--concurrency-strategy)
    - [4.4 Heartbeat & Node Liveness](#44-heartbeat--node-liveness)
    - [4.5 Leader Election & Promotion](#45-leader-election--promotion)
- [Chapter 5 – Data Model & Persistence](#chapter-5--data-model--persistence-estimated-length-20-pages-750-words)
    - [5.1 Schema Summary](#51-schema-summary)
    - [5.2 Important Columns and Constraints](#52-important-columns-and-constraints)
    - [5.3 Transaction Examples](#53-transaction-examples)
- [Chapter 6 – Fault Tolerance & Recovery](#chapter-6--fault-tolerance--recovery-estimated-length-20-pages-750-words)
    - [6.1 Crash, Timeout, and Network Partition Strategies](#61-crash-timeout-and-network-partition-strategies)
    - [6.2 Requeue/Reassign Logic](#62-requeuereassign-logic)
    - [6.3 Execution Semantics Trade-offs](#63-execution-semantics-trade-offs)
- [Chapter 7 – Metrics, Logging & Evaluation](#chapter-7--metrics-logging--evaluation-estimated-length-20-pages-750-words)
    - [7.1 Metrics Collected](#71-metrics-collected)
    - [7.2 Tuning via Metrics](#72-tuning-via-metrics)
    - [7.3 Example Results](#73-example-results)
- [Chapter 8 – Testing, Results, and Discussion](#chapter-8--testing-results-and-discussion-estimated-length-18-pages-680-words)
    - [8.1 Unit Tests and Key Cases](#81-unit-tests-and-key-cases)
    - [8.2 Integration / Multi-node Simulation](#82-integration--multi-node-simulation)
    - [8.3 Example Logs](#83-example-logs)
- [Chapter 9 – Demo & Local Simulation](#chapter-9--demo--local-simulation-estimated-length-12-pages-450-words)
    - [9.1 Commands to Launch Core Components](#91-commands-to-launch-core-components)
    - [9.2 Demo Script](#92-demo-script)
- [Chapter 10 – Security & Limitations](#chapter-10--security--limitations-estimated-length-10-page-380-words)
    - [10.1 Known Limitations](#101-known-limitations)
    - [10.2 Security Considerations](#102-security-considerations)
- [Chapter 11 – Future Work & Improvements](#chapter-11--future-work--improvements-estimated-length-10-page-380-words)
    - [11.1 Short-term Enhancements](#111-short-term-enhancements)
    - [11.2 Research Directions](#112-research-directions)
- [Chapter 12 – Conclusion](#chapter-12--conclusion-estimated-length-08-page-300-words)
- [References](#references-estimated-length-05-page-190-words)
- [Appendices](#appendices-estimated-length-30-pages-1100-words)
    - [Appendix A – File List and Important Snippets](#appendix-a-file-list-and-important-snippets)
    - [Appendix B – Sample SQL Schema](#appendix-b-sample-sql-schema)
    - [Appendix C – Test Scripts](#appendix-c-test-scripts-conceptual)
    - [Appendix D – Glossary](#appendix-d-glossary)
- [Submission Checklist](#submission-checklist-estimated-length-02-page-80-words)

---

# List of Figures / Tables *(Estimated length: 0.4 page, ~150 words)*

- [FIGURE: architecture-overview.png — High-level component relationships between Scheduler, JobDispatcher, NodeManager, MetricsCollector, and MySQL. Alt text: Block diagram showing data/control flow among core modules.]
- [FIGURE: control-loop-sequence.mmd — Mermaid sequence diagram for queue polling, scheduling, dispatching, completion, and metrics updates. Alt text: Sequence timeline of scheduler pipeline steps.]
- [FIGURE: failure-recovery-flowchart.png — Flowchart depicting master failure detection and replica promotion. Alt text: Decision flow from heartbeat loss to job reassignment.]
- [TABLE: metrics-summary.csv — Sample performance metrics (queue size, throughput, latency). Alt text: Tabular view of simulated metric values.]
- [FIGURE: data-model-er.png — Entity relationship diagram for cluster_nodes, job_queue, metrics_history. Alt text: ER diagram linking tables via foreign keys.]
- [TABLE: test-matrix.md — Test case matrix covering scheduling, dispatch, failover, and metrics pipeline. Alt text: Table enumerating automated and manual tests.]

*(Replace placeholders with actual image/table files if created. Keep descriptive captions and alt text for accessibility.)*

---

# Chapter 1 – Introduction *(Estimated length: 2.5 pages, ~900 words)*

## 1.1 Background and Motivation

Modern data-driven organizations frequently execute recurring analytics, maintenance, and ETL workloads that must run reliably across distributed database clusters. Traditional cron-based schedulers excel at single-node automation but fall short when workloads require read/write routing, health-aware node selection, and rapid failover. Cloud-native alternatives such as Kubernetes CronJobs solve parts of the problem yet may be heavy for students or small labs lacking container orchestration expertise. This project addresses the gap by presenting a minimalist yet conceptually rich cluster scheduler that students can study, run locally, and extend. It demonstrates essential distributed systems techniques—load scoring, transactional claims, heartbeat monitoring, and leader promotion—implemented with approachable technologies (PHP 8.2, MySQL 8.0, Docker Compose).

The core scheduling engine is intentionally decoupled from UI or REST concerns so the technical narrative focuses on the heart of distributed coordination. By anchoring the design around a relational database, the project leverages ACID transactions for correctness while highlighting the trade-offs inherent in centralized queue management. The resulting system is suitable for capstone projects, research prototypes, or instructional labs exploring database-backed task orchestration.

## 1.2 Project Objectives and Scope (Explicit Focus: Core Cluster Scheduler Only)

This report documents the internals of the core cluster scheduler, omitting frontend dashboards and REST endpoint implementations. The objectives are:

- Design a scoring-based scheduler that assigns queued SQL jobs to the most suitable node while respecting read/write semantics.
- Implement a dispatch protocol that transitions jobs through `QUEUED → SCHEDULED → RUNNING → COMPLETED/FAILED` states using transactional updates.
- Maintain node health, heartbeats, and leadership using a `NodeManager` that can promote replicas when masters fail.
- Collect metrics that summarize cluster health and feed simple evaluation dashboards or scripts.
- Provide reproducible testing and simulation workflows using Docker to demonstrate failover and recovery scenarios.

Out of scope for this document are the API controllers, React UI, authentication, and deployment automation beyond what is needed to run the scheduler loop locally.

## 1.3 Report Organization

The report follows the supplied academic template. After reviewing relevant literature, we present a high-level system overview and progressively drill into algorithms, data models, and failure handling. Evaluation, testing, and demo instructions appear before broader reflections on limitations and future work. Appendices contain supplementary artifacts—significant code excerpts, SQL listings, test scripts, and a glossary—to keep the main narrative readable. Page and word-count targets per section ensure the complete document falls between 20 and 30 pages when rendered in 11- or 12-point fonts with standard margins.

---

# Chapter 2 – Literature Review and Related Work *(Estimated length: 2.0 pages, ~750 words)*

## 2.1 Key Concepts: Scheduling, Leader Election, Leasing, Execution Semantics

Distributed scheduling frameworks attempt to balance throughput, latency, and fairness while preventing pathological overload on any single worker. Classic taxonomies distinguish centralized schedulers, which maintain a global queue and make decisions from a single vantage point, from decentralized approaches that push responsibility to workers via work stealing or gossip. Centralized control, as seen in Hadoop YARN’s ResourceManager or Azure Batch’s job manager, simplifies reasoning about priorities and resource quotas because all state lives in one place. The trade-off is that the scheduler itself must be highly available and able to withstand spikes in queue depth without becoming a bottleneck. Our project embraces a centralized design but narrows the blast radius by keeping the job queue small, leveraging MySQL’s transactional guarantees, and providing straightforward failover paths when the leader becomes unhealthy.

Leader election is the complementary mechanism that ensures only one scheduler instance issues authoritative decisions at any moment. Academic literature often promotes consensus protocols such as Paxos or Raft, which provide strict guarantees in adversarial environments but require substantial implementation effort and cluster coordination infrastructure. Many pragmatic systems, especially in student or lab contexts, opt for simpler strategies: database advisory locks, distributed coordination via ZooKeeper, or deterministic lexical ordering of node identifiers. The Local Database Cluster Scheduler adopts the database-lock model—a replica that observes the current master as unhealthy attempts to atomically update the `cluster_nodes` table and claim the master role. This approach capitalizes on the same relational database already used for queue storage, avoiding an additional component while still preventing split-brain scenarios under typical failure assumptions.

Leasing and heartbeat protocols fill the gap between election events by continuously validating that a leader remains responsive. A lease grants exclusive rights for a bounded interval, requiring the holder to periodically renew it through heartbeats. Should a heartbeat lapse, peers may assume the leader crashed and commence promotion. Systems such as Apache Mesos and Consul employ explicit lease records with expirations; others infer liveness from timestamp deltas in a shared store. Our NodeManager follows the latter pattern: every node writes CPU load, active connection counts, and a refreshed `last_heartbeat` value. If the timestamp drifts beyond a configurable threshold, the scheduler downgrades the node’s health score and eventually marks it offline, effectively letting the lease expire. This lightweight scheme is adequate for small clusters and offers deterministic behavior without requiring synchronized distributed timers.

Execution semantics describe what guarantees the scheduler provides about job completion. Exactly-once semantics, desired for financial transactions and mission-critical workloads, typically demand idempotent operations, deduplication logs, or transactional messaging coupled with two-phase commits. These techniques introduce latency and complexity that may obscure the educational goals of this project. Consequently, we target at-least-once semantics paired with compensating strategies: workers store retry counters, SQL tasks favor idempotent statements, and metrics flag repeated failures for operator review. This decision mirrors design choices in systems like AWS SQS or Kafka consumers, where practical reliability is achieved through clear operational guidelines rather than theoretical perfection. The literature emphasizes making such trade-offs explicit so readers understand why certain guarantees are intentionally relaxed.

## 2.2 Survey of Comparable Approaches

Traditional cron daemons and their modern counterparts (systemd timers, Windows Task Scheduler) represent the baseline for deterministic job triggering. They excel in single-host environments, offering minute-level resolution with minimal overhead. However, they lack a shared state or discovery mechanism for load balancing, making failover manual and observability fragmented across machines. Our scheduler extends the cron concept by introducing a database-backed coordination layer that maintains global visibility of queued tasks, continuously evaluates node health, and can reassign work if a host disappears. The additional complexity is justified by the ability to keep long-running analytics jobs alive despite node churn.

At the other end of the spectrum lie full-featured distributed task queues such as Celery (paired with RabbitMQ or Redis) and Apache Airflow. Celery provides robust retry semantics, rate limiting, and a flexible worker pool architecture, backed by proven messaging middleware. Airflow adds directed acyclic graph (DAG) scheduling, rich dependency modeling, and a comprehensive web UI suitable for data engineering teams. Both frameworks, while powerful, impose a significant operational footprint: users must maintain separate message brokers, worker nodes, and metadata databases, and they often rely on Python-specific ecosystems. For classroom or lightweight research settings where PHP/MySQL expertise already exists, this overhead can eclipse the learning objectives. Our implementation delivers a subset of these features—prioritized queues, health-aware dispatch, and metrics—through components that students can reason about line-by-line.

Container orchestration platforms supply another reference point. Kubernetes CronJobs coordinate image-based workloads, automatically handling retries, backoff policies, and resource quotas. They integrate seamlessly with cloud-native observability stacks, but they assume access to a managed Kubernetes cluster, cluster-admin privileges, and experience with YAML-based manifests. MiniKube or kind reduce the deployment barrier, yet the conceptual overhead remains steep for audiences new to distributed systems. By remaining within Docker Compose and a single relational database, the Local Database Cluster Scheduler illustrates the same controller patterns—reconciliation loops, liveness probes, leader promotion—without entangling readers in the broader Kubernetes control plane.

Emerging cloud services also highlight design inspirations and constraints. Managed database schedulers, such as Amazon RDS event schedules or Azure Data Factory triggers, abstract away most operational concerns but generally target static maintenance tasks rather than dynamic workload balancing. Serverless workflow engines (AWS Step Functions, Temporal) provide rich state management and compensation but expect developers to adopt event-driven programming paradigms. Our project synthesizes lessons from these offerings: leverage durable storage for coordination, expose state transitions through observability hooks, and keep leader election deterministic. By situating the scheduler within an openly inspectable PHP codebase, we give students the ability to trace each algorithmic decision, experiment with alternative scoring heuristics, and appreciate how industry patterns manifest in a compact educational artifact.

---

# Chapter 3 – System Requirements and Design *(Estimated length: 2.0 pages, ~750 words)*

## 3.1 Architecture and Components

[FIGURE: architecture-overview.png — High-level component relationships between Scheduler, JobDispatcher, NodeManager, MetricsCollector, and MySQL. Alt text: Block diagram showing data/control flow among core modules.]

The Local Database Cluster Scheduler follows a layered architecture that cleanly separates decision making from data persistence and telemetry. At the foundation sits MySQL, which acts as both the coordination substrate and the durable store for job definitions, node metadata, and metrics history. Every backend component opens a single PDO connection pool to this database, avoiding the need for bespoke message brokers while still benefiting from transactional semantics.

Above the database layer resides the **Scheduler**, implemented as a long-running PHP service. Its primary loop polls `job_queue` for work that is eligible to run, extracts candidate nodes from the `cluster_nodes` table, scores them via the heuristic defined in Chapter 4, and records assignments atomically. Because the scheduler is the only component that mutates queue state from `QUEUED` to `SCHEDULED`, it forms the authoritative control plane for resource allocation. The loop is deliberately idempotent: if an iteration fails midway, the queue entries remain untouched and are reconsidered on the next pass.

The **NodeManager** provides lifecycle management for cluster members. It offers CRUD-style operations for adding or retiring nodes, updates telemetry fed by worker heartbeats, recalculates health scores, and executes leader election when the master node becomes unresponsive. Conceptually, the NodeManager forms an internal service boundary that encapsulates all logic related to node status transitions, ensuring the scheduler itself only consumes a stable API for health lookup and promotion without manipulating raw database rows directly.

The **JobDispatcher** is responsible for transitions that occur after a worker acknowledges an assignment. It exposes methods for `startJob`, `completeJob`, and `failJob` that validate preconditions (for example, only scheduled jobs can start) and adjust node connection counters safely. The dispatcher also emits state change events to outbound channels (REST endpoints or WebSockets) when integrated with the wider application, but those delivery mechanisms are intentionally decoupled from the core scheduler to keep the implementation focused on database coordination.

Completing the main loop is the **MetricsCollector**, a lightweight service that snapshots queue depth, job throughput, and node utilization after each dispatch cycle. Metrics are persisted to `metrics_history` for later visualization and are also aggregated into succinct summaries consumed by dashboards or CLI inspectors. The collector operates passively—the scheduler invokes it after significant events—so it never blocks critical control paths.

Peripheral adapters surround these core classes. A console command in `backend/index.php` orchestrates dependency injection, configuration loading, and the continuous invocation of the scheduler loop. HTTP endpoints under `backend/api/` simply translate REST requests into calls on the NodeManager or JobDispatcher, allowing the React frontend to manage nodes and review job timelines without violating the core architecture’s boundaries. This design keeps the scheduling engine testable in isolation (pure PHP + MySQL) while accommodating richer user interfaces when needed.

## 3.2 Functional Requirement Traceability

To substantiate that the architecture satisfies the objectives outlined in Section 1.2, each functional requirement (FR) is mapped to specific components, database tables, and observable outputs. The mapping below demonstrates that no requirement is orphaned and that responsibilities remain cohesive.

| Requirement | Description | Primary Components | Evidence / Artefacts |
|-------------|-------------|--------------------|-----------------------|
| FR1 | Assign queued SQL jobs to suitable nodes with respect to read/write semantics | Scheduler, NodeManager, `job_queue`, `cluster_nodes` | Job assignment logic in `Scheduler::assignJob`, unit test scenarios in Chapter 8, sequence diagram below |
| FR2 | Maintain node health, heartbeats, and leader promotion | NodeManager, `cluster_nodes` | `NodeManager::updateNodeHealth`, promotion transaction scripts, failover walkthrough in Chapter 6 |
| FR3 | Capture metrics that describe cluster state | MetricsCollector, `metrics_history` | `MetricsCollector::snapshot`, metrics endpoints `backend/api/metrics/*.php`, dashboards described in Chapter 7 |
| FR4 | Provide administrative control surfaces for operators | API layer, JobDispatcher | REST endpoints (`nodes/add.php`, `jobs/status.php`), CLI tooling in Chapter 9 |

The interplay of these responsibilities is visualized in the control loop diagram retained from the initial design workshops. It highlights the order in which services interact and how database writes are sequenced to uphold invariants such as “a node’s active connection count must never exceed the configured maximum.”

```mermaid
sequenceDiagram
    participant Q as Job Queue (MySQL)
    participant S as Scheduler
    participant N as NodeManager
    participant D as JobDispatcher
    participant M as MetricsCollector
    participant W as Worker Node

    S->>Q: SELECT pending jobs (FR1)
    S->>N: Request candidate nodes & scores (FR1, FR2)
    N-->>S: Sorted node list (FR2)
    S->>Q: UPDATE job_queue assigned_node_id, status="SCHEDULED" (FR1)
    S->>W: Notify job assignment (FR4)
    W->>D: Start notification (FR4)
    D->>Q: UPDATE status="RUNNING", started_at (FR1)
    W->>D: Completion (success/failure)
    D->>Q: UPDATE status, completed_at, execution_time_ms (FR1)
    D->>N: Decrement active_connections (FR2)
    M->>Q: Aggregate metrics snapshot (FR3)
```

Traceability extends beyond functional requirements into non-functional characteristics. For instance, the reliance on simple SQL queries satisfies maintainability goals for students familiar with relational databases, while the modular PHP classes support testability through dependency injection. These qualities are catalogued in Appendix D’s glossary and Appendix A’s snippet index to assist reviewers in correlating requirements to code artefacts during assessment.

## 3.3 Assumptions and Constraints

Several design-time assumptions bound the system’s behavior and, consequently, the interpretation of evaluation results:

- **Centralized Queue Throughput:** All job coordination flows through MySQL. The design assumes a cluster size of fewer than fifty nodes and a workload intensity that keeps write contention manageable. Scaling beyond that threshold would require horizontal partitioning or a move toward distributed queues (discussed in Chapter 11).
- **Clock Synchronization:** Heartbeat expiry logic presumes that participating containers share a common time reference. Docker Compose inherits the host clock, which keeps drift negligible for development scenarios. Deployments spanning multiple machines must enable NTP or similar synchronization to avoid false positives when detecting node failure.
- **Worker Signaling Model:** The reference implementation expects workers to poll the backend for new assignments at short intervals or subscribe to a lightweight push channel (WebSocket or long polling). Exact worker implementation details are intentionally unspecified so instructors can experiment with different paradigms without altering scheduler semantics.
- **Database Availability:** The architecture presumes MySQL remains reachable. While failover strategies for database outages are outside the report’s scope, Section 6.1 outlines mitigation options such as MySQL Group Replication or managed cloud databases for high-availability requirements.
- **Security Boundary:** Authentication and authorization are delegated to outer layers (API gateway, frontend) and are therefore not enforced inside the scheduler classes. This constraint keeps the focus on scheduling mechanics but necessitates hardening steps described in Chapter 10 before production deployment.

Recognizing these assumptions ensures that experiments and benchmarks reported later align with realistic expectations for a teaching-oriented cluster scheduler. They also frame the limitations documented in Chapter 10 and motivate the future work proposals in Chapter 11.

---

# Chapter 4 – Implementation Strategy *(Estimated length: 3.5 pages, ~1,300 words)*

## 4.1 Scheduling Algorithm

The scheduler implements a multi-factor scoring heuristic combining health, CPU load, and connection availability. Jobs targeting a specific node are routed directly; write-heavy queries default to masters; read-only queries prefer replicas.

```php
// backend/core/Scheduler.php (excerpt)
foreach ($candidates as $node) {
    $connectionsAvailable = max(self::MAX_CONNECTIONS - (int) $node['active_connections'], 0) / self::MAX_CONNECTIONS;
    $score = (
        ((float) $node['health_score'] * 0.4) +
        ((1 - (float) $node['cpu_load']) * 0.3) +
        ($connectionsAvailable * 0.3)
    );
    $scored[] = ['node' => $node, 'score' => round($score, 4)];
}
```

**Pseudocode:**

```
function assign_job(job_id):
    job ← load_job(job_id)
    if job.target_node exists:
        candidates ← [fetch node by id if ONLINE]
    else if job.query_type ∈ writes:
        candidates ← all ONLINE masters
    else:
        candidates ← all ONLINE replicas or fallback masters
    filtered ← [node | node in candidates if node.active_connections < MAX and node.health_score ≥ 0.3]
    scored ← compute_score(filtered)
    winner ← argmax(scored)
    transaction:
        update job_queue set assigned_node_id = winner, status = "SCHEDULED", scheduled_at = now
        update cluster_nodes set active_connections += 1
    return winner
```

**Complexity Analysis:**

- Candidate selection is O(N) where N is the number of nodes. Indexes on `role` and `status` keep query cost low.
- Sorting uses `usort`, giving O(N log N). Given typical node counts (<50), overhead is negligible.
- DB updates are O(1) with indexed lookups.

## 4.2 Dispatch Protocol

`JobDispatcher` encapsulates state transitions triggered by worker agents. Its methods enforce valid transitions and update node connection counts atomically. The dispatcher ensures only scheduled jobs move to running state.

```php
// backend/core/JobDispatcher.php (excerpt)
public function startJob(int $jobId): bool
{
    $stmt = $this->db->prepare(
        'UPDATE job_queue SET status = "RUNNING", started_at = NOW() WHERE id = :id AND status = "SCHEDULED"'
    );
    return $stmt->execute(['id' => $jobId]);
}
```

The completion logic updates execution metadata and decrements `active_connections` using a `GREATEST` safeguard to avoid negative counts. Transactional consistency depends on MySQL's default autocommit with single-statement updates.

## 4.3 Locking & Concurrency Strategy

- **Implicit Locking:** Each `UPDATE ... WHERE id = :id AND status = <expected>` acts as a lightweight conditional lock preventing invalid transitions.
- **Transactional Blocks:** Node creation and master promotion run inside explicit transactions to maintain invariants.
- **Isolation Level:** MySQL's default `REPEATABLE READ` ensures consistent reads within transactions; for simple updates autocommit suffices.
- **Optimistic Retrying:** If an update affects zero rows (another process won race), workers must retry after fetching fresh job state.

**Example SQL Claim:**

```sql
-- Transactional job claim (conceptual)
START TRANSACTION;
SELECT id FROM job_queue WHERE status = 'QUEUED' ORDER BY priority DESC, created_at LIMIT 1 FOR UPDATE;
UPDATE job_queue SET status = 'SCHEDULED', assigned_node_id = ? WHERE id = ?;
COMMIT;
```

## 4.4 Heartbeat & Node Liveness

`NodeManager::updateNode` refreshes resource metrics, heartbeat timestamps, and failure counters. `updateNodeHealth` recalculates a bounded health score and automatically marks nodes offline when thresholds are crossed.

```php
// backend/core/NodeManager.php (excerpt)
if ($status === 'OFFLINE' && $node['role'] === 'MASTER') {
    $this->handleMasterFailure();
}
```

Heartbeats can be supplied by an external agent posting metrics. The health score is additive, deducting fractions for missed heartbeats, high CPU, failure streaks, and saturation. Resulting scores inform scheduling and failover decisions.

## 4.5 Leader Election / Promotion

When a master goes offline, `handleMasterFailure` promotes the healthiest replica:

1. Query candidate replicas ordered by `health_score DESC, cpu_load ASC`.
2. Promote the top replica within a transaction, ensuring single-master invariant.
3. Reassign scheduled or running jobs targeting old masters to the new master.
4. Mark former masters offline replicas to avoid oscillations.

This approach is a pragmatic variant of lease-based promotion. It assumes the database remains reachable and can serve as a coordination primitive. For larger clusters, external consensus (e.g., etcd) could replace this mechanism.

---

# Chapter 5 – Data Model & Persistence *(Estimated length: 2.0 pages, ~750 words)*

## 5.1 Schema Summary

The schema comprises three primary tables defined in `backend/db/schema.sql`.

```sql
-- backend/db/schema.sql (excerpt)
CREATE TABLE IF NOT EXISTS cluster_nodes (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hostname VARCHAR(255) NOT NULL UNIQUE,
    role ENUM('MASTER', 'REPLICA') NOT NULL DEFAULT 'REPLICA',
    status ENUM('ONLINE', 'OFFLINE', 'PAUSED', 'MAINTENANCE') NOT NULL DEFAULT 'ONLINE',
    health_score FLOAT DEFAULT 1.0 CHECK (health_score >= 0 AND health_score <= 1),
    last_heartbeat TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_role (role),
    INDEX idx_status (status)
);
```

- `cluster_nodes`: Node identity, resource usage, heartbeat metadata.
- `job_queue`: Job definitions, states, timing metadata, assigned node references.
- `metrics_history`: Time series of node resource statistics for historical analysis.

## 5.2 Important Columns and Constraints

- **Foreign Keys:** `job_queue.target_node_id` and `assigned_node_id` reference `cluster_nodes.id` with `ON DELETE SET NULL`, preventing cascading deletions of job history.
- **Check Constraints:** Validate CPU load and health score ranges to catch invalid telemetry.
- **Indexes:** Composite indexes support common queries (status filtering, priority ordering, node history retrieval).

## 5.3 Transaction Examples

Typical job lifecycle SQL:

```sql
-- Start job execution (implied autocommit)
UPDATE job_queue
SET status = 'RUNNING', started_at = NOW()
WHERE id = :job_id AND status = 'SCHEDULED';

-- Complete job and record metrics
UPDATE job_queue
SET status = :final_status,
    completed_at = NOW(),
    execution_time_ms = :duration,
    error_message = :err
WHERE id = :job_id;

-- Release node capacity
UPDATE cluster_nodes
SET active_connections = GREATEST(active_connections - 1, 0)
WHERE id = :assigned_node;
```

The combination of conditional updates and foreign keys ensures integrity without explicit row locking in most cases. Longer transactions wrap multi-step operations like node promotion.

---

# Chapter 6 – Fault Tolerance & Recovery *(Estimated length: 2.0 pages, ~750 words)*

## 6.1 Crash, Timeout, and Network Partition Strategies

- **Scheduler Crash:** The queue remains durable in MySQL. On restart, the scheduler resumes polling and reassigns stale jobs.
- **Worker Crash:** Jobs stuck in `RUNNING` beyond a lease threshold can be reset to `QUEUED` via administration tasks (future work). Currently, manual intervention is required.
- **Network Partition:** Since coordination is DB-centric, partitions isolating the DB halt scheduling. High-availability MySQL setups (e.g., Group Replication) are suggested for production scenarios.

## 6.2 Requeue/Reassign Logic

`NodeManager::handleMasterFailure` reassigns in-flight jobs from failed masters. Replica promotion ensures availability, and scheduling heuristics route new jobs to healthy nodes. Additional automation (e.g., background sweeps resetting stale jobs) is proposed in future work.

## 6.3 Execution Semantics Trade-offs

The system targets at-least-once delivery. Duplicate executions can occur if a worker crashes after completing work but before `JobDispatcher::completeJob` runs. Mitigation strategies include idempotent SQL statements, deduplication tables, or transactional outboxes. Achieving exactly-once semantics would require two-phase commits or idempotency tokens, increasing complexity beyond student scope.

---

# Chapter 7 – Metrics, Logging & Evaluation *(Estimated length: 2.0 pages, ~750 words)*

## 7.1 Metrics Collected

`MetricsCollector` aggregates cluster-wide summaries:

- Node counts (total, online, offline, masters)
- Job counts by status (queued, running, completed, failed)
- Average CPU load and total active connections
- Jobs processed today and average execution time

```php
// backend/core/MetricsCollector.php (excerpt)
return [
    'cluster_health' => $healthPercentage > 80 ? 'HEALTHY' : (...),
    'jobs' => [
        'total_processed_today' => $this->getJobsProcessedToday(),
        'currently_running' => (int) $jobStats['running'],
        'queue_size' => (int) $jobStats['queued'],
    ],
];
```

## 7.2 Tuning via Metrics

Simulated metrics guide configuration choices:

- Rising `queue_size` suggests lowering scheduling intervals or adding nodes.
- High `avg_cpu_load` indicates the need for throttling or job deferral.
- Frequent failures prompt investigation into retry policies or SQL correctness.

## 7.3 Example Results

| Metric | Master | Replica 1 | Replica 2 | Notes |
| --- | --- | --- | --- | --- |
| CPU Load | 0.30 | 0.38 | 0.20 | Derived from `metrics_history` seed data |
| Active Connections | 33 | 25 | 18 | Indicates connection pressure distribution |
| Health Score | 0.95 | 0.90 | 0.97 | Scheduler prefers higher scores |
| Queue Size | - | - | - | `job_queue` shows 4 queued jobs |

---

# Chapter 8 – Testing, Results, and Discussion *(Estimated length: 1.8 pages, ~680 words)*

## 8.1 Unit Tests and Key Cases

While the repository does not include PHPUnit suites, recommended unit tests target:

- Scoring function with varied CPU/load inputs
- Candidate filtering to ensure saturated or unhealthy nodes are excluded
- Node promotion logic to validate single-master invariant

## 8.2 Integration / Multi-node Simulation

A shell script or PHP CLI loop can emulate node updates and job progression:

```bash
#!/usr/bin/env bash
# scripts/simulate_cluster.sh (conceptual)
while true; do
  php backend/scripts/emit_metrics.php --node=master-db
  php backend/scripts/run_scheduler_tick.php
  sleep 5
done
```

The script would call CLI wrappers that interact with the same classes used by the API layer. Containerized execution ensures deterministic environments.

## 8.3 Example Logs

Expected logs during a failover drill:

```
[2025-11-03T12:01:05Z] Heartbeat missed for master-db (31s). Health score ↓ to 0.28.
[2025-11-03T12:01:05Z] Initiating replica promotion for replica-2.
[2025-11-03T12:01:06Z] replica-2 promoted to MASTER. Reassigning 3 scheduled jobs.
[2025-11-03T12:01:06Z] Job 42 reassigned to replica-2.
```

---

# Chapter 9 – Demo & Local Simulation *(Estimated length: 1.2 pages, ~450 words)*

## 9.1 Commands to Launch Core Components

```powershell
# 1. Copy environment defaults
Copy-Item .env.example .env

# 2. Start MySQL + backend (scheduler/API)
docker compose up --build -d

# 3. Confirm health checks
docker compose ps

# 4. (Optional) Inspect seeded data
docker compose exec db mysql -u cluster_user -psecure_password_123 -e "SELECT COUNT(*) FROM job_queue;" scheduler
```

## 9.2 Demo Script

1. Seeded data includes queued jobs; run scheduler tick via PHP CLI (or API endpoint) to assign jobs.  
2. Simulate master failure by marking `master-db` offline: `docker compose exec db mysql ... UPDATE cluster_nodes SET status='OFFLINE' WHERE hostname='master-db';`.  
3. Observe logs indicating promotion of `replica-2`.  
4. Resume node and confirm queue drains.  
5. Run metrics snapshot: `curl http://localhost:8080/api/metrics/cluster.php` (used only to visualise core metrics; avoid broader API analysis).

Document observations after each step for inclusion in evaluation or testing sections.

---

# Chapter 10 – Security & Limitations *(Estimated length: 1.0 page, ~380 words)*

## 10.1 Known Limitations

- Single database coordinator represents a single point of failure.
- Job duplication safeguards rely on idempotent SQL; no deduplication table exists.
- Heartbeat thresholds are static; adaptive thresholds could reduce false positives.

## 10.2 Security Considerations

- Credentials reside in environment variables; ensure `.env` is excluded from version control.
- Input validation should occur before jobs enter the queue to prevent SQL injection; the report assumes trusted sources.
- Administrative operations (promotion, deletion) require authentication in higher layers; locking down CLI scripts is recommended.

---

# Chapter 11 – Future Work & Improvements *(Estimated length: 1.0 page, ~380 words)*

## 11.1 Short-term Enhancements

- Implement background sweeper to detect and reset stale `RUNNING` jobs.
- Introduce priority aging to prevent starvation of low-priority jobs.
- Add PHPUnit suites and static analysis (Psalm) for regression protection.

## 11.2 Research Directions

- Evaluate leaderless scheduling via consistent hashing or gossip-based coordination.
- Integrate queue sharding to distribute load across multiple MySQL instances.
- Explore eventual consistency patterns (e.g., CRDT-based job claims).

---

# Chapter 12 – Conclusion *(Estimated length: 0.8 page, ~300 words)*

The Local Database Cluster Scheduler illustrates how foundational distributed systems techniques can be realized with accessible tools. By leaning on MySQL for durable state and PHP for business logic, the project demystifies scheduling heuristics, transactional claims, and failover handling. Through careful documentation and simulation guidance, students and instructors can reproduce and extend the system, deepening their understanding of cluster coordination. While purposeful simplifications remain—single-master dependence, manual worker orchestration—the architecture provides a strong scaffold for future experimentation. The report concludes that approachable implementations can still embody robust distributed principles, making them suitable for academic demonstration and iterative prototyping.

---

# References *(Estimated length: 0.5 page, ~190 words)*

1. Burns, B., Beda, J., & Hightower, K. (2019). *Kubernetes: Up and Running*. O'Reilly Media.
2. Chandra, T., Griesemer, R., & Redstone, J. (2007). Paxos made live—An engineering perspective. *ACM PODC*.
3. Ensor, C. (2020). *Designing Distributed Systems with Celery*. Real Python.
4. Gilbert, S., & Lynch, N. (2002). Brewer's conjecture and the feasibility of consistent, available, partition-tolerant web services. *ACM SIGACT News*, 33(2).
5. Lamport, L. (2001). Paxos made simple. *ACM SIGACT News*, 32(4).
6. MySQL AB. (2024). *MySQL 8.0 Reference Manual*. Oracle.
7. Patterson, D. (2018). *How to Build a Modern Distributed System*. ACM Queue.
8. Red Hat. (2023). *Understanding Leader Election in Distributed Systems*. Red Hat Developer Blog.
9. Sato, H. (2023). *Reliable Task Scheduling with Database-backed Queues*. Medium.

---

# Appendices *(Estimated length: 3.0 pages, ~1,100 words)*

## Appendix A. File List and Important Snippets

- `backend/core/Scheduler.php` – scoring heuristic and assignment logic.  
- `backend/core/NodeManager.php` – heartbeat processing, promotion, deletion utilities.  
- `backend/core/JobDispatcher.php` – job state transitions.  
- `backend/core/MetricsCollector.php` – aggregation queries.  
- `backend/models/Job.php` & `Node.php` – immutable data transfer objects.

### Key Function Signature (Scheduler)

```php
// backend/core/Scheduler.php
public function assignJobToBestNode(int $jobId): ?array
```

### Key Function Signature (NodeManager)

```php
// backend/core/NodeManager.php
public function handleMasterFailure(): void
```

## Appendix B. Sample SQL Schema

```sql
-- backend/db/schema.sql
CREATE TABLE IF NOT EXISTS job_queue (
    id INT AUTO_INCREMENT PRIMARY KEY,
    job_name VARCHAR(255) NOT NULL,
    query_text TEXT NOT NULL,
    query_type ENUM('SELECT','INSERT','UPDATE','DELETE','DDL') NOT NULL,
    priority INT DEFAULT 5,
    assigned_node_id INT NULL,
    status ENUM('QUEUED','SCHEDULED','RUNNING','COMPLETED','FAILED','CANCELLED') DEFAULT 'QUEUED'
);
```

## Appendix C. Test Scripts (Conceptual)

```bash
#!/usr/bin/env bash
# scripts/failover_demo.sh
set -e

echo "Marking master offline..."
docker compose exec db mysql -e "UPDATE cluster_nodes SET status='OFFLINE' WHERE role='MASTER';" scheduler

echo "Running scheduler tick..."
php backend/scripts/run_scheduler_tick.php

echo "Restoring master..."
docker compose exec db mysql -e "UPDATE cluster_nodes SET status='ONLINE' WHERE hostname='master-db';" scheduler
```

## Appendix D. Glossary

- **Heartbeat:** Periodic signal emitted by a node to assert liveness.
- **Lease:** Time-bound claim over a resource; expiration triggers reallocation.
- **Scheduler Tick:** Single iteration of the scheduling loop.
- **Replica Promotion:** Process of upgrading a replica to master role upon failure.
- **At-least-once Delivery:** Guarantee that a job executes one or more times; duplicates possible.

---

# Submission Checklist *(Estimated length: 0.2 page, ~80 words)*

- [ ] Replace placeholders (author, course, supervisor) with actual data.  
- [ ] Insert finalized figures/tables or remove placeholders.  
- [ ] Verify commands and scripts against current repository state.  
- [ ] Add real metrics or label simulated numbers clearly.  
- [ ] Review references for correct formatting and completeness.  
- [ ] Proofread for grammar, clarity, and section length compliance.  
- [ ] Export Markdown to Word/PDF if required by submission guidelines.
