function ClusterHealth({ health, percentage }) {
  const tone = percentage > 80 ? 'text-success' : percentage > 50 ? 'text-warning' : 'text-danger';

  return (
    <div className="rounded-xl border border-slate-800 bg-slate-900/70 p-6">
      <p className="text-xs uppercase text-slate-400">Cluster Health</p>
      <div className="mt-2 flex items-end justify-between">
        <div>
          <p className={`text-4xl font-bold ${tone}`}>{percentage.toFixed(1)}%</p>
          <p className="text-sm text-slate-400">Status: {health}</p>
        </div>
        <div className="h-16 w-16 rounded-full border-4 border-slate-700 p-2">
          <div className="flex h-full w-full items-center justify-center rounded-full bg-slate-800 text-sm font-semibold text-slate-200">
            {health}
          </div>
        </div>
      </div>
    </div>
  );
}

export default ClusterHealth;
