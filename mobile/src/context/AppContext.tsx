
import React, { createContext, useContext, useState, useEffect, ReactNode } from 'react';
import AsyncStorage from '@react-native-async-storage/async-storage';

type AppContextType = {
  isDarkMode: boolean;
  toggleDarkMode: () => void;
  isLoading: boolean;
  setLoading: (loading: boolean) => void;
};

const AppContext = createContext<AppContextType | undefined>(undefined);
const THEME_KEY = '@spt_theme';

export const AppProvider = ({ children }: { children: ReactNode }) => {
  const [isDarkMode, setIsDarkMode] = useState(false);
  const [isLoading, setIsLoading] = useState(false);

  useEffect(() => {
    (async () => {
      try {
        const saved = await AsyncStorage.getItem(THEME_KEY);
        if (saved === 'dark') setIsDarkMode(true);
      } catch {}
    })();
  }, []);

  const toggleDarkMode = async () => {
    const next = !isDarkMode;
    setIsDarkMode(next);
    try { await AsyncStorage.setItem(THEME_KEY, next ? 'dark' : 'light'); } catch {}
  };

  const setLoading = (loading: boolean) => setIsLoading(loading);

  return (
    <AppContext.Provider value={{ isDarkMode, toggleDarkMode, isLoading, setLoading }}>
      {children}
    </AppContext.Provider>
  );
};

export const useApp = () => {
  const context = useContext(AppContext);
  if (context === undefined) throw new Error('useApp must be used within an AppProvider');
  return context;
};