function JobDetails({ job, onClose }) {
  if (!job) return null;

  return (
    <div className="fixed inset-0 z-40 flex items-center justify-center bg-slate-950/80 p-4">
      <div className="w-full max-w-lg rounded-xl border border-slate-800 bg-slate-900 p-6">
        <div className="flex items-center justify-between">
          <div>
            <h3 className="text-lg font-semibold text-white">{job.job_name}</h3>
            <p className="text-xs text-slate-400">Job #{job.id}</p>
          </div>
          <button
            type="button"
            onClick={onClose}
            className="rounded-md border border-slate-700 px-3 py-1 text-xs text-slate-300 hover:bg-slate-800"
          >
            Close
          </button>
        </div>

        <div className="mt-6 space-y-4 text-sm">
          <DetailRow label="Query Type" value={job.query_type} />
          <DetailRow label="Priority" value={job.priority} />
          <DetailRow label="Status" value={job.status} />
          <DetailRow label="Assigned Node" value={job.assigned_node_id ?? '—'} />
          <DetailRow label="Target Node" value={job.target_node_id ?? 'Auto'} />
          <DetailRow label="Created At" value={job.created_at} />
          <DetailRow label="Scheduled" value={job.scheduled_at ?? '—'} />
          <DetailRow label="Started" value={job.started_at ?? '—'} />
          <DetailRow label="Completed" value={job.completed_at ?? '—'} />
          <DetailRow label="Execution Time" value={job.execution_time_ms ? `${job.execution_time_ms} ms` : '—'} />
        </div>

        <div className="mt-6">
          <p className="text-xs uppercase text-slate-500">Query Text</p>
          <pre className="mt-2 max-h-48 overflow-auto rounded-md border border-slate-800 bg-slate-950 p-3 text-xs text-slate-200">
            <code>{job.query_text}</code>
          </pre>
        </div>

        {job.error_message && (
          <div className="mt-4 rounded-md border border-rose-500/50 bg-rose-500/10 p-3 text-xs text-rose-200">
            {job.error_message}
          </div>
        )}
      </div>
    </div>
  );
}

function DetailRow({ label, value }) {
  return (
    <div className="flex justify-between text-slate-200">
      <span className="text-slate-400">{label}</span>
      <span className="font-medium">{value}</span>
    </div>
  );
}

export default JobDetails;
