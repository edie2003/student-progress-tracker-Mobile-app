
import React from 'react';
import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../../constants/colors';

export type Stat = {
  label: string;
  value: string | number;
  tone?: 'primary' | 'success' | 'warning' | 'danger' | 'purple' | 'info';
};

type Props = { stats: Stat[] };

const TONES: Record<string, string> = {
  primary: colors.primary,
  success: colors.success,
  warning: colors.warning,
  danger: colors.danger,
  purple: colors.purple,
  info: colors.info,
};

export const StatGrid = ({ stats }: Props) => (
  <View style={styles.grid}>
    {stats.map((s, i) => (
      <View
        key={i}
        style={[styles.card, { backgroundColor: TONES[s.tone || 'primary'] }]}
      >
        <Text style={styles.label}>{s.label}</Text>
        <Text style={styles.value}>{s.value}</Text>
      </View>
    ))}
  </View>
);

const styles = StyleSheet.create({
  grid: { flexDirection: 'row', flexWrap: 'wrap', gap: 12, marginBottom: 16 },
  card: { flex: 1, minWidth: '45%', padding: 16, borderRadius: 14 },
  label: { color: '#fff', fontSize: 12, fontWeight: '600', opacity: 0.9 },
  value: { color: '#fff', fontSize: 26, fontWeight: '800', marginTop: 4 },
});