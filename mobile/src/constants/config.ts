import Constants from "expo-constants";
import * as Device from "expo-device";
import { Platform } from "react-native";

const getExpoHostIp = () => {
  if (process.env.EXPO_PUBLIC_API_HOST) {
    return process.env.EXPO_PUBLIC_API_HOST;
  }

  // Android Studio's emulator reaches the host machine through 10.0.2.2.
  if (Platform.OS === "android" && !Device.isDevice) {
    return "10.0.2.2";
  }

  const hostUri = Constants.expoConfig?.hostUri;
  if (hostUri) {
    return hostUri.split(":")[0];
  }

  return "10.246.172.166";
};

export const config = {
  // Expo web uses localhost; a physical phone uses the development computer's LAN address.
  API_URL:
    process.env.EXPO_PUBLIC_API_URL ||
    (Platform.OS === "web"
      ? "http://localhost/student-progress-tracker/api/apis.php"
      : `http://${getExpoHostIp()}/student-progress-tracker/api/apis.php`),
  APP_NAME: process.env.EXPO_PUBLIC_APP_NAME || "Student Progress Tracker",
  APP_VERSION: Constants.expoConfig?.version || "1.0.0",
  SDK_VERSION: Constants.expoConfig?.sdkVersion || "57.0.0",
  JWT_EXPIRY: 7 * 24 * 60 * 60,
  TIMEZONE: "Africa/Kampala",
  CURRENCY: "UGX",
  LOCALE: "en-UG",
};

export const getMediaUrl = (path?: string | null) => {
  if (!path) return null;
  if (/^https?:\/\//i.test(path)) return path;
  try {
    return new URL(path.startsWith("/") ? path : `/${path}`, config.API_URL).toString();
  } catch {
    return null;
  }
};

export const validation = {
  PASSWORD_MIN: 8,
  PASSWORD_MAX: 16,
  PHONE_REGEX: /^0[0-9]{9}$/,
  EMAIL_REGEX: /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
  PASSWORD_REGEX:
    /^(?=.{8,16}$)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d])\S+$/,
};

export const routes = {
  // Auth
  LOGIN: "Login",
  REGISTER: "Register",
  FORGOT_PASSWORD: "ForgotPassword",
  RESET_PASSWORD: "ResetPassword",

  // Student
  STUDENT_DASHBOARD: "Dashboard",
  STUDENT_ATTENDANCE: "Attendance",
  STUDENT_GRADES: "Grades",
  STUDENT_PROFILE: "Profile",

  // Admin
  ADMIN_DASHBOARD: "Admin",
  ADMIN_STUDENTS: "Students",
  ADMIN_MODULES: "Modules",
  ADMIN_REPORTS: "Reports",
  ADMIN_SETTINGS: "Settings",

  // Shared
  NOTIFICATIONS: "Notifications",
  ABOUT: "About",
  CONTACT: "Contact",
  FAQ: "FAQ",
  CHANGE_PASSWORD: "ChangePassword",
};
