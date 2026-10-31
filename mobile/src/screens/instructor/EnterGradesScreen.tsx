
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  Pressable, TextInput, Alert, RefreshControl,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const EnterGradesScreen = () => {
  const { token } = useAuth();
  const [modules, setModules] = useState<any[]>([]);
  const [students, setStudents] = useState<any[]>([]);
  const [grades, setGrades] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [showForm, setShowForm] = useState(false);

  // Form state
  const [form, setForm] = useState({
    student_id: '', module_id: '', assessment_type: 'quiz',
    assessment_title: '', score: '', total_marks: '100',
  });

  const load = async () => {
    if (!token) return;
    const [modRes, stuRes, gradeRes] = await Promise.all([
      api.get('modules', token),
      api.get('manage-users&role=student', token),
      api.get('grades', token),
    ]);
    if (modRes.success && Array.isArray(modRes.data)) setModules(modRes.data);
    if (stuRes.success && Array.isArray(stuRes.data)) setStudents(stuRes.data);
    if (gradeRes.success) setGrades(gradeRes.data?.grades || []);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  const handleSubmit = async () => {
    if (!form.student_id || !form.module_id || !form.score) {
      Alert.alert('Error', 'Please fill in all required fields.');
      return;
    }
    const result = await api.post('grades', {
      student_id: parseInt(form.student_id),
      module_id: parseInt(form.module_id),
      assessment_type: form.assessment_type,
      assessment_title: form.assessment_title,
      score: parseFloat(form.score),
      total_marks: parseFloat(form.total_marks),
      is_published: 1,
    }, token);

    if (result.success) {
      Alert.alert('Success', 'Grade saved!');
      setShowForm(false);
      setForm({ student_id: '', module_id: '', assessment_type: 'quiz', assessment_title: '', score: '', total_marks: '100' });
      load();
    } else {
      Alert.alert('Error', result.message || 'Save failed');
    }
  };

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
    >
      <View style={styles.headerRow}>
        <Text style={styles.title}>Enter Grades</Text>
        <Pressable style={styles.addBtn} onPress={() => setShowForm(!showForm)}>
          <Icon name={showForm ? 'close' : 'add'} size={22} color="#fff" />
        </Pressable>
      </View>

      {showForm && (
        <View style={styles.card}>
          <Text style={styles.cardTitle}>New Grade</Text>

          <Text style={styles.label}>Student</Text>
          <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 12 }}>
            {students.map((s) => (
              <Pressable
                key={s.student_id}
                style={[styles.chip, String(form.student_id) === String(s.student_id) && styles.chipActive]}
                onPress={() => setForm({ ...form, student_id: String(s.student_id) })}
              >
                <Text style={[styles.chipText, String(form.student_id) === String(s.student_id) && styles.chipTextActive]}>
                  {s.full_name}
                </Text>
              </Pressable>
            ))}
          </ScrollView>

          <Text style={styles.label}>Module</Text>
          <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 12 }}>
            {modules.map((m) => (
              <Pressable
                key={m.module_id}
                style={[styles.chip, String(form.module_id) === String(m.module_id) && styles.chipActive]}
                onPress={() => setForm({ ...form, module_id: String(m.module_id) })}
              >
                <Text style={[styles.chipText, String(form.module_id) === String(m.module_id) && styles.chipTextActive]}>
                  {m.module_name}
                </Text>
              </Pressable>
            ))}
          </ScrollView>

          <Text style={styles.label}>Assessment Type</Text>
          <View style={styles.row}>
            {['quiz', 'exam', 'assignment', 'project'].map((t) => (
              <Pressable
                key={t}
                style={[styles.chip, form.assessment_type === t && styles.chipActive]}
                onPress={() => setForm({ ...form, assessment_type: t })}
              >
                <Text style={[styles.chipText, form.assessment_type === t && styles.chipTextActive]}>{t}</Text>
              </Pressable>
            ))}
          </View>

          <TextInput
            style={styles.input}
            placeholder="Assessment Title"
            placeholderTextColor={colors.gray500}
            value={form.assessment_title}
            onChangeText={(v) => setForm({ ...form, assessment_title: v })}
          />
          <View style={styles.row}>
            <TextInput
              style={[styles.input, { flex: 1 }]}
              placeholder="Score"
              keyboardType="numeric"
              placeholderTextColor={colors.gray500}
              value={form.score}
              onChangeText={(v) => setForm({ ...form, score: v })}
            />
            <TextInput
              style={[styles.input, { flex: 1 }]}
              placeholder="Total"
              keyboardType="numeric"
              placeholderTextColor={colors.gray500}
              value={form.total_marks}
              onChangeText={(v) => setForm({ ...form, total_marks: v })}
            />
          </View>

          <Pressable style={styles.submitBtn} onPress={handleSubmit}>
            <Text style={styles.submitText}>Save Grade</Text>
          </Pressable>
        </View>
      )}

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Recent Grades ({grades.length})</Text>
        {grades.length === 0 ? (
          <Text style={styles.empty}>No grades entered yet.</Text>
        ) : (
          grades.slice(0, 20).map((g) => (
            <View key={g.grade_id} style={styles.gradeRow}>
              <View style={{ flex: 1 }}>
                <Text style={styles.gradeTitle}>{g.student_name || 'Student'}</Text>
                <Text style={styles.gradeSub}>{g.module_name} • {g.assessment_title || g.assessment_type}</Text>
              </View>
              <Text style={styles.gradeScore}>{g.score}/{g.total_marks}</Text>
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
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16, shadowColor: '#000', shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 } },
  cardTitle: { fontSize: 16, fontWeight: '700', color: colors.text, marginBottom: 12 },
  label: { fontSize: 12, fontWeight: '600', color: colors.textSecondary, marginBottom: 6 },
  input: { backgroundColor: colors.gray50, borderRadius: 10, padding: 12, fontSize: 14, color: colors.text, marginBottom: 10, borderWidth: 1, borderColor: colors.border },
  row: { flexDirection: 'row', gap: 8, marginBottom: 10 },
  chip: { paddingHorizontal: 14, paddingVertical: 8, borderRadius: 20, backgroundColor: colors.gray100, marginRight: 8 },
  chipActive: { backgroundColor: colors.primary },
  chipText: { fontSize: 12, fontWeight: '600', color: colors.text },
  chipTextActive: { color: '#fff' },
  submitBtn: { backgroundColor: colors.primary, paddingVertical: 14, borderRadius: 12, alignItems: 'center', marginTop: 8 },
  submitText: { color: '#fff', fontWeight: '700', fontSize: 15 },
  empty: { color: colors.textMuted, fontSize: 13, textAlign: 'center', paddingVertical: 12 },
  gradeRow: { flexDirection: 'row', alignItems: 'center', paddingVertical: 10, borderBottomWidth: 1, borderBottomColor: colors.border },
  gradeTitle: { fontSize: 14, fontWeight: '600', color: colors.text },
  gradeSub: { fontSize: 12, color: colors.textMuted },
  gradeScore: { fontSize: 14, fontWeight: '700', color: colors.primary },
});