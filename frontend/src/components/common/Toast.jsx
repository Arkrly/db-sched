import { useEffect, useState } from 'react';

function Toast() {
  const [messages, setMessages] = useState([]);

  useEffect(() => {
    const handler = (event) => {
      const detail = event.detail ?? {};
      const id = typeof crypto !== 'undefined' && typeof crypto.randomUUID === 'function' ? crypto.randomUUID() : `${Date.now()}-${Math.random()}`;
      setMessages((prev) => [...prev, { id, ...detail }]);
    };

    window.addEventListener('toast', handler);
    return () => window.removeEventListener('toast', handler);
  }, []);

  useEffect(() => {
    if (messages.length === 0) return undefined;

    const timer = setTimeout(() => {
      setMessages((prev) => prev.slice(1));
    }, 3500);

    return () => clearTimeout(timer);
  }, [messages]);

  if (messages.length === 0) {
    return null;
  }

  const { title = 'Notice', description, tone = 'info' } = messages[0];
  const toneStyles = {
    info: 'bg-slate-800 border-slate-700 text-slate-100',
    success: 'bg-emerald-600/90 border-emerald-400 text-emerald-50',
    error: 'bg-rose-600/90 border-rose-400 text-rose-50',
  };

  return (
    <div className="pointer-events-none fixed inset-x-0 bottom-6 flex justify-center px-4">
      <div className={`pointer-events-auto w-full max-w-sm rounded-lg border px-4 py-3 shadow-xl ${toneStyles[tone] ?? toneStyles.info}`}>
        <p className="text-sm font-semibold">{title}</p>
        {description && <p className="mt-1 text-sm opacity-80">{description}</p>}
      </div>
    </div>
  );
}

export default Toast;
