import NodeActions from './NodeActions.jsx';

function NodeCard({ node, onPromote, onDelete }) {
  const statusClass = {
    ONLINE: 'bg-success/20 text-success',
    OFFLINE: 'bg-danger/20 text-danger',
    PAUSED: 'bg-warning/20 text-warning',
    MAINTENANCE: 'bg-warning/20 text-warning',
  }[node.status] ?? 'bg-slate-800 text-slate-200';

  return (
    <div className="flex flex-col gap-4 rounded-xl border border-slate-800 bg-slate-900/70 p-4">
      <div className="flex items-start justify-between">
        <div>
          <div className="flex items-center gap-2">
            <span className="text-lg font-semibold text-white">{node.hostname}</span>
            <span className="rounded-md bg-primary/20 px-2 py-0.5 text-xs uppercase text-primary">{node.role}</span>
          </div>
          <p className="mt-1 text-xs text-slate-400">{node.ip_address}:{node.port}</p>
        </div>
        <span className={`rounded-full px-3 py-1 text-xs font-medium ${statusClass}`}>{node.status}</span>
      </div>

      <div className="grid grid-cols-2 gap-4 text-sm">
        <Metric label="CPU" value={`${Math.round(node.cpu_load * 100)}%`} />
        <Metric label="Memory" value={`${(node.memory_used_mb / 1024).toFixed(1)} GB`} />
        <Metric label="Connections" value={node.active_connections} />
        <Metric label="Health" value={node.health_score.toFixed(2)} />
      </div>

      <NodeActions node={node} onPromote={onPromote} onDelete={onDelete} />
    </div>
  );
}

function Metric({ label, value }) {
  return (
    <div>
      <p className="text-xs uppercase text-slate-500">{label}</p>
      <p className="text-sm font-medium text-slate-100">{value}</p>
    </div>
  );
}

export default NodeCard;
