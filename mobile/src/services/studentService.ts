
import { api } from './api';

export const studentService = {
  async getAll(token?: string | null) {
    const result = await api.get<any[]>('manage-users&role=student', token);
    return result.success && Array.isArray(result.data) ? result.data : [];
  },
  async create(data: any, token?: string | null) {
    const result = await api.post('manage-users', data, token);
    return { success: result.success, message: result.message, data: result.data };
  },
  async update(userId: number, data: any, token?: string | null) {
    const result = await api.put('manage-users', { ...data, user_id: userId }, token);
    return { success: result.success, message: result.message };
  },
  async delete(userId: number, token?: string | null) {
    const result = await api.delete(`manage-users&id=${userId}`, token);
    return { success: result.success, message: result.message };
  },
};