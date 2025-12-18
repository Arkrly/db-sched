import client from './client.js';

export const getClusterMetrics = async () => {
  const { data } = await client.get('/metrics/cluster.php');
  return data.data;
};

export const getNodeMetrics = async () => {
  const { data } = await client.get('/metrics/nodes.php');
  return data.data;
};

export const getMetricsHistory = async (params = {}) => {
  const { data } = await client.get('/metrics/history.php', { params });
  return data.data;
};
