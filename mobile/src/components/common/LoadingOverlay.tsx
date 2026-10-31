
import React from 'react';
import { View, Text, StyleSheet, ActivityIndicator, Modal } from 'react-native';
import { colors } from '../../constants/colors';

type Props = {
  visible: boolean;
  message?: string;
};

export const LoadingOverlay = ({ visible, message = 'Loading...' }: Props) => (
  <Modal visible={visible} transparent animationType="fade">
    <View style={styles.overlay}>
      <View style={styles.box}>
        <ActivityIndicator size="large" color={colors.primary} />
        <Text style={styles.text}>{message}</Text>
      </View>
    </View>
  </Modal>
);

const styles = StyleSheet.create({
  overlay: { flex: 1, backgroundColor: 'rgba(0,0,0,0.4)', justifyContent: 'center', alignItems: 'center' },
  box: { backgroundColor: colors.white, borderRadius: 16, padding: 24, alignItems: 'center', minWidth: 150 },
  text: { fontSize: 14, color: colors.text, marginTop: 12, fontWeight: '600' },
});