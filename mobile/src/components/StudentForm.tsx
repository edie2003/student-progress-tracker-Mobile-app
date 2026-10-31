import { useState } from 'react';
import { View, TextInput, Pressable, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type StudentFormProps = {
  onSubmit: (data: any) => void;
  loading?: boolean;
};

export const StudentForm = ({ onSubmit, loading }: StudentFormProps) => {
  const [form, setForm] = useState({
    full_name: '',
    email: '',
    password: '',
    phone: '',
    course_id: '1',
    guardian_name: '',
    guardian_contact: '',
    date_of_birth: '',
    address: '',
  });

  return (
    <View>
      <TextInput
        placeholder="Full name"
        style={styles.input}
        value={form.full_name}
        onChangeText={(t) => setForm((p) => ({ ...p, full_name: t }))}
      />
      <TextInput
        placeholder="Email"
        keyboardType="email-address"
        style={styles.input}
        value={form.email}
        onChangeText={(t) => setForm((p) => ({ ...p, email: t }))}
      />
      <TextInput
        placeholder="Password"
        secureTextEntry
        style={styles.input}
        value={form.password}
        onChangeText={(t) => setForm((p) => ({ ...p, password: t }))}
      />
      <TextInput
        placeholder="Phone"
        style={styles.input}
        value={form.phone}
        onChangeText={(t) => setForm((p) => ({ ...p, phone: t }))}
      />
      <TextInput
        placeholder="Guardian name"
        style={styles.input}
        value={form.guardian_name}
        onChangeText={(t) => setForm((p) => ({ ...p, guardian_name: t }))}
      />
      <TextInput
        placeholder="Guardian contact"
        style={styles.input}
        value={form.guardian_contact}
        onChangeText={(t) => setForm((p) => ({ ...p, guardian_contact: t }))}
      />
      <Pressable
        style={styles.button}
        onPress={() => onSubmit(form)}
        disabled={loading}
      >
        <Text style={styles.buttonText}>{loading ? 'Saving...' : 'Save Student'}</Text>
      </Pressable>
    </View>
  );
};

const styles = StyleSheet.create({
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
  },
  buttonText: { color: colors.white, fontSize: 16, fontWeight: '700' },
});