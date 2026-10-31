
import { useNotification as useNotificationContext } from "../context/NotificationContext";

export const useNotification = () => {
  const context = useNotificationContext();
  return context;
};
