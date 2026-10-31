
import React from 'react';
import { View, Text, StyleSheet, Modal as RNModal, Pressable } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';
import { Button } from './Button';

type Props = {
  visible: boolean;
  title: string;
  message?: string;
  confirmLabel?: string;
  cancelLabel?: string;
  onConfirm: () => void;
  onCancel: () => void;
  destructive?: boolean;
};

export const ConfirmDialog = ({
  visible, title, message, confirmLabel = 'Confirm', cancelLabel = 'Cancel',
  onConfirm, onCancel, destructive,
}: Props) => (
  <RNModal visible={visible} transparent animationType="fade" onRequestClose={onCancel}>
    <Pressable style={styles.overlay} onPress={onCancel}>
      <View style={styles.dialog}>
        <View style={[styles.iconBox, { backgroundColor: destructive ? colors.danger + '20' : colors.primary + '20' }]}>
          <Icon
            name={destructive ? 'warning' : 'help-circle'}
            size={32}
            color={destructive ? colors.danger : colors.primary}
          />
        </View>
        <Text style={styles.title}>{title}</Text>
        {message && <Text style={styles.message}>{message}</Text>}
        <View style={styles.actions}>
          <Button title={cancelLabel} variant="outline" onPress={onCancel} style={{ flex: 1 }} />
          <Button
            title={confirmLabel}
            variant={destructive ? 'danger' : 'primary'}
            onPress={onConfirm}
            style={{ flex: 1 }}
          />
        </View>
      </View>
    </Pressable>
  </RNModal>
);

const styles = StyleSheet.create({
  overlay: { flex: 1, backgroundColor: 'rgba(0,0,0,0.5)', justifyContent: 'center', padding: 24 },
  dialog: { backgroundColor: colors.white, borderRadius: 20, padding: 24, alignItems: 'center' },
  iconBox: { width: 64, height: 64, borderRadius: 32, justifyContent: 'center', alignItems: 'center', marginBottom: 12 },
  title: { fontSize: 18, fontWeight: '800', color: colors.text, textAlign: 'center', marginBottom: 6 },
  message: { fontSize: 14, color: colors.textMuted, textAlign: 'center', marginBottom: 20, lineHeight: 20 },
  actions: { flexDirection: 'row', gap: 10, width: '100%' },
});