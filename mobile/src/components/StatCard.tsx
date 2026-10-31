import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type StatCardProps = {
  label: string;
  value: string;
  tone?: 'primary' | 'success' | 'warning' | 'danger' | 'info';
};

const toneMap: Record<string, { bg: string; text: string }> = {
  primary: { bg: colors.primary, text: '#fff' },
  success: { bg: colors.success, text: '#fff' },
  warning: { bg: colors.warning, text: '#000' },
  danger: { bg: colors.danger, text: '#fff' },
  info: { bg: colors.info, text: '#000' },
};

export const StatCard = ({ label, value, tone = 'primary' }: StatCardProps) => {
  const { bg, text } = toneMap[tone];

  return (
    <View style={[styles.card, { backgroundColor: bg }]}>
      <Text style={[styles.label, { color: text }]}>{label}</Text>
      <Text style={[styles.value, { color: text }]}>{value}</Text>
    </View>
  );
};

const styles = StyleSheet.create({
  card: {
    borderRadius: 12,
    flex: 1,
    minWidth: '47%',
    padding: 16,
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