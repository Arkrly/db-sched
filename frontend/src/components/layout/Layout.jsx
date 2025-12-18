import Header from './Header.jsx';
import Sidebar from './Sidebar.jsx';
import Toast from '../common/Toast.jsx';

function Layout({ children }) {
  return (
    <div className="flex min-h-screen flex-col bg-slate-950 text-slate-100">
      <Header />
      <div className="flex flex-1">
        <Sidebar />
        <main className="flex-1 overflow-y-auto bg-slate-950 px-6 py-6">
          <div className="mx-auto max-w-6xl space-y-6">{children}</div>
        </main>
      </div>
      <Toast />
    </div>
  );
}

export default Layout;
