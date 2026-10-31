import React, { useEffect, useState } from 'react';
import { View, Text, StyleSheet, ScrollView, ViewStyle, Pressable, Alert } from 'react-native';
import { useNavigation } from '@react-navigation/native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../constants/colors';
import { useAuth } from '../hooks/useAuth';
import { api } from '../services/api';

type ScreenContainerProps = {
  title?: string;
  children: React.ReactNode;
  style?: ViewStyle;
  scrollable?: boolean;
  onBack?: () => void;
};

export const ScreenContainer = ({
  title,
  children,
  style,
  scrollable = true,
  onBack,
}: ScreenContainerProps) => {
  const navigation = useNavigation<any>();
  const { token } = useAuth();
  const [unreadCount, setUnreadCount] = useState(0);
  const showBack = onBack || navigation.canGoBack();
  useEffect(() => {
    let mounted = true;
    const loadUnreadCount = async () => {
      if (!token) return;
      const result = await api.get<{ notifications?: Array<{ is_read?: boolean }> }>('notifications', token);
      if (mounted && result.success) {
        setUnreadCount((result.data?.notifications || []).filter((item) => !item.is_read).length);
      }
    };
    loadUnreadCount();
    return () => {
      mounted = false;
    };
  }, [token]);
  const openNotifications = () => {
    const routeNames = navigation.getState?.()?.routeNames || [];
    const parentRouteNames = navigation.getParent?.()?.getState?.()?.routeNames || [];

    if (routeNames.includes('Notifications')) {
      navigation.navigate('Notifications');
    } else if (routeNames.includes('Profile')) {
      navigation.navigate('Profile', { screen: 'Notifications' });
    } else if (routeNames.includes('More')) {
      navigation.navigate('More', { screen: 'Notifications' });
    } else if (parentRouteNames.includes('Notifications')) {
      navigation.getParent().navigate('Notifications');
    } else {
      Alert.alert('Notifications', 'Notifications are not available on this page.');
    }
  };
  const Content = scrollable ? ScrollView : View;
  const contentProps = scrollable ? { showsVerticalScrollIndicator: false } : {};

  return (
    <View style={[styles.container, style]}>
      {title && (
        <View style={styles.header}>
          {showBack && (
            <Pressable
              onPress={onBack || (() => navigation.goBack())}
              style={styles.backButton}
              accessibilityRole="button"
              accessibilityLabel="Go back"
              hitSlop={8}
            >
              <Icon name="arrow-back" size={22} color={colors.text} />
            </Pressable>
          )}
          <Text style={styles.title}>{title}</Text>
          <Pressable
            onPress={openNotifications}
            style={styles.notificationButton}
            accessibilityRole="button"
            accessibilityLabel="Open notifications"
            hitSlop={8}
          >
            <Icon name="notifications-outline" size={23} color={colors.primary} />
            {unreadCount > 0 && (
              <View style={styles.badge}>
                <Text style={styles.badgeText}>{unreadCount > 9 ? '9+' : unreadCount}</Text>
              </View>
            )}
          </Pressable>
        </View>
      )}
      <Content
        style={styles.content}
        contentContainerStyle={styles.contentContainer}
        {...contentProps}
      >
        {children}
      </Content>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: colors.background,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingHorizontal: 16,
    paddingTop: 16,
    paddingBottom: 12,
  },
  backButton: { marginRight: 10, padding: 4 },
  title: {
    flex: 1,
    fontSize: 28,
    fontWeight: '800',
    color: colors.text,
  },
  notificationButton: { padding: 4 },
  badge: { position: 'absolute', right: -3, top: -4, minWidth: 16, height: 16, paddingHorizontal: 3, borderRadius: 8, alignItems: 'center', justifyContent: 'center', backgroundColor: colors.danger },
  badgeText: { color: colors.white, fontSize: 9, fontWeight: '800' },
  content: {
    flex: 1,
  },
  contentContainer: {
    padding: 16,
    paddingBottom: 40,
  },
});