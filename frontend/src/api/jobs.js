import client from './client.js';

export const submitJob = async (payload) => {
  const { data } = await client.post('/jobs/submit.php', payload);
  return data.data;
};

export const listJobs = async (params = {}) => {
  const { data } = await client.get('/jobs/list.php', { params });
  return data.data;
};

export const getJobStatus = async (id) => {
  const { data } = await client.get('/jobs/status.php', { params: { id } });
  return data.data;
};

export const cancelJob = async (id) => {
  const { data } = await client.post('/jobs/cancel.php', { id });
  return data.data;
};
