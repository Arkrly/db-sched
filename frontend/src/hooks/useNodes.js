import { useMutation, useQuery, useQueryClient } from '@tanstack/react-query';
import { listNodes, addNode, updateNode, promoteNode, deleteNode } from '../api/nodes.js';

export const useNodes = (filters = {}) =>
  useQuery({
    queryKey: ['nodes', filters],
    queryFn: () => listNodes(filters),
    refetchInterval: 5000,
  });

export const useAddNode = () => {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: addNode,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['nodes'] });
    },
  });
};

export const useUpdateNode = () => {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: updateNode,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['nodes'] });
    },
  });
};

export const usePromoteNode = () => {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: promoteNode,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['nodes'] });
    },
  });
};

export const useDeleteNode = () => {
  const queryClient = useQueryClient();
  return useMutation({
    mutationFn: deleteNode,
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: ['nodes'] });
    },
  });
};
