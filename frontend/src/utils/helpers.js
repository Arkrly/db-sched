export const triggerToast = (detail) => window.dispatchEvent(new CustomEvent('toast', { detail }));
