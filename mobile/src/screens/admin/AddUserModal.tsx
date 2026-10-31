
import React, { useState } from 'react';
import { View, Text, Alert, StyleSheet } from 'react-native';
import { Modal } from '../../components/common/Modal';
import { Input } from '../../components/common/input';
import { Button } from '../../components/common/Button';
import { SelectDropdown } from '../../components/common/SelectDropdown';
import { api } from '../../services/api';
import { useAuth } from '../../hooks/useAuth';
import { colors } from '../../constants/colors';

type Props = {
  visible: boolean;
  onClose: () => void;
  onSuccess: () => void;
  classes?: any[];
  courses?: any[];
};

export const AddUserModal = ({ visible, onClose, onSuccess, classes = [], courses = [] }: Props) => {
  const { token } = useAuth();
  const [loading, setLoading] = useState(false);
  const [form, setForm] = useState({
    full_name: '', email: '', password: '', phone: '',
    role: 'student', course_id: '', class_id: '',
    guardian_name: '', guardian_contact: '',
    employee_number: '', specialization: '', department_id: 1,
  });

  const reset = () => setForm({
    full_name: '', email: '', password: '', phone: '',
    role: 'student', course_id: '', class_id: '',
    guardian_name: '', guardian_contact: '',
    employee_number: '', specialization: '', department_id: 1,
  });

  const submit = async () => {
    if (!form.full_name.trim() || !form.email.trim() || !form.password.trim()) {
      Alert.alert('Error', 'Name, email and password are required.');
      return;
    }
    if (form.password.length < 8) {
      Alert.alert('Error', 'Password must be at least 8 characters.');
      return;
    }
    setLoading(true);
    const payload: any = { ...form };
    if (form.role === 'student') {
      payload.course_id = form.course_id ? parseInt(form.course_id) : 1;
      payload.class_id = form.class_id ? parseInt(form.class_id) : null;
    }
    const res = await api.post('manage-users', payload, token);
    setLoading(false);
    if (res.success) {
      Alert.alert('Success', `${form.role} created successfully.`);
      reset();
      onSuccess();
      onClose();
    } else {
      Alert.alert('Error', res.message || 'Failed to create user.');
    }
  };

  return (
    <Modal
      visible={visible}
      onClose={onClose}
      title="Add New User"
      footer={
        <>
          <Button title="Cancel" variant="outline" onPress={onClose} style={{ flex: 1 }} />
          <Button title="Create" onPress={submit} loading={loading} style={{ flex: 1 }} />
        </>
      }
    >
      <SelectDropdown
        label="Role"
        value={form.role}
        options={[
          { value: 'student', label: 'Student' },
          { value: 'instructor', label: 'Instructor' },
          { value: 'parent', label: 'Parent' },
          { value: 'admin', label: 'Administrator' },
        ]}
        onSelect={(v) => setForm({ ...form, role: String(v) })}
        required
      />

      <Input
        label="Full Name"
        value={form.full_name}
        onChangeText={(v) => setForm({ ...form, full_name: v })}
        placeholder="John Doe"
      />
      <Input
        label="Email"
        value={form.email}
        onChangeText={(v) => setForm({ ...form, email: v })}
        placeholder="john@example.com"
        keyboardType="email-address"
        autoCapitalize="none"
      />
      <Input
        label="Password"
        value={form.password}
        onChangeText={(v) => setForm({ ...form, password: v })}
        placeholder="Min 8 characters"
        secureTextEntry
      />
      <Input
        label="Phone"
        value={form.phone}
        onChangeText={(v) => setForm({ ...form, phone: v })}
        placeholder="0700000000"
        keyboardType="phone-pad"
      />

      {form.role === 'student' && (
        <>
          {courses.length > 0 && (
            <SelectDropdown
              label="Course"
              value={form.course_id}
              options={courses.map((c) => ({ value: c.course_id, label: c.course_name }))}
              onSelect={(v) => setForm({ ...form, course_id: String(v) })}
              placeholder="Select course"
            />
          )}
          {classes.length > 0 && (
            <SelectDropdown
              label="Class (optional)"
              value={form.class_id}
              options={classes.map((c) => ({ value: c.class_id, label: c.class_name }))}
              onSelect={(v) => setForm({ ...form, class_id: String(v) })}
              placeholder="Enroll later"
            />
          )}
          <Input
            label="Guardian Name"
            value={form.guardian_name}
            onChangeText={(v) => setForm({ ...form, guardian_name: v })}
          />
          <Input
            label="Guardian Contact"
            value={form.guardian_contact}
            onChangeText={(v) => setForm({ ...form, guardian_contact: v })}
            keyboardType="phone-pad"
          />
        </>
      )}

      {form.role === 'instructor' && (
        <>
          <Input
            label="Employee Number (auto if empty)"
            value={form.employee_number}
            onChangeText={(v) => setForm({ ...form, employee_number: v })}
          />
          <Input
            label="Specialization"
            value={form.specialization}
            onChangeText={(v) => setForm({ ...form, specialization: v })}
          />
        </>
      )}
    </Modal>
  );
};

const styles = StyleSheet.create({});