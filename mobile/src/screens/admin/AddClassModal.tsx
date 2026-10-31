
import React, { useState } from 'react';
import { Alert } from 'react-native';
import { Modal } from '../../components/common/Modal';
import { Input } from '../../components/common/input';
import { Button } from '../../components/common/Button';
import { SelectDropdown } from '../../components/common/SelectDropdown';
import { api } from '../../services/api';
import { useAuth } from '../../hooks/useAuth';

type Props = {
  visible: boolean;
  onClose: () => void;
  onSuccess: () => void;
  courses?: any[];
};

export const AddClassModal = ({ visible, onClose, onSuccess, courses = [] }: Props) => {
  const { token } = useAuth();
  const [loading, setLoading] = useState(false);
  const [form, setForm] = useState({
    class_code: '', class_name: '', course_id: '', year_level: 1,
    semester_number: 1, academic_year: new Date().getFullYear() + '/' + (new Date().getFullYear() + 1),
    max_students: '30',
  });

  const submit = async () => {
    if (!form.class_code.trim() || !form.class_name.trim() || !form.course_id) {
      Alert.alert('Error', 'Code, name, and course are required.');
      return;
    }
    setLoading(true);
    const res = await api.post('classes', {
      ...form,
      course_id: parseInt(form.course_id),
      year_level: parseInt(String(form.year_level)),
      semester_number: parseInt(String(form.semester_number)),
      max_students: parseInt(form.max_students),
    }, token);
    setLoading(false);
    if (res.success) {
      Alert.alert('Success', 'Class created.');
      onSuccess();
      onClose();
    } else {
      Alert.alert('Error', res.message || 'Failed to create class.');
    }
  };

  return (
    <Modal
      visible={visible}
      onClose={onClose}
      title="Add New Class"
      footer={
        <>
          <Button title="Cancel" variant="outline" onPress={onClose} style={{ flex: 1 }} />
          <Button title="Create" onPress={submit} loading={loading} style={{ flex: 1 }} />
        </>
      }
    >
      <Input label="Class Code" value={form.class_code} onChangeText={(v) => setForm({ ...form, class_code: v })} placeholder="IT-Y1-S1" />
      <Input label="Class Name" value={form.class_name} onChangeText={(v) => setForm({ ...form, class_name: v })} placeholder="IT Year 1 - Semester 1" />
      <SelectDropdown
        label="Course"
        value={form.course_id}
        options={courses.map((c) => ({ value: c.course_id, label: c.course_name }))}
        onSelect={(v) => setForm({ ...form, course_id: String(v) })}
        placeholder="Select course"
        required
      />
      <SelectDropdown
        label="Year Level"
        value={form.year_level}
        options={[1, 2, 3, 4].map((y) => ({ value: y, label: `Year ${y}` }))}
        onSelect={(v) => setForm({ ...form, year_level: Number(v) })}
      />
      <SelectDropdown
        label="Semester"
        value={form.semester_number}
        options={[1, 2].map((s) => ({ value: s, label: `Semester ${s}` }))}
        onSelect={(v) => setForm({ ...form, semester_number: Number(v) })}
      />
      <Input label="Academic Year" value={form.academic_year} onChangeText={(v) => setForm({ ...form, academic_year: v })} />
      <Input label="Max Students" value={form.max_students} onChangeText={(v) => setForm({ ...form, max_students: v })} keyboardType="numeric" />
    </Modal>
  );
};