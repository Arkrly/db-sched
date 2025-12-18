const statusClasses = {
  QUEUED: 'bg-slate-800 text-slate-100',
  SCHEDULED: 'bg-blue-900/60 text-blue-200',
  RUNNING: 'bg-amber-900/60 text-amber-200',
  COMPLETED: 'bg-emerald-800/60 text-emerald-200',
  FAILED: 'bg-rose-900/60 text-rose-200',
  CANCELLED: 'bg-slate-800 text-slate-300',
};

function JobStatusBadge({ status }) {
  return <span className={`rounded-full px-3 py-1 text-xs font-semibold ${statusClasses[status] ?? statusClasses.QUEUED}`}>{status}</span>;
}

export default JobStatusBadge;
