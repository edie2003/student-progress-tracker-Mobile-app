
import React from 'react';
import { View, Text, TextInput, StyleSheet, TextInputProps, Pressable } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

type Props = TextInputProps & {
  label?: string;
  error?: string;
  rightIcon?: string;
  onRightIconPress?: () => void;
};

export const Input = ({ label, error, rightIcon, onRightIconPress, style, ...rest }: Props) => (
  <View style={{ marginBottom: 12 }}>
    {label && <Text style={styles.label}>{label}</Text>}
    <View style={[styles.wrapper, error && { borderColor: colors.danger }]}>
      <TextInput
        style={[styles.input, style]}
        placeholderTextColor={colors.gray500}
        {...rest}
      />
      {rightIcon && (
        <Pressable style={styles.iconBtn} onPress={onRightIconPress}>
          <Icon name={rightIcon} size={22} color={colors.gray500} />
        </Pressable>
      )}
    </View>
    {error ? <Text style={styles.error}>{error}</Text> : null}
  </View>
);

const styles = StyleSheet.create({
  label: { fontSize: 13, fontWeight: '600', color: colors.text, marginBottom: 6 },
  wrapper: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.white,
    borderWidth: 1.5,
    borderColor: colors.gray200,
    borderRadius: 12,
  },
  input: { flex: 1, padding: 14, fontSize: 15, color: colors.text },
  iconBtn: { padding: 14 },
  error: { color: colors.danger, fontSize: 12, marginTop: 4 },
});