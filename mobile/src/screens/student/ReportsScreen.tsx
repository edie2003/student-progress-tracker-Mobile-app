import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  ActivityIndicator,
  Pressable,
  RefreshControl,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useNavigation } from '@react-navigation/native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const ReportsScreen = () => {
  const { token } = useAuth();
  const navigation = useNavigation<any>();
  const [reports, setReports] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [refreshing, setRefreshing] = useState(false);

  const load = async () => {
    if (!token) return;
    const res = await api.get('reports', token);
    if (res.success && Array.isArray(res.data)) {
      setReports(res.data);
    }
    setLoading(false);
    setRefreshing(false);
  };

  useEffect(() => {
    load();
  }, []);

  if (loading) {
    return (
      <View style={styles.center}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  return (
    <ScrollView
      style={styles.container}
      contentContainerStyle={styles.content}
      refreshControl={<RefreshControl refreshing={refreshing} onRefresh={() => {
        setRefreshing(true);
        load();
      }} />}
    >
      <Text style={styles.title}>Reports</Text>
      <Text style={styles.subtitle}>{reports.length} report{reports.length === 1 ? '' : 's'}</Text>

      {reports.length === 0 ? (
        <Text style={styles.empty}>No reports generated yet.</Text>
      ) : (
        reports.map((report) => (
          <Pressable
            key={report.report_id || `${report.report_type}-${report.generated_date}`}
            style={styles.card}
            onPress={() => navigation.navigate('ReportDetail', { report })}
          >
            <View style={styles.row}>
              <View style={styles.iconBox}>
                <Icon name="document-text-outline" size={22} color={colors.primary} />
              </View>
              <View style={styles.textWrap}>
                <Text style={styles.reportType}>{report.report_type || 'Progress Report'}</Text>
                <Text style={styles.meta}>{report.generated_date || 'No date'}</Text>
              </View>
              <Icon name="chevron-forward" size={18} color={colors.gray400} />
            </View>
          </Pressable>
        ))
      )}
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 28, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 16 },
  empty: { color: colors.textMuted, fontSize: 14, textAlign: 'center', marginTop: 40 },
  card: {
    backgroundColor: colors.white,
    borderRadius: 16,
    padding: 16,
    marginBottom: 12,
    shadowColor: colors.black,
    shadowOpacity: 0.04,
    shadowRadius: 10,
    shadowOffset: { width: 0, height: 2 },
  },
  row: { flexDirection: 'row', alignItems: 'center' },
  iconBox: {
    width: 42,
    height: 42,
    borderRadius: 12,
    backgroundColor: colors.primary + '20',
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 12,
  },
  textWrap: { flex: 1 },
  reportType: { fontSize: 15, fontWeight: '700', color: colors.text, textTransform: 'capitalize' },
  meta: { fontSize: 12, color: colors.textMuted, marginTop: 4 },
});
