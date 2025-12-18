import { Link } from 'react-router-dom';

function Header() {
  return (
    <header className="flex items-center justify-between border-b border-slate-800 bg-slate-900 px-6 py-4">
      <div>
        <h1 className="text-xl font-semibold text-white">Cluster Scheduler</h1>
        <p className="text-sm text-slate-400">Local database cluster orchestration dashboard</p>
      </div>
      <nav className="flex gap-4 text-sm text-slate-300">
        <Link to="/dashboard" className="hover:text-white">Dashboard</Link>
        <Link to="/nodes" className="hover:text-white">Nodes</Link>
        <Link to="/jobs" className="hover:text-white">Jobs</Link>
      </nav>
    </header>
  );
}

export default Header;
