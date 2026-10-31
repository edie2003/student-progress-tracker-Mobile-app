
// OFFLINE CACHE — stores API responses for offline viewing

import AsyncStorage from "@react-native-async-storage/async-storage";

const CACHE_PREFIX = "@spt_cache_";
const DEFAULT_TTL = 5 * 60 * 1000; // 5 minutes

type CacheEntry<T> = {
  data: T;
  timestamp: number;
  ttl: number;
};

export const offlineCache = {
  /**
   * Save data to cache
   */
  async set<T>(key: string, data: T, ttl: number = DEFAULT_TTL): Promise<void> {
    try {
      const entry: CacheEntry<T> = {
        data,
        timestamp: Date.now(),
        ttl,
      };
      await AsyncStorage.setItem(CACHE_PREFIX + key, JSON.stringify(entry));
    } catch (e) {
      console.log("[Cache] set error:", e);
    }
  },

  /**
   * Get cached data (null if expired or missing)
   */
  async get<T>(key: string): Promise<T | null> {
    try {
      const raw = await AsyncStorage.getItem(CACHE_PREFIX + key);
      if (!raw) return null;
      const entry: CacheEntry<T> = JSON.parse(raw);
      if (Date.now() - entry.timestamp > entry.ttl) {
        await AsyncStorage.removeItem(CACHE_PREFIX + key);
        return null;
      }
      return entry.data;
    } catch (e) {
      return null;
    }
  },

  /**
   * Remove specific key
   */
  async remove(key: string): Promise<void> {
    try {
      await AsyncStorage.removeItem(CACHE_PREFIX + key);
    } catch {}
  },

  /**
   * Clear all cache
   */
  async clear(): Promise<void> {
    try {
      const keys = await AsyncStorage.getAllKeys();
      const cacheKeys = keys.filter((k) => k.startsWith(CACHE_PREFIX));
      await AsyncStorage.multiRemove(cacheKeys);
    } catch {}
  },

  /**
   * Get cache stats
   */
  async getStats(): Promise<{ count: number; keys: string[] }> {
    try {
      const keys = await AsyncStorage.getAllKeys();
      const cacheKeys = keys.filter((k) => k.startsWith(CACHE_PREFIX));
      return {
        count: cacheKeys.length,
        keys: cacheKeys.map((k) => k.replace(CACHE_PREFIX, "")),
      };
    } catch {
      return { count: 0, keys: [] };
    }
  },
};

/**
 * Helper: fetch with cache
 * Tries cache first (if fresh), falls back to API
 */
export async function fetchWithCache<T>(
  cacheKey: string,
  fetcher: () => Promise<T>,
  ttl?: number,
): Promise<T> {
  const cached = await offlineCache.get<T>(cacheKey);
  if (cached) return cached;

  const fresh = await fetcher();
  await offlineCache.set(cacheKey, fresh, ttl);
  return fresh;
}
