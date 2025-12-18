import { useMemo, useState } from 'react';
import Loading from '../components/common/Loading.jsx';
import JobsTable from '../components/jobs/JobsTable.jsx';
import SubmitJobForm from '../components/jobs/SubmitJobForm.jsx';
import JobDetails from '../components/jobs/JobDetails.jsx';
import { useJobs, useSubmitJob, useCancelJob } from '../hooks/useJobs.js';

function Jobs() {
  const [filters, setFilters] = useState({ limit: 50, offset: 0 });
  const { data, isLoading } = useJobs(filters);
  const submitJobMutation = useSubmitJob();
  const cancelJobMutation = useCancelJob();
  const [selectedJob, setSelectedJob] = useState(null);

  const notify = (detail) => window.dispatchEvent(new CustomEvent('toast', { detail }));

  const handleSubmitJob = async (payload) => {
    try {
      await submitJobMutation.mutateAsync(payload);
      notify({ title: 'Job Submitted', description: payload.job_name, tone: 'success' });
    } catch (error) {
      notify({ title: 'Submission Failed', description: error.message, tone: 'error' });
      throw error;
    }
  };

  const handleCancel = async (id) => {
    try {
      await cancelJobMutation.mutateAsync(id);
      notify({ title: 'Job Cancelled', tone: 'info' });
    } catch (error) {
      notify({ title: 'Cancellation Failed', description: error.message, tone: 'error' });
      throw error;
    }
  };

  const stats = data?.stats ?? {};
  const pagination = data?.pagination ?? { limit: 50, offset: 0, total: 0, has_more: false };
  const jobs = data?.jobs ?? [];

  const totalPages = useMemo(() => Math.ceil((pagination.total ?? 0) / (pagination.limit ?? 1)), [pagination.total, pagination.limit]);
  const currentPage = useMemo(() => Math.floor((pagination.offset ?? 0) / (pagination.limit ?? 1)) + 1, [pagination.offset, pagination.limit]);

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 className="text-xl font-semibold text-white">Job Queue</h2>
          <p className="text-sm text-slate-400">Monitor and control database workload scheduling</p>
        </div>
        <SubmitJobForm onSubmit={handleSubmitJob} />
      </div>

      <Filters filters={filters} onChange={setFilters} stats={stats} />

      {isLoading ? (
        <Loading label="Loading jobs" />
      ) : (
        <JobsTable jobs={jobs} onCancel={handleCancel} onView={setSelectedJob} />
      )}

      <Pagination
        currentPage={currentPage}
        totalPages={totalPages}
        onChange={(page) => setFilters((prev) => ({ ...prev, offset: (page - 1) * prev.limit }))}
      />

      <JobDetails job={selectedJob} onClose={() => setSelectedJob(null)} />
    </div>
  );
}

function Filters({ filters, onChange, stats }) {
  const handleSelect = (event) => {
    const { name, value } = event.target;
    onChange((prev) => ({ ...prev, [name]: value || undefined, offset: 0 }));
  };

  return (
    <div className="flex flex-wrap items-center gap-4 text-sm">
      <label className="text-slate-300">
        Status
        <select
          name="status"
          value={filters.status ?? ''}
          onChange={handleSelect}
          className="ml-2 rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100"
        >
          <option value="">All</option>
          <option value="QUEUED">Queued ({stats.queued ?? 0})</option>
          <option value="RUNNING">Running ({stats.running ?? 0})</option>
          <option value="COMPLETED">Completed ({stats.completed ?? 0})</option>
          <option value="FAILED">Failed ({stats.failed ?? 0})</option>
        </select>
      </label>

      <label className="text-slate-300">
        Node
        <input
          type="number"
          name="node_id"
          value={filters.node_id ?? ''}
          onChange={(event) => {
            const value = event.target.value;
            onChange((prev) => ({ ...prev, node_id: value ? Number(value) : undefined, offset: 0 }));
          }}
          className="ml-2 w-24 rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100"
        />
      </label>

      <label className="text-slate-300">
        Limit
        <select
          name="limit"
          value={filters.limit ?? 50}
          onChange={(event) => onChange((prev) => ({ ...prev, limit: Number(event.target.value), offset: 0 }))}
          className="ml-2 rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100"
        >
          {[25, 50, 100, 200].map((value) => (
            <option key={value} value={value}>
              {value}
            </option>
          ))}
        </select>
      </label>
    </div>
  );
}

function Pagination({ currentPage, totalPages, onChange }) {
  if (totalPages <= 1) return null;

  const pages = Array.from({ length: totalPages }, (_, index) => index + 1).slice(0, 10);

  return (
    <div className="flex items-center gap-2 text-xs text-slate-400">
      <button
        type="button"
        onClick={() => onChange(Math.max(1, currentPage - 1))}
        className="rounded-md border border-slate-700 px-3 py-2 hover:bg-slate-800"
      >
        Prev
      </button>
      {pages.map((page) => (
        <button
          key={page}
          type="button"
          onClick={() => onChange(page)}
          className={`rounded-md px-3 py-2 ${page === currentPage ? 'bg-primary/20 text-primary' : 'hover:bg-slate-800'}`}
        >
          {page}
        </button>
      ))}
      <button
        type="button"
        onClick={() => onChange(Math.min(totalPages, currentPage + 1))}
        className="rounded-md border border-slate-700 px-3 py-2 hover:bg-slate-800"
      >
        Next
      </button>
    </div>
  );
}

export default Jobs;
