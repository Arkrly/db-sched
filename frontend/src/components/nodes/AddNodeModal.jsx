import { useState } from 'react';

function AddNodeModal({ onSubmit }) {
  const [open, setOpen] = useState(false);
  const [form, setForm] = useState({ hostname: '', role: 'REPLICA', port: 3306 });

  const handleChange = (event) => {
    const { name, value } = event.target;
    setForm((prev) => ({ ...prev, [name]: value }));
  };

  const handleSubmit = async (event) => {
    event.preventDefault();
    try {
      await onSubmit({
        hostname: form.hostname,
        ip_address: form.ip_address || undefined,
        port: Number(form.port),
        role: form.role,
      });
      setForm({ hostname: '', role: 'REPLICA', port: 3306 });
      setOpen(false);
    } catch (error) {
      console.error('Add node failed', error);
    }
  };

  return (
    <>
      <button
        type="button"
        onClick={() => setOpen(true)}
        className="rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white shadow hover:bg-primary/90"
      >
        Add Node
      </button>

      {open && (
        <div className="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/80 p-4">
          <form onSubmit={handleSubmit} className="w-full max-w-md rounded-xl border border-slate-800 bg-slate-900 p-6 shadow-xl">
            <h2 className="text-lg font-semibold text-white">Add Node</h2>
            <p className="mt-1 text-xs text-slate-400">Register a replica for scheduling</p>

            <div className="mt-4 space-y-4 text-sm">
              <label className="block">
                <span className="text-slate-300">Hostname</span>
                <input
                  type="text"
                  name="hostname"
                  required
                  value={form.hostname}
                  onChange={handleChange}
                  className="mt-1 w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-primary focus:outline-none"
                />
              </label>

              <label className="block">
                <span className="text-slate-300">IP Address</span>
                <input
                  type="text"
                  name="ip_address"
                  value={form.ip_address ?? ''}
                  onChange={handleChange}
                  placeholder="127.0.0.1"
                  className="mt-1 w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-primary focus:outline-none"
                />
              </label>

              <label className="block">
                <span className="text-slate-300">Port</span>
                <input
                  type="number"
                  name="port"
                  min={1024}
                  max={65535}
                  value={form.port}
                  onChange={handleChange}
                  className="mt-1 w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-primary focus:outline-none"
                />
              </label>

              <label className="block">
                <span className="text-slate-300">Role</span>
                <select
                  name="role"
                  value={form.role}
                  onChange={handleChange}
                  className="mt-1 w-full rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100 focus:border-primary focus:outline-none"
                >
                  <option value="REPLICA">Replica</option>
                  <option value="MASTER">Master</option>
                </select>
              </label>
            </div>

            <div className="mt-6 flex justify-end gap-2 text-sm">
              <button
                type="button"
                onClick={() => setOpen(false)}
                className="rounded-md border border-slate-700 px-4 py-2 text-slate-300 hover:bg-slate-800"
              >
                Cancel
              </button>
              <button type="submit" className="rounded-md bg-primary px-4 py-2 font-semibold text-white hover:bg-primary/90">
                Save Node
              </button>
            </div>
          </form>
        </div>
      )}
    </>
  );
}

export default AddNodeModal;
