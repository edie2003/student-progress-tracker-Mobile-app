
import React, { useEffect, useState, useCallback } from 'react';
import { View, Text, StyleSheet, ActivityIndicator, RefreshControl, ScrollView, Pressable } from 'react-native';
import { useNavigation } from '@react-navigation/native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { Header } from '../../components/layout/Header';

type InstructorProgress = {
  stats?: {
    students?: number;
    students_with_alerts?: number;
    open_alerts?: number;
    open_interventions?: number;
    average_attendance_rate?: number | null;
    average_grade_percent?: number | null;
    average_overall_progress?: number | null;
  };
  students?: Array<{
    student_id: number;
    full_name: string;
    reg_number: string;
    attendance_rate?: number | null;
    average_grade_percent?: number | null;
    alert_count: number;
    intervention_count: number;
    progress_status?: string | null;
    overall_progress_score?: number | null;
  }>;
};

export const InstructorDashboardScreen = () => {
  const { token, user } = useAuth();
  const navigation = useNavigation<any>();
  const [stats, setStats] = useState<any>(null);
  const [progress, setProgress] = useState<InstructorProgress | null>(null);
  const [progressError, setProgressError] = useState<string | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const load = useCallback(async () => {
    if (!token) return;
    const [result, progressResult] = await Promise.all([
      api.get('dashboard', token),
      api.get<InstructorProgress>('progress-overview', token),
    ]);
    if (result.success) setStats(result.data?.stats);
    if (progressResult.success) {
      setProgress(progressResult.data || null);
      setProgressError(null);
    } else {
      setProgressError(progressResult.message || 'Class progress could not be loaded.');
    }
    setLoading(false);
    setRefreshing(false);
  }, [token]);

  useEffect(() => { load(); }, [load]);

  if (loading) {
    return (
      <View style={styles.center}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
    >
      <Header
        title={`Welcome, ${user?.full_name?.split(' ')[0] || 'Instructor'}`}
        subtitle="Here's your teaching overview"
        onBack={() => navigation.navigate('Landing')}
        rightIcon="notifications-outline"
        onRightPress={() => navigation.navigate('More', { screen: 'Notifications' })}
      />

      <View style={styles.grid}>
        <InstructorStatCard label="My Classes" value={stats?.courses || 0} detail="Assigned classes" icon="people" color={colors.primary} onPress={() => navigation.navigate('Classes')} />
        <InstructorStatCard label="Teaching subjects" value={stats?.subjects || 0} detail="Assigned subjects" icon="book" color={colors.success} />
        <InstructorStatCard label="Students" value={progress?.stats?.students ?? stats?.students ?? 0} detail="In assigned classes" icon="school" color={colors.warning} onPress={() => navigation.navigate('Classes', { screen: 'StudentRoster' })} />
        <InstructorStatCard label="Progress alerts" value={progress?.stats?.open_alerts || 0} detail={`${progress?.stats?.open_interventions || 0} active support actions`} icon="alert-circle" color={colors.pink} />
      </View>

      <View style={styles.cardPanel}>
        <Text style={styles.panelTitle}>Class progress overview</Text>
        <Text style={styles.panelDescription}>Cohort indicators use the recorded attendance 20%, published grade average 50%, and assignment completion 30% composite.</Text>
        <View style={styles.overviewGrid}>
          <View style={styles.overviewMetric}>
            <Text style={styles.overviewLabel}>Average attendance</Text>
            <Text style={styles.overviewValue}>{progress?.stats?.average_attendance_rate == null ? '—' : `${progress.stats.average_attendance_rate}%`}</Text>
          </View>
          <View style={styles.overviewMetric}>
            <Text style={styles.overviewLabel}>Average grade</Text>
            <Text style={styles.overviewValue}>{progress?.stats?.average_grade_percent == null ? '—' : `${progress.stats.average_grade_percent}%`}</Text>
          </View>
          <View style={styles.overviewMetric}>
            <Text style={styles.overviewLabel}>Overall progress</Text>
            <Text style={styles.overviewValue}>{progress?.stats?.average_overall_progress == null ? '—' : `${progress.stats.average_overall_progress}%`}</Text>
          </View>
          <View style={styles.overviewMetric}>
            <Text style={styles.overviewLabel}>Students with alerts</Text>
            <Text style={styles.overviewValue}>{progress?.stats?.students_with_alerts || 0}</Text>
          </View>
        </View>
      </View>

      <View style={styles.cardPanel}>
        <Text style={styles.panelTitle}>Students needing follow-up</Text>
        {progressError ? (
          <Text style={styles.panelDescription}>{progressError}</Text>
        ) : progress?.students?.filter((student) => student.alert_count > 0 || student.intervention_count > 0).length ? (
          progress.students
            .filter((student) => student.alert_count > 0 || student.intervention_count > 0)
            .slice(0, 8)
            .map((student) => (
              <View key={student.student_id} style={styles.studentRow}>
                <View style={styles.studentBadge}><Icon name="person" size={16} color={colors.primary} /></View>
                <View style={styles.studentDetails}>
                  <Text style={styles.studentName}>{student.full_name}</Text>
                  <Text style={styles.studentMeta}>{student.reg_number} · {student.overall_progress_score == null ? 'Not assessed' : `${student.overall_progress_score}% progress`} · {student.alert_count} alert(s)</Text>
                </View>
              </View>
            ))
        ) : (
          <Text style={styles.panelDescription}>No open alerts or support actions for your assigned students.</Text>
        )}
      </View>

      <View style={styles.cardPanel}>
        <Text style={styles.panelTitle}>Teaching Tools</Text>
        <Pressable style={styles.actionRow} onPress={() => navigation.navigate('Classes')}>
          <Icon name="people-outline" size={20} color={colors.primary} />
          <Text style={styles.actionText}>Manage classes</Text>
          <Icon name="chevron-forward" size={18} color={colors.gray400} />
        </Pressable>
        <Pressable style={styles.actionRow} onPress={() => navigation.navigate('Assignments')}>
          <Icon name="clipboard-outline" size={20} color={colors.primary} />
          <Text style={styles.actionText}>Assignment overview</Text>
          <Icon name="chevron-forward" size={18} color={colors.gray400} />
        </Pressable>
        <Pressable style={styles.actionRow} onPress={() => navigation.navigate('More', { screen: 'Activities' })}>
          <Icon name="sparkles-outline" size={20} color={colors.primary} />
          <Text style={styles.actionText}>Activities</Text>
          <Icon name="chevron-forward" size={18} color={colors.gray400} />
        </Pressable>
      </View>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 24, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 16 },
  grid: { flexDirection: 'row', flexWrap: 'wrap', gap: 12 },
  card: { flex: 1, minWidth: '45%', padding: 16, borderRadius: 14, gap: 4, backgroundColor: colors.white, borderWidth: 1, borderColor: colors.border, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 }, elevation: 1 },
  label: { color: colors.textMuted, fontSize: 12, fontWeight: '600' },
  value: { color: colors.text, fontSize: 26, fontWeight: '800' },
  statTop: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'flex-start' },
  statIcon: { width: 40, height: 40, borderRadius: 12, alignItems: 'center', justifyContent: 'center' },
  statDetail: { fontSize: 11, fontWeight: '600', marginTop: 12 },
  cardPanel: {
    backgroundColor: colors.white,
    borderRadius: 16,
    padding: 16,
    marginTop: 16,
    shadowColor: colors.black,
    shadowOpacity: 0.04,
    shadowRadius: 10,
    shadowOffset: { width: 0, height: 2 },
  },
  panelTitle: { fontSize: 18, fontWeight: '700', color: colors.text, marginBottom: 12 },
  panelDescription: { color: colors.textMuted, fontSize: 12, lineHeight: 18, marginBottom: 10 },
  overviewGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 10 },
  overviewMetric: { flexGrow: 1, flexBasis: '30%', minWidth: '30%', backgroundColor: colors.gray50, borderRadius: 12, padding: 12 },
  overviewLabel: { color: colors.textMuted, fontSize: 10, fontWeight: '600' },
  overviewValue: { color: colors.text, fontSize: 21, fontWeight: '800', marginTop: 5 },
  studentRow: { flexDirection: 'row', alignItems: 'center', gap: 10, paddingVertical: 10, borderBottomWidth: 1, borderBottomColor: colors.border },
  studentBadge: { width: 34, height: 34, borderRadius: 11, backgroundColor: colors.primary + '18', justifyContent: 'center', alignItems: 'center' },
  studentDetails: { flex: 1 },
  studentName: { fontSize: 13, fontWeight: '700', color: colors.text },
  studentMeta: { fontSize: 10, color: colors.textMuted, marginTop: 3 },
  actionRow: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: colors.border,
    gap: 12,
  },
  actionText: { flex: 1, fontSize: 14, fontWeight: '600', color: colors.text },
});

const InstructorStatCard = ({
  label,
  value,
  detail,
  icon,
  color,
  onPress,
}: {
  label: string;
  value: number;
  detail: string;
  icon: string;
  color: string;
  onPress?: () => void;
}) => (
  <Pressable style={styles.card} onPress={onPress} disabled={!onPress}>
    <View style={styles.statTop}>
      <View>
        <Text style={styles.label}>{label}</Text>
        <Text style={styles.value}>{value}</Text>
      </View>
      <View style={[styles.statIcon, { backgroundColor: `${color}20` }]}>
        <Icon name={icon} size={22} color={color} />
      </View>
    </View>
    <Text style={[styles.statDetail, { color }]}>{detail}</Text>
  </Pressable>
);