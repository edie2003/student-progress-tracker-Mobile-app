
import React, { useEffect, useState, useCallback } from 'react';
import {
  Dimensions,
  View,
  Text,
  StyleSheet,
  ScrollView,
  ActivityIndicator,
  Pressable,
  RefreshControl,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { LineChart, PieChart } from 'react-native-chart-kit';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { Header } from '../../components/layout/Header';
import { ChartCard } from '../../components/common/ChartCard';

export const AdminDashboardScreen = ({ navigation }: any) => {
  const { token, user } = useAuth();
  const [stats, setStats] = useState<any>(null);
  const [loadError, setLoadError] = useState<string | null>(null);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const fetchStats = useCallback(async () => {
    if (!token) {
      setLoadError('Your session is unavailable. Please sign in again.');
      setLoading(false);
      setRefreshing(false);
      return;
    }

    try {
      const result = await api.get('admin-stats', token);
      if (result.success && result.data) {
        setStats(result.data);
        setLoadError(null);
      } else {
        setLoadError(result.message || 'Dashboard data could not be loaded.');
      }
    } catch {
      setLoadError('Could not reach the dashboard API. Check the server address and network connection.');
    } finally {
      setLoading(false);
      setRefreshing(false);
    }
  }, [token]);

  useEffect(() => {
    fetchStats();
  }, [fetchStats]);

  const onRefresh = () => {
    setRefreshing(true);
    fetchStats();
  };

  if (loading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  const pending = stats?.total_pending || 0;
  const attendanceTrend = Array.isArray(stats?.attendance_trend) ? stats.attendance_trend : [];
  const chartWidth = Math.max(260, Dimensions.get('window').width - 64);
  const countValue = (value: number | undefined) => stats ? value ?? 0 : '—';
  const pieData = [
    { name: 'Students', population: Number(stats?.total_students) || 0, color: colors.primary, legendFontColor: colors.text, legendFontSize: 11 },
    { name: 'Instructors', population: Number(stats?.total_instructors) || 0, color: colors.success, legendFontColor: colors.text, legendFontSize: 11 },
    { name: 'Parents', population: Number(stats?.total_parents) || 0, color: colors.warning, legendFontColor: colors.text, legendFontSize: 11 },
    { name: 'Admins', population: Number(stats?.total_admins) || 0, color: colors.purple, legendFontColor: colors.text, legendFontSize: 11 },
  ];

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.contentContainer}
      showsVerticalScrollIndicator={false}
      refreshControl={
        <RefreshControl refreshing={refreshing} onRefresh={onRefresh} />
      }
    >
      <Header
        title="Admin Dashboard"
        subtitle={`Welcome back, ${user?.full_name?.split(' ')[0] || 'Admin'}`}
        onBack={() => navigation.navigate('Landing')}
        rightIcon="notifications-outline"
        onRightPress={() => navigation.navigate('More', { screen: 'Notifications' })}
      />

      {loadError && (
        <Pressable style={styles.loadError} onPress={onRefresh} accessibilityRole="button">
          <Icon name="alert-circle-outline" size={20} color={colors.danger} />
          <Text style={styles.loadErrorText}>{loadError} Tap to retry.</Text>
        </Pressable>
      )}

      {/* Pending Approvals Alert */}
      {pending > 0 && (
        <Pressable
          style={styles.alert}
          onPress={() => navigation.navigate('Approvals')}
        >
          <Icon name="alert-circle" size={22} color="#fff" />
          <Text style={styles.alertText}>
            {pending} account{pending > 1 ? 's' : ''} awaiting approval
          </Text>
          <Icon name="chevron-forward" size={20} color="#fff" />
        </Pressable>
      )}

      {/* Stats Grid */}
      <View style={styles.statsGrid}>
        <AdminStatCard
          label="Total Students"
          value={countValue(stats?.total_students)}
          icon="people"
          tone="blue"
          badge={!stats ? 'Unavailable' : stats.pending_students ? `${stats.pending_students} pending approval` : 'All active'}
          detail={stats ? `${stats.new_students_month || 0} new this month` : 'Data unavailable'}
          onPress={() => navigation.navigate('Users', { screen: 'ManageUsersHome' })}
        />
        <AdminStatCard
          label="Total Instructors"
          value={countValue(stats?.total_instructors)}
          icon="school"
          tone="green"
          badge={!stats ? 'Unavailable' : stats.pending_instructors ? `${stats.pending_instructors} pending approval` : 'All active'}
          detail={stats ? `${stats.total_classes || 0} active classes` : 'Data unavailable'}
          onPress={() => navigation.navigate('Users', { screen: 'ManageUsersHome' })}
        />
        <AdminStatCard
          label="Total Modules"
          value={countValue(stats?.total_modules)}
          icon="layers"
          tone="purple"
          badge={stats ? `${stats.total_subjects || 0} subjects` : 'Data unavailable'}
          detail={stats ? `${stats.total_courses || 0} programs` : 'Data unavailable'}
          onPress={() => navigation.navigate('More', { screen: 'Modules' })}
        />
        <AdminStatCard
          label="Total Parents"
          value={countValue(stats?.total_parents)}
          icon="people"
          tone="orange"
          badge={!stats ? 'Unavailable' : stats.pending_parents ? `${stats.pending_parents} pending approval` : 'All active'}
          detail={stats ? `${stats.total_activities || 0} activities` : 'Data unavailable'}
          onPress={() => navigation.navigate('Users', { screen: 'ManageUsersHome' })}
        />
      </View>

      <ChartCard title="Attendance Trend" subtitle={stats ? `Overall attendance: ${stats.attendance_rate || 0}%` : 'Data unavailable'}>
        {attendanceTrend.length > 0 ? (
          <LineChart
            data={{
              labels: attendanceTrend.slice(-7).map((item: any) => String(item.date || '').slice(0, 6)),
              datasets: [{ data: attendanceTrend.slice(-7).map((item: any) => Number(item.percentage) || 0) }],
            }}
            width={chartWidth}
            height={200}
            yAxisSuffix="%"
            yAxisInterval={1}
            fromZero
            bezier
            chartConfig={{
              backgroundColor: colors.white,
              backgroundGradientFrom: colors.white,
              backgroundGradientTo: colors.white,
              decimalPlaces: 0,
              color: (opacity = 1) => `rgba(108, 99, 255, ${opacity})`,
              labelColor: (opacity = 1) => `rgba(74, 74, 106, ${opacity})`,
              propsForDots: { r: '4', strokeWidth: '2', stroke: colors.white },
            }}
            style={styles.chart}
          />
        ) : loadError ? (
          <View style={styles.emptyChart}>
            <Text style={styles.emptyChartText}>Attendance data could not be loaded.</Text>
          </View>
        ) : (
          <View style={styles.emptyChart}>
            <Icon name="bar-chart-outline" size={36} color={colors.gray400} />
            <Text style={styles.emptyChartText}>No attendance records yet.</Text>
          </View>
        )}
      </ChartCard>

      <ChartCard title="User Distribution" subtitle="Accounts by role">
        {pieData.some((item) => item.population > 0) ? (
          <PieChart
            data={pieData}
            width={chartWidth}
            height={210}
            chartConfig={{
              color: (opacity = 1) => `rgba(74, 74, 106, ${opacity})`,
              labelColor: (opacity = 1) => `rgba(74, 74, 106, ${opacity})`,
            }}
            accessor="population"
            backgroundColor="transparent"
            paddingLeft="8"
            hasLegend
            center={[chartWidth / 4, 0]}
          />
        ) : loadError ? (
          <View style={styles.emptyChart}>
            <Text style={styles.emptyChartText}>User distribution data could not be loaded.</Text>
          </View>
        ) : (
          <View style={styles.emptyChart}>
            <Icon name="people-outline" size={36} color={colors.gray400} />
            <Text style={styles.emptyChartText}>No user records yet.</Text>
          </View>
        )}
      </ChartCard>

      {/* Quick Actions */}
      <View style={styles.card}>
        <View style={styles.sectionHeader}>
          <View style={styles.sectionTitleRow}>
            <Icon name="flash" size={20} color={colors.warning} />
            <Text style={styles.cardTitle}>Quick Actions</Text>
          </View>
          <Text style={styles.adminBadge}>Admin</Text>
        </View>
        <View style={styles.quickActions}>
          <Pressable
            style={styles.quickAction}
            onPress={() => navigation.navigate('Users', { screen: 'ManageUsersHome' })}
          >
            <Icon name="people" size={24} color={colors.primary} />
            <Text style={styles.quickActionText}>Manage Users</Text>
            <Text style={styles.quickActionSubtext}>Add, edit, or remove accounts</Text>
          </Pressable>
          <Pressable
            style={styles.quickAction}
            onPress={() => navigation.navigate('More', { screen: 'Classes' })}
          >
            <Icon name="school" size={24} color={colors.success} />
            <Text style={styles.quickActionText}>Manage Classes</Text>
            <Text style={styles.quickActionSubtext}>Organize year levels and semesters</Text>
          </Pressable>
          <Pressable
            style={styles.quickAction}
            onPress={() => navigation.navigate('More', { screen: 'Subjects' })}
          >
            <Icon name="book" size={24} color={colors.purple} />
            <Text style={styles.quickActionText}>Manage Subjects</Text>
            <Text style={styles.quickActionSubtext}>Subjects per class</Text>
          </Pressable>
          <Pressable
            style={styles.quickAction}
            onPress={() => navigation.navigate('More', { screen: 'Activities' })}
          >
            <Icon name="sparkles" size={24} color={colors.pink} />
            <Text style={styles.quickActionText}>Manage Activities</Text>
            <Text style={styles.quickActionSubtext}>Academic and extracurricular</Text>
          </Pressable>
          <Pressable
            style={styles.quickAction}
            onPress={() => navigation.navigate('More', { screen: 'AdminAssignments' })}
          >
            <Icon name="list" size={24} color={colors.teal} />
            <Text style={styles.quickActionText}>Manage Assignments</Text>
            <Text style={styles.quickActionSubtext}>Create, track, and grade</Text>
          </Pressable>
          <Pressable
            style={styles.quickAction}
            onPress={() => navigation.navigate('More', { screen: 'Settings' })}
          >
            <Icon name="settings" size={24} color={colors.warning} />
            <Text style={styles.quickActionText}>System Settings</Text>
            <Text style={styles.quickActionSubtext}>Configure system parameters</Text>
          </Pressable>
        </View>
      </View>

      {/* Secondary Stats */}
      <View style={styles.card}>
        <Text style={styles.cardTitle}>Overview</Text>
        <View style={styles.row}>
          <Text style={styles.rowLabel}>Total Parents</Text>
          <Text style={styles.rowValue}>{countValue(stats?.total_parents)}</Text>
        </View>
        <View style={styles.row}>
          <Text style={styles.rowLabel}>Total Modules</Text>
          <Text style={styles.rowValue}>{countValue(stats?.total_modules)}</Text>
        </View>
        <View style={styles.row}>
          <Text style={styles.rowLabel}>Activities</Text>
          <Text style={styles.rowValue}>{countValue(stats?.total_activities)}</Text>
        </View>
        <View style={styles.row}>
          <Text style={styles.rowLabel}>Assignments</Text>
          <Text style={styles.rowValue}>{countValue(stats?.total_assignments)}</Text>
        </View>
        <View style={[styles.row, { borderBottomWidth: 0 }]}>
          <Text style={styles.rowLabel}>Attendance Rate</Text>
          <Text style={[styles.rowValue, { color: colors.success }]}>
            {stats ? `${stats.attendance_rate || 0}%` : '—'}
          </Text>
        </View>
      </View>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  contentContainer: { padding: 16, paddingBottom: 40 },
  loadingContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: colors.background,
  },
  title: { fontSize: 28, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 15, color: colors.textMuted, marginBottom: 16 },
  alert: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 10,
    backgroundColor: colors.warning,
    padding: 14,
    borderRadius: 12,
    marginBottom: 16,
  },
  alertText: { color: '#fff', fontSize: 14, fontWeight: '600', flex: 1 },
  loadError: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 8,
    backgroundColor: `${colors.danger}12`,
    borderColor: `${colors.danger}40`,
    borderWidth: 1,
    borderRadius: 12,
    padding: 12,
    marginBottom: 16,
  },
  loadErrorText: { flex: 1, color: colors.danger, fontSize: 13, fontWeight: '600' },
  statsGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
    marginBottom: 16,
  },
  statCard: {
    flex: 1,
    minWidth: '45%',
    backgroundColor: colors.white,
    borderRadius: 14,
    padding: 14,
    borderWidth: 1,
    borderColor: colors.border,
    shadowColor: colors.black,
    shadowOpacity: 0.04,
    shadowRadius: 8,
    shadowOffset: { width: 0, height: 2 },
    elevation: 1,
  },
  statLabel: {
    color: colors.textMuted,
    fontSize: 12,
    fontWeight: '600',
    marginBottom: 4,
  },
  statValue: { color: colors.text, fontSize: 28, fontWeight: '800' },
  statTopRow: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'flex-start' },
  statIcon: { width: 40, height: 40, borderRadius: 12, alignItems: 'center', justifyContent: 'center' },
  statBadge: { alignSelf: 'flex-start', borderRadius: 12, paddingHorizontal: 8, paddingVertical: 4, marginTop: 7 },
  statBadgeText: { fontSize: 10, color: colors.success, fontWeight: '700' },
  statDetail: { color: colors.textMuted, fontSize: 11, marginTop: 12 },
  card: {
    backgroundColor: colors.white,
    borderRadius: 16,
    padding: 16,
    marginBottom: 16,
    shadowColor: '#000',
    shadowOpacity: 0.04,
    shadowRadius: 10,
    shadowOffset: { width: 0, height: 2 },
  },
  cardTitle: {
    fontSize: 17,
    fontWeight: '700',
    color: colors.text,
    marginBottom: 12,
  },
  sectionHeader: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginBottom: 12 },
  sectionTitleRow: { flexDirection: 'row', alignItems: 'center', gap: 8 },
  adminBadge: { backgroundColor: colors.primary, color: colors.white, borderRadius: 14, paddingHorizontal: 12, paddingVertical: 6, fontSize: 11, fontWeight: '700' },
  chart: { borderRadius: 12, marginLeft: -8 },
  emptyChart: { alignItems: 'center', paddingVertical: 28 },
  emptyChartText: { color: colors.textMuted, fontSize: 13, marginTop: 8 },
  quickActions: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
  },
  quickAction: {
    flex: 1,
    minWidth: '46%',
    alignItems: 'flex-start',
    padding: 14,
    backgroundColor: colors.white,
    borderRadius: 12,
    borderWidth: 1,
    borderColor: colors.border,
    gap: 5,
  },
  quickActionSubtext: { fontSize: 11, color: colors.textMuted },
  quickActionText: {
    fontSize: 13,
    fontWeight: '600',
    color: colors.text,
  },
  row: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 10,
    borderBottomWidth: 1,
    borderBottomColor: colors.border,
  },
  rowLabel: { fontSize: 14, color: colors.textSecondary },
  rowValue: { fontSize: 14, fontWeight: '700', color: colors.text },
});

const AdminStatCard = ({
  label,
  value,
  icon,
  tone,
  badge,
  detail,
  onPress,
}: {
  label: string;
  value: number | string;
  icon: string;
  tone: 'blue' | 'green' | 'purple' | 'orange';
  badge: string;
  detail: string;
  onPress: () => void;
}) => {
  const toneColor = {
    blue: colors.primary,
    green: colors.success,
    purple: colors.purple,
    orange: colors.orange,
  }[tone];

  return (
    <Pressable style={styles.statCard} onPress={onPress}>
      <View style={styles.statTopRow}>
        <View>
          <Text style={styles.statLabel}>{label}</Text>
          <Text style={styles.statValue}>{value}</Text>
          <View style={[styles.statBadge, { backgroundColor: `${toneColor}18` }]}>
            <Text style={[styles.statBadgeText, { color: toneColor }]}>{badge}</Text>
          </View>
        </View>
        <View style={[styles.statIcon, { backgroundColor: `${toneColor}18` }]}>
          <Icon name={icon} size={22} color={toneColor} />
        </View>
      </View>
      <Text style={styles.statDetail}>{detail}</Text>
    </Pressable>
  );
};