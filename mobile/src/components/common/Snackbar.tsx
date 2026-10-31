
import React, { useEffect, useRef } from 'react';
import { Animated, Text, StyleSheet, View } from 'react-native';
import { colors } from '../../constants/colors';

type Props = {
  visible: boolean;
  message: string;
  tone?: 'success' | 'error' | 'warning' | 'info';
  duration?: number;
  onHide?: () => void;
};

export const Snackbar = ({ visible, message, tone = 'info', duration = 3000, onHide }: Props) => {
  const translateY = useRef(new Animated.Value(100)).current;

  useEffect(() => {
    if (visible) {
      Animated.timing(translateY, { toValue: 0, duration: 250, useNativeDriver: true }).start();
      const t = setTimeout(() => {
        Animated.timing(translateY, { toValue: 100, duration: 250, useNativeDriver: true })
          .start(() => onHide?.());
      }, duration);
      return () => clearTimeout(t);
    }
  }, [visible]);

  if (!visible) return null;

  const bg = { success: colors.success, error: colors.danger, warning: colors.warning, info: colors.primary }[tone];

  return (
    <Animated.View style={[styles.container, { transform: [{ translateY }] }]}>
      <View style={[styles.snackbar, { backgroundColor: bg }]}>
        <Text style={styles.text}>{message}</Text>
      </View>
    </Animated.View>
  );
};

const styles = StyleSheet.create({
  container: {
    position: 'absolute', bottom: 0, left: 0, right: 0, padding: 16,
    alignItems: 'center', zIndex: 9999,
  },
  snackbar: { paddingHorizontal: 20, paddingVertical: 14, borderRadius: 12, minWidth: 200, alignItems: 'center' },
  text: { color: '#fff', fontSize: 14, fontWeight: '700' },
});