import { useState } from 'react';
import { View, Text, TextInput, Pressable, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type SettingsFormProps = {
  settings: Record<string, string>;
  onSave: (settings: Record<string, string>) => void;
  loading?: boolean;
};

export const SettingsForm = ({ settings, onSave, loading }: SettingsFormProps) => {
  const [values, setValues] = useState<Record<string, string>>(settings);

  return (
    <View>
      {Object.entries(values).map(([key, value]) => (
        <View key={key}>
          <Text style={styles.label}>{key.replace(/_/g, ' ').toUpperCase()}</Text>
          <TextInput
            style={styles.input}
            value={value}
            onChangeText={(text: string) => setValues((prev: any) => ({ ...prev, [key]: text }))}
            keyboardType="numeric"
          />
        </View>
      ))}
      <Pressable style={styles.button} onPress={() => onSave(values)} disabled={loading}>
        <Text style={styles.buttonText}>{loading ? 'Saving...' : 'Save Settings'}</Text>
      </Pressable>
    </View>
  );
};

const styles = StyleSheet.create({
  label: {
    color: colors.textLight,
    fontSize: 12,
    fontWeight: '600',
    marginTop: 8,
    marginBottom: 4,
  },
  input: {
    backgroundColor: colors.white,
    borderColor: colors.border,
    borderRadius: 12,
    borderWidth: 1,
    color: colors.text,
    fontSize: 16,
    padding: 14,
    marginBottom: 12,
  },
  button: {
    backgroundColor: colors.primary,
    borderRadius: 10,
    paddingVertical: 14,
    alignItems: 'center',
    marginTop: 8,
  },
  buttonText: { color: colors.white, fontSize: 16, fontWeight: '700' },
});