
import React from 'react';
import { View, Text, StyleSheet } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

export const EmptyState = ({
  icon = 'file-tray-outline',
  title = 'Nothing here',
  message,
}: {
  icon?: string;
  title?: string;
  message?: string;
}) => (
  <View style={styles.container}>
    <Icon name={icon} size={56} color={colors.gray300} />
    <Text style={styles.title}>{title}</Text>
    {message && <Text style={styles.message}>{message}</Text>}
  </View>
);

const styles = StyleSheet.create({
  container: { alignItems: 'center', paddingVertical: 60, paddingHorizontal: 20 },
  title: { fontSize: 16, fontWeight: '700', color: colors.textSecondary, marginTop: 16 },
  message: { fontSize: 13, color: colors.textMuted, marginTop: 6, textAlign: 'center' },
});