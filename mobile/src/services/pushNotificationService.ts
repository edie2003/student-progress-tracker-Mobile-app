
// EXPO PUSH NOTIFICATIONS (ready for when you configure FCM)

import * as Notifications from "expo-notifications";
import * as Device from "expo-device";
import { Platform } from "react-native";

// Set up default notification handler
Notifications.setNotificationHandler({
  handleNotification: async () => ({
    shouldShowAlert: true,
    shouldPlaySound: true,
    shouldSetBadge: true,
    shouldShowBanner: true,
    shouldShowList: true,
  }),
});

export const pushNotificationService = {
  /**
   * Register device for push notifications
   * Returns the Expo push token (null on failure)
   */
  async registerForPushNotifications(): Promise<string | null> {
    try {
      if (!Device.isDevice) {
        console.log("[Push] Must use physical device for push notifications");
        return null;
      }

      // Android: create channel
      if (Platform.OS === "android") {
        await Notifications.setNotificationChannelAsync("default", {
          name: "default",
          importance: Notifications.AndroidImportance.MAX,
          vibrationPattern: [0, 250, 250, 250],
          lightColor: "#6C63FF",
        });
      }

      // Check existing permission
      const { status: existing } = await Notifications.getPermissionsAsync();
      let finalStatus = existing;

      // Request if not granted
      if (existing !== "granted") {
        const { status } = await Notifications.requestPermissionsAsync();
        finalStatus = status;
      }

      if (finalStatus !== "granted") {
        console.log("[Push] Permission not granted");
        return null;
      }

      // Get token
      const token = (await Notifications.getExpoPushTokenAsync()).data;
      console.log("[Push] Token:", token);
      return token;
    } catch (e) {
      console.log("[Push] Registration error:", e);
      return null;
    }
  },

  /**
   * Schedule a local notification immediately
   */
  async scheduleLocal(title: string, body: string, data?: any) {
    await Notifications.scheduleNotificationAsync({
      content: { title, body, data: data || {} },
      trigger: null,
    });
  },

  /**
   * Schedule a notification for a specific date
   */
  async scheduleAt(date: Date, title: string, body: string, data?: any) {
    await Notifications.scheduleNotificationAsync({
      content: { title, body, data: data || {} },
      trigger: {
        type: Notifications.SchedulableTriggerInputTypes.DATE,
        date,
      } as any,
    });
  },

  /**
   * Cancel all scheduled notifications
   */
  async cancelAll() {
    await Notifications.cancelAllScheduledNotificationsAsync();
  },

  /**
   * Get badge count
   */
  async getBadgeCount(): Promise<number> {
    return await Notifications.getBadgeCountAsync();
  },

  /**
   * Set badge count
   */
  async setBadgeCount(count: number) {
    await Notifications.setBadgeCountAsync(count);
  },
};
