
import React, { useEffect, useState, useCallback } from 'react';
import {
  View, Text, StyleSheet, FlatList, ActivityIndicator, TextInput,
  Pressable, RefreshControl, Alert,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useNavigation } from '@react-navigation/native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { ProfileAvatar } from '../../components/common/ProfileAvatar';
import { AddUserModal } from './AddUserModal';
import { EditUserModal } from './EditUserModal';

const ROLES = [
  { key: 'student', label: 'Students' },
  { key: 'instructor', label: 'Instructors' },
  { key: 'parent', label: 'Parents' },
  { key: 'admin', label: 'Admins' },
] as const;

type RoleKey = typeof ROLES[number]['key'];

export const ManageUsersScreen = () => {
  const { token } = useAuth();
  const navigation = useNavigation<any>();
  const [role, setRole] = useState<RoleKey>('student');
  const [users, setUsers] = useState<any[]>([]);
  const [classes, setClasses] = useState<any[]>([]);
  const [courses, setCourses] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [search, setSearch] = useState('');
  const [statusFilter, setStatusFilter] = useState('all');
  const [summary, setSummary] = useState<any>(null);
  const [showAdd, setShowAdd] = useState(false);
  const [showEdit, setShowEdit] = useState(false);
  const [editTarget, setEditTarget] = useState<any>(null);

  const load = useCallback(async (r: RoleKey) => {
    if (!token) return;
    setLoading(true);
    const res = await api.get(`manage-users&role=${r}`, token);
    setUsers(res.success && Array.isArray(res.data) ? res.data : []);
    setLoading(false);
    setRefreshing(false);
  }, [token]);

  const loadSupporting = async () => {
    if (!token) return;
    const [cR, coR] = await Promise.all([
      api.get('classes', token),
      api.get('courses', token),
    ]);
    if (cR.success && Array.isArray(cR.data)) setClasses(cR.data);
    if (coR.success && Array.isArray(coR.data)) setCourses(coR.data);
  };

  const loadSummary = async () => {
    if (!token) return;
    const res = await api.get('admin-stats', token);
    if (res.success) setSummary(res.data);
  };

  useEffect(() => {
    load(role);
    loadSupporting();
    loadSummary();
  }, [role, load]);

  const action = async (actionName: string, userId: number, extra?: any) => {
    const res = await api.post(actionName, { user_id: userId, ...extra }, token);
    if (res.success) {
      Alert.alert('Success', res.message || 'Done');
      load(role);
    } else {
      Alert.alert('Error', res.message || 'Failed');
    }
  };

  const confirmAction = (title: string, msg: string, onYes: () => void) => {
    Alert.alert(title, msg, [
      { text: 'Cancel', style: 'cancel' },
      { text: 'Confirm', style: 'destructive', onPress: onYes },
    ]);
  };

  const deleteUser = (userId: number, name: string) => {
    Alert.alert('Delete User', `Permanently delete "${name}"?`, [
      { text: 'Cancel', style: 'cancel' },
      {
        text: 'Delete',
        style: 'destructive',
        onPress: async () => {
          const res = await api.delete(`manage-users&id=${userId}`, token);
          if (res.success) {
            Alert.alert('Deleted', 'User removed.');
            load(role);
          } else {
            Alert.alert('Error', res.message || 'Delete failed');
          }
        },
      },
    ]);
  };

  const filtered = users.filter((u) => {
    const status = u.approval_status || 'approved';
    if (statusFilter !== 'all' && status !== statusFilter) return false;
    if (!search) return true;
    const q = search.toLowerCase();
    return (
      u.full_name?.toLowerCase().includes(q) ||
      u.email?.toLowerCase().includes(q) ||
      u.reg_number?.toLowerCase().includes(q)
    );
  });

  const renderItem = ({ item }: { item: any }) => {
    const status = item.approval_status || 'approved';
    const statusColor =
      status === 'approved' ? colors.success :
      status === 'pending' ? colors.warning : colors.danger;

    return (
      <View style={styles.card}>
        <View style={styles.cardRow}>
          <ProfileAvatar name={item.full_name} path={item.profile_pic_url || item.profile_pic} size={40} />
          <View style={{ flex: 1 }}>
            <Text style={styles.name}>{item.full_name}</Text>
            <Text style={styles.email}>{item.email}</Text>
            {item.reg_number && <Text style={styles.meta}>Reg: {item.reg_number}</Text>}
            {item.class_name && <Text style={styles.meta}>Class: {item.class_name}</Text>}
            {item.employee_number && <Text style={styles.meta}>Emp #: {item.employee_number}</Text>}
            {item.children && <Text style={styles.meta}>Children: {item.children}</Text>}
            {item.class_names && <Text style={styles.meta}>Classes: {item.class_names}</Text>}
            {item.subject_names && <Text style={styles.meta}>Subjects: {item.subject_names}</Text>}
          </View>
          <View style={[styles.status, { backgroundColor: statusColor + '20' }]}>
            <Text style={[styles.statusText, { color: statusColor }]}>{status}</Text>
          </View>
        </View>

        <View style={styles.actions}>
          {status === 'pending' && (
            <>
              <Pressable
                style={[styles.action, { backgroundColor: colors.success + '20' }]}
                onPress={() => action('approve-user', item.user_id)}
              >
                <Icon name="checkmark" size={14} color={colors.success} />
                <Text style={[styles.actionText, { color: colors.success }]}>Approve</Text>
              </Pressable>
              <Pressable
                style={[styles.action, { backgroundColor: colors.danger + '20' }]}
                onPress={() => confirmAction('Reject', `Reject ${item.full_name}?`, () =>
                  action('reject-user', item.user_id, { reason: 'Rejected by admin' })
                )}
              >
                <Icon name="close" size={14} color={colors.danger} />
                <Text style={[styles.actionText, { color: colors.danger }]}>Reject</Text>
              </Pressable>
            </>
          )}

          {status === 'approved' && (
            <>
              <Pressable
                style={[styles.action, { backgroundColor: colors.primary + '20' }]}
                onPress={() => { setEditTarget(item); setShowEdit(true); }}
              >
                <Icon name="create" size={14} color={colors.primary} />
                <Text style={[styles.actionText, { color: colors.primary }]}>Edit</Text>
              </Pressable>
              <Pressable
                style={[styles.action, { backgroundColor: colors.warning + '20' }]}
                onPress={() => confirmAction('Suspend', `Suspend ${item.full_name}?`, () =>
                  action('suspend-user', item.user_id, { reason: 'Suspended by admin' })
                )}
              >
                <Icon name="ban" size={14} color={colors.warning} />
                <Text style={[styles.actionText, { color: colors.warning }]}>Suspend</Text>
              </Pressable>
            </>
          )}

          {(status === 'suspended' || status === 'rejected') && (
            <Pressable
              style={[styles.action, { backgroundColor: colors.success + '20' }]}
              onPress={() => action('reactivate-user', item.user_id)}
            >
              <Icon name="refresh" size={14} color={colors.success} />
              <Text style={[styles.actionText, { color: colors.success }]}>Reactivate</Text>
            </Pressable>
          )}

          <Pressable
            style={[styles.action, { backgroundColor: colors.danger + '20' }]}
            onPress={() => deleteUser(item.user_id, item.full_name)}
          >
            <Icon name="trash" size={14} color={colors.danger} />
            <Text style={[styles.actionText, { color: colors.danger }]}>Delete</Text>
          </Pressable>
        </View>
      </View>
    );
  };

  return (
    <View style={styles.container}>
      <View style={styles.topBar}>
        <View>
          <Text style={styles.title}>Manage Users</Text>
          <Text style={styles.subtitle}>Manage students, instructors, parents, and administrators.</Text>
        </View>
        <Pressable style={styles.addBtn} onPress={() => setShowAdd(true)}>
          <Icon name="add" size={22} color="#fff" />
        </Pressable>
      </View>

      <FlatList
        horizontal
        data={[
          { key: 'student', label: 'Students', value: summary?.total_students || 0, icon: 'school-outline', color: colors.primary },
          { key: 'instructor', label: 'Instructors', value: summary?.total_instructors || 0, icon: 'easel-outline', color: colors.success },
          { key: 'parent', label: 'Parents', value: summary?.total_parents || 0, icon: 'people-outline', color: colors.orange },
          { key: 'admin', label: 'Administrators', value: summary?.total_admins || 0, icon: 'shield-outline', color: colors.purple },
        ]}
        keyExtractor={(item) => item.key}
        showsHorizontalScrollIndicator={false}
        contentContainerStyle={styles.summaryList}
        renderItem={({ item }) => (
          <Pressable style={styles.summaryCard} onPress={() => setRole(item.key as RoleKey)}>
            <View style={[styles.summaryIcon, { backgroundColor: `${item.color}20` }]}>
              <Icon name={item.icon as any} size={20} color={item.color} />
            </View>
            <Text style={styles.summaryValue}>{item.value}</Text>
            <Text style={styles.summaryLabel}>{item.label}</Text>
          </Pressable>
        )}
      />

      {/* Quick links */}
      <View style={styles.quickLinks}>
        <Pressable
          style={styles.quickLink}
          onPress={() => navigation.navigate('TeacherAssign')}
        >
          <Icon name="people-circle-outline" size={18} color={colors.primary} />
          <Text style={styles.quickLinkText}>Teacher Assign</Text>
        </Pressable>
        <Pressable
          style={styles.quickLink}
          onPress={() => navigation.navigate('BulkEnroll')}
        >
          <Icon name="git-merge-outline" size={18} color={colors.primary} />
          <Text style={styles.quickLinkText}>Bulk Enroll</Text>
        </Pressable>
      </View>

      {/* Role tabs */}
      <View style={styles.tabs}>
        {ROLES.map((r) => (
          <Pressable
            key={r.key}
            style={[styles.tab, role === r.key && styles.tabActive]}
            onPress={() => setRole(r.key)}
          >
            <Text style={[styles.tabText, role === r.key && styles.tabTextActive]}>
              {r.label}
            </Text>
          </Pressable>
        ))}
      </View>

      {/* Search */}
      <View style={styles.searchBox}>
        <Icon name="search-outline" size={20} color={colors.gray500} />
        <TextInput
          style={styles.searchInput}
          placeholder="Search..."
          placeholderTextColor={colors.gray500}
          value={search}
          onChangeText={setSearch}
          autoCapitalize="none"
        />
      </View>

      <View style={styles.statusFilters}>
        {['all', 'approved', 'pending', 'rejected', 'suspended'].map((status) => (
          <Pressable
            key={status}
            style={[styles.statusFilter, statusFilter === status && styles.statusFilterActive]}
            onPress={() => setStatusFilter(status)}
          >
            <Text style={[styles.statusFilterText, statusFilter === status && styles.statusFilterTextActive]}>
              {status === 'all' ? 'All Status' : status}
            </Text>
          </Pressable>
        ))}
      </View>

      {loading ? (
        <View style={styles.center}>
          <ActivityIndicator size="large" color={colors.primary} />
        </View>
      ) : (
        <FlatList
          data={filtered}
          keyExtractor={(item) => String(item.user_id)}
          renderItem={renderItem}
          contentContainerStyle={{ padding: 16, paddingTop: 0 }}
          refreshControl={
            <RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(role); }} />
          }
          ListEmptyComponent={<Text style={styles.empty}>No {role}s found</Text>}
        />
      )}

      <AddUserModal
        visible={showAdd}
        onClose={() => setShowAdd(false)}
        onSuccess={() => load(role)}
        classes={classes}
        courses={courses}
      />

      <EditUserModal
        visible={showEdit}
        user={editTarget}
        onClose={() => setShowEdit(false)}
        onSuccess={() => load(role)}
      />
    </View>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  topBar: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', paddingHorizontal: 16, paddingTop: 16 },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 12, color: colors.textMuted, marginTop: 4, maxWidth: 280 },
  addBtn: { backgroundColor: colors.primary, width: 44, height: 44, borderRadius: 22, justifyContent: 'center', alignItems: 'center' },
  summaryList: { paddingHorizontal: 16, paddingVertical: 14, gap: 10 },
  summaryCard: { width: 132, backgroundColor: colors.white, borderRadius: 14, padding: 12, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 } },
  summaryIcon: { width: 34, height: 34, borderRadius: 10, alignItems: 'center', justifyContent: 'center' },
  summaryValue: { fontSize: 22, fontWeight: '800', color: colors.text, marginTop: 8 },
  summaryLabel: { fontSize: 11, color: colors.textMuted, marginTop: 2 },
  quickLinks: { flexDirection: 'row', gap: 8, paddingHorizontal: 16, marginTop: 12, marginBottom: 8 },
  quickLink: {
    flex: 1, flexDirection: 'row', alignItems: 'center', gap: 6,
    backgroundColor: colors.primary + '10', paddingHorizontal: 12, paddingVertical: 10, borderRadius: 10,
  },
  quickLinkText: { fontSize: 12, fontWeight: '700', color: colors.primary },
  tabs: { flexDirection: 'row', paddingHorizontal: 16, gap: 6, marginBottom: 8, flexWrap: 'wrap' },
  tab: { paddingHorizontal: 12, paddingVertical: 6, borderRadius: 16, backgroundColor: colors.gray100 },
  tabActive: { backgroundColor: colors.primary },
  tabText: { fontSize: 12, fontWeight: '600', color: colors.text },
  tabTextActive: { color: '#fff' },
  statusFilters: { flexDirection: 'row', paddingHorizontal: 16, gap: 6, marginBottom: 8, flexWrap: 'wrap' },
  statusFilter: { paddingHorizontal: 10, paddingVertical: 6, borderRadius: 14, backgroundColor: colors.gray100 },
  statusFilterActive: { backgroundColor: colors.secondary },
  statusFilterText: { fontSize: 11, color: colors.textSecondary, textTransform: 'capitalize' },
  statusFilterTextActive: { color: colors.white },
  searchBox: {
    flexDirection: 'row', alignItems: 'center', backgroundColor: colors.white,
    borderRadius: 12, marginHorizontal: 16, marginBottom: 8,
    paddingHorizontal: 14, borderWidth: 1, borderColor: colors.border,
  },
  searchInput: { flex: 1, paddingVertical: 12, paddingHorizontal: 8, fontSize: 15, color: colors.text },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center' },
  card: { backgroundColor: colors.white, borderRadius: 12, padding: 14, marginBottom: 10 },
  cardRow: { flexDirection: 'row', alignItems: 'center', marginBottom: 10 },
  avatar: { width: 40, height: 40, borderRadius: 20, backgroundColor: colors.primary, justifyContent: 'center', alignItems: 'center', marginRight: 12 },
  avatarImage: { width: 40, height: 40, borderRadius: 20 },
  avatarText: { color: '#fff', fontSize: 16, fontWeight: '800' },
  name: { fontSize: 15, fontWeight: '700', color: colors.text },
  email: { fontSize: 12, color: colors.textMuted },
  meta: { fontSize: 11, color: colors.textSecondary, marginTop: 2 },
  status: { paddingHorizontal: 8, paddingVertical: 3, borderRadius: 10 },
  statusText: { fontSize: 10, fontWeight: '700', textTransform: 'uppercase' },
  actions: { flexDirection: 'row', gap: 6, flexWrap: 'wrap' },
  action: { flexDirection: 'row', alignItems: 'center', gap: 4, paddingHorizontal: 10, paddingVertical: 5, borderRadius: 8 },
  actionText: { fontSize: 11, fontWeight: '700' },
  empty: { color: colors.textMuted, fontSize: 14, textAlign: 'center', marginTop: 40 },
});