import React, {
  createContext, useContext, useState, useEffect, ReactNode, useCallback,
} from 'react';
import { api } from '../services/api';
import { storage } from '../utils/storage';
import type { AuthUser, LoginResponse } from '../types/api';

type AuthContextType = {
  user: AuthUser | null;
  token: string | null;
  isLoading: boolean;
  login: (email: string, password: string, remember?: boolean) => Promise<{ success: boolean; message?: string }>;
  register: (data: any) => Promise<{ success: boolean; message?: string }>;
  logout: () => Promise<void>;
  refreshUser: () => Promise<void>;
};

const AuthContext = createContext<AuthContextType | undefined>(undefined);

export const AuthProvider = ({ children }: { children: ReactNode }) => {
  const [user, setUser] = useState<AuthUser | null>(null);
  const [token, setToken] = useState<string | null>(null);
  const [isLoading, setIsLoading] = useState(true);

  useEffect(() => {
    // Restore a saved session once at startup, before navigation selects a role dashboard.
    (async () => {
      try {
        const savedToken = await storage.getToken();
        const savedUser = await storage.getUser();
        const rememberSession = await storage.getRememberSession();
        if (rememberSession && savedToken && savedUser) {
          setToken(savedToken);
          setUser(savedUser);
        }
      } catch (e) {
        console.log('[Auth] bootstrap error:', e);
      } finally {
        setIsLoading(false);
      }
    })();
  }, []);

  const refreshUser = useCallback(async () => {
    try {
      const result = await api.get<AuthUser>('me');
      if (result.success && result.data) {
        setUser(result.data);
        await storage.setUser(result.data);
      }
    } catch (e) {
      console.log('[Auth] refreshUser error:', e);
    }
  }, []);

  const login = async (email: string, password: string, remember = false) => {
    try {
      // Send credentials to PHP; store the returned token and user only after success.
      const response = await api.post<LoginResponse>('login', { email, password });
      if (!response.success || !response.data) {
        return { success: false, message: response.message || 'Login failed' };
      }
      const { token: authToken, user: userData } = response.data;
      await storage.setToken(authToken);
      await storage.setUser(userData);
      await storage.setRememberSession(remember);
      setToken(authToken);
      setUser(userData);
      setTimeout(() => refreshUser(), 100);
      return { success: true };
    } catch (error: any) {
      return { success: false, message: error.message || 'Network error' };
    }
  };

  const register = async (data: any) => {
    try {
      // The API validates the submitted form again and creates the user records in MySQL.
      const response = await api.post('register', data);
      if (!response.success) {
        return { success: false, message: response.message || 'Registration failed' };
      }
      return { success: true, message: response.message };
    } catch (error: any) {
      return { success: false, message: error.message || 'Network error' };
    }
  };

  const logout = async () => {
    const currentToken = token;

    // Clear local state first so the user is signed out even if the network is unavailable.
    setToken(null);
    setUser(null);

    try {
      await storage.clearAll();
    } finally {
      if (currentToken) {
        try { await api.post('logout', {}, currentToken); } catch {}
      }
    }
  };

  return (
    <AuthContext.Provider value={{ user, token, isLoading, login, register, logout, refreshUser }}>
      {children}
    </AuthContext.Provider>
  );
};

export const useAuth = () => {
  const context = useContext(AuthContext);
  if (context === undefined) throw new Error('useAuth must be used within an AuthProvider');
  return context;
};