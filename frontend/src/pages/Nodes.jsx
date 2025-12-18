import { useState } from 'react';
import NodesGrid from '../components/nodes/NodesGrid.jsx';
import AddNodeModal from '../components/nodes/AddNodeModal.jsx';
import Loading from '../components/common/Loading.jsx';
import { useNodes, useAddNode, usePromoteNode, useDeleteNode } from '../hooks/useNodes.js';

function Nodes() {
  const [filters, setFilters] = useState({});
  const { data, isLoading } = useNodes(filters);
  const addNodeMutation = useAddNode();
  const promoteNodeMutation = usePromoteNode();
  const deleteNodeMutation = useDeleteNode();

  const notify = (detail) => window.dispatchEvent(new CustomEvent('toast', { detail }));

  const handleAddNode = async (payload) => {
    try {
      await addNodeMutation.mutateAsync(payload);
      notify({ title: 'Node Added', description: `${payload.hostname} registered`, tone: 'success' });
    } catch (error) {
      notify({ title: 'Add Failed', description: error.message, tone: 'error' });
    }
  };

  const handlePromote = async (id) => {
    try {
      await promoteNodeMutation.mutateAsync(id);
      notify({ title: 'Promotion Complete', description: 'Replica is now master', tone: 'success' });
    } catch (error) {
      notify({ title: 'Promotion Failed', description: error.message, tone: 'error' });
    }
  };

  const handleDelete = async (id) => {
    try {
      await deleteNodeMutation.mutateAsync(id);
      notify({ title: 'Node Removed', tone: 'success' });
    } catch (error) {
      notify({ title: 'Delete Failed', description: error.message, tone: 'error' });
    }
  };

  const nodes = data?.nodes ?? [];

  return (
    <div className="space-y-6">
      <div className="flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 className="text-xl font-semibold text-white">Cluster Nodes</h2>
          <p className="text-sm text-slate-400">Manage master and replica database instances</p>
        </div>
        <AddNodeModal onSubmit={handleAddNode} />
      </div>

      <Filters filters={filters} onChange={setFilters} />

      {isLoading ? (
        <Loading label="Loading nodes" />
      ) : (
        <NodesGrid nodes={nodes} onPromote={handlePromote} onDelete={handleDelete} />
      )}
    </div>
  );
}

function Filters({ filters, onChange }) {
  const handleSelect = (event) => {
    const { name, value } = event.target;
    onChange((prev) => ({ ...prev, [name]: value || undefined }));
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
          <option value="ONLINE">Online</option>
          <option value="OFFLINE">Offline</option>
          <option value="PAUSED">Paused</option>
          <option value="MAINTENANCE">Maintenance</option>
        </select>
      </label>
      <label className="text-slate-300">
        Role
        <select
          name="role"
          value={filters.role ?? ''}
          onChange={handleSelect}
          className="ml-2 rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100"
        >
          <option value="">All</option>
          <option value="MASTER">Master</option>
          <option value="REPLICA">Replica</option>
        </select>
      </label>
      <label className="text-slate-300">
        Sort
        <select
          name="sort"
          value={filters.sort ?? ''}
          onChange={handleSelect}
          className="ml-2 rounded-md border border-slate-700 bg-slate-950 px-3 py-2 text-slate-100"
        >
          <option value="">Hostname</option>
          <option value="cpu_load">CPU Load</option>
          <option value="health_score">Health</option>
        </select>
      </label>
    </div>
  );
}

export default Nodes;
