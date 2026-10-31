import { useState } from 'react';
import { View, TextInput, Pressable, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type PasswordInputProps = {
  placeholder: string;
  value: string;
  onChangeText: (text: string) => void;
};

export const PasswordInput = ({ placeholder, value, onChangeText }: PasswordInputProps) => {
  const [showPassword, setShowPassword] = useState(false);

  return (
    <View style={styles.wrapper}>
      <TextInput
        placeholder={placeholder}
        secureTextEntry={!showPassword}
        style={styles.input}
        value={value}
        onChangeText={onChangeText}
      />
      <Pressable style={styles.toggle} onPress={() => setShowPassword(!showPassword)}>
        <Text style={styles.toggleText}>{showPassword ? 'Hide' : 'Show'}</Text>
      </Pressable>
    </View>
  );
};

const styles = StyleSheet.create({
  wrapper: {
    position: 'relative',
    marginBottom: 12,
  },
  input: {
    backgroundColor: '#fff',
    borderColor: colors.border,
    borderRadius: 12,
    borderWidth: 1,
    color: colors.text,
    fontSize: 16,
    padding: 14,
    paddingRight: 70,
  },
  toggle: {
    position: 'absolute',
    right: 12,
    top: 12,
  },
  toggleText: {
    color: colors.primary,
    fontSize: 12,
    fontWeight: '700',
  },
});