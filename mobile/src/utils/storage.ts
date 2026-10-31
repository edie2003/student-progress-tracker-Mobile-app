import * as SecureStore from "expo-secure-store";
import AsyncStorage from "@react-native-async-storage/async-storage";
import { Platform } from "react-native";

const TOKEN_KEY = "auth_token";
const USER_KEY = "user_data";
const REMEMBER_KEY = "remember_session";

export const storage = {
  // Use browser storage on web and the device's secure key/value store on native platforms.
  async setToken(token: string): Promise<void> {
    if (Platform.OS === "web") return AsyncStorage.setItem(TOKEN_KEY, token);
    await SecureStore.setItemAsync(TOKEN_KEY, token);
  },

  async getToken(): Promise<string | null> {
    if (Platform.OS === "web") return AsyncStorage.getItem(TOKEN_KEY);
    return await SecureStore.getItemAsync(TOKEN_KEY);
  },

  async removeToken(): Promise<void> {
    if (Platform.OS === "web") return AsyncStorage.removeItem(TOKEN_KEY);
    await SecureStore.deleteItemAsync(TOKEN_KEY);
  },

  async setUser(user: any): Promise<void> {
    if (Platform.OS === "web")
      return AsyncStorage.setItem(USER_KEY, JSON.stringify(user));
    await SecureStore.setItemAsync(USER_KEY, JSON.stringify(user));
  },

  async getUser(): Promise<any | null> {
    if (Platform.OS === "web") {
      const data = await AsyncStorage.getItem(USER_KEY);
      return data ? JSON.parse(data) : null;
    }
    const data = await SecureStore.getItemAsync(USER_KEY);
    return data ? JSON.parse(data) : null;
  },

  async removeUser(): Promise<void> {
    if (Platform.OS === "web") return AsyncStorage.removeItem(USER_KEY);
    await SecureStore.deleteItemAsync(USER_KEY);
  },

  async setRememberSession(remember: boolean): Promise<void> {
    const value = remember ? "true" : "false";
    if (Platform.OS === "web") return AsyncStorage.setItem(REMEMBER_KEY, value);
    await SecureStore.setItemAsync(REMEMBER_KEY, value);
  },

  async getRememberSession(): Promise<boolean> {
    const value = Platform.OS === "web"
      ? await AsyncStorage.getItem(REMEMBER_KEY)
      : await SecureStore.getItemAsync(REMEMBER_KEY);
    return value === "true";
  },

  async clearAll(): Promise<void> {
    if (Platform.OS === "web")
      return AsyncStorage.multiRemove([TOKEN_KEY, USER_KEY, REMEMBER_KEY]);
    await SecureStore.deleteItemAsync(TOKEN_KEY);
    await SecureStore.deleteItemAsync(USER_KEY);
    await SecureStore.deleteItemAsync(REMEMBER_KEY);
  },
};
