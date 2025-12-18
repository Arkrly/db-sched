import NodeCard from './NodeCard.jsx';

function NodesGrid({ nodes, onPromote, onDelete }) {
  if (!nodes || nodes.length === 0) {
    return (
      <div className="rounded-xl border border-slate-800 bg-slate-900/60 p-6 text-sm text-slate-400">
        No nodes found. Add a node to get started.
      </div>
    );
  }

  return (
    <div className="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
      {nodes.map((node) => (
        <NodeCard key={node.id} node={node} onPromote={onPromote} onDelete={onDelete} />
      ))}
    </div>
  );
}

export default NodesGrid;
