import { Line, LineChart, ResponsiveContainer, Tooltip, XAxis, YAxis } from 'recharts';

function CPUChart({ data }) {
  const chartData = (data ?? []).slice().reverse().map((entry) => ({
    recorded_at: new Date(entry.recorded_at).toLocaleTimeString(),
    cpu: Math.round(entry.cpu_load * 100),
    node: entry.node_id,
  }));

  return (
    <div className="rounded-xl border border-slate-800 bg-slate-900/60 p-4">
      <div className="flex items-center justify-between">
        <p className="text-sm font-semibold text-white">CPU Load Trend</p>
        <p className="text-xs text-slate-500">Last {chartData.length} samples</p>
      </div>
      <div className="mt-4 h-64">
        <ResponsiveContainer width="100%" height="100%">
          <LineChart data={chartData}>
            <XAxis dataKey="recorded_at" stroke="#475569" tick={{ fontSize: 12 }} />
            <YAxis domain={[0, 100]} stroke="#475569" tick={{ fontSize: 12 }} />
            <Tooltip
              contentStyle={{ backgroundColor: '#0f172a', border: '1px solid #1e293b', color: '#e2e8f0' }}
              labelStyle={{ color: '#94a3b8' }}
            />
            <Line type="monotone" dataKey="cpu" stroke="#60a5fa" strokeWidth={2} dot={false} />
          </LineChart>
        </ResponsiveContainer>
      </div>
    </div>
  );
}

export default CPUChart;
