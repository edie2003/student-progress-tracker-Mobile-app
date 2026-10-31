import { api } from "./api";
import { Grade, ApiResponse } from "../types";

export const gradeService = {
  async getGrades(token: string): Promise<Grade[]> {
    const result = await api.get<Grade[]>("grades", token);
    return result.success && result.data ? result.data : [];
  },

  async createGrade(
    data: any,
    token: string,
  ): Promise<{ success: boolean; message?: string }> {
    const result = await api.post<ApiResponse>("grades", data, token);
    return { success: result.success, message: result.message };
  },

  async publishGrade(
    gradeId: number,
    token: string,
  ): Promise<{ success: boolean; message?: string }> {
    const result = await api.put<ApiResponse>(
      "grades&sub=update",
      { grade_id: gradeId, is_published: 1 },
      token,
    );
    return { success: result.success, message: result.message };
  },
};
