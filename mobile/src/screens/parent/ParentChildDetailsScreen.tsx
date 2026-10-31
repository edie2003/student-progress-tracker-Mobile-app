import React, { useEffect, useState } from 'react';
import { ActivityIndicator, Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
import { useRoute } from '@react-navigation/native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { ScreenContainer } from '../../components/ScreenContainer';

type Child = { student_id: number; full_name: string; reg_number?: string; course_name?: string };

export const ParentChildDetailsScreen = () => {
  const { token } = useAuth();
  const route = useRoute<any>();
  const child = route.params?.child as Child;
  const [tab, setTab] = useState<'attendance' | 'grades'>('attendance');
  const [data, setData] = useState<any>({ records: [], summary: {}, grades: [], gpa: 0 });
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    let mounted = true;
    const load = async () => {
      if (!token || !child?.student_id) return;
      setLoading(true);
      const [attendance, grades] = await Promise.all([
        api.get(`child-attendance&student_id=${child.student_id}`, token),
        api.get(`child-grades&student_id=${child.student_id}`, token),
      ]);
      if (mounted) {
        setData({
          records: attendance.success ? attendance.data?.records || [] : [],
          summary: attendance.success ? attendance.data?.summary || {} : {},
          grades: grades.success ? grades.data?.grades || [] : [],
          gpa: grades.success ? grades.data?.gpa || 0 : 0,
        });
        setLoading(false);
      }
    };
    load();
    return () => { mounted = false; };
  }, [child?.student_id, token]);

  if (!child) {
    return <ScreenContainer title="Child details"><Text style={styles.empty}>No child selected.</Text></ScreenContainer>;
  }

  return (
    <ScreenContainer title={child.full_name}>
      <Text style={styles.subtitle}>{child.reg_number || 'Student'}{child.course_name ? ` • ${child.course_name}` : ''}</Text>
      <View style={styles.tabs}>
        <Pressable style={[styles.tab, tab === 'attendance' && styles.activeTab]} onPress={() => setTab('attendance')}>
          <Text style={[styles.tabText, tab === 'attendance' && styles.activeTabText]}>Attendance</Text>
        </Pressable>
        <Pressable style={[styles.tab, tab === 'grades' && styles.activeTab]} onPress={() => setTab('grades')}>
          <Text style={[styles.tabText, tab === 'grades' && styles.activeTabText]}>Grades</Text>
        </Pressable>
      </View>
      {loading ? <ActivityIndicator color={colors.primary} /> : tab === 'attendance' ? (
        <>
          <View style={styles.summaryCard}>
            <Text style={styles.summaryLabel}>Attendance rate</Text>
            <Text style={styles.summaryValue}>{data.summary.percentage || 0}%</Text>
            <Text style={styles.summaryMeta}>{data.summary.present || 0} present of {data.summary.total || 0} classes</Text>
          </View>
          <View style={styles.card}>
            {data.records.length ? data.records.map((item: any, index: number) => (
              <View key={`${item.attendance_id || index}`} style={styles.row}>
                <View style={{ flex: 1 }}>
                  <Text style={styles.primaryText}>{item.module_name || 'Class'}</Text>
                  <Text style={styles.secondaryText}>{item.date || 'No date'}</Text>
                </View>
                <Text style={[styles.status, { color: item.status === 'present' ? colors.success : colors.danger }]}>
                  {item.status}
                </Text>
              </View>
            )) : <Text style={styles.empty}>No attendance records.</Text>}
          </View>
        </>
      ) : (
        <>
          <View style={styles.summaryCard}>
            <Text style={styles.summaryLabel}>Current GPA</Text>
            <Text style={styles.summaryValue}>{Number(data.gpa || 0).toFixed(2)}</Text>
            <Text style={styles.summaryMeta}>{data.grades.length} published assessments</Text>
          </View>
          <View style={styles.card}>
            {data.grades.length ? data.grades.map((item: any, index: number) => (
              <View key={`${item.grade_id || index}`} style={styles.row}>
                <View style={{ flex: 1 }}>
                  <Text style={styles.primaryText}>{item.module_name || 'Module'}</Text>
                  <Text style={styles.secondaryText}>{item.assessment_title || item.assessment_type || 'Assessment'}</Text>
                </View>
                <View style={styles.score}>
                  <Text style={styles.scoreText}>{item.percentage || 0}%</Text>
                  <Text style={styles.secondaryText}>{item.letter_grade || '-'}</Text>
                </View>
              </View>
            )) : <Text style={styles.empty}>No grades available.</Text>}
          </View>
        </>
      )}
    </ScreenContainer>
  );
};

const styles = StyleSheet.create({
  subtitle: { color: colors.textMuted, marginBottom: 16 },
  tabs: { flexDirection: 'row', backgroundColor: colors.gray100, borderRadius: 12, padding: 4, marginBottom: 16 },
  tab: { flex: 1, paddingVertical: 10, alignItems: 'center', borderRadius: 9 },
  activeTab: { backgroundColor: colors.primary },
  tabText: { color: colors.textMuted, fontWeight: '700' },
  activeTabText: { color: colors.white },
  summaryCard: { backgroundColor: colors.primary, borderRadius: 16, padding: 20, marginBottom: 16 },
  summaryLabel: { color: colors.white, opacity: 0.85, fontWeight: '600' },
  summaryValue: { color: colors.white, fontSize: 38, fontWeight: '800', marginTop: 4 },
  summaryMeta: { color: colors.white, opacity: 0.85, marginTop: 4 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16 },
  row: { flexDirection: 'row', alignItems: 'center', paddingVertical: 12, borderBottomWidth: 1, borderBottomColor: colors.gray100 },
  primaryText: { color: colors.text, fontWeight: '700' },
  secondaryText: { color: colors.textMuted, fontSize: 12, marginTop: 3 },
  status: { fontWeight: '700', textTransform: 'capitalize' },
  score: { alignItems: 'flex-end' },
  scoreText: { color: colors.primary, fontWeight: '800' },
  empty: { color: colors.textMuted, textAlign: 'center', paddingVertical: 24 },
});
