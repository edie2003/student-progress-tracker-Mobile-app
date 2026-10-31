
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  RefreshControl, Pressable,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { AddSubjectModal } from './AddSubjectModal';

export const SubjectsScreen = () => {
  const { token } = useAuth();
  const [subjects, setSubjects] = useState<any[]>([]);
  const [classes, setClasses] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [showAdd, setShowAdd] = useState(false);

  const load = async () => {
    if (!token) return;
    const [sR, cR] = await Promise.all([
      api.get('subjects', token),
      api.get('classes', token),
    ]);
    if (sR.success && Array.isArray(sR.data)) setSubjects(sR.data);
    if (cR.success && Array.isArray(cR.data)) setClasses(cR.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  return (
    <View style={styles.container}>
      <View style={styles.topBar}>
        <Text style={styles.title}>Subjects</Text>
        <Pressable style={styles.addBtn} onPress={() => setShowAdd(true)}>
          <Icon name="add" size={22} color="#fff" />
        </Pressable>
      </View>

      <ScrollView
        contentContainerStyle={styles.content}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
      >
        <Text style={styles.subtitle}>{subjects.length} subjects</Text>

        {subjects.map((s) => (
          <View key={s.subject_id} style={styles.card}>
            <View style={styles.row}>
              <Text style={styles.code}>{s.subject_code}</Text>
              <Text style={styles.name}>{s.subject_name}</Text>
            </View>
            <Text style={styles.meta}>{s.class_name} • {s.credits} credits</Text>
            <View style={styles.badges}>
              <View style={[styles.badge, { backgroundColor: s.is_core ? colors.success + '20' : colors.warning + '20' }]}>
                <Text style={[styles.badgeText, { color: s.is_core ? colors.success : colors.warning }]}>
                  {s.is_core ? 'CORE' : 'ELECTIVE'}
                </Text>
              </View>
              <Text style={styles.stat}>👨‍🏫 {s.teacher_count || 0} teachers</Text>
            </View>
          </View>
        ))}
      </ScrollView>

      <AddSubjectModal
        visible={showAdd}
        onClose={() => setShowAdd(false)}
        onSuccess={load}
        classes={classes}
      />
    </View>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  topBar: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', paddingHorizontal: 16, paddingTop: 16, paddingBottom: 8 },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  addBtn: { backgroundColor: colors.primary, width: 44, height: 44, borderRadius: 22, justifyContent: 'center', alignItems: 'center' },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 16 },
  card: { backgroundColor: colors.white, borderRadius: 12, padding: 14, marginBottom: 10 },
  row: { flexDirection: 'row', alignItems: 'center', gap: 10, marginBottom: 6 },
  code: { fontSize: 11, fontWeight: '700', color: colors.primary, backgroundColor: colors.primary + '20', paddingHorizontal: 6, paddingVertical: 2, borderRadius: 4 },
  name: { fontSize: 15, fontWeight: '700', color: colors.text, flex: 1 },
  meta: { fontSize: 12, color: colors.textMuted, marginBottom: 8 },
  badges: { flexDirection: 'row', gap: 10, alignItems: 'center' },
  badge: { paddingHorizontal: 8, paddingVertical: 3, borderRadius: 8 },
  badgeText: { fontSize: 10, fontWeight: '700' },
  stat: { fontSize: 12, color: colors.textSecondary },
});