import axios, { AxiosInstance, AxiosRequestConfig } from "axios";
import { config } from "../constants/config";
import { storage } from "../utils/storage";
import type { ApiResponse } from "../types/api";

// All mobile requests share one API URL, timeout, and JSON response format.
const client: AxiosInstance = axios.create({
  baseURL: config.API_URL,
  timeout: 30000,
  headers: {
    "Content-Type": "application/json",
    Accept: "application/json",
  },
});

client.interceptors.request.use(
  async (req) => {
    try {
      // Attach the saved bearer token so protected PHP endpoints can identify the user.
      const token = await storage.getToken();
      if (token) req.headers.Authorization = `Bearer ${token}`;
    } catch {}
    return req;
  },
  (error) => Promise.reject(error),
);

client.interceptors.response.use(
  (response) => response,
  async (error) => {
    // A 401 means the current session is no longer accepted; remove stale local credentials.
    if (error.response?.status === 401) {
      try {
        await storage.clearAll();
      } catch {}
    }
    return Promise.reject(error);
  },
);

function buildUrl(action: string): string {
  if (action.includes("&")) {
    const [main, ...rest] = action.split("&");
    return `?action=${main}&${rest.join("&")}`;
  }
  return `?action=${action}`;
}

async function safeRequest<T = any>(
  action: string,
  options: AxiosRequestConfig = {},
): Promise<ApiResponse<T>> {
  try {
    // API actions are query parameters; request bodies carry POST/PUT form data as JSON.
    const url = buildUrl(action);
    const response = await client.request<ApiResponse<T>>({ url, ...options });
    if (response.data && typeof response.data === "object")
      return response.data;
    return { success: false, message: "Invalid server response" };
  } catch (error: any) {
    // Convert transport failures into the same response shape used by API errors.
    if (error.code === "ECONNABORTED" || error.message?.includes("timeout")) {
      return {
        success: false,
        message: "Request timed out. Check your network.",
      };
    }
    if (error.response?.data) return error.response.data;
    return {
      success: false,
      message: error.message || `Unable to reach API at ${config.API_URL}`,
    };
  }
}

export const api = {
  async request<T = any>(
    action: string,
    options: {
      method?: "GET" | "POST" | "PUT" | "DELETE";
      body?: any;
      token?: string | null;
    } = {},
  ): Promise<ApiResponse<T>> {
    const { method = "GET", body, token } = options;
    const config: AxiosRequestConfig = { method, data: body };
    if (token) config.headers = { Authorization: `Bearer ${token}` };
    return safeRequest<T>(action, config);
  },

  async get<T = any>(action: string, token?: string | null) {
    return this.request<T>(action, { method: "GET", token });
  },
  async post<T = any>(action: string, body: any, token?: string | null) {
    return this.request<T>(action, { method: "POST", body, token });
  },
  async put<T = any>(action: string, body: any, token?: string | null) {
    return this.request<T>(action, { method: "PUT", body, token });
  },
  async delete<T = any>(action: string, token?: string | null) {
    return this.request<T>(action, { method: "DELETE", token });
  },
  async uploadProfilePicture(uri: string, token?: string | null) {
    const formData = new FormData();
    formData.append("profile_picture", {
      uri,
      name: "profile-picture.jpg",
      type: "image/jpeg",
    } as any);
    return safeRequest<{ profile_pic: string; profile_pic_url: string }>(
      "profile-picture",
      {
        method: "POST",
        data: formData,
        headers: token
          ? {
              Authorization: `Bearer ${token}`,
              "Content-Type": "multipart/form-data",
            }
          : { "Content-Type": "multipart/form-data" },
      },
    );
  },
};

export default api;
