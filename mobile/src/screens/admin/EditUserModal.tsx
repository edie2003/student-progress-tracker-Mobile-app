
import React, { useState, useEffect } from 'react';
import { View, Alert, StyleSheet } from 'react-native';
import { Modal } from '../../components/common/Modal';
import { Input } from '../../components/common/input';
import { Button } from '../../components/common/Button';
import { SelectDropdown } from '../../components/common/SelectDropdown';
import { api } from '../../services/api';
import { useAuth } from '../../hooks/useAuth';

type Props = {
  visible: boolean;
  user: any;
  onClose: () => void;
  onSuccess: () => void;
};

export const EditUserModal = ({ visible, user, onClose, onSuccess }: Props) => {
  const { token } = useAuth();
  const [loading, setLoading] = useState(false);
  const [form, setForm] = useState({
    full_name: '', email: '', phone: '', role: 'student', is_active: 1,
  });

  useEffect(() => {
    if (user) {
      setForm({
        full_name: user.full_name || '',
        email: user.email || '',
        phone: user.phone_number || '',
        role: user.role || 'student',
        is_active: user.is_active ?? 1,
      });
    }
  }, [user]);

  const submit = async () => {
    if (!user) return;
    if (!form.full_name.trim()) {
      Alert.alert('Error', 'Full name is required.');
      return;
    }
    setLoading(true);
    const res = await api.put(
      'manage-users',
      {
        user_id: user.user_id,
        full_name: form.full_name,
        phone_number: form.phone,
        is_active: form.is_active,
      },
      token,
    );
    setLoading(false);
    if (res.success) {
      Alert.alert('Success', 'User updated.');
      onSuccess();
      onClose();
    } else {
      Alert.alert('Error', res.message || 'Update failed.');
    }
  };

  return (
    <Modal
      visible={visible}
      onClose={onClose}
      title={`Edit ${user?.full_name || 'User'}`}
      footer={
        <>
          <Button title="Cancel" variant="outline" onPress={onClose} style={{ flex: 1 }} />
          <Button title="Save Changes" onPress={submit} loading={loading} style={{ flex: 1 }} />
        </>
      }
    >
      <Input
        label="Full Name"
        value={form.full_name}
        onChangeText={(v) => setForm({ ...form, full_name: v })}
      />
      <Input label="Email (cannot be changed)" value={form.email} editable={false} />
      <Input
        label="Phone"
        value={form.phone}
        onChangeText={(v) => setForm({ ...form, phone: v })}
        keyboardType="phone-pad"
      />
      <SelectDropdown
        label="Account Status"
        value={form.is_active}
        options={[
          { value: 1, label: 'Active' },
          { value: 0, label: 'Inactive' },
        ]}
        onSelect={(v) => setForm({ ...form, is_active: Number(v) })}
      />
    </Modal>
  );
};

const styles = StyleSheet.create({});