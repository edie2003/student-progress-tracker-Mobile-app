
import React, { useEffect, useState } from 'react';
import { View, Text, StyleSheet, ScrollView, ActivityIndicator, RefreshControl } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

const ICONS: Record<string, string> = {
  academic: 'book', sports: 'football', arts: 'color-palette',
  workshop: 'construct', industrial_visit: 'business',
  extracurricular: 'people', other: 'star',
};

export const ActivitiesScreen = () => {
  const { token } = useAuth();
  const [activities, setActivities] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const load = async () => {
    if (!token) return;
    const res = await api.get('activities', token);
    if (res.success && Array.isArray(res.data)) setActivities(res.data);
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
      <Text style={styles.title}>Activities</Text>
      <Text style={styles.subtitle}>{activities.length} events</Text>

      {activities.length === 0 ? (
        <Text style={styles.empty}>No activities yet.</Text>
      ) : (
        activities.map((a) => (
          <View key={a.activity_id} style={styles.card}>    
            <View style={[styles.iconBox, { backgroundColor: colors.primary + '20' }]}>
              <Icon name={(ICONS[a.activity_type] || 'star') as any} size={22} color={colors.primary} />
            </View>
            <View style={{ flex: 1 }}>
              <Text style={styles.aTitle}>{a.title}</Text>
              <Text style={styles.aMeta}>{a.start_date || 'No date'}{a.location ? ` • ${a.location}` : ''}</Text>
              {a.description ? <Text style={styles.aDesc} numberOfLines={2}>{a.description}</Text> : null}
            </View>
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
  empty: { color: colors.textMuted, fontSize: 14, textAlign: 'center', marginTop: 40 },
  card: { flexDirection: 'row', gap: 12, backgroundColor: colors.white, borderRadius: 12, padding: 14, marginBottom: 10 },
  iconBox: { width: 44, height: 44, borderRadius: 22, justifyContent: 'center', alignItems: 'center' },
  aTitle: { fontSize: 14, fontWeight: '700', color: colors.text },
  aMeta: { fontSize: 12, color: colors.textMuted, marginTop: 2 },
  aDesc: { fontSize: 12, color: colors.textSecondary, marginTop: 4 },
});