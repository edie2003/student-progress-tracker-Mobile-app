
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  Pressable, Alert, RefreshControl,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useNavigation } from '@react-navigation/native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

const TYPES = [
  { key: 'individual', label: 'Individual Student', icon: 'person' },
  { key: 'class', label: 'Class Report', icon: 'people' },
  { key: 'attendance', label: 'Attendance', icon: 'calendar' },
  { key: 'performance', label: 'Performance', icon: 'trending-up' },
];

export const AdminReportsScreen = () => {
  const { token } = useAuth();
  const navigation = useNavigation<any>();
  const [reports, setReports] = useState<any[]>([]);
  const [students, setStudents] = useState<any[]>([]);
  const [classes, setClasses] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const [reportType, setReportType] = useState('individual');
  const [selectedStudent, setSelectedStudent] = useState<string>('');
  const [selectedClass, setSelectedClass] = useState<string>('');

  const load = async () => {
    if (!token) return;
    const [rR, sR, cR] = await Promise.all([
      api.get('reports', token),
      api.get('manage-users&role=student', token),
      api.get('classes', token),
    ]);
    if (rR.success && Array.isArray(rR.data)) setReports(rR.data);
    if (sR.success && Array.isArray(sR.data)) setStudents(sR.data);
    if (cR.success && Array.isArray(cR.data)) setClasses(cR.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  const generate = async () => {
    const payload: any = { report_type: reportType };
    if (reportType === 'individual') {
      if (!selectedStudent) { Alert.alert('Error', 'Select a student.'); return; }
      payload.student_id = parseInt(selectedStudent);
    } else if (reportType === 'class') {
      if (!selectedClass) { Alert.alert('Error', 'Select a class.'); return; }
      payload.class_id = parseInt(selectedClass);
    }

    const res = await api.post('reports', payload, token);
    if (res.success) {
      Alert.alert('Success', 'Report generated!');
      load();
    } else {
      Alert.alert('Error', res.message || 'Failed');
    }
  };

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
    >
      <Text style={styles.title}>Reports</Text>
      <Text style={styles.subtitle}>{reports.length} reports generated</Text>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Generate Report</Text>

        <Text style={styles.label}>Type</Text>
        <View style={styles.typeGrid}>
          {TYPES.map((t) => (
            <Pressable
              key={t.key}
              style={[styles.typeCard, reportType === t.key && styles.typeCardActive]}
              onPress={() => setReportType(t.key)}
            >
              <Icon name={t.icon as any} size={20} color={reportType === t.key ? '#fff' : colors.primary} />
              <Text style={[styles.typeText, reportType === t.key && styles.typeTextActive]}>{t.label}</Text>
            </Pressable>
          ))}
        </View>

        {reportType === 'individual' && (
          <>
            <Text style={styles.label}>Student</Text>
            <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 12 }}>
              {students.map((s) => (
                <Pressable
                  key={s.student_id}
                  style={[styles.chip, String(selectedStudent) === String(s.student_id) && styles.chipActive]}
                  onPress={() => setSelectedStudent(String(s.student_id))}
                >
                  <Text style={[styles.chipText, String(selectedStudent) === String(s.student_id) && styles.chipTextActive]}>
                    {s.full_name}
                  </Text>
                </Pressable>
              ))}
            </ScrollView>
          </>
        )}

        {reportType === 'class' && (
          <>
            <Text style={styles.label}>Class</Text>
            <ScrollView horizontal showsHorizontalScrollIndicator={false} style={{ marginBottom: 12 }}>
              {classes.map((c) => (
                <Pressable
                  key={c.class_id}
                  style={[styles.chip, String(selectedClass) === String(c.class_id) && styles.chipActive]}
                  onPress={() => setSelectedClass(String(c.class_id))}
                >
                  <Text style={[styles.chipText, String(selectedClass) === String(c.class_id) && styles.chipTextActive]}>
                    {c.class_name}
                  </Text>
                </Pressable>
              ))}
            </ScrollView>
          </>
        )}

        <Pressable style={styles.generateBtn} onPress={generate}>
          <Icon name="download" size={18} color="#fff" />
          <Text style={styles.generateText}>Generate Report</Text>
        </Pressable>
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>History ({reports.length})</Text>
        {reports.length === 0 ? (
          <Text style={styles.empty}>No reports yet.</Text>
        ) : (
          reports.slice(0, 20).map((r) => (
            <Pressable
              key={r.report_id}
              style={styles.reportRow}
              onPress={() => navigation.navigate('ReportDetail', { report: r })}
            >
              <Icon name="document-text" size={20} color={colors.primary} />
              <View style={{ flex: 1, marginLeft: 12 }}>
                <Text style={styles.rTitle}>{r.report_type}</Text>
                <Text style={styles.rMeta}>{r.generated_date} • {r.generated_by_name || 'System'}</Text>
              </View>
              <Icon name="chevron-forward" size={18} color={colors.gray400} />
            </Pressable>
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
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 16 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16 },
  cardTitle: { fontSize: 16, fontWeight: '700', color: colors.text, marginBottom: 12 },
  label: { fontSize: 12, fontWeight: '600', color: colors.textSecondary, marginBottom: 8 },
  typeGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 8, marginBottom: 12 },
  typeCard: { flex: 1, minWidth: '45%', alignItems: 'center', padding: 12, borderRadius: 12, backgroundColor: colors.gray50, gap: 4 },
  typeCardActive: { backgroundColor: colors.primary },
  typeText: { fontSize: 12, fontWeight: '600', color: colors.text, textAlign: 'center' },
  typeTextActive: { color: '#fff' },
  chip: { paddingHorizontal: 12, paddingVertical: 8, borderRadius: 16, backgroundColor: colors.gray100, marginRight: 8 },
  chipActive: { backgroundColor: colors.primary },
  chipText: { fontSize: 12, fontWeight: '600', color: colors.text },
  chipTextActive: { color: '#fff' },
  generateBtn: { flexDirection: 'row', gap: 8, backgroundColor: colors.primary, paddingVertical: 14, borderRadius: 12, alignItems: 'center', justifyContent: 'center', marginTop: 8 },
  generateText: { color: '#fff', fontWeight: '700', fontSize: 15 },
  empty: { color: colors.textMuted, fontSize: 13, textAlign: 'center', paddingVertical: 12 },
  reportRow: { flexDirection: 'row', alignItems: 'center', paddingVertical: 12, borderBottomWidth: 1, borderBottomColor: colors.border },
  rTitle: { fontSize: 14, fontWeight: '600', color: colors.text, textTransform: 'capitalize' },
  rMeta: { fontSize: 11, color: colors.textMuted, marginTop: 2 },
});