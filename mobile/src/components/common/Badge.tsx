
import React from 'react';
import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../../constants/colors';

type Tone = 'primary' | 'success' | 'warning' | 'danger' | 'info' | 'neutral';

const BG: Record<Tone, string> = {
  primary: colors.primary + '20',
  success: colors.success + '20',
  warning: colors.warning + '20',
  danger: colors.danger + '20',
  info: colors.info + '20',
  neutral: colors.gray200,
};

const FG: Record<Tone, string> = {
  primary: colors.primary,
  success: colors.success,
  warning: colors.warning,
  danger: colors.danger,
  info: colors.info,
  neutral: colors.gray600,
};

export const Badge = ({ text, tone = 'primary' }: { text: string; tone?: Tone }) => (
  <View style={[styles.badge, { backgroundColor: BG[tone] }]}>
    <Text style={[styles.text, { color: FG[tone] }]}>{text.toUpperCase()}</Text>
  </View>
);

const styles = StyleSheet.create({
  badge: { paddingHorizontal: 10, paddingVertical: 4, borderRadius: 12, alignSelf: 'flex-start' },
  text: { fontSize: 10, fontWeight: '700', letterSpacing: 0.3 },
});