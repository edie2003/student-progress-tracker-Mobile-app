
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  Pressable, Alert, RefreshControl,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { Button } from '../../components/common/Button';
import { SelectDropdown } from '../../components/common/SelectDropdown';

export const BulkEnrollScreen = () => {
  const { token } = useAuth();
  const [students, setStudents] = useState<any[]>([]);
  const [classes, setClasses] = useState<any[]>([]);
  const [selected, setSelected] = useState<number[]>([]);
  const [selectedClass, setSelectedClass] = useState<string>('');
  const [loading, setLoading] = useState(true);
  const [enrolling, setEnrolling] = useState(false);

  const load = async () => {
    if (!token) return;
    const [sR, cR] = await Promise.all([
      api.get('manage-users&role=student', token),
      api.get('classes', token),
    ]);
    if (sR.success && Array.isArray(sR.data)) {
      // only show students without class
      setStudents(sR.data.filter((s: any) => !s.class_id));
    }
    if (cR.success && Array.isArray(cR.data)) setClasses(cR.data);
    setLoading(false);
  };

  useEffect(() => { load(); }, []);

  const toggle = (id: number) => {
    setSelected((prev) => (prev.includes(id) ? prev.filter((x) => x !== id) : [...prev, id]));
  };

  const enrollAll = async () => {
    if (selected.length === 0) {
      Alert.alert('Error', 'Select at least one student.');
      return;
    }
    if (!selectedClass) {
      Alert.alert('Error', 'Select a class.');
      return;
    }
    setEnrolling(true);
    let ok = 0;
    for (const sid of selected) {
      const res = await api.post('enroll-student', {
        student_id: sid,
        class_id: parseInt(selectedClass),
      }, token);
      if (res.success) ok++;
    }
    setEnrolling(false);
    Alert.alert('Done', `${ok}/${selected.length} enrolled.`);
    setSelected([]);
    setSelectedClass('');
    load();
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
      <Text style={styles.title}>Bulk Enroll Students</Text>
      <Text style={styles.subtitle}>{students.length} unenrolled students</Text>

      {classes.length > 0 && (
        <SelectDropdown
          label="Target Class"
          value={selectedClass}
          options={classes.map((c) => ({ value: c.class_id, label: c.class_name }))}
          onSelect={(v) => setSelectedClass(String(v))}
          placeholder="Select class"
          required
        />
      )}

      <Text style={styles.sectionLabel}>
        Select Students ({selected.length}/{students.length})
      </Text>

      {students.length === 0 ? (
        <Text style={styles.empty}>All students are already enrolled.</Text>
      ) : (
        students.map((s) => {
          const active = selected.includes(s.student_id);
          return (
            <Pressable
              key={s.student_id}
              style={[styles.row, active && styles.rowActive]}
              onPress={() => toggle(s.student_id)}
            >
              <View style={[styles.checkbox, active && styles.checkboxActive]}>
                {active && <Icon name="checkmark" size={16} color="#fff" />}
              </View>
              <View style={{ flex: 1 }}>
                <Text style={styles.name}>{s.full_name}</Text>
                <Text style={styles.meta}>{s.reg_number || 'No reg'} • {s.course_name || 'No course'}</Text>
              </View>
            </Pressable>
          );
        })
      )}

      {students.length > 0 && (
        <Button
          title={`Enroll ${selected.length} Student(s)`}
          onPress={enrollAll}
          loading={enrolling}
          fullWidth
          style={{ marginTop: 16 }}
        />
      )}
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 16 },
  sectionLabel: { fontSize: 13, fontWeight: '700', color: colors.textSecondary, marginBottom: 8, marginTop: 8 },
  empty: { color: colors.textMuted, fontSize: 14, textAlign: 'center', paddingVertical: 40 },
  row: { flexDirection: 'row', alignItems: 'center', backgroundColor: colors.white, borderRadius: 12, padding: 14, marginBottom: 8, borderWidth: 1.5, borderColor: colors.border },
  rowActive: { borderColor: colors.primary, backgroundColor: colors.primary + '08' },
  checkbox: { width: 24, height: 24, borderRadius: 12, borderWidth: 2, borderColor: colors.gray300, marginRight: 12, justifyContent: 'center', alignItems: 'center' },
  checkboxActive: { backgroundColor: colors.primary, borderColor: colors.primary },
  name: { fontSize: 14, fontWeight: '700', color: colors.text },
  meta: { fontSize: 12, color: colors.textMuted },
});