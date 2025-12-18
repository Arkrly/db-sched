import { Link } from 'react-router-dom';

function NotFound() {
  return (
    <div className="flex flex-col items-center justify-center py-24 text-center">
      <h2 className="text-5xl font-bold text-white">404</h2>
      <p className="mt-4 text-slate-400">The page you are looking for does not exist.</p>
      <Link to="/dashboard" className="mt-6 rounded-md bg-primary px-4 py-2 text-sm font-semibold text-white">
        Back to Dashboard
      </Link>
    </div>
  );
}

export default NotFound;
