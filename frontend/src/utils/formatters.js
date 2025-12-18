export const formatNumber = (value = 0) =>
  new Intl.NumberFormat('en-US', { maximumFractionDigits: 0 }).format(Number(value));

export const formatPercent = (value = 0, digits = 1) =>
  `${(Number(value) * 100).toFixed(digits)}%`;

export const formatDateTime = (value) => {
  if (!value) return '—';
  return new Intl.DateTimeFormat('en-US', {
    dateStyle: 'medium',
    timeStyle: 'short',
  }).format(new Date(value));
};
