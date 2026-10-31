
import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  ActivityIndicator,
  Pressable,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const NotificationsScreen = () => {
  const { token } = useAuth();
  const [notifications, setNotifications] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchNotifications();
  }, []);

  const fetchNotifications = async () => {
    if (!token) return;
    const result = await api.get('notifications', token);
    if (result.success) {
      setNotifications(result.data?.notifications || []);
    }
    setLoading(false);
  };

  const markAsRead = async (id: number) => {
    const result = await api.put('notifications', { notification_id: id }, token);
    if (result.success) {
      fetchNotifications();
    }
  };

  const markAllRead = async () => {
    const result = await api.put('notifications', { mark_all: true }, token);
    if (result.success) {
      fetchNotifications();
    }
  };

  if (loading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <Text style={styles.title}>Notifications</Text>
        {notifications.some((n) => !n.is_read) && (
          <Pressable onPress={markAllRead}>
            <Text style={styles.markAllText}>Mark all read</Text>
          </Pressable>
        )}
      </View>

      <ScrollView contentContainerStyle={styles.contentContainer} showsVerticalScrollIndicator={false}>
        {notifications.length > 0 ? (
          notifications.map((item) => (
            <Pressable
              key={item.notification_id}
              style={[styles.notificationItem, !item.is_read && styles.unread]}
              onPress={() => markAsRead(item.notification_id)}
            >
              <View style={[styles.iconContainer, { backgroundColor: colors.primary }]}>
                <Icon name="notifications-outline" size={20} color={colors.white} />
              </View>
              <View style={styles.content}>
                <Text style={styles.notifTitle}>{item.title}</Text>
                <Text style={styles.notifMessage}>{item.message}</Text>
                <Text style={styles.notifTime}>{item.created_at}</Text>
              </View>
              {!item.is_read && <View style={styles.unreadDot} />}
            </Pressable>
          ))
        ) : (
          <Text style={styles.emptyText}>No notifications yet.</Text>
        )}
      </ScrollView>
    </View>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  loadingContainer: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  header: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', paddingHorizontal: 16, paddingTop: 16 },
  title: { fontSize: 28, fontWeight: '800', color: colors.text },
  markAllText: { color: colors.primary, fontSize: 14, fontWeight: '600' },
  contentContainer: { padding: 16, paddingBottom: 40 },
  notificationItem: { flexDirection: 'row', alignItems: 'center', backgroundColor: colors.white, borderRadius: 12, padding: 14, marginBottom: 10, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 6, shadowOffset: { width: 0, height: 2 } },
  unread: { borderLeftWidth: 4, borderLeftColor: colors.primary },
  iconContainer: { width: 40, height: 40, borderRadius: 20, justifyContent: 'center', alignItems: 'center', marginRight: 12 },
  content: { flex: 1 },
  notifTitle: { fontSize: 15, fontWeight: '600', color: colors.text },
  notifMessage: { fontSize: 13, color: colors.textMuted, marginTop: 2 },
  notifTime: { fontSize: 11, color: colors.textLight, marginTop: 4 },
  unreadDot: { width: 8, height: 8, borderRadius: 4, backgroundColor: colors.primary, marginLeft: 8 },
  emptyText: { color: colors.textMuted, fontSize: 14, textAlign: 'center', marginTop: 40 },
});