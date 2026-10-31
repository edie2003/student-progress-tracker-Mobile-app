
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  Pressable, TextInput, Alert, RefreshControl,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const InstructorAssignmentsScreen = () => {
  const { token } = useAuth();
  const [assignments, setAssignments] = useState<any[]>([]);
  const [subjects, setSubjects] = useState<any[]>([]);
  const [classes, setClasses] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [showForm, setShowForm] = useState(false);
  const [form, setForm] = useState({
    title: '', description: '', subject_id: '', class_id: '',
    due_date: '', total_marks: '100', assignment_type: 'homework',
  });

  const load = async () => {
    if (!token) return;
    const [aRes, sRes, cRes] = await Promise.all([
      api.get('assignments', token),
      api.get('subjects', token),
      api.get('classes', token),
    ]);
    if (aRes.success && Array.isArray(aRes.data)) setAssignments(aRes.data);
    if (sRes.success && Array.isArray(sRes.data)) setSubjects(sRes.data);
    if (cRes.success && Array.isArray(cRes.data)) setClasses(cRes.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  const handleCreate = async () => {
    if (!form.title || !form.subject_id || !form.class_id || !form.due_date) {
      Alert.alert('Error', 'Please fill required fields.');
      return;
    }
    const result = await api.post('assignments', {
      ...form,
      subject_id: parseInt(form.subject_id),
      class_id: parseInt(form.class_id),
      total_marks: parseFloat(form.total_marks),
    }, token);

    if (result.success) {
      Alert.alert('Success', 'Assignment created!');
      setShowForm(false);
      setForm({ title: '', description: '', subject_id: '', class_id: '', due_date: '', total_marks: '100', assignment_type: 'homework' });
      load();
    } else {
      Alert.alert('Error', result.message || 'Failed');
    }
  };

  const handleDelete = (id: number, title: string) => {
    Alert.alert('Delete', `Delete "${title}"?`, [
      { text: 'Cancel', style: 'cancel' },
      { text: 'Delete', style: 'destructive', onPress: async () => {
        const r = await api.delete(`assignments&id=${id}`, token);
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
        <Text style={styles.title}>Assignments</Text>
        <Pressable style={styles.addBtn} onPress={() => setShowForm(!showForm)}>
          <Icon name={showForm ? 'close' : 'add'} size={22} color="#fff" />
        </Pressable>
      </View>

      {showForm && (
        <View style={styles.card}>
          <Text style={styles.cardTitle}>New Assignment</Text>
          <TextInput style={styles.input} placeholder="Title" placeholderTextColor={colors.gray500} value={form.title} onChangeText={(v) => setForm({ ...form, title: v })} />
          <TextInput style={[styles.input, { height: 80 }]} multiline placeholder="Description" placeholderTextColor={colors.gray500} value={form.description} onChangeText={(v) => setForm({ ...form, description: v })} />

          <Text style={styles.label}>Subject</Text>
          <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 10 }}>
            {subjects.map((s) => (
              <Pressable key={s.subject_id} style={[styles.chip, String(form.subject_id) === String(s.subject_id) && styles.chipActive]} onPress={() => setForm({ ...form, subject_id: String(s.subject_id) })}>
                <Text style={[styles.chipText, String(form.subject_id) === String(s.subject_id) && styles.chipTextActive]}>{s.subject_name}</Text>
              </Pressable>
            ))}
          </ScrollView>

          <Text style={styles.label}>Class</Text>
          <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 10 }}>
            {classes.map((c) => (
              <Pressable key={c.class_id} style={[styles.chip, String(form.class_id) === String(c.class_id) && styles.chipActive]} onPress={() => setForm({ ...form, class_id: String(c.class_id) })}>
                <Text style={[styles.chipText, String(form.class_id) === String(c.class_id) && styles.chipTextActive]}>{c.class_name}</Text>
              </Pressable>
            ))}
          </ScrollView>

          <TextInput style={styles.input} placeholder="Due date (YYYY-MM-DD)" placeholderTextColor={colors.gray500} value={form.due_date} onChangeText={(v) => setForm({ ...form, due_date: v })} />

          <Pressable style={styles.submitBtn} onPress={handleCreate}>
            <Text style={styles.submitText}>Create Assignment</Text>
          </Pressable>
        </View>
      )}

      <View style={styles.card}>
        <Text style={styles.cardTitle}>All ({assignments.length})</Text>
        {assignments.length === 0 ? (
          <Text style={styles.empty}>No assignments yet.</Text>
        ) : (
          assignments.map((a) => (
            <View key={a.assignment_id} style={styles.assignmentRow}>
              <View style={{ flex: 1 }}>
                <Text style={styles.aTitle}>{a.title}</Text>
                <Text style={styles.aSub}>{a.subject_name} • Due {a.due_date}</Text>
              </View>
              <Pressable onPress={() => handleDelete(a.assignment_id, a.title)}>
                <Icon name="trash-outline" size={20} color={colors.danger} />
              </Pressable>
            </View>
          ))
        )}
      </View>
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
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16 },
  cardTitle: { fontSize: 16, fontWeight: '700', color: colors.text, marginBottom: 12 },
  label: { fontSize: 12, fontWeight: '600', color: colors.textSecondary, marginBottom: 6 },
  input: { backgroundColor: colors.gray50, borderRadius: 10, padding: 12, fontSize: 14, color: colors.text, marginBottom: 10, borderWidth: 1, borderColor: colors.border },
  chip: { paddingHorizontal: 14, paddingVertical: 8, borderRadius: 20, backgroundColor: colors.gray100, marginRight: 8 },
  chipActive: { backgroundColor: colors.primary },
  chipText: { fontSize: 12, fontWeight: '600', color: colors.text },
  chipTextActive: { color: '#fff' },
  submitBtn: { backgroundColor: colors.primary, paddingVertical: 14, borderRadius: 12, alignItems: 'center', marginTop: 8 },
  submitText: { color: '#fff', fontWeight: '700', fontSize: 15 },
  empty: { color: colors.textMuted, fontSize: 13, textAlign: 'center', paddingVertical: 12 },
  assignmentRow: { flexDirection: 'row', alignItems: 'center', paddingVertical: 10, borderBottomWidth: 1, borderBottomColor: colors.border },
  aTitle: { fontSize: 14, fontWeight: '600', color: colors.text },
  aSub: { fontSize: 12, color: colors.textMuted },
});