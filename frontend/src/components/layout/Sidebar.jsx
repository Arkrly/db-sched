import { NavLink } from 'react-router-dom';

const navItems = [
  { path: '/dashboard', label: 'Dashboard' },
  { path: '/nodes', label: 'Nodes' },
  { path: '/jobs', label: 'Jobs' },
];

function Sidebar() {
  return (
    <aside className="hidden w-64 border-r border-slate-800 bg-slate-950/80 p-6 md:block">
      <div className="mb-6 text-xs uppercase tracking-wide text-slate-500">Navigation</div>
      <nav className="flex flex-col gap-2 text-sm">
        {navItems.map((item) => (
          <NavLink
            key={item.path}
            to={item.path}
            className={({ isActive }) =>
              `rounded-md px-3 py-2 transition-colors ${
                isActive ? 'bg-primary/20 text-primary' : 'text-slate-300 hover:bg-slate-800 hover:text-white'
              }`
            }
          >
            {item.label}
          </NavLink>
        ))}
      </nav>
    </aside>
  );
}

export default Sidebar;
