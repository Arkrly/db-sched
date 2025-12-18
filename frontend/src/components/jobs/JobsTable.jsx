import JobStatusBadge from './JobStatusBadge.jsx';

function JobsTable({ jobs, onCancel, onView }) {
  if (!jobs || jobs.length === 0) {
    return (
      <div className="rounded-xl border border-slate-800 bg-slate-900/60 p-6 text-sm text-slate-400">
        No jobs match the current filters.
      </div>
    );
  }

  return (
    <div className="overflow-hidden rounded-xl border border-slate-800">
      <table className="min-w-full divide-y divide-slate-800">
        <thead className="bg-slate-900/80 text-xs uppercase text-slate-400">
          <tr>
            <HeaderCell>ID</HeaderCell>
            <HeaderCell>Name</HeaderCell>
            <HeaderCell>Status</HeaderCell>
            <HeaderCell>Type</HeaderCell>
            <HeaderCell>Priority</HeaderCell>
            <HeaderCell>Assigned Node</HeaderCell>
            <HeaderCell>Exec Time</HeaderCell>
            <HeaderCell>Created</HeaderCell>
            <HeaderCell>Actions</HeaderCell>
          </tr>
        </thead>
        <tbody className="divide-y divide-slate-800 bg-slate-950/40 text-sm">
          {jobs.map((job) => (
            <tr key={job.id} className="hover:bg-slate-900/60">
              <Cell>{job.id}</Cell>
              <Cell>{job.job_name}</Cell>
              <Cell>
                <JobStatusBadge status={job.status} />
              </Cell>
              <Cell>{job.query_type}</Cell>
              <Cell>
                <PriorityIndicator value={job.priority} />
              </Cell>
              <Cell>{job.assigned_node_id ?? '—'}</Cell>
              <Cell>{job.execution_time_ms ? `${job.execution_time_ms} ms` : '—'}</Cell>
              <Cell>{new Date(job.created_at).toLocaleTimeString()}</Cell>
              <Cell>
                <div className="flex gap-2 text-xs">
                  <button type="button" onClick={() => onView(job)} className="text-primary hover:underline">
                    View
                  </button>
                  {(job.status === 'QUEUED' || job.status === 'SCHEDULED') && (
                    <button type="button" onClick={() => onCancel(job.id)} className="text-danger hover:underline">
                      Cancel
                    </button>
                  )}
                </div>
              </Cell>
            </tr>
          ))}
        </tbody>
      </table>
    </div>
  );
}

function HeaderCell({ children }) {
  return <th className="px-3 py-3 text-left font-semibold tracking-wide">{children}</th>;
}

function Cell({ children }) {
  return <td className="px-3 py-3 text-slate-200">{children}</td>;
}

function PriorityIndicator({ value }) {
  return (
    <div className="flex items-center gap-2">
      <div className="flex h-2 flex-1 rounded-full bg-slate-800">
        <div className="rounded-full bg-primary" style={{ width: `${(value / 10) * 100}%` }} />
      </div>
      <span className="text-xs text-slate-400">{value}</span>
    </div>
  );
}

export default JobsTable;
