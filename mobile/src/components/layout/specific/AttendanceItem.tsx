
import React from 'react';
import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../../../constants/colors';

interface AttendanceItemProps {
  date: string;
  moduleName: string;
  status: 'present' | 'absent' | 'late' | 'excused';
  checkIn?: string;
  checkOut?: string;
}

export const AttendanceItem: React.FC<AttendanceItemProps> = ({
  date,
  moduleName,
  status,
  checkIn,
  checkOut,
}) => {
  const statusColors = {
    present: colors.success,
    absent: colors.danger,
    late: colors.warning,
    excused: colors.info,
  };

  const statusLabels = {
    present: 'Present',
    absent: 'Absent',
    late: 'Late',
    excused: 'Excused',
  };

  return (
    <View style={styles.container}>
      <Text style={styles.date}>{date}</Text>
      <Text style={styles.module}>{moduleName}</Text>
      <View style={[styles.statusBadge, { backgroundColor: statusColors[status] }]}>
        <Text style={styles.statusText}>{statusLabels[status]}</Text>
      </View>
      <Text style={styles.time}>
        {checkIn || '-'} - {checkOut || '-'}
      </Text>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: colors.border,
    gap: 8,
  },
  date: {
    fontSize: 12,
    color: colors.textSecondary,
    minWidth: 80,
  },
  module: {
    flex: 1,
    fontSize: 14,
    fontWeight: '600',
    color: colors.text,
  },
  statusBadge: {
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 12,
  },
  statusText: {
    color: colors.white,
    fontSize: 11,
    fontWeight: '600',
  },
  time: {
    fontSize: 12,
    color: colors.textMuted,
    minWidth: 60,
    textAlign: 'right',
  },
});