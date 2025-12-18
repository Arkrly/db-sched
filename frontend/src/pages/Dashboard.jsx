import Loading from '../components/common/Loading.jsx';
import ClusterHealth from '../components/metrics/ClusterHealth.jsx';
import MetricsCard from '../components/metrics/MetricsCard.jsx';
import CPUChart from '../components/metrics/CPUChart.jsx';
import JobsChart from '../components/metrics/JobsChart.jsx';
import { useClusterMetrics, useMetricsHistory } from '../hooks/useMetrics.js';

function Dashboard() {
  const { data: clusterMetrics, isLoading: clusterLoading } = useClusterMetrics();
  const { data: historyData, isLoading: historyLoading } = useMetricsHistory(20);

  if (clusterLoading) {
    return <Loading label="Loading cluster metrics" />;
  }

  const metrics = clusterMetrics ?? {};

  return (
    <div className="space-y-6">
      <ClusterHealth health={metrics.cluster_health} percentage={metrics.health_percentage ?? 0} />

      <div className="grid gap-4 md:grid-cols-4">
        <MetricsCard label="Nodes Online" value={`${metrics.nodes?.online ?? 0}/${metrics.nodes?.total ?? 0}`} />
        <MetricsCard label="Queue Size" value={metrics.jobs?.queue_size ?? 0} sublabel={`${metrics.jobs?.currently_running ?? 0} running`} />
        <MetricsCard label="Jobs Today" value={metrics.jobs?.total_processed_today ?? 0} />
        <MetricsCard label="Avg Execution" value={`${metrics.jobs?.avg_execution_time_ms ?? 0} ms`} />
      </div>

      <div className="grid gap-4 lg:grid-cols-2">
        {historyLoading ? <Loading label="Loading CPU trend" /> : <CPUChart data={historyData?.records ?? []} />}
        <JobsChart stats={clusterMetrics?.jobs ?? {}} />
      </div>
    </div>
  );
}

export default Dashboard;
