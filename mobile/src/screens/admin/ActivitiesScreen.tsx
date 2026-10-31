
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  RefreshControl, Pressable, TextInput, Alert,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

const ICONS: Record<string, string> = {
  academic: 'book',
  sports: 'football',
  arts: 'color-palette',
  workshop: 'construct',
  industrial_visit: 'business',
  extracurricular: 'people',
  other: 'star',
};

export const ActivitiesScreen = () => {
  const { token } = useAuth();
  const [activities, setActivities] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [showForm, setShowForm] = useState(false);
  const [form, setForm] = useState({
    title: '', description: '', activity_type: 'academic',
    location: '', start_date: '', max_participants: '',
  });

  const load = async () => {
    if (!token) return;
    const res = await api.get('activities', token);
    if (res.success && Array.isArray(res.data)) setActivities(res.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  const handleCreate = async () => {
    if (!form.title || !form.activity_type) {
      Alert.alert('Error', 'Title and type required.');
      return;
    }
    const res = await api.post('activities', {
      ...form,
      max_participants: form.max_participants ? parseInt(form.max_participants) : null,
    }, token);
    if (res.success) {
      Alert.alert('Success', 'Activity created!');
      setShowForm(false);
      setForm({ title: '', description: '', activity_type: 'academic', location: '', start_date: '', max_participants: '' });
      load();
    } else {
      Alert.alert('Error', res.message || 'Failed');
    }
  };

  const handleDelete = (id: number, title: string) => {
    Alert.alert('Delete', `Delete "${title}"?`, [
      { text: 'Cancel', style: 'cancel' },
      { text: 'Delete', style: 'destructive', onPress: async () => {
        const r = await api.delete(`activities&id=${id}`, token);
        if (r.success) load();
      }},
    ]);
  };

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
    >
      <View style={styles.headerRow}>
        <Text style={styles.title}>Activities</Text>
        <Pressable style={styles.addBtn} onPress={() => setShowForm(!showForm)}>
          <Icon name={showForm ? 'close' : 'add'} size={22} color="#fff" />
        </Pressable>
      </View>

      {showForm && (
        <View style={styles.card}>
          <Text style={styles.cardTitle}>New Activity</Text>
          <TextInput style={styles.input} placeholder="Title" placeholderTextColor={colors.gray500} value={form.title} onChangeText={(v) => setForm({ ...form, title: v })} />
          <TextInput style={[styles.input, { height: 70 }]} multiline placeholder="Description" placeholderTextColor={colors.gray500} value={form.description} onChangeText={(v) => setForm({ ...form, description: v })} />
          <Text style={styles.label}>Type</Text>
          <View style={styles.chips}>
            {Object.keys(ICONS).map((t) => (
              <Pressable key={t} style={[styles.chip, form.activity_type === t && styles.chipActive]} onPress={() => setForm({ ...form, activity_type: t })}>
                <Text style={[styles.chipText, form.activity_type === t && styles.chipTextActive]}>{t.replace('_', ' ')}</Text>
              </Pressable>
            ))}
          </View>
          <TextInput style={styles.input} placeholder="Location" placeholderTextColor={colors.gray500} value={form.location} onChangeText={(v) => setForm({ ...form, location: v })} />
          <TextInput style={styles.input} placeholder="Start date (YYYY-MM-DD)" placeholderTextColor={colors.gray500} value={form.start_date} onChangeText={(v) => setForm({ ...form, start_date: v })} />
          <Pressable style={styles.submitBtn} onPress={handleCreate}>
            <Text style={styles.submitText}>Create Activity</Text>
          </Pressable>
        </View>
      )}

      {activities.length === 0 ? (
        <Text style={styles.empty}>No activities yet.</Text>
      ) : (
        activities.map((a) => (
          <View key={a.activity_id} style={styles.card}>
            <View style={styles.row}>
              <View style={styles.iconBox}>
                <Icon name={ICONS[a.activity_type] || 'star'} size={20} color={colors.primary} />
              </View>
              <View style={{ flex: 1 }}>
                <Text style={styles.aTitle}>{a.title}</Text>
                <Text style={styles.aMeta}>{a.start_date || 'No date'} • {a.location || 'No location'}</Text>
              </View>
              <Pressable onPress={() => handleDelete(a.activity_id, a.title)}>
                <Icon name="trash-outline" size={20} color={colors.danger} />
              </Pressable>
            </View>
          </View>
        ))
      )}
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  headerRow: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 16 },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  addBtn: { backgroundColor: colors.primary, width: 44, height: 44, borderRadius: 22, justifyContent: 'center', alignItems: 'center' },
  card: { backgroundColor: colors.white, borderRadius: 12, padding: 14, marginBottom: 10 },
  cardTitle: { fontSize: 16, fontWeight: '700', color: colors.text, marginBottom: 12 },
  label: { fontSize: 12, fontWeight: '600', color: colors.textSecondary, marginBottom: 6 },
  input: { backgroundColor: colors.gray50, borderRadius: 10, padding: 12, fontSize: 14, color: colors.text, marginBottom: 10, borderWidth: 1, borderColor: colors.border },
  chips: { flexDirection: 'row', flexWrap: 'wrap', gap: 6, marginBottom: 10 },
  chip: { paddingHorizontal: 10, paddingVertical: 6, borderRadius: 16, backgroundColor: colors.gray100 },
  chipActive: { backgroundColor: colors.primary },
  chipText: { fontSize: 11, fontWeight: '600', color: colors.text },
  chipTextActive: { color: '#fff' },
  submitBtn: { backgroundColor: colors.primary, paddingVertical: 14, borderRadius: 12, alignItems: 'center', marginTop: 8 },
  submitText: { color: '#fff', fontWeight: '700', fontSize: 15 },
  empty: { color: colors.textMuted, fontSize: 14, textAlign: 'center', marginTop: 40 },
  row: { flexDirection: 'row', alignItems: 'center', gap: 12 },
  iconBox: { width: 40, height: 40, borderRadius: 20, backgroundColor: colors.primary + '20', justifyContent: 'center', alignItems: 'center' },
  aTitle: { fontSize: 14, fontWeight: '700', color: colors.text },
  aMeta: { fontSize: 12, color: colors.textMuted },
});