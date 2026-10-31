
import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  ActivityIndicator,
  TextInput,
  Pressable,
  Alert,
} from 'react-native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const SettingsScreen = () => {
  const { token } = useAuth();
  const [settings, setSettings] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    fetchSettings();
  }, []);

  const fetchSettings = async () => {
    if (!token) return;
    const result = await api.get('settings', token);
    if (result.success) {
      setSettings(Array.isArray(result.data) ? result.data : []);
    }
    setLoading(false);
  };

  const handleSave = async () => {
    setSaving(true);
    let failed = false;
    for (const setting of settings) {
      const result = await api.put('settings', {
        setting_key: setting.setting_key,
        setting_value: setting.setting_value,
      }, token);
      if (!result.success) failed = true;
    }
    setSaving(false);
    Alert.alert(
      failed ? 'Partial Success' : 'Success',
      failed ? 'Some settings failed to save.' : 'All settings saved successfully!'
    );
  };

  const updateSetting = (key: string, value: string) => {
    setSettings((prev) =>
      prev.map((s) => (s.setting_key === key ? { ...s, setting_value: value } : s))
    );
  };

  if (loading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.contentContainer} showsVerticalScrollIndicator={false}>
      <Text style={styles.title}>Settings</Text>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>General Settings</Text>

        {settings.map((setting) => (
          <View key={setting.setting_key}>
            <Text style={styles.label}>
              {setting.setting_key.replace(/_/g, ' ').toUpperCase()}
            </Text>
            <TextInput
              style={styles.input}
              value={String(setting.setting_value)}
              onChangeText={(text) => updateSetting(setting.setting_key, text)}
              keyboardType="numeric"
            />
          </View>
        ))}

        <Pressable style={styles.saveButton} onPress={handleSave} disabled={saving}>
          <Text style={styles.saveButtonText}>
            {saving ? 'Saving...' : 'Save Settings'}
          </Text>
        </Pressable>
      </View>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  contentContainer: { padding: 16, paddingBottom: 40 },
  loadingContainer: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 28, fontWeight: '800', color: colors.text, marginBottom: 16 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 10, shadowOffset: { width: 0, height: 2 } },
  cardTitle: { fontSize: 18, fontWeight: '700', color: colors.text, marginBottom: 12 },
  label: { fontSize: 12, fontWeight: '600', color: colors.textMuted, marginTop: 8, marginBottom: 4, textTransform: 'uppercase' },
  input: { backgroundColor: colors.white, borderColor: colors.gray200, borderWidth: 1.5, borderRadius: 12, padding: 14, fontSize: 16, color: colors.text, marginBottom: 12 },
  saveButton: { backgroundColor: colors.primary, borderRadius: 12, paddingVertical: 14, alignItems: 'center', marginTop: 8 },
  saveButtonText: { color: colors.white, fontSize: 16, fontWeight: '700' },
});