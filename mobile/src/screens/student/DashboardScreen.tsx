import React, { useCallback, useEffect, useMemo, useState } from 'react';
import { Dimensions, Pressable, RefreshControl, ScrollView, StyleSheet, Text, View } from 'react-native';
import { useFocusEffect, useNavigation } from '@react-navigation/native';
import Icon from 'react-native-vector-icons/Ionicons';
import { LineChart } from 'react-native-chart-kit';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { LoadingSpinner } from '../../components/LoadingSpinner';
import { ChartCard } from '../../components/common/ChartCard';
import { ProfileAvatar } from '../../components/common/ProfileAvatar';

type DashboardData = {
  stats?: {
    attendance?: number;
    present_count?: number;
    total_classes?: number;
    gpa?: number;
    total_grades?: number;
    modules?: number;
    courses?: number;
    subjects?: number;
    notifications?: number;
    student_info?: {
      full_name?: string;
      reg_number?: string;
      course_name?: string;
      class_name?: string;
      enrollment_date?: string;
      enrollment_status?: string;
    };
    performance_trend?: Array<{ label?: string; value?: number }>;
  };
  activities?: Array<{
    module_name?: string;
    date?: string;
    status?: string;
    check_in_time?: string;
  }>;
};

type Assignment = {
  assignment_id?: number;
  title?: string;
  subject_name?: string;
  module_name?: string;
  due_date?: string;
};

type ProgressOverview = {
  metrics?: {
    attendance_rate?: number | null;
    average_grade_percent?: number | null;
    gpa?: number | null;
    published_grades?: number;
    attendance?: { total?: number; present?: number; absent?: number; late?: number; excused?: number };
    assignments?: { total?: number; submitted?: number; outstanding?: number; completion_rate?: number | null };
    overall_progress_score?: number | null;
    progress_status?: string;
    calculation_weights?: { attendance?: number; tests?: number; assignments?: number };
  };
  trend?: Array<{ label?: string; score?: number | null }>;
  targets?: Array<{ target_id: number; metric_key: string; target_value: number; unit?: string | null; academic_year: string; term?: number | null }>;
  alerts?: Array<{ alert_id: number; severity: string; message: string; created_at: string }>;
  interventions?: Array<{ intervention_id: number; title: string; priority: string; status: string; due_date?: string | null }>;
  comments?: Array<{ comment_id: number; comment_type: string; body: string; created_at: string }>;
};

const numberValue = (value: unknown) => {
  const parsed = Number(value);
  return Number.isFinite(parsed) ? parsed : 0;
};

const formatTime = (value?: string) => {
  if (!value) return '';
  return value.length > 5 ? value.slice(0, 5) : value;
};

const formatDueDate = (value?: string) => {
  if (!value) return null;
  const date = new Date(value);
  if (Number.isNaN(date.getTime())) return { day: value.slice(-2), month: '' };
  return {
    day: String(date.getDate()).padStart(2, '0'),
    month: date.toLocaleString('en', { month: 'short' }),
  };
};

export const DashboardScreen = () => {
  const { token, user } = useAuth();
  const navigation = useNavigation<any>();
  const [dashboard, setDashboard] = useState<DashboardData | null>(null);
  const [assignments, setAssignments] = useState<Assignment[]>([]);
  const [progress, setProgress] = useState<ProgressOverview | null>(null);
  const [progressError, setProgressError] = useState<string | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  // Fetch independent dashboard sections together, then keep each section's state separate.
  const loadDashboard = useCallback(async () => {
    if (!token) return;
    // The bearer token is passed to the API service and attached to protected HTTP requests.
    const [dashboardResult, assignmentsResult, progressResult] = await Promise.all([
      api.get<DashboardData>('dashboard', token),
      api.get<Assignment[]>('assignments', token),
      api.get<ProgressOverview>('progress-overview', token),
    ]);

    if (dashboardResult.success) setDashboard(dashboardResult.data || null);
    if (assignmentsResult.success && Array.isArray(assignmentsResult.data)) {
      setAssignments(assignmentsResult.data);
    }
    if (progressResult.success) {
      setProgress(progressResult.data || null);
      setProgressError(null);
    } else {
      setProgressError(progressResult.message || 'Progress details could not be loaded.');
    }
    setLoading(false);
    setRefreshing(false);
  }, [token]);

  useEffect(() => {
    loadDashboard();
  }, [loadDashboard]);

  useFocusEffect(
    useCallback(() => {
      if (!loading) loadDashboard();
    }, [loadDashboard, loading]),
  );

  const stats = dashboard?.stats || {};
  const attendance = numberValue(stats.attendance);
  const gpa = numberValue(stats.gpa);
  const upcoming = useMemo(() => {
    // Keep only future assignments and show the four nearest deadlines.
    const today = new Date();
    today.setHours(0, 0, 0, 0);
    return assignments
      .filter((assignment) => assignment.due_date)
      .map((assignment) => {
        const due = new Date(assignment.due_date as string);
        return {
          ...assignment,
          due,
          daysLeft: Math.floor((due.getTime() - today.getTime()) / 86400000),
        };
      })
      .filter((assignment) => assignment.daysLeft >= 0)
      .sort((a, b) => a.daysLeft - b.daysLeft)
      .slice(0, 4);
  }, [assignments]);

  const focusItems = useMemo(() => {
    const attendanceFocus = attendance < 75
      ? { color: colors.danger, title: 'Improve Attendance', sub: `Your attendance is ${attendance}%. Aim for 90%.` }
      : attendance < 90
        ? { color: colors.warning, title: 'Maintain Attendance', sub: `${attendance}% - keep up the good work!` }
        : { color: colors.success, title: 'Excellent Attendance', sub: `${attendance}% - outstanding!` };
    const gpaFocus = gpa < 2.5
      ? { color: colors.danger, title: 'Improve GPA', sub: `GPA ${gpa.toFixed(2)} - focus on weak modules` }
      : gpa < 3.5
        ? { color: colors.primary, title: 'Boost GPA', sub: `GPA ${gpa.toFixed(2)} - aim for 3.5+` }
        : { color: colors.success, title: 'Strong GPA', sub: `${gpa.toFixed(2)} - excellent performance` };
    return [
      attendanceFocus,
      gpaFocus,
      { color: colors.primary, title: 'Review Assignments', sub: 'Check upcoming deadlines' },
      { color: colors.warning, title: 'Check Notifications', sub: `${numberValue(stats.notifications)} unread messages` },
    ];
  }, [attendance, gpa, stats.notifications]);

  if (loading) return <LoadingSpinner message="Loading dashboard..." />;

  const info = stats.student_info;
  const displayName = info?.full_name || user?.full_name || 'Student';
  const activities = dashboard?.activities || [];
  const trend = stats.performance_trend || [];
  const chartWidth = Math.max(260, Dimensions.get('window').width - 64);

  return (
    <View style={styles.container}>
      <ScrollView
        showsVerticalScrollIndicator={false}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); loadDashboard(); }} />}
        contentContainerStyle={styles.content}
      >
        <View style={styles.header}>
          <Pressable style={styles.homeButton} onPress={() => navigation.navigate('Landing')}>
            <Icon name="arrow-back" size={21} color={colors.primary} />
          </Pressable>
          <View style={styles.headerText}>
            <Text style={styles.title}>Student Dashboard</Text>
            <Text style={styles.subtitle}>Welcome back, {displayName}! {getGreeting()}</Text>
          </View>
          <Pressable style={styles.notificationButton} onPress={() => navigation.navigate('Profile', { screen: 'Notifications' })}>
            <Icon name="notifications-outline" size={24} color={colors.primary} />
            {numberValue(stats.notifications) > 0 && <View style={styles.notificationDot} />}
          </Pressable>
        </View>

        <View style={styles.infoBanner}>
          <View style={styles.avatar}>
            <ProfileAvatar name={displayName} path={user?.profile_pic_url || user?.profile_pic} size={56} />
          </View>
          <View style={styles.infoText}>
            <Text style={styles.infoName}>{displayName}</Text>
            <Text style={styles.infoMeta}>{info?.reg_number || '-'} • {info?.course_name || '-'} • {info?.class_name || 'No class'}</Text>
          </View>
          <View style={styles.statusBlock}>
            <Text style={styles.statusLabel}>Status</Text>
            <Text style={styles.statusValue}>{info?.enrollment_status || 'Active'}</Text>
          </View>
        </View>

        {/* Ionicons names identify the glyphs; StatCard supplies their shared layout and styling. */}
        <View style={styles.statsGrid}>
          <StatCard icon="calendar-check-outline" label="Attendance Rate" value={`${attendance}%`} detail={`${numberValue(stats.present_count)}/${numberValue(stats.total_classes)}`} color={colors.primary} progress={attendance} />
          <StatCard icon="star-outline" label="Current GPA" value={gpa.toFixed(2)} detail={`${numberValue(stats.total_grades)} grades`} color={colors.success} />
          <StatCard icon="layers-outline" label="Enrolled Modules" value={String(numberValue(stats.courses))} detail={`${numberValue(stats.subjects || stats.courses)} subjects`} color={colors.purple} />
          <StatCard icon="notifications-outline" label="Notifications" value={String(numberValue(stats.notifications))} detail={`${numberValue(stats.notifications)} unread`} color={colors.orange} />
        </View>

        <Section title="Progress snapshot" icon="analytics-outline" badge="Weighted composite">
          <Text style={styles.progressIntro}>The overall score combines available measures: attendance 20%, tests 50%, and assignments 30%. Missing categories are excluded rather than penalized.</Text>
          <View style={styles.progressMetrics}>
            <ProgressMetric
              label="Overall progress"
              value={progress?.metrics?.overall_progress_score == null ? '—' : `${numberValue(progress.metrics.overall_progress_score)}%`}
              detail={progress?.metrics?.progress_status ? progress.metrics.progress_status.replace(/_/g, ' ') : 'Not assessed'}
              color={numberValue(progress?.metrics?.overall_progress_score) >= 80 ? colors.success : numberValue(progress?.metrics?.overall_progress_score) >= 60 ? colors.warning : colors.danger}
            />
            <ProgressMetric label="Average grade" value={progress?.metrics?.average_grade_percent == null ? '—' : `${numberValue(progress.metrics.average_grade_percent)}%`} detail={`${numberValue(progress?.metrics?.published_grades)} published assessments`} color={colors.success} />
            <ProgressMetric label="Assignments submitted" value={progress ? `${numberValue(progress.metrics?.assignments?.submitted)}/${numberValue(progress.metrics?.assignments?.total)}` : '—'} detail={progress?.metrics?.assignments?.completion_rate == null ? 'No assignment data' : `${numberValue(progress.metrics.assignments.completion_rate)}% completion`} color={colors.teal} />
            <ProgressMetric label="Absent" value={progress ? String(numberValue(progress.metrics?.attendance?.absent)) : '—'} detail={progress ? `${numberValue(progress.metrics?.attendance?.late)} late · ${numberValue(progress.metrics?.attendance?.excused)} excused` : 'Attendance detail unavailable'} color={colors.warning} />
          </View>
        </Section>

        {/* This chart plots historical server-calculated snapshots rather than recalculating in React. */}
        <ChartCard title="Overall progress trend" subtitle="Latest stored weighted-score snapshots">
          {progress?.trend?.some((item) => item.score != null) ? (
            <LineChart
              data={{
                labels: progress.trend.filter((item) => item.score != null).map((item) => item.label || ''),
                datasets: [{ data: progress.trend.filter((item) => item.score != null).map((item) => numberValue(item.score)) }],
              }}
              width={chartWidth}
              height={190}
              yAxisSuffix="%"
              fromZero
              bezier
              chartConfig={{
                backgroundColor: colors.white,
                backgroundGradientFrom: colors.white,
                backgroundGradientTo: colors.white,
                decimalPlaces: 0,
                color: (opacity = 1) => `rgba(108, 99, 255, ${opacity})`,
                labelColor: (opacity = 1) => `rgba(74, 74, 106, ${opacity})`,
              }}
              style={styles.chart}
            />
          ) : <Empty text="A trend appears after the first recalculation." />}
        </ChartCard>

        <Section title="Goals and support" icon="flag-outline" badge={`${progress?.targets?.length || 0} goals`}>
          {progressError ? <Text style={styles.progressError}>{progressError}</Text> : progress?.targets?.length ? progress.targets.map((target) => (
            <View key={target.target_id} style={styles.progressRow}>
              <View style={styles.progressBullet}><Icon name="flag-outline" size={16} color={colors.primary} /></View>
              <View style={styles.progressRowText}>
                <Text style={styles.progressRowTitle}>{target.metric_key.replace(/_/g, ' ')}</Text>
                <Text style={styles.progressRowDetail}>Target: {target.target_value}{target.unit ? ` ${target.unit}` : ''} · {target.academic_year}{target.term ? `, Term ${target.term}` : ''}</Text>
              </View>
            </View>
          )) : <Empty text={progress ? 'No progress goals have been set yet.' : 'Loading goals…'} />}
          {progress?.alerts?.length ? (
            <View style={styles.supportBlock}>
              <Text style={styles.supportHeading}>Needs attention</Text>
              {progress.alerts.slice(0, 3).map((alert) => (
                <View key={alert.alert_id} style={styles.progressRow}>
                  <View style={[styles.progressBullet, { backgroundColor: colors.danger + '18' }]}><Icon name="alert-circle-outline" size={16} color={colors.danger} /></View>
                  <View style={styles.progressRowText}>
                    <Text style={styles.progressRowTitle}>{alert.message}</Text>
                    <Text style={styles.progressRowDetail}>{alert.severity} · {alert.created_at}</Text>
                  </View>
                </View>
              ))}
            </View>
          ) : null}
          {progress?.interventions?.length ? (
            <View style={styles.supportBlock}>
              <Text style={styles.supportHeading}>Current support</Text>
              {progress.interventions.slice(0, 3).map((item) => (
                <View key={item.intervention_id} style={styles.progressRow}>
                  <View style={[styles.progressBullet, { backgroundColor: colors.info + '18' }]}><Icon name="hand-left-outline" size={16} color={colors.info} /></View>
                  <View style={styles.progressRowText}>
                    <Text style={styles.progressRowTitle}>{item.title}</Text>
                    <Text style={styles.progressRowDetail}>{item.status} · {item.priority}{item.due_date ? ` · Due ${item.due_date}` : ''}</Text>
                  </View>
                </View>
              ))}
            </View>
          ) : null}
          {progress?.comments?.length ? (
            <View style={styles.supportBlock}>
              <Text style={styles.supportHeading}>School updates</Text>
              {progress.comments.slice(0, 2).map((comment) => (
                <Text key={comment.comment_id} style={styles.progressComment}>{comment.body}</Text>
              ))}
            </View>
          ) : null}
        </Section>

        <Section title="Quick Actions" badge="Student">
          <View style={styles.quickActions}>
            <QuickAction icon="calendar-check-outline" label="Attendance" sub="Check in/out" color={colors.primary} onPress={() => navigation.navigate('Attendance')} />
            <QuickAction icon="book-outline" label="Grades" sub="View performance" color={colors.success} onPress={() => navigation.navigate('Grades', { screen: 'GradesList' })} />
            <QuickAction icon="clipboard-outline" label="Assignments" sub="My tasks" color={colors.teal} onPress={() => navigation.navigate('Assignments', { screen: 'AssignmentsList' })} />
            <QuickAction icon="sparkles-outline" label="Activities" sub="Upcoming" color={colors.pink} onPress={() => navigation.navigate('Activities')} />
          </View>
        </Section>

        <View style={styles.twoColumn}>
          <ChartCard
            title="My Performance"
            subtitle={trend.length > 0 ? 'Recent assessment scores' : undefined}
          >
            {trend.length > 0 ? (
              <LineChart
                data={{
                  labels: trend.slice(-6).map((item) => (item.label || 'Assessment').slice(0, 8)),
                  datasets: [{ data: trend.slice(-6).map((item) => numberValue(item.value)) }],
                }}
                width={chartWidth}
                height={190}
                yAxisSuffix="%"
                yAxisInterval={1}
                fromZero
                chartConfig={{
                  backgroundColor: colors.white,
                  backgroundGradientFrom: colors.white,
                  backgroundGradientTo: colors.white,
                  decimalPlaces: 0,
                  color: (opacity = 1) => `rgba(108, 99, 255, ${opacity})`,
                  labelColor: (opacity = 1) => `rgba(74, 74, 106, ${opacity})`,
                  propsForDots: { r: '4', strokeWidth: '2', stroke: colors.white },
                }}
                bezier
                style={styles.chart}
              />
            ) : <Empty text="No performance data available yet" />}
          </ChartCard>
          <Section title="Focus This Week" icon="checkmark-circle-outline" style={styles.flexPanel}>
            {focusItems.map((item) => <View key={item.title} style={styles.focusItem}><View style={[styles.focusDot, { backgroundColor: item.color }]} /><View style={styles.focusText}><Text style={styles.focusTitle}>{item.title}</Text><Text style={styles.focusSub}>{item.sub}</Text></View></View>)}
          </Section>
        </View>

        <Section title="Recent Activity" icon="time-outline" action="View all" onAction={() => navigation.navigate('Profile', { screen: 'Notifications' })}>
          {activities.length > 0 ? activities.slice(0, 5).map((item, index) => {
            const present = item.status === 'present';
            return <View key={`${item.date}-${index}`} style={styles.activityItem}>
              <View style={[styles.activityIcon, { backgroundColor: present ? colors.success : item.status === 'absent' ? colors.danger : colors.warning }]}><Icon name={present ? 'checkmark' : item.status === 'absent' ? 'close' : 'time-outline'} size={18} color={colors.white} /></View>
              <View style={styles.activityText}><Text style={styles.activityTitle}>{item.module_name || 'Module'}</Text><Text style={styles.activitySub}>Marked {item.status || 'pending'}{item.check_in_time ? ` at ${formatTime(item.check_in_time)}` : ''}</Text><Text style={styles.activityTime}>{item.date || ''}</Text></View>
            </View>;
          }) : <Empty text="No recent activities yet" action="Get Started" onAction={() => navigation.navigate('Attendance')} />}
        </Section>

        <Section title="Upcoming Assignments" icon="calendar-outline" action="View all" onAction={() => navigation.navigate('Assignments', { screen: 'AssignmentsList' })}>
          {upcoming.length > 0 ? upcoming.map((item) => {
            const date = formatDueDate(item.due_date);
            return <Pressable key={item.assignment_id || item.title} style={styles.assignmentItem} onPress={() => navigation.navigate('Assignments', { screen: 'AssignmentDetail', params: { assignment: item } })}>
              <View style={styles.dateBox}><Text style={styles.dateDay}>{date?.day}</Text><Text style={styles.dateMonth}>{date?.month}</Text></View>
              <View style={styles.assignmentText}><Text style={styles.assignmentTitle} numberOfLines={1}>{item.title || 'Assignment'}</Text><Text style={styles.assignmentMeta}>{item.subject_name || item.module_name || 'Module'}</Text></View>
              <Icon name="chevron-forward" size={18} color={colors.gray400} />
            </Pressable>;
          }) : <Empty text={assignments.length > 0 ? 'All assignments are done!' : 'No upcoming assignments'} />}
        </Section>
      </ScrollView>
    </View>
  );
};

const getGreeting = () => {
  const hour = new Date().getHours();
  return hour < 12 ? 'Good morning!' : hour < 18 ? 'Good afternoon!' : 'Good evening!';
};

const Section = ({ title, icon, badge, action, onAction, children, style }: any) => (
  <View style={[styles.section, style]}>
    <View style={styles.sectionHeader}><View style={styles.sectionTitleWrap}>{icon && <Icon name={icon} size={18} color={colors.primary} />}<Text style={styles.sectionTitle}>{title}</Text></View>{badge && <Text style={styles.badge}>{badge}</Text>}{action && <Pressable onPress={onAction}><Text style={styles.action}>{action}</Text></Pressable>}</View>
    {children}
  </View>
);

const StatCard = ({ icon, label, value, detail, color, progress }: any) => (
  <View style={styles.statCard}><View style={styles.statTop}><View><Text style={styles.statLabel}>{label}</Text><Text style={styles.statValue}>{value}</Text></View><View style={[styles.statIcon, { backgroundColor: `${color}20` }]}><Icon name={icon} size={21} color={color} /></View></View><Text style={[styles.statDetail, { color }]}>{detail}</Text>{progress !== undefined && <View style={styles.progressTrack}><View style={[styles.progressBar, { width: `${Math.min(100, progress)}%`, backgroundColor: color }]} /></View>}</View>
);

const QuickAction = ({ icon, label, sub, color, onPress }: any) => (
  <Pressable style={styles.quickAction} onPress={onPress}><View style={[styles.quickIcon, { backgroundColor: `${color}20` }]}><Icon name={icon} size={23} color={color} /></View><Text style={styles.quickTitle}>{label}</Text><Text style={styles.quickSub}>{sub}</Text></Pressable>
);

const ProgressMetric = ({ label, value, detail, color }: { label: string; value: string; detail: string; color: string }) => (
  <View style={styles.progressMetric}>
    <Text style={styles.progressMetricLabel}>{label}</Text>
    <Text style={[styles.progressMetricValue, { color }]}>{value}</Text>
    <Text style={styles.progressMetricDetail}>{detail}</Text>
  </View>
);

const Empty = ({ text, action, onAction }: any) => <View style={styles.empty}>{<Icon name="file-tray-outline" size={30} color={colors.gray400} />}<Text style={styles.emptyText}>{text}</Text>{action && <Pressable onPress={onAction}><Text style={styles.emptyAction}>{action}</Text></Pressable>}</View>;

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  header: { flexDirection: 'row', alignItems: 'center', marginBottom: 16 },
  homeButton: { padding: 8, marginRight: 4 },
  headerText: { flex: 1 },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginTop: 4 },
  notificationButton: { padding: 8, position: 'relative' },
  notificationDot: { position: 'absolute', right: 7, top: 7, width: 8, height: 8, borderRadius: 4, backgroundColor: colors.danger },
  infoBanner: { flexDirection: 'row', alignItems: 'center', backgroundColor: colors.primary, borderRadius: 16, padding: 16, marginBottom: 16 },
  avatar: { marginRight: 12, borderWidth: 2, borderColor: 'rgba(255,255,255,0.7)', borderRadius: 30 },
  infoText: { flex: 1 },
  infoName: { color: colors.white, fontSize: 17, fontWeight: '700' },
  infoMeta: { color: 'rgba(255,255,255,0.8)', fontSize: 11, marginTop: 4 },
  statusBlock: { alignItems: 'flex-end' },
  statusLabel: { color: 'rgba(255,255,255,0.75)', fontSize: 11 },
  statusValue: { color: colors.white, fontWeight: '700', fontSize: 12, marginTop: 4 },
  statsGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 12, marginBottom: 16 },
  statCard: { flex: 1, minWidth: '46%', backgroundColor: colors.white, borderRadius: 14, padding: 14, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 } },
  statTop: { flexDirection: 'row', justifyContent: 'space-between' },
  statLabel: { color: colors.textMuted, fontSize: 11 },
  statValue: { color: colors.text, fontSize: 24, fontWeight: '800', marginTop: 4 },
  statIcon: { width: 38, height: 38, borderRadius: 12, alignItems: 'center', justifyContent: 'center' },
  statDetail: { fontSize: 11, fontWeight: '600', marginTop: 8 },
  progressIntro: { color: colors.textMuted, fontSize: 12, lineHeight: 18, marginBottom: 12 },
  progressMetrics: { flexDirection: 'row', flexWrap: 'wrap', gap: 10 },
  progressMetric: { flexGrow: 1, flexBasis: '30%', minWidth: '44%', backgroundColor: colors.gray50, borderRadius: 12, padding: 12 },
  progressMetricLabel: { color: colors.textMuted, fontSize: 11, fontWeight: '600' },
  progressMetricValue: { fontSize: 22, fontWeight: '800', marginTop: 5 },
  progressMetricDetail: { color: colors.textSecondary, fontSize: 10, marginTop: 3 },
  progressRow: { flexDirection: 'row', alignItems: 'center', gap: 10, paddingVertical: 9, borderBottomWidth: 1, borderBottomColor: colors.gray100 },
  progressBullet: { width: 30, height: 30, borderRadius: 10, backgroundColor: colors.primary + '18', alignItems: 'center', justifyContent: 'center' },
  progressRowText: { flex: 1 },
  progressRowTitle: { color: colors.text, fontSize: 12, fontWeight: '700', textTransform: 'capitalize' },
  progressRowDetail: { color: colors.textMuted, fontSize: 10, marginTop: 3, textTransform: 'capitalize' },
  supportBlock: { marginTop: 12 },
  supportHeading: { color: colors.textSecondary, fontSize: 12, fontWeight: '700', marginBottom: 3 },
  progressComment: { color: colors.textSecondary, backgroundColor: colors.gray50, borderRadius: 10, fontSize: 12, lineHeight: 18, padding: 10, marginTop: 6 },
  progressError: { color: colors.danger, fontSize: 12, lineHeight: 18, paddingVertical: 8 },
  progressTrack: { height: 5, backgroundColor: colors.gray100, borderRadius: 3, marginTop: 8, overflow: 'hidden' },
  progressBar: { height: '100%', borderRadius: 3 },
  section: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 } },
  sectionHeader: { flexDirection: 'row', alignItems: 'center', marginBottom: 12 },
  sectionTitleWrap: { flexDirection: 'row', alignItems: 'center', gap: 8, flex: 1 },
  sectionTitle: { fontSize: 17, fontWeight: '700', color: colors.text },
  badge: { color: colors.primary, backgroundColor: colors.primaryLight + '30', fontSize: 11, fontWeight: '700', paddingHorizontal: 8, paddingVertical: 4, borderRadius: 10 },
  action: { color: colors.primary, fontSize: 12, fontWeight: '600' },
  quickActions: { flexDirection: 'row', flexWrap: 'wrap', gap: 10 },
  quickAction: { flex: 1, minWidth: '45%', alignItems: 'center', padding: 12, borderRadius: 12, backgroundColor: colors.gray50 },
  quickIcon: { width: 44, height: 44, borderRadius: 14, alignItems: 'center', justifyContent: 'center' },
  quickTitle: { color: colors.text, fontSize: 13, fontWeight: '700', marginTop: 7 },
  quickSub: { color: colors.textMuted, fontSize: 11, marginTop: 2 },
  twoColumn: { gap: 0 },
  flexPanel: { flex: 1 },
  chart: { marginVertical: 4, borderRadius: 12 },
  trendRow: { flexDirection: 'row', alignItems: 'center', marginBottom: 10, gap: 8 },
  trendLabel: { width: 76, color: colors.textSecondary, fontSize: 11 },
  trendTrack: { flex: 1, height: 8, backgroundColor: colors.gray100, borderRadius: 4, overflow: 'hidden' },
  trendValue: { height: '100%', backgroundColor: colors.primary, borderRadius: 4 },
  trendScore: { width: 36, textAlign: 'right', color: colors.text, fontSize: 11, fontWeight: '700' },
  focusItem: { flexDirection: 'row', paddingVertical: 8, borderBottomWidth: 1, borderBottomColor: colors.gray100 },
  focusDot: { width: 10, height: 10, borderRadius: 5, marginTop: 5, marginRight: 10 },
  focusText: { flex: 1 },
  focusTitle: { fontSize: 13, fontWeight: '700', color: colors.text },
  focusSub: { fontSize: 11, color: colors.textMuted, marginTop: 2 },
  activityItem: { flexDirection: 'row', gap: 10, paddingVertical: 9, borderBottomWidth: 1, borderBottomColor: colors.gray100 },
  activityIcon: { width: 36, height: 36, borderRadius: 18, alignItems: 'center', justifyContent: 'center' },
  activityText: { flex: 1 },
  activityTitle: { color: colors.text, fontSize: 13, fontWeight: '700' },
  activitySub: { color: colors.textSecondary, fontSize: 12, marginTop: 2 },
  activityTime: { color: colors.textMuted, fontSize: 11, marginTop: 2 },
  assignmentItem: { flexDirection: 'row', alignItems: 'center', gap: 10, backgroundColor: colors.gray50, borderRadius: 12, padding: 10, marginBottom: 8 },
  dateBox: { width: 44, height: 44, borderRadius: 11, backgroundColor: colors.primary, alignItems: 'center', justifyContent: 'center' },
  dateDay: { color: colors.white, fontSize: 16, fontWeight: '800' },
  dateMonth: { color: colors.white, fontSize: 10, textTransform: 'uppercase' },
  assignmentText: { flex: 1 },
  assignmentTitle: { color: colors.text, fontSize: 13, fontWeight: '700' },
  assignmentMeta: { color: colors.textMuted, fontSize: 11, marginTop: 3 },
  empty: { alignItems: 'center', paddingVertical: 18 },
  emptyText: { color: colors.textMuted, fontSize: 13, textAlign: 'center', marginTop: 6 },
  emptyAction: { color: colors.primary, fontSize: 12, fontWeight: '700', marginTop: 8 },
});
