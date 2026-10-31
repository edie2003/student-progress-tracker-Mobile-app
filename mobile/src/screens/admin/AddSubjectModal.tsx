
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
  classes?: any[];
};

export const AddSubjectModal = ({ visible, onClose, onSuccess, classes = [] }: Props) => {
  const { token } = useAuth();
  const [loading, setLoading] = useState(false);
  const [form, setForm] = useState({
    subject_code: '', subject_name: '', subject_description: '',
    class_id: '', credits: '3', theory_hours: '30', practical_hours: '30', is_core: 1,
  });

  const submit = async () => {
    if (!form.subject_code.trim() || !form.subject_name.trim() || !form.class_id) {
      Alert.alert('Error', 'Code, name, and class are required.');
      return;
    }
    setLoading(true);
    const res = await api.post('subjects', {
      ...form,
      class_id: parseInt(form.class_id),
      credits: parseInt(form.credits),
      theory_hours: parseInt(form.theory_hours),
      practical_hours: parseInt(form.practical_hours),
    }, token);
    setLoading(false);
    if (res.success) {
      Alert.alert('Success', 'Subject created.');
      onSuccess();
      onClose();
    } else {
      Alert.alert('Error', res.message || 'Failed.');
    }
  };

  return (
    <Modal
      visible={visible}
      onClose={onClose}
      title="Add New Subject"
      footer={
        <>
          <Button title="Cancel" variant="outline" onPress={onClose} style={{ flex: 1 }} />
          <Button title="Create" onPress={submit} loading={loading} style={{ flex: 1 }} />
        </>
      }
    >
      <Input label="Subject Code" value={form.subject_code} onChangeText={(v) => setForm({ ...form, subject_code: v })} placeholder="IT-Y1S1-DB" />
      <Input label="Subject Name" value={form.subject_name} onChangeText={(v) => setForm({ ...form, subject_name: v })} placeholder="Database Fundamentals" />
      <SelectDropdown
        label="Class"
        value={form.class_id}
        options={classes.map((c) => ({ value: c.class_id, label: c.class_name }))}
        onSelect={(v) => setForm({ ...form, class_id: String(v) })}
        placeholder="Select class"
        required
      />
      <Input label="Description" value={form.subject_description} onChangeText={(v) => setForm({ ...form, subject_description: v })} multiline />
      <Input label="Credits" value={form.credits} onChangeText={(v) => setForm({ ...form, credits: v })} keyboardType="numeric" />
      <Input label="Theory Hours" value={form.theory_hours} onChangeText={(v) => setForm({ ...form, theory_hours: v })} keyboardType="numeric" />
      <Input label="Practical Hours" value={form.practical_hours} onChangeText={(v) => setForm({ ...form, practical_hours: v })} keyboardType="numeric" />
      <SelectDropdown
        label="Type"
        value={form.is_core}
        options={[
          { value: 1, label: 'Core' },
          { value: 0, label: 'Elective' },
        ]}
        onSelect={(v) => setForm({ ...form, is_core: Number(v) })}
      />
    </Modal>
  );
};