import { api } from './api';
import { Report, ApiResponse } from '../types';

export const reportService = {
  async getAll(token: string): Promise<Report[]> {
    const result = await api.get<Report[]>('reports', token);
    return result.success && result.data ? result.data : [];
  },

  async generate(data: any, token: string): Promise<{ success: boolean; data?: any; message?: string }> {
    const result = await api.post<ApiResponse>('reports', data, token);
    return { success: result.success, data: result.data, message: result.message };
  },
};