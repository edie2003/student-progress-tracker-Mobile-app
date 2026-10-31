
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  RefreshControl, Pressable, Alert,
} from 'react-native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

const STATUSES = ['present', 'absent', 'late', 'excused'];

export const InstructorAttendanceScreen = () => {
  const { token } = useAuth();
  const [modules, setModules] = useState<any[]>([]);
  const [students, setStudents] = useState<any[]>([]);
  const [selectedModule, setSelectedModule] = useState<any>(null);
  const [attendance, setAttendance] = useState<Record<number, string>>({});
  const [loading, setLoading] = useState(true);
  const [saving, setSaving] = useState(false);

  useEffect(() => {
    (async () => {
      if (!token) return;
      const [mR, sR] = await Promise.all([
        api.get('modules', token),
        api.get('manage-users&role=student', token),
      ]);
      if (mR.success && Array.isArray(mR.data)) {
        setModules(mR.data);
        if (mR.data.length > 0) setSelectedModule(mR.data[0]);
      }
      if (sR.success && Array.isArray(sR.data)) setStudents(sR.data);
      setLoading(false);
    })();
  }, []);

  const setStatus = (studentId: number, status: string) => {
    setAttendance((prev) => ({ ...prev, [studentId]: status }));
  };

  const saveAll = async () => {
    if (!selectedModule) return;
    const entries = Object.entries(attendance);
    if (entries.length === 0) {
      Alert.alert('Error', 'Mark at least one student.');
      return;
    }
    setSaving(true);
    const res = await api.post('attendance&sub=mark', {
      entries: entries.map(([studentId, status]) => ({
        student_id: parseInt(studentId, 10),
        module_id: selectedModule.module_id,
        status,
      })),
      date: new Date().toISOString().split('T')[0],
    }, token);
    setSaving(false);
    if (res.success) {
      Alert.alert('Done', res.message || `${entries.length} attendance records saved.`);
      setAttendance({});
    } else {
      Alert.alert('Error', res.message || 'Unable to save attendance records.');
    }
  };

  if (loading) {
    return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;
  }

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={false} onRefresh={() => {}} />}
    >
      <Text style={styles.title}>Mark Attendance</Text>
      <Text style={styles.subtitle}>Choose a module and mark each student</Text>

      <Text style={styles.sectionLabel}>Module</Text>
      <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 16 }}>
        {modules.map((m) => (
          <Pressable
            key={m.module_id}
            style={[styles.chip, selectedModule?.module_id === m.module_id && styles.chipActive]}
            onPress={() => setSelectedModule(m)}
          >
            <Text style={[styles.chipText, selectedModule?.module_id === m.module_id && styles.chipTextActive]}>
              {m.module_name}
            </Text>
          </Pressable>
        ))}
      </ScrollView>

      <Text style={styles.sectionLabel}>Students</Text>
      {students.map((s) => (
        <View key={s.student_id} style={styles.studentRow}>
          <Text style={styles.studentName}>{s.full_name}</Text>
          <View style={styles.statusRow}>
            {STATUSES.map((st) => (
              <Pressable
                key={st}
                style={[styles.statusBtn, attendance[s.student_id] === st && styles.statusBtnActive]}
                onPress={() => setStatus(s.student_id, st)}
              >
                <Text
                  style={[
                    styles.statusText,
                    attendance[s.student_id] === st && styles.statusTextActive,
                  ]}
                >
                  {st.charAt(0).toUpperCase()}
                </Text>
              </Pressable>
            ))}
          </View>
        </View>
      ))}

      <Pressable
        style={[styles.saveBtn, saving && { opacity: 0.6 }]}
        onPress={saveAll}
        disabled={saving}
      >
        <Text style={styles.saveText}>{saving ? 'Saving...' : `Save ${Object.keys(attendance).length} Records`}</Text>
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
  sectionLabel: { fontSize: 13, fontWeight: '700', color: colors.textSecondary, marginBottom: 8 },
  chip: { paddingHorizontal: 14, paddingVertical: 8, borderRadius: 20, backgroundColor: colors.gray100, marginRight: 8 },
  chipActive: { backgroundColor: colors.primary },
  chipText: { fontSize: 13, fontWeight: '600', color: colors.text },
  chipTextActive: { color: '#fff' },
  studentRow: { backgroundColor: colors.white, borderRadius: 12, padding: 12, marginBottom: 8 },
  studentName: { fontSize: 14, fontWeight: '600', color: colors.text, marginBottom: 8 },
  statusRow: { flexDirection: 'row', gap: 6 },
  statusBtn: { flex: 1, paddingVertical: 8, borderRadius: 8, backgroundColor: colors.gray100, alignItems: 'center' },
  statusBtnActive: { backgroundColor: colors.primary },
  statusText: { fontSize: 12, fontWeight: '700', color: colors.textSecondary },
  statusTextActive: { color: '#fff' },
  saveBtn: { backgroundColor: colors.primary, paddingVertical: 16, borderRadius: 12, alignItems: 'center', marginTop: 16 },
  saveText: { color: '#fff', fontWeight: '700', fontSize: 15 },
});