import { api } from './api';
import { storage } from '../utils/storage';
import { User, ApiResponse } from '../types';

export const authService = {
  async login(email: string, password: string): Promise<{ success: boolean; token?: string; user?: User; message?: string }> {
    const response = await api.post<{ token: string; user: User }>(
      'login',
      { email, password }
    );

    if (!response.success || !response.data) {
      return { success: false, message: response.message || 'Login failed' };
    }

    const { token, user } = response.data;
    await storage.setToken(token);
    await storage.setUser(user);

    return { success: true, token, user };
  },

  async register(data: any): Promise<{ success: boolean; message?: string }> {
    const response = await api.post<ApiResponse>('register', data);
    return {
      success: response.success,
      message: response.message,
    };
  },

  async logout(): Promise<void> {
    try {
      const token = await storage.getToken();
      if (token) {
        await api.post('logout', {}, token);
      }
    } catch (error) {
      // Ignore errors on logout
    }
    await storage.clearAll();
  },

  async getCurrentUser(): Promise<User | null> {
    return await storage.getUser();
  },

  async getToken(): Promise<string | null> {
    return await storage.getToken();
  },
};