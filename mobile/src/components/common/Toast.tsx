
import React, { useEffect } from 'react';
import { View, Text, StyleSheet, Animated } from 'react-native';
import { colors } from '../../constants/colors';

type Props = {
  message: string;
  tone?: 'success' | 'error' | 'warning' | 'info';
  onHide?: () => void;
};

export const Toast = ({ message, tone = 'info', onHide }: Props) => {
  const opacity = new Animated.Value(0);
  const bg = {
    success: colors.success,
    error: colors.danger,
    warning: colors.warning,
    info: colors.primary,
  }[tone];

  useEffect(() => {
    Animated.sequence([
      Animated.timing(opacity, { toValue: 1, duration: 200, useNativeDriver: true }),
      Animated.delay(2500),
      Animated.timing(opacity, { toValue: 0, duration: 300, useNativeDriver: true }),
    ]).start(() => onHide?.());
  }, []);

  return (
    <Animated.View style={[styles.toast, { backgroundColor: bg, opacity }]}>
      <Text style={styles.text}>{message}</Text>
    </Animated.View>
  );
};

const styles = StyleSheet.create({
  toast: {
    position: 'absolute', top: 60, right: 16, left: 16,
    padding: 14, borderRadius: 12, zIndex: 9999,
    shadowColor: '#000', shadowOpacity: 0.2, shadowRadius: 12, shadowOffset: { width: 0, height: 4 },
  },
  text: { color: '#fff', fontSize: 14, fontWeight: '600', textAlign: 'center' },
});