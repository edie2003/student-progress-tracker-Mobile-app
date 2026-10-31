
import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  RefreshControl, Pressable,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { AddClassModal } from './AddClassModal';

export const ClassesScreen = () => {
  const { token } = useAuth();
  const [classes, setClasses] = useState<any[]>([]);
  const [courses, setCourses] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);
  const [showAdd, setShowAdd] = useState(false);

  const load = async () => {
    if (!token) return;
    const [cR, coR] = await Promise.all([
      api.get('classes', token),
      api.get('courses', token),
    ]);
    if (cR.success && Array.isArray(cR.data)) setClasses(cR.data);
    if (coR.success && Array.isArray(coR.data)) setCourses(coR.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  return (
    <View style={styles.container}>
      <View style={styles.topBar}>
        <Text style={styles.title}>Classes</Text>
        <Pressable style={styles.addBtn} onPress={() => setShowAdd(true)}>
          <Icon name="add" size={22} color="#fff" />
        </Pressable>
      </View>

      <ScrollView
        contentContainerStyle={styles.content}
        refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
      >
        <Text style={styles.subtitle}>{classes.length} classes registered</Text>

        {classes.map((c) => (
          <View key={c.class_id} style={styles.card}>
            <View style={styles.row}>
              <View style={styles.codeBadge}><Text style={styles.codeText}>{c.class_code}</Text></View>
              <Text style={styles.className}>{c.class_name}</Text>
            </View>
            <Text style={styles.meta}>{c.course_name}</Text>
            <View style={styles.statsRow}>
              <Text style={styles.stat}>👥 {c.student_count || 0} students</Text>
              <Text style={styles.stat}>📚 {c.subject_count || 0} subjects</Text>
              <Text style={styles.stat}>Y{c.year_level} • S{c.semester_number}</Text>
            </View>
          </View>
        ))}
      </ScrollView>

      <AddClassModal
        visible={showAdd}
        onClose={() => setShowAdd(false)}
        onSuccess={load}
        courses={courses}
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
  codeBadge: { backgroundColor: colors.primary, paddingHorizontal: 8, paddingVertical: 3, borderRadius: 6 },
  codeText: { color: '#fff', fontSize: 11, fontWeight: '700' },
  className: { fontSize: 15, fontWeight: '700', color: colors.text, flex: 1 },
  meta: { fontSize: 12, color: colors.textMuted, marginBottom: 8 },
  statsRow: { flexDirection: 'row', gap: 12, flexWrap: 'wrap' },
  stat: { fontSize: 12, color: colors.textSecondary },
});