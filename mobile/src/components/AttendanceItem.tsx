import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type AttendanceItemProps = {
  moduleName: string;
  date: string;
  status: string;
};

export const AttendanceItem = ({ moduleName, date, status }: AttendanceItemProps) => {
  const statusColor = status === 'present' ? colors.success : colors.danger;

  return (
    <View style={styles.container}>
      <View style={{ flex: 1 }}>
        <Text style={styles.title}>{moduleName}</Text>
        <Text style={styles.subtitle}>{date}</Text>
      </View>
      <Text style={[styles.status, { color: statusColor }]}>{status}</Text>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    borderBottomColor: colors.border,
    borderBottomWidth: 1,
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 12,
  },
  title: { color: colors.text, fontSize: 15, fontWeight: '700' },
  subtitle: { color: colors.textLight, fontSize: 12, marginTop: 4 },
  status: { fontSize: 12, fontWeight: '700', textTransform: 'capitalize' },
});