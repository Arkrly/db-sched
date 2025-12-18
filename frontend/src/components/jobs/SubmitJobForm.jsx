import { useState } from 'react';

const queryTypes = ['SELECT', 'INSERT', 'UPDATE', 'DELETE', 'DDL'];

function SubmitJobForm({ onSubmit }) {
  const [open, setOpen] = useState(false);
  const [form, setForm] = useState({ job_name: '', query_type: 'SELECT', priority: 5, query_text: '' });

  const handleChange = (event) => {
    const { name, value } = event.target;
    setForm((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (event) => {
    event.preventDefault();
    try {
      await onSubmit({
        job_name: form.job_name,
        query_type: form.query_type,
        priority: Number(form.priority),
        query_text: form.query_text,
        target_node_id: form.target_node_id ? Number(form.target_node_id) : null,
      });
      setOpen(false);
      setForm({ job_name: '', query_type: 'SELECT', priority: 5, query_text: '' });
    } catch (error) {
      console.error('Job submission failed', error);
    }
  };

  return (
    <>
      <button
        type="button"
        onClick={() => setOpen(true)}
        className="rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white shadow hover:bg-primary/90"
      >
        Submit Job
      </button>

      {open && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4">
          <form onSubmit={handleSubmit} className="w-full max-w-2xl rounded-xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
            <div className="flex items-center justify-between">
              <div>
                <h2 className="text-lg font-semibold text-white">Submit Job</h2>
                <p className="text-xs text-slate-400">Queue a new job for scheduling</p>
              </div>
              <button
                type="button"
                onClick={() => setOpen(false)}
                className="rounded-md border border-slate-700 px-3 py-1 text-xs text-slate-300 hover:bg-slate-800"
              >
                Close
              </button>
            </div>

            <div className="mt-6 grid gap-4 md:grid-cols-2">
              <label className="text-sm text-slate-300">
                Job Name
                <input
                  type="text"
                  name="job_name"
                  required
                  value={form.job_name}
                  onChange={handleChange}
                  className="mt-1 w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-primary focus:outline-none"
                />
              </label>

              <label className="text-sm text-slate-300">
                Query Type
                <select
                  name="query_type"
                  value={form.query_type}
                  onChange={handleChange}
                  className="mt-1 w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-primary focus:outline-none"
                >
                  {queryTypes.map((type) => (
                    <option key={type} value={type}>
                      {type}
                    </option>
                  ))}
                </select>
              </label>

              <label className="text-sm text-slate-300">
                Priority ({form.priority})
                <input
                  type="range"
                  name="priority"
                  min="1"
                  max="10"
                  value={form.priority}
                  onChange={handleChange}
                  className="mt-1 w-full"
                />
              </label>

              <label className="text-sm text-slate-300">
                Target Node (optional)
                <input
                  type="number"
                  name="target_node_id"
                  value={form.target_node_id ?? ''}
                  onChange={handleChange}
                  placeholder="Auto"
                  className="mt-1 w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-primary focus:outline-none"
                />
              </label>
            </div>

            <label className="mt-4 block text-sm text-slate-300">
              Query Text
              <textarea
                name="query_text"
                required
                value={form.query_text}
                onChange={handleChange}
                rows={6}
                className="mt-1 w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-primary focus:outline-none"
              />
            </label>

            <div className="mt-6 flex justify-end gap-2 text-sm">
              <button
                type="button"
                onClick={() => setOpen(false)}
                className="rounded-md border border-slate-700 px-4 py-2 text-slate-300 hover:bg-slate-800"
              >
                Cancel
              </button>
              <button type="submit" className="rounded-md bg-primary px-4 py-2 font-semibold text-white hover:bg-primary/90">
                Submit Job
              </button>
            </div>
          </form>
        </div>
      )}
    </>
  );
}

export default SubmitJobForm;
