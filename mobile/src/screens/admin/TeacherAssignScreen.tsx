
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  Pressable, Alert, RefreshControl,
} from 'react-native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { Button } from '../../components/common/Button';

export const TeacherAssignScreen = () => {
  const { token } = useAuth();
  const [instructors, setInstructors] = useState<any[]>([]);
  const [classes, setClasses] = useState<any[]>([]);
  const [subjects, setSubjects] = useState<any[]>([]);
  const [selectedInstructor, setSelectedInstructor] = useState<any>(null);
  const [selectedClasses, setSelectedClasses] = useState<number[]>([]);
  const [selectedSubjects, setSelectedSubjects] = useState<number[]>([]);
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);

  const load = async () => {
    if (!token) return;
    const [iR, cR, sR] = await Promise.all([
      api.get('manage-users&role=instructor', token),
      api.get('classes', token),
      api.get('subjects', token),
    ]);
    if (iR.success && Array.isArray(iR.data)) setInstructors(iR.data);
    if (cR.success && Array.isArray(cR.data)) setClasses(cR.data);
    if (sR.success && Array.isArray(sR.data)) setSubjects(sR.data);
    setLoading(false);
  };

  useEffect(() => { load(); }, []);

  const selectInstructor = async (i: any) => {
    setSelectedInstructor(i);
    if (!token || !i.instructor_id) return;
    const res = await api.get(`teacher-assignments&instructor_id=${i.instructor_id}`, token);
    if (res.success && res.data) {
      setSelectedClasses(res.data.class_ids || []);
      setSelectedSubjects(res.data.subject_ids || []);
    }
  };

  const toggleClass = (id: number) => {
    setSelectedClasses((prev) =>
      prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id],
    );
  };

  const toggleSubject = (id: number) => {
    setSelectedSubjects((prev) =>
      prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id],
    );
  };

  const save = async () => {
    if (!selectedInstructor) {
      Alert.alert('Error', 'Select an instructor first.');
      return;
    }
    setSaving(true);
    const [cRes, sRes] = await Promise.all([
      api.post('assign-classes', {
        instructor_id: selectedInstructor.instructor_id,
        class_ids: selectedClasses,
      }, token),
      api.post('assign-subjects', {
        instructor_id: selectedInstructor.instructor_id,
        subject_ids: selectedSubjects,
      }, token),
    ]);
    setSaving(false);
    if (cRes.success && sRes.success) {
      Alert.alert('Success', 'Assignments saved.');
    } else {
      Alert.alert('Error', 'Partial save. Try again.');
    }
  };

  if (loading) {
    return (
      <View style={styles.center}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <Text style={styles.title}>Teacher Assignments</Text>
      <Text style={styles.subtitle}>Assign classes & subjects to instructors</Text>

      <Text style={styles.sectionLabel}>Select Instructor</Text>
      <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 16 }}>
        {instructors.map((i) => (
          <Pressable
            key={i.user_id}
            style={[styles.chip, selectedInstructor?.user_id === i.user_id && styles.chipActive]}
            onPress={() => selectInstructor(i)}
          >
            <Text
              style={[
                styles.chipText,
                selectedInstructor?.user_id === i.user_id && styles.chipTextActive,
              ]}
            >
              {i.full_name}
            </Text>
          </Pressable>
        ))}
      </ScrollView>

      {selectedInstructor && (
        <>
          <Text style={styles.sectionLabel}>Classes ({selectedClasses.length})</Text>
          <View style={styles.grid}>
            {classes.map((c) => {
              const active = selectedClasses.includes(c.class_id);
              return (
                <Pressable
                  key={c.class_id}
                  style={[styles.tile, active && styles.tileActive]}
                  onPress={() => toggleClass(c.class_id)}
                >
                  <Text style={[styles.tileText, active && styles.tileTextActive]}>
                    {c.class_name}
                  </Text>
                </Pressable>
              );
            })}
          </View>

          <Text style={styles.sectionLabel}>Subjects ({selectedSubjects.length})</Text>
          <View style={styles.grid}>
            {subjects.map((s) => {
              const active = selectedSubjects.includes(s.subject_id);
              return (
                <Pressable
                  key={s.subject_id}
                  style={[styles.tile, active && styles.tileActive]}
                  onPress={() => toggleSubject(s.subject_id)}
                >
                  <Text style={[styles.tileText, active && styles.tileTextActive]}>
                    {s.subject_name}
                  </Text>
                </Pressable>
              );
            })}
          </View>

          <Button title="Save Assignments" onPress={save} loading={saving} fullWidth style={{ marginTop: 16 }} />
        </>
      )}
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 20 },
  sectionLabel: { fontSize: 13, fontWeight: '700', color: colors.textSecondary, marginBottom: 8 },
  chip: { paddingHorizontal: 14, paddingVertical: 8, borderRadius: 20, backgroundColor: colors.gray100, marginRight: 8 },
  chipActive: { backgroundColor: colors.primary },
  chipText: { fontSize: 13, fontWeight: '600', color: colors.text },
  chipTextActive: { color: '#fff' },
  grid: { flexDirection: 'row', flexWrap: 'wrap', gap: 8, marginBottom: 16 },
  tile: { paddingHorizontal: 14, paddingVertical: 10, borderRadius: 12, backgroundColor: colors.white, borderWidth: 1.5, borderColor: colors.border },
  tileActive: { backgroundColor: colors.primary, borderColor: colors.primary },
  tileText: { fontSize: 13, color: colors.text },
  tileTextActive: { color: '#fff', fontWeight: '700' },
});