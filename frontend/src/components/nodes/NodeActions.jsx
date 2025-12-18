function NodeActions({ node, onPromote, onDelete }) {
  const isReplica = node.role === 'REPLICA';
  const isDeletable = node.role !== 'MASTER';

  return (
    <div className="flex items-center gap-2 text-xs">
      {isReplica && (
        <button
          type="button"
          onClick={() => onPromote(node.id)}
          className="rounded-md bg-primary/20 px-3 py-1 font-semibold text-primary hover:bg-primary/30"
        >
          Promote
        </button>
      )}
      {isDeletable && (
        <button
          type="button"
          onClick={() => onDelete(node.id)}
          className="rounded-md bg-danger/10 px-3 py-1 font-semibold text-danger hover:bg-danger/20"
        >
          Remove
        </button>
      )}
    </div>
  );
}

export default NodeActions;
