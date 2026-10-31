
import React, { useEffect, useState } from 'react';
import { View, Text, StyleSheet, Pressable } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';

export type HeaderProps = {
  title: string;
  subtitle?: string;
  onBack?: () => void;
  rightIcon?: string;
  onRightPress?: () => void;
  testID?: string;
};

export const Header = ({ title, subtitle, onBack, rightIcon, onRightPress, testID }: HeaderProps) => (
  <HeaderContent
    title={title}
    subtitle={subtitle}
    onBack={onBack}
    rightIcon={rightIcon}
    onRightPress={onRightPress}
    testID={testID}
  />
);

const HeaderContent = ({ title, subtitle, onBack, rightIcon, onRightPress, testID }: HeaderProps) => {
  const { token } = useAuth();
  const [unreadCount, setUnreadCount] = useState(0);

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

  return (
    <View style={styles.header} testID={testID}>
      <View style={styles.row}>
        {onBack && (
          <Pressable onPress={onBack} style={styles.backBtn}>
            <Icon name="arrow-back" size={22} color={colors.text} />
          </Pressable>
        )}
        <View style={{ flex: 1 }}>
          <Text style={styles.title}>{title}</Text>
          {subtitle && <Text style={styles.subtitle}>{subtitle}</Text>}
        </View>
        {rightIcon && (
          <Pressable onPress={onRightPress} style={styles.iconBtn} accessibilityLabel="Open notifications">
            <Icon name={rightIcon} size={22} color={colors.primary} />
            {unreadCount > 0 && <View style={styles.badge}><Text style={styles.badgeText}>{unreadCount > 9 ? '9+' : unreadCount}</Text></View>}
          </Pressable>
        )}
      </View>
    </View>
  );
};

const styles = StyleSheet.create({
  header: { paddingHorizontal: 16, paddingVertical: 12, backgroundColor: colors.white, borderBottomWidth: 1, borderBottomColor: colors.border },
  row: { flexDirection: 'row', alignItems: 'center' },
  backBtn: { marginRight: 12, padding: 4 },
  iconBtn: { padding: 4 },
  badge: { position: 'absolute', right: -3, top: -4, minWidth: 16, height: 16, paddingHorizontal: 3, borderRadius: 8, alignItems: 'center', justifyContent: 'center', backgroundColor: colors.danger },
  badgeText: { color: colors.white, fontSize: 9, fontWeight: '800' },
  title: { fontSize: 22, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 13, color: colors.textMuted, marginTop: 2 },
});