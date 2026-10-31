
import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  ActivityIndicator,
  Pressable,
  RefreshControl,
  Image,
} from 'react-native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { Header } from '../../components/layout/Header';
import { useNavigation } from '@react-navigation/native';
import { getMediaUrl } from '../../constants/config';

type Child = {
  student_id: number;
  full_name: string;
  email: string;
  reg_number: string;
  course_name: string;
  enrollment_date: string;
  relationship: string;
  guardian_name: string;
  profile_pic?: string | null;
  profile_pic_url?: string | null;
};

type AttendanceRecord = {
  date: string;
  module_name: string;
  status: string;
  check_in_time?: string;
  check_out_time?: string;
};

type GradeItem = {
  module_name: string;
  assessment_title: string;
  assessment_type: string;
  score: number;
  total_marks: number;
  percentage: number;
  letter_grade: string;
};

type GradesData = {
  grades: GradeItem[];
  gpa: number;
};

type ChildProgress = {
  metrics?: {
    average_grade_percent?: number | null;
    published_grades?: number;
    assignments?: { total?: number; submitted?: number; outstanding?: number; completion_rate?: number | null };
    overall_progress_score?: number | null;
    progress_status?: string;
  };
  targets?: Array<{ target_id: number; metric_key: string; target_value: number; unit?: string | null; academic_year: string; term?: number | null }>;
  alerts?: Array<{ alert_id: number; severity: string; message: string; created_at: string }>;
  interventions?: Array<{ intervention_id: number; title: string; priority: string; status: string; due_date?: string | null }>;
  comments?: Array<{ comment_id: number; comment_type: string; body: string; created_at: string }>;
};

export const ParentDashboardScreen = () => {
  const { token } = useAuth();
  const navigation = useNavigation<any>();
  const [children, setChildren] = useState<Child[]>([]);
  const [selectedChild, setSelectedChild] = useState<Child | null>(null);
  const [attendance, setAttendance] = useState<AttendanceRecord[]>([]);
  const [attendanceSummary, setAttendanceSummary] = useState<any>({});
  const [grades, setGrades] = useState<GradesData | null>(null);
  const [progress, setProgress] = useState<ChildProgress | null>(null);
  const [progressError, setProgressError] = useState<string | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  useEffect(() => {
    loadChildren();
  }, []);

  const loadChildren = async () => {
    if (!token) return;
    setLoading(true);
    const result = await api.get('children', token);
    if (result.success) {
      setChildren(result.data);
      if (result.data.length > 0) {
        setSelectedChild(result.data[0]);
        await loadChildData(result.data[0].student_id);
      }
    }
    setLoading(false);
  };

  const loadChildData = async (studentId: number) => {
    if (!token) return;
    
    const [attResult, gradeResult, progressResult] = await Promise.all([
      api.get(`child-attendance&student_id=${studentId}`, token),
      api.get<GradesData>(`child-grades&student_id=${studentId}`, token),
      api.get<ChildProgress>(`progress-overview&student_id=${studentId}`, token),
    ]);

    if (attResult.success) {
      setAttendance(attResult.data.records || []);
      setAttendanceSummary(attResult.data.summary || {});
    }
    if (gradeResult.success) {
      setGrades(gradeResult.data || null);
    }
    if (progressResult.success) {
      setProgress(progressResult.data || null);
      setProgressError(null);
    } else {
      setProgressError(progressResult.message || 'Progress details could not be loaded.');
    }
  };

  const onRefresh = async () => {
    setRefreshing(true);
    await loadChildren();
    setRefreshing(false);
  };

  const handleChildSelect = (child: Child) => {
    setSelectedChild(child);
    loadChildData(child.student_id);
  };

  if (loading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  if (children.length === 0) {
    return (
      <View style={styles.emptyContainer}>
        <Text style={styles.emptyIcon}>👨‍👩‍👧</Text>
        <Text style={styles.emptyTitle}>No Children Linked</Text>
        <Text style={styles.emptyText}>
          You haven't linked any children to your account yet.
          Please contact the administrator to link your child.
        </Text>
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <ScrollView
        refreshControl={
          <RefreshControl refreshing={refreshing} onRefresh={onRefresh} />
        }
        showsVerticalScrollIndicator={false}
        contentContainerStyle={styles.contentContainer}
      >
        <Header
          title="Parent Dashboard"
          subtitle="Monitor your child's progress"
          onBack={() => navigation.navigate('Landing')}
          rightIcon="notifications-outline"
          onRightPress={() => navigation.navigate('Notifications')}
        />
        {/* Child Selector */}
        <View style={styles.childSelector}>
          <Text style={styles.selectorLabel}>Select Child:</Text>
          <ScrollView horizontal showsHorizontalScrollIndicator={false} style={styles.childList}>
            {children.map((child) => (
              <Pressable
                key={child.student_id}
                style={[
                  styles.childButton,
                  selectedChild?.student_id === child.student_id && styles.childButtonActive,
                ]}
                onPress={() => handleChildSelect(child)}
              >
                <Text
                  style={[
                    styles.childButtonText,
                    selectedChild?.student_id === child.student_id && styles.childButtonTextActive,
                  ]}
                >
                  {child.full_name}
                </Text>
              </Pressable>
            ))}
          </ScrollView>
        </View>

        {selectedChild && (
          <>
            {/* Child Info */}
            <View style={styles.childInfo}>
              {getMediaUrl(selectedChild.profile_pic_url || selectedChild.profile_pic) ? (
                <Image
                  source={{ uri: `${getMediaUrl(selectedChild.profile_pic_url || selectedChild.profile_pic)}?v=${encodeURIComponent(selectedChild.profile_pic_url || selectedChild.profile_pic || '')}` }}
                  style={styles.childImage}
                />
              ) : null}
              <Text style={styles.childName}>{selectedChild.full_name}</Text>
              <Text style={styles.childDetails}>
                {selectedChild.reg_number} • {selectedChild.course_name}
              </Text>
              <Text style={styles.childDetails}>
                {selectedChild.relationship || 'Parent'} • Enrolled: {selectedChild.enrollment_date}
              </Text>
              <Pressable
                style={styles.detailsButton}
                onPress={() => navigation.navigate('Children', {
                  screen: 'ChildDetails',
                  params: { child: selectedChild },
                })}
              >
                <Text style={styles.detailsButtonText}>View full academic details</Text>
              </Pressable>
            </View>

            {/* Stats */}
            <View style={styles.statsGrid}>
              <View style={[styles.statCard, { backgroundColor: colors.primary }]}>
                <Text style={styles.statLabel}>Attendance</Text>
                <Text style={styles.statValue}>{attendanceSummary.percentage || 0}%</Text>
              </View>
              <View style={[styles.statCard, { backgroundColor: colors.success }]}>
                <Text style={styles.statLabel}>GPA</Text>
                <Text style={styles.statValue}>{(grades?.gpa || 0).toFixed(2)}</Text>
              </View>
              <View style={[styles.statCard, { backgroundColor: colors.warning }]}>
                <Text style={styles.statLabel}>Assessments</Text>
                <Text style={styles.statValue}>{progress?.metrics?.published_grades || 0}</Text>
              </View>
              <View style={[styles.statCard, { backgroundColor: colors.info }]}>
                <Text style={styles.statLabel}>Classes</Text>
                <Text style={styles.statValue}>{attendanceSummary.total || 0}</Text>
              </View>
            </View>

            <View style={styles.card}>
              <Text style={styles.cardTitle}>Progress overview</Text>
              <Text style={styles.progressIntro}>Overall progress combines available attendance (20%), test averages (50%), and assignment completion (30%).</Text>
              <View style={styles.progressMetricRow}>
                <View style={styles.progressMetric}>
                  <Text style={styles.progressMetricLabel}>Overall progress</Text>
                  <Text style={styles.progressMetricValue}>{progress?.metrics?.overall_progress_score == null ? '—' : `${progress.metrics.overall_progress_score}%`}</Text>
                  <Text style={styles.progressMetricDetail}>{progress?.metrics?.progress_status?.replace(/_/g, ' ') || 'Not assessed'}</Text>
                </View>
                <View style={styles.progressMetric}>
                  <Text style={styles.progressMetricLabel}>Average grade</Text>
                  <Text style={styles.progressMetricValue}>{progress?.metrics?.average_grade_percent == null ? '—' : `${progress.metrics.average_grade_percent}%`}</Text>
                </View>
                <View style={styles.progressMetric}>
                  <Text style={styles.progressMetricLabel}>Assignments</Text>
                  <Text style={styles.progressMetricValue}>{progress?.metrics?.assignments ? `${progress.metrics.assignments.submitted || 0}/${progress.metrics.assignments.total || 0}` : '—'}</Text>
                  <Text style={styles.progressMetricDetail}>{progress ? `${progress.metrics?.assignments?.outstanding || 0} overdue and not submitted` : 'Progress unavailable'}</Text>
                </View>
              </View>

              {progressError ? <Text style={styles.progressError}>{progressError}</Text> : null}
              <Text style={styles.progressSectionTitle}>Goals</Text>
              {progress?.targets?.length ? progress.targets.slice(0, 4).map((target) => (
                <View key={target.target_id} style={styles.progressRow}>
                  <Text style={styles.progressRowLabel}>{target.metric_key.replace(/_/g, ' ')}</Text>
                  <Text style={styles.progressRowValue}>{target.target_value}{target.unit ? ` ${target.unit}` : ''}</Text>
                </View>
              )) : <Text style={styles.emptyText}>{progress ? 'No progress goals have been set yet.' : 'Loading progress details…'}</Text>}

              {!!progressError ? null : !!progress?.alerts?.length && (
                <>
                  <Text style={styles.progressSectionTitle}>Needs attention</Text>
                  {progress.alerts.slice(0, 3).map((alert) => (
                    <Text key={alert.alert_id} style={styles.supportNotice}>{alert.message}</Text>
                  ))}
                </>
              )}
              {!!progressError ? null : !!progress?.interventions?.length && (
                <>
                  <Text style={styles.progressSectionTitle}>Current support</Text>
                  {progress.interventions.slice(0, 3).map((item) => (
                    <View key={item.intervention_id} style={styles.progressRow}>
                      <Text style={styles.progressRowLabel}>{item.title}</Text>
                      <Text style={styles.progressRowValue}>{item.status}</Text>
                    </View>
                  ))}
                </>
              )}
              {!!progressError ? null : !!progress?.comments?.length && (
                <>
                  <Text style={styles.progressSectionTitle}>Updates from school</Text>
                  {progress.comments.slice(0, 2).map((comment) => (
                    <Text key={comment.comment_id} style={styles.progressComment}>{comment.body}</Text>
                  ))}
                </>
              )}
            </View>

            {/* Attendance Records */}
            <View style={styles.card}>
              <Text style={styles.cardTitle}>Attendance Records</Text>
              {attendance.length > 0 ? (
                attendance.slice(0, 10).map((item, index) => (
                  <View key={index} style={styles.listItem}>
                    <Text style={styles.listItemTitle}>{item.module_name}</Text>
                    <Text style={styles.listItemSub}>{item.date}</Text>
                    <Text
                      style={[
                        styles.listItemStatus,
                        { color: item.status === 'present' ? colors.success : colors.danger },
                      ]}
                    >
                      {item.status}
                    </Text>
                  </View>
                ))
              ) : (
                <Text style={styles.emptyText}>No attendance records</Text>
              )}
            </View>

            {/* Grades */}
            <View style={styles.card}>
              <Text style={styles.cardTitle}>Grades</Text>
              {grades?.grades && grades.grades.length > 0 ? (
                grades.grades.slice(0, 10).map((item, index) => (
                  <View key={index} style={styles.gradeItem}>
                    <View style={styles.gradeLeft}>
                      <Text style={styles.gradeTitle}>{item.module_name}</Text>
                      <Text style={styles.gradeSub}>
                        {item.assessment_title || item.assessment_type}
                      </Text>
                    </View>
                    <View style={styles.gradeRight}>
                      <Text style={styles.gradeScore}>{item.percentage}%</Text>
                      <Text style={styles.gradeLetter}>{item.letter_grade}</Text>
                    </View>
                  </View>
                ))
              ) : (
                <Text style={styles.emptyText}>No grades available</Text>
              )}
            </View>
          </>
        )}
      </ScrollView>
    </View>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  contentContainer: { padding: 16, paddingBottom: 40 },
  loadingContainer: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  emptyContainer: { flex: 1, justifyContent: 'center', alignItems: 'center', padding: 40 },
  emptyIcon: { fontSize: 64, marginBottom: 16 },
  emptyTitle: { fontSize: 24, fontWeight: '700', color: colors.text, marginBottom: 12 },
  emptyText: { fontSize: 16, color: colors.textMuted, textAlign: 'center', lineHeight: 24 },
  childSelector: { backgroundColor: colors.white, borderRadius: 12, padding: 16, marginBottom: 16, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 10, shadowOffset: { width: 0, height: 2 } },
  selectorLabel: { fontSize: 14, fontWeight: '600', color: colors.text, marginBottom: 8 },
  childList: { flexDirection: 'row' },
  childButton: { paddingHorizontal: 16, paddingVertical: 10, borderRadius: 20, backgroundColor: colors.gray100, marginRight: 8 },
  childButtonActive: { backgroundColor: colors.primary },
  childButtonText: { fontSize: 14, color: colors.text },
  childButtonTextActive: { color: colors.white },
  childInfo: { backgroundColor: colors.white, borderRadius: 12, padding: 16, marginBottom: 16, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 10, shadowOffset: { width: 0, height: 2 } },
  childImage: { width: 64, height: 64, borderRadius: 32, marginBottom: 10 },
  childName: { fontSize: 22, fontWeight: '700', color: colors.text },
  childDetails: { fontSize: 14, color: colors.textMuted, marginTop: 2 },
  detailsButton: { alignSelf: 'flex-start', backgroundColor: colors.primary, borderRadius: 10, paddingHorizontal: 14, paddingVertical: 10, marginTop: 12 },
  detailsButtonText: { color: colors.white, fontWeight: '700', fontSize: 13 },
  statsGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 12, marginBottom: 16 },
  statCard: { flex: 1, minWidth: '45%', padding: 16, borderRadius: 12 },
  statLabel: { color: colors.white, fontSize: 12, fontWeight: '600', opacity: 0.9 },
  statValue: { color: colors.white, fontSize: 28, fontWeight: '800', marginTop: 4 },
  card: { backgroundColor: colors.white, borderRadius: 12, padding: 16, marginBottom: 16, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 10, shadowOffset: { width: 0, height: 2 } },
  cardTitle: { fontSize: 18, fontWeight: '700', color: colors.text, marginBottom: 12 },
  progressIntro: { color: colors.textMuted, fontSize: 12, lineHeight: 18, marginBottom: 12 },
  progressMetricRow: { flexDirection: 'row', gap: 10 },
  progressMetric: { flex: 1, backgroundColor: colors.gray50, borderRadius: 10, padding: 12 },
  progressMetricLabel: { color: colors.textMuted, fontSize: 11, fontWeight: '600' },
  progressMetricValue: { color: colors.primary, fontSize: 21, fontWeight: '800', marginTop: 5 },
  progressMetricDetail: { color: colors.textMuted, fontSize: 10, marginTop: 3 },
  progressSectionTitle: { color: colors.textSecondary, fontSize: 13, fontWeight: '700', marginTop: 14, marginBottom: 6 },
  progressRow: { flexDirection: 'row', justifyContent: 'space-between', gap: 10, paddingVertical: 8, borderBottomWidth: 1, borderBottomColor: colors.gray100 },
  progressRowLabel: { flex: 1, color: colors.text, fontSize: 12, textTransform: 'capitalize' },
  progressRowValue: { color: colors.textSecondary, fontSize: 12, fontWeight: '700' },
  supportNotice: { color: colors.textSecondary, backgroundColor: colors.warning + '18', borderRadius: 8, padding: 10, marginTop: 5, fontSize: 12, lineHeight: 18 },
  progressComment: { color: colors.textSecondary, backgroundColor: colors.gray50, borderRadius: 8, padding: 10, marginTop: 5, fontSize: 12, lineHeight: 18 },
  progressError: { color: colors.danger, fontSize: 12, lineHeight: 18 },
  listItem: { flexDirection: 'row', alignItems: 'center', paddingVertical: 10, borderBottomWidth: 1, borderBottomColor: colors.border },
  listItemTitle: { flex: 1, fontSize: 14, fontWeight: '600', color: colors.text },
  listItemSub: { fontSize: 12, color: colors.textMuted, marginRight: 12 },
  listItemStatus: { fontSize: 12, fontWeight: '600' },
  gradeItem: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', paddingVertical: 10, borderBottomWidth: 1, borderBottomColor: colors.border },
  gradeLeft: { flex: 1 },
  gradeTitle: { fontSize: 14, fontWeight: '600', color: colors.text },
  gradeSub: { fontSize: 12, color: colors.textMuted },
  gradeRight: { alignItems: 'flex-end' },
  gradeScore: { fontSize: 14, fontWeight: '700', color: colors.primary },
  gradeLetter: { fontSize: 12, fontWeight: '700', color: colors.primary },
});