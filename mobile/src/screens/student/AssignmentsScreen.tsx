// Updated to navigate to AssignmentDetailScreen on tap

import React, { useEffect, useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  RefreshControl, Pressable,
} from 'react-native';
import { useNavigation } from '@react-navigation/native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const AssignmentsScreen = () => {
  const { token } = useAuth();
  const navigation = useNavigation<any>();
  const [assignments, setAssignments] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const load = async () => {
    if (!token) return;
    const res = await api.get('assignments', token);
    if (res.success && Array.isArray(res.data)) setAssignments(res.data);
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => { load(); }, []);

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  const today = new Date();
  today.setHours(0, 0, 0, 0);

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => { setRefreshing(true); load(); }} />}
    >
      <Text style={styles.title}>Assignments</Text>
      <Text style={styles.subtitle}>{assignments.length} total</Text>

      {assignments.length === 0 ? (
        <Text style={styles.empty}>No assignments yet.</Text>
      ) : (
        assignments.map((a) => {
          const due = a.due_date ? new Date(a.due_date) : null;
          const daysLeft = due ? Math.floor((due.getTime() - today.getTime()) / (1000 * 60 * 60 * 24)) : null;

          let borderColor = colors.primary;
          let label = '';
          if (daysLeft !== null) {
            if (daysLeft < 0) { borderColor = colors.danger; label = `${Math.abs(daysLeft)}d overdue`; }
            else if (daysLeft === 0) { borderColor = colors.warning; label = 'Due today'; }
            else if (daysLeft <= 3) { borderColor = colors.warning; label = `${daysLeft}d left`; }
            else { label = `${daysLeft}d left`; }
          }

          return (
            <Pressable
              key={a.assignment_id}
              style={[styles.card, { borderLeftColor: borderColor, borderLeftWidth: 4 }]}
              onPress={() => navigation.navigate('AssignmentDetail', { assignment: a })}
            >
              <Text style={styles.aTitle}>{a.title}</Text>
              <Text style={styles.aMeta}>{a.subject_name} • {a.class_name}</Text>
              <View style={styles.row}>
                <Text style={styles.aMeta}>Due: {a.due_date || 'N/A'}</Text>
                <View style={[styles.badge, { backgroundColor: borderColor + '20' }]}>
                  <Text style={[styles.badgeText, { color: borderColor }]}>{label}</Text>
                </View>
              </View>
            </Pressable>
          );
        })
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
  empty: { color: colors.textMuted, fontSize: 14, textAlign: 'center', marginTop: 40 },
  card: { backgroundColor: colors.white, borderRadius: 12, padding: 14, marginBottom: 10 },
  aTitle: { fontSize: 15, fontWeight: '700', color: colors.text, marginBottom: 4 },
  aMeta: { fontSize: 12, color: colors.textMuted },
  row: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', marginTop: 8 },
  badge: { paddingHorizontal: 10, paddingVertical: 3, borderRadius: 10 },
  badgeText: { fontSize: 10, fontWeight: '700' },
});