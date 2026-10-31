
import React from 'react';
import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../../../constants/colors';

interface StatCardProps {
  label: string;
  value: string;
  tone: 'primary' | 'success' | 'warning' | 'danger' | 'info';
}

export const StatCard: React.FC<StatCardProps> = ({ label, value, tone }) => {
  const toneMap: Record<string, { bg: string; text: string }> = {
    primary: { bg: colors.primary, text: colors.white },
    success: { bg: colors.success, text: colors.white },
    warning: { bg: colors.warning, text: colors.white },
    danger: { bg: colors.danger, text: colors.white },
    info: { bg: colors.info, text: colors.white },
  };

  return (
    <View style={[styles.card, { backgroundColor: toneMap[tone].bg }]}>
      <Text style={[styles.label, { color: toneMap[tone].text }]}>{label}</Text>
      <Text style={[styles.value, { color: toneMap[tone].text }]}>{value}</Text>
    </View>
  );
};

const styles = StyleSheet.create({
  card: {
    flex: 1,
    minWidth: '47%',
    padding: 16,
    borderRadius: 12,
  },
  label: {
    fontSize: 12,
    fontWeight: '700',
    letterSpacing: 0.6,
    opacity: 0.9,
    textTransform: 'uppercase',
  },
  value: {
    fontSize: 28,
    fontWeight: '800',
    marginTop: 8,
  },
});