import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { listJobs, submitJob, cancelJob } from '../api/jobs.js';

export const useJobs = (filters = {}) =>
  useQuery({
    queryKey: ['jobs', filters],
    queryFn: () => listJobs(filters),
    refetchInterval: 5000,
  });

export const useSubmitJob = () => {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: submitJob,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['jobs'] });
      queryClient.invalidateQueries({ queryKey: ['metrics', 'cluster'] });
    },
  });
};

export const useCancelJob = () => {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: cancelJob,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['jobs'] });
    },
  });
};
