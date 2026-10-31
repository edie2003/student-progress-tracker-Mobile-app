
import React, { useEffect, useState } from 'react';
import { View, Text, StyleSheet, ScrollView, ActivityIndicator, Pressable, Alert, RefreshControl } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { ProfileAvatar } from '../../components/common/ProfileAvatar';

export const ApprovalsScreen = () => {
  const { token } = useAuth();
  const [pending, setPending] = useState<any>({ instructors: [], parents: [], students: [] });
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [tab, setTab] = useState<'instructor' | 'parent' | 'student'>('instructor');

  const load = async () => {
    if (!token) return;
    const res = await api.get('approvals&type=all', token);
    if (res.success && res.data) setPending(res.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  const approve = async (userId: number) => {
    const res = await api.post('approve-user', { user_id: userId }, token);
    if (res.success) {
      Alert.alert('Approved', 'User can now log in.');
      load();
    } else {
      Alert.alert('Error', res.message || 'Failed');
    }
  };

  const reject = (userId: number, name: string) => {
    Alert.alert('Reject', `Reject ${name}?`, [
      { text: 'Cancel', style: 'cancel' },
      { text: 'Reject', style: 'destructive', onPress: async () => {
        const res = await api.post('reject-user', { user_id: userId, reason: 'Rejected by admin' }, token);
        if (res.success) load();
      }},
    ]);
  };

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  const list = tab === 'instructor' ? pending.instructors :
               tab === 'parent' ? pending.parents : pending.students;

  return (
    <View style={styles.container}>
      <Text style={styles.title}>Approvals</Text>

      <View style={styles.tabs}>
        {(['instructor', 'parent', 'student'] as const).map((t) => {
          const count = (pending as any)[t === 'instructor' ? 'instructors' : t === 'parent' ? 'parents' : 'students'].length;
          return (
            <Pressable key={t} style={[styles.tab, tab === t && styles.tabActive]} onPress={() => setTab(t)}>
              <Text style={[styles.tabText, tab === t && styles.tabTextActive]}>
                {t.charAt(0).toUpperCase() + t.slice(1)}s ({count})
              </Text>
            </Pressable>
          );
        })}
      </View>

      <ScrollView
        contentContainerStyle={{ padding: 16 }}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
      >
        {list.length === 0 ? (
          <View style={styles.emptyCard}>
            <Icon name="checkmark-circle" size={48} color={colors.success} />
            <Text style={styles.emptyTitle}>All caught up!</Text>
            <Text style={styles.emptyText}>No pending {tab}s.</Text>
          </View>
        ) : (
          list.map((u: any) => (
            <View key={u.user_id} style={styles.card}>
              <ProfileAvatar name={u.full_name} path={u.profile_pic_url || u.profile_pic} size={44} />
              <View style={{ flex: 1 }}>
                <Text style={styles.name}>{u.full_name}</Text>
                <Text style={styles.email}>{u.email}</Text>
                {u.reg_number && <Text style={styles.meta}>Reg: {u.reg_number}</Text>}
                {u.course_name && <Text style={styles.meta}>Course: {u.course_name}</Text>}
              </View>
              <View style={styles.btnCol}>
                <Pressable style={[styles.smallBtn, { backgroundColor: colors.success }]} onPress={() => approve(u.user_id)}>
                  <Icon name="checkmark" size={16} color="#fff" />
                </Pressable>
                <Pressable style={[styles.smallBtn, { backgroundColor: colors.danger }]} onPress={() => reject(u.user_id, u.full_name)}>
                  <Icon name="close" size={16} color="#fff" />
                </Pressable>
              </View>
            </View>
          ))
        )}
      </ScrollView>
    </View>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 26, fontWeight: '800', color: colors.text, padding: 16, paddingBottom: 8 },
  tabs: { flexDirection: 'row', paddingHorizontal: 16, gap: 8, marginBottom: 12 },
  tab: { paddingHorizontal: 12, paddingVertical: 8, borderRadius: 18, backgroundColor: colors.gray100 },
  tabActive: { backgroundColor: colors.primary },
  tabText: { fontSize: 12, fontWeight: '600', color: colors.text },
  tabTextActive: { color: '#fff' },
  emptyCard: { backgroundColor: colors.white, borderRadius: 16, padding: 40, alignItems: 'center' },
  emptyTitle: { fontSize: 16, fontWeight: '700', color: colors.text, marginTop: 12 },
  emptyText: { fontSize: 13, color: colors.textMuted, marginTop: 4 },
  card: { flexDirection: 'row', alignItems: 'center', backgroundColor: colors.white, borderRadius: 12, padding: 14, marginBottom: 10 },
  avatar: { width: 44, height: 44, borderRadius: 22, backgroundColor: colors.primary, justifyContent: 'center', alignItems: 'center', marginRight: 12 },
  avatarImage: { width: 44, height: 44, borderRadius: 22 },
  avatarText: { color: '#fff', fontSize: 18, fontWeight: '800' },
  name: { fontSize: 15, fontWeight: '700', color: colors.text },
  email: { fontSize: 12, color: colors.textMuted },
  meta: { fontSize: 11, color: colors.textSecondary, marginTop: 2 },
  btnCol: { gap: 6 },
  smallBtn: { width: 32, height: 32, borderRadius: 16, justifyContent: 'center', alignItems: 'center' },
});