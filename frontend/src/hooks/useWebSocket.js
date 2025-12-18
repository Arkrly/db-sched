import { useEffect, useRef } from 'react';

const useWebSocket = (url, { onMessage } = {}) => {
  const wsRef = useRef(null);

  useEffect(() => {
    if (!url) return undefined;

    const ws = new WebSocket(url);
    wsRef.current = ws;

    ws.addEventListener('message', (event) => {
      if (typeof onMessage === 'function') {
        onMessage(JSON.parse(event.data));
      }
    });

    return () => {
      ws.close();
    };
  }, [url, onMessage]);

  return wsRef.current;
};

export default useWebSocket;
