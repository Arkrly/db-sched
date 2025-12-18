import { useQuery } from '@tanstack/react-query';
import { getClusterMetrics, getNodeMetrics, getMetricsHistory } from '../api/metrics.js';

export const useClusterMetrics = () =>
  useQuery({
    queryKey: ['metrics', 'cluster'],
    queryFn: getClusterMetrics,
    refetchInterval: 5000,
  });

export const useNodeMetrics = () =>
  useQuery({
    queryKey: ['metrics', 'nodes'],
    queryFn: getNodeMetrics,
    refetchInterval: 5000,
  });

export const useMetricsHistory = (limit = 20) =>
  useQuery({
    queryKey: ['metrics', 'history', limit],
    queryFn: () => getMetricsHistory({ limit }),
    refetchInterval: 5000,
  });
