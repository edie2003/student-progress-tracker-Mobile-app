import React from 'react';
import {
  View,
  Text,
  TextInput,
  Pressable,
  StyleSheet,
  TextInputProps,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../constants/colors';

type FormInputProps = TextInputProps & {
  label?: string;
  error?: string;
  rightIcon?: string;
  onRightIconPress?: () => void;
};

export const FormInput = ({
  label,
  error,
  rightIcon,
  onRightIconPress,
  style,
  ...props
}: FormInputProps) => {
  return (
    <View style={styles.container}>
      {label ? <Text style={styles.label}>{label}</Text> : null}

      <View style={[styles.inputWrapper, error ? styles.inputWrapperError : null]}>
        <TextInput
          style={[styles.input, style]}
          placeholderTextColor={colors.gray500}
          {...props}
        />

        {/* Optional icon actions support controls such as show/hide password. */}
        {rightIcon ? (
          <Pressable style={styles.iconButton} onPress={onRightIconPress}>
            <Icon name={rightIcon as any} size={22} color={colors.gray500} />
          </Pressable>
        ) : null}
      </View>

      {error ? <Text style={styles.errorText}>{error}</Text> : null}
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    marginBottom: 12,
  },
  label: {
    marginBottom: 8,
    color: colors.textSecondary,
    fontSize: 14,
    fontWeight: '600',
  },
  inputWrapper: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.white,
    borderColor: colors.gray200,
    borderWidth: 1.5,
    borderRadius: 12,
  },
  inputWrapperError: {
    borderColor: colors.danger,
  },
  input: {
    flex: 1,
    paddingHorizontal: 14,
    paddingVertical: 14,
    fontSize: 16,
    color: colors.text,
  },
  iconButton: {
    paddingHorizontal: 12,
    paddingVertical: 14,
  },
  errorText: {
    marginTop: 6,
    color: colors.danger,
    fontSize: 12,
  },
});
