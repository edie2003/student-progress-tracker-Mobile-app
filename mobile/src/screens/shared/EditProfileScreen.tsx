
import React, { useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, Alert, KeyboardAvoidingView, Platform,
} from 'react-native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { Input } from '../../components/common/input';
import { Button } from '../../components/common/Button';

export const EditProfileScreen = ({ navigation }: any) => {
  const { user, refreshUser } = useAuth();
  const [loading, setLoading] = useState(false);
  const [form, setForm] = useState({
    full_name: user?.full_name || '',
    phone_number: user?.phone_number || '',
  });

  const submit = async () => {
    if (!form.full_name.trim()) {
      Alert.alert('Error', 'Full name is required.');
      return;
    }
    setLoading(true);
    const res = await api.put('profile', form);
    setLoading(false);
    if (res.success) {
      await refreshUser();
      Alert.alert('Success', 'Profile updated.');
      navigation.goBack();
    } else {
      Alert.alert('Error', res.message || 'Update failed.');
    }
  };

  return (
    <KeyboardAvoidingView
      style={styles.container}
      behavior={Platform.OS === 'ios' ? 'padding' : undefined}
    >
      <ScrollView contentContainerStyle={styles.content}>
        <View style={styles.card}>
          <Text style={styles.sectionTitle}>Personal Information</Text>
          <Input
            label="Full Name"
            value={form.full_name}
            onChangeText={(v) => setForm({ ...form, full_name: v })}
            placeholder="Your full name"
          />
          <Input
            label="Email (cannot change)"
            value={user?.email || ''}
            editable={false}
          />
          <Input
            label="Phone Number"
            value={form.phone_number}
            onChangeText={(v) => setForm({ ...form, phone_number: v })}
            placeholder="0700000000"
            keyboardType="phone-pad"
          />
          <Input
            label="Username (cannot change)"
            value={user?.username || 'Not set'}
            editable={false}
          />
        </View>

        <Button
          title={loading ? 'Saving...' : 'Save Changes'}
          onPress={submit}
          loading={loading}
          fullWidth
        />
      </ScrollView>
    </KeyboardAvoidingView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  card: {
    backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16,
    shadowColor: '#000', shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 },
  },
  sectionTitle: { fontSize: 13, fontWeight: '700', color: colors.textSecondary, marginBottom: 12, textTransform: 'uppercase' },
});