
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  TextInput, Pressable, Alert, RefreshControl,
} from 'react-native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const AdminSettingsScreen = () => {
  const { token } = useAuth();
  const [settings, setSettings] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [saving, setSaving] = useState(false);

  const load = async () => {
    if (!token) return;
    const res = await api.get('settings', token);
    if (res.success && Array.isArray(res.data)) setSettings(res.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  const save = async () => {
    setSaving(true);
    let ok = 0;
    for (const s of settings) {
      const res = await api.put('settings', {
        setting_key: s.setting_key,
        setting_value: s.setting_value,
      }, token);
      if (res.success) ok++;
    }
    setSaving(false);
    Alert.alert('Done', `${ok}/${settings.length} settings saved.`);
  };

  const update = (key: string, value: string) => {
    setSettings((prev) => prev.map((s) => s.setting_key === key ? { ...s, setting_value: value } : s));
  };

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
    >
      <Text style={styles.title}>Settings</Text>
      <Text style={styles.subtitle}>{settings.length} settings</Text>

      <View style={styles.card}>
        {settings.map((s) => (
          <View key={s.setting_key} style={styles.row}>
            <Text style={styles.label}>{s.setting_key.replace(/_/g, ' ').toUpperCase()}</Text>
            <TextInput
              style={styles.input}
              value={String(s.setting_value || '')}
              onChangeText={(v) => update(s.setting_key, v)}
              placeholderTextColor={colors.gray500}
            />
          </View>
        ))}
      </View>

      <Pressable style={[styles.saveBtn, saving && { opacity: 0.6 }]} onPress={save} disabled={saving}>
        <Text style={styles.saveText}>{saving ? 'Saving...' : 'Save All Settings'}</Text>
      </Pressable>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 16 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16 },
  row: { marginBottom: 14 },
  label: { fontSize: 11, fontWeight: '700', color: colors.textMuted, marginBottom: 6, textTransform: 'uppercase' },
  input: { backgroundColor: colors.gray50, borderRadius: 10, padding: 12, fontSize: 14, color: colors.text, borderWidth: 1, borderColor: colors.border },
  saveBtn: { backgroundColor: colors.primary, paddingVertical: 16, borderRadius: 12, alignItems: 'center' },
  saveText: { color: '#fff', fontWeight: '700', fontSize: 15 },
});