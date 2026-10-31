
import React, { useState } from 'react';
import { View, Text, StyleSheet, Pressable, Modal, Platform } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

type Props = {
  label?: string;
  value: string; // YYYY-MM-DD
  onChange: (date: string) => void;
  required?: boolean;
};

export const DatePicker = ({ label, value, onChange, required }: Props) => {
  const [show, setShow] = useState(false);

  const generateDays = () => {
    const days: string[] = [];
    const today = new Date();
    for (let i = -30; i < 365; i++) {
      const d = new Date(today);
      d.setDate(d.getDate() + i);
      days.push(d.toISOString().split('T')[0]);
    }
    return days;
  };

  return (
    <View style={styles.wrapper}>
      {label && (
        <Text style={styles.label}>
          {label}{required ? ' *' : ''}
        </Text>
      )}
      <Pressable style={styles.field} onPress={() => setShow(true)}>
        <Icon name="calendar-outline" size={18} color={colors.textMuted} />
        <Text style={[styles.value, !value && styles.placeholder]}>
          {value || 'Select date'}
        </Text>
      </Pressable>

      <Modal visible={show} transparent animationType="fade" onRequestClose={() => setShow(false)}>
        <Pressable style={styles.overlay} onPress={() => setShow(false)}>
          <View style={styles.sheet}>
            <Text style={styles.sheetTitle}>{label || 'Choose a date'}</Text>
            <View style={styles.daysGrid}>
              {generateDays().slice(0, 60).map((d) => (
                <Pressable
                  key={d}
                  style={[styles.day, d === value && styles.dayActive]}
                  onPress={() => {
                    onChange(d);
                    setShow(false);
                  }}
                >
                  <Text style={[styles.dayText, d === value && styles.dayTextActive]}>
                    {d}
                  </Text>
                </Pressable>
              ))}
            </View>
          </View>
        </Pressable>
      </Modal>
    </View>
  );
};

const styles = StyleSheet.create({
  wrapper: { marginBottom: 12 },
  label: { fontSize: 13, fontWeight: '600', color: colors.text, marginBottom: 6 },
  field: {
    flexDirection: 'row', alignItems: 'center', gap: 8,
    backgroundColor: colors.white, borderWidth: 1.5, borderColor: colors.gray200,
    borderRadius: 12, paddingHorizontal: 14, paddingVertical: 14,
  },
  value: { fontSize: 15, color: colors.text, flex: 1 },
  placeholder: { color: colors.gray500 },
  overlay: { flex: 1, backgroundColor: 'rgba(0,0,0,0.4)', justifyContent: 'center', padding: 20 },
  sheet: { backgroundColor: colors.white, borderRadius: 16, padding: 16, maxHeight: '70%' },
  sheetTitle: { fontSize: 15, fontWeight: '700', color: colors.text, marginBottom: 12 },
  daysGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 6 },
  day: { paddingHorizontal: 10, paddingVertical: 8, borderRadius: 8, backgroundColor: colors.gray100 },
  dayActive: { backgroundColor: colors.primary },
  dayText: { fontSize: 11, color: colors.text },
  dayTextActive: { color: '#fff', fontWeight: '700' },
});