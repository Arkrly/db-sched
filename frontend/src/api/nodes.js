import client from './client.js';

export const listNodes = async (params = {}) => {
  const { data } = await client.get('/nodes/list.php', { params });
  return data.data;
};

export const addNode = async (payload) => {
  const { data } = await client.post('/nodes/add.php', payload);
  return data.data;
};

export const updateNode = async (payload) => {
  const { data } = await client.put('/nodes/update.php', payload);
  return data.data;
};

export const promoteNode = async (id) => {
  const { data } = await client.post('/nodes/promote.php', { id });
  return data.data;
};

export const deleteNode = async (id) => {
  const { data } = await client.delete('/nodes/delete.php', { data: { id } });
  return data.data;
};
