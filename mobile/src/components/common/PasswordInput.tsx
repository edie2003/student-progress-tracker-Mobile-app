
import React, { useState } from 'react';
import {
  View,
  TextInput,
  TouchableOpacity,
  StyleSheet,
  TextInputProps,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

interface PasswordInputProps extends TextInputProps {
  error?: string;
}

export const PasswordInput: React.FC<PasswordInputProps> = ({
  error,
  style,
  ...props
}) => {
  const [showPassword, setShowPassword] = useState(false);
  
  return (
    <View style={[styles.container, error && styles.error]}>
      <TextInput
        style={[styles.input, style]}
        secureTextEntry={!showPassword}
        placeholderTextColor={colors.gray500}
        {...props}
      />
      <TouchableOpacity
        style={styles.eyeButton}
        onPress={() => setShowPassword(!showPassword)}
        activeOpacity={0.7}
      >
        <Icon
          name={showPassword ? 'eye-off-outline' : 'eye-outline'}
          size={24}
          color={colors.gray500}
        />
      </TouchableOpacity>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.white,
    borderWidth: 2,
    borderColor: colors.gray200,
    borderRadius: 12,
    paddingHorizontal: 14,
    minHeight: 52,
    marginBottom: 16,
  },
  error: {
    borderColor: colors.danger,
  },
  input: {
    flex: 1,
    fontSize: 16,
    color: colors.text,
    paddingVertical: 12,
    paddingRight: 8,
  },
  eyeButton: {
    padding: 8,
  },
});