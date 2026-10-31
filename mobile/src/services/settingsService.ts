import { api } from './api';
import { Setting, ApiResponse } from '../types';

export const settingsService = {
  async getAll(token: string): Promise<Setting[]> {
    const result = await api.get<Setting[]>('settings', token);
    return result.success && result.data ? result.data : [];
  },

  async update(key: string, value: string, token: string): Promise<{ success: boolean; message?: string }> {
    const result = await api.put<ApiResponse>('settings', { setting_key: key, setting_value: value }, token);
    return { success: result.success, message: result.message };
  },
};