import { api } from './api';
import { Module, ApiResponse } from '../types';

export const moduleService = {
  async getAll(token: string): Promise<Module[]> {
    const result = await api.get<Module[]>('modules', token);
    return result.success && result.data ? result.data : [];
  },

  async create(data: any, token: string): Promise<{ success: boolean; message?: string }> {
    const result = await api.post<ApiResponse>('modules', data, token);
    return { success: result.success, message: result.message };
  },

  async delete(id: number, token: string): Promise<{ success: boolean; message?: string }> {
    const result = await api.delete<ApiResponse>(`modules&id=${id}`, token);
    return { success: result.success, message: result.message };
  },
};