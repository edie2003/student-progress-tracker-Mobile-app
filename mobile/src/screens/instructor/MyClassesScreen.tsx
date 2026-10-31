
import React, { useEffect, useState } from 'react';
import { View, Text, StyleSheet, ScrollView, ActivityIndicator, RefreshControl, Pressable } from 'react-native';
import { useNavigation } from '@react-navigation/native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const MyClassesScreen = () => {
  const navigation = useNavigation<any>();
  const { token } = useAuth();
  const [assignments, setAssignments] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const load = async () => {
    if (!token) return;
    const res = await api.get('teacher-assignments', token);
    if (res.success && Array.isArray(res.data)) setAssignments(res.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
    >
      <Text style={styles.title}>My Assignments</Text>
      <Text style={styles.subtitle}>Classes and subjects you teach</Text>

      <View style={styles.actionRow}>
        <Pressable
          style={[styles.actionButton, { backgroundColor: colors.primary }]}
          onPress={() => navigation.navigate('StudentRoster')}
        >
          <Text style={styles.actionButtonText}>View Roster</Text>
        </Pressable>
        <Pressable
          style={[styles.actionButton, { backgroundColor: colors.success }]}
          onPress={() => navigation.navigate('InstructorAttendance')}
        >
          <Text style={styles.actionButtonText}>Mark Attendance</Text>
        </Pressable>
      </View>

      {assignments.length === 0 ? (
        <View style={styles.card}>
          <Text style={styles.empty}>No class assignments yet.</Text>
        </View>
      ) : (
        assignments.map((a, i) => (
          <View key={i} style={styles.card}>
            <Text style={styles.cardTitle}>{a.full_name}</Text>
            <Text style={styles.label}>Classes</Text>
            <Text style={styles.value}>{a.class_names || 'None'}</Text>
            <Text style={[styles.label, { marginTop: 8 }]}>Subjects</Text>
            <Text style={styles.value}>{a.subject_names || 'None'}</Text>
          </View>
        ))
      )}
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 16 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 12 },
  cardTitle: { fontSize: 16, fontWeight: '700', color: colors.text, marginBottom: 12 },
  label: { fontSize: 11, fontWeight: '600', color: colors.textMuted, textTransform: 'uppercase' },
  value: { fontSize: 14, color: colors.text, marginTop: 2 },
  empty: { color: colors.textMuted, fontSize: 13, textAlign: 'center', paddingVertical: 12 },
  actionRow: { flexDirection: 'row', gap: 8, marginBottom: 16 },
  actionButton: { flex: 1, padding: 12, borderRadius: 12, alignItems: 'center' },
  actionButtonText: { color: '#fff', fontWeight: '700', fontSize: 13 },
});