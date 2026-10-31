import { api } from './api';
import { AttendanceRecord, ApiResponse } from '../types';

export const attendanceService = {
  async getRecords(token: string): Promise<AttendanceRecord[]> {
    const result = await api.get<AttendanceRecord[]>('attendance', token);
    return result.success && result.data ? result.data : [];
  },

  async checkIn(qrCode: string, token: string): Promise<{ success: boolean; message?: string }> {
    const result = await api.post<ApiResponse>('attendance&sub=checkin', { qr_code: qrCode }, token);
    return { success: result.success, message: result.message };
  },

  async checkOut(token: string): Promise<{ success: boolean; message?: string }> {
    const result = await api.post<ApiResponse>('attendance&sub=checkout', {}, token);
    return { success: result.success, message: result.message };
  },
};