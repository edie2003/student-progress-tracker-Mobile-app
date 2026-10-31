import { useState } from 'react';
import { View, TextInput, Pressable, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type ModuleFormProps = {
  onSubmit: (data: any) => void;
  loading?: boolean;
};

export const ModuleForm = ({ onSubmit, loading }: ModuleFormProps) => {
  const [form, setForm] = useState({
    module_code: '',
    module_name: '',
    course_id: '1',
    instructor_id: '1',
    credits: '3',
    semester: '1',
    description: '',
  });

  return (
    <View>
      <TextInput
        placeholder="Module code"
        style={styles.input}
        value={form.module_code}
        onChangeText={(t) => setForm((p) => ({ ...p, module_code: t }))}
      />
      <TextInput
        placeholder="Module name"
        style={styles.input}
        value={form.module_name}
        onChangeText={(t) => setForm((p) => ({ ...p, module_name: t }))}
      />
      <TextInput
        placeholder="Course ID"
        keyboardType="numeric"
        style={styles.input}
        value={form.course_id}
        onChangeText={(t) => setForm((p) => ({ ...p, course_id: t }))}
      />
      <TextInput
        placeholder="Instructor ID"
        keyboardType="numeric"
        style={styles.input}
        value={form.instructor_id}
        onChangeText={(t) => setForm((p) => ({ ...p, instructor_id: t }))}
      />
      <TextInput
        placeholder="Credits"
        keyboardType="numeric"
        style={styles.input}
        value={form.credits}
        onChangeText={(t) => setForm((p) => ({ ...p, credits: t }))}
      />
      <TextInput
        placeholder="Semester"
        keyboardType="numeric"
        style={styles.input}
        value={form.semester}
        onChangeText={(t) => setForm((p) => ({ ...p, semester: t }))}
      />
      <TextInput
        placeholder="Description"
        style={styles.input}
        value={form.description}
        onChangeText={(t) => setForm((p) => ({ ...p, description: t }))}
      />
      <Pressable
        style={styles.button}
        onPress={() => onSubmit(form)}
        disabled={loading}
      >
        <Text style={styles.buttonText}>{loading ? 'Saving...' : 'Save Module'}</Text>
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