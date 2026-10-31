
import React, { useState } from 'react';
import {
  View, Text, StyleSheet, Pressable, ScrollView, Modal as RNModal,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

type Option = { value: string | number; label: string };

type Props = {
  label?: string;
  value?: string | number | null;
  options: Option[];
  onSelect: (value: string | number) => void;
  placeholder?: string;
  required?: boolean;
};

export const SelectDropdown = ({
  label, value, options, onSelect, placeholder = 'Select...', required,
}: Props) => {
  const [open, setOpen] = useState(false);
  const selected = options.find((o) => String(o.value) === String(value));

  return (
    <View style={styles.wrapper}>
      {label && (
        <Text style={styles.label}>
          {label}{required ? ' *' : ''}
        </Text>
      )}
      <Pressable style={styles.field} onPress={() => setOpen(true)}>
        <Text style={[styles.value, !selected && styles.placeholder]}>
          {selected ? selected.label : placeholder}
        </Text>
        <Icon name="chevron-down" size={20} color={colors.textMuted} />
      </Pressable>

      <RNModal visible={open} transparent animationType="fade" onRequestClose={() => setOpen(false)}>
        <Pressable style={styles.overlay} onPress={() => setOpen(false)}>
          <View style={styles.sheet}>
            <Text style={styles.sheetTitle}>{label || 'Choose an option'}</Text>
            <ScrollView style={{ maxHeight: 400 }}>
              {options.map((o) => (
                <Pressable
                  key={String(o.value)}
                  style={[styles.option, String(o.value) === String(value) && styles.optionActive]}
                  onPress={() => {
                    onSelect(o.value);
                    setOpen(false);
                  }}
                >
                  <Text style={[styles.optionText, String(o.value) === String(value) && styles.optionTextActive]}>
                    {o.label}
                  </Text>
                  {String(o.value) === String(value) && (
                    <Icon name="checkmark" size={20} color={colors.primary} />
                  )}
                </Pressable>
              ))}
            </ScrollView>
          </View>
        </Pressable>
      </RNModal>
    </View>
  );
};

const styles = StyleSheet.create({
  wrapper: { marginBottom: 12 },
  label: { fontSize: 13, fontWeight: '600', color: colors.text, marginBottom: 6 },
  field: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    backgroundColor: colors.white,
    borderWidth: 1.5,
    borderColor: colors.gray200,
    borderRadius: 12,
    paddingHorizontal: 14,
    paddingVertical: 14,
  },
  value: { fontSize: 15, color: colors.text, flex: 1 },
  placeholder: { color: colors.gray500 },
  overlay: {
    flex: 1,
    backgroundColor: 'rgba(0,0,0,0.4)',
    justifyContent: 'center',
    padding: 20,
  },
  sheet: {
    backgroundColor: colors.white,
    borderRadius: 16,
    padding: 12,
    maxHeight: '80%',
  },
  sheetTitle: {
    fontSize: 15,
    fontWeight: '700',
    color: colors.text,
    marginBottom: 12,
    paddingHorizontal: 8,
  },
  option: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingHorizontal: 12,
    paddingVertical: 14,
    borderRadius: 10,
  },
  optionActive: { backgroundColor: colors.primary + '10' },
  optionText: { fontSize: 15, color: colors.text },
  optionTextActive: { color: colors.primary, fontWeight: '700' },
});