import React from 'react';
import { View, Text, StyleSheet, ScrollView } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

export const ReportDetailScreen = ({ route }: any) => {
  const { report } = route.params || {};

  if (!report) {
    return (
      <View style={styles.center}>
        <Text style={styles.empty}>No report data.</Text>
      </View>
    );
  }

  let params: Record<string, any> = {};
  try {
    params = typeof report.parameters === 'string' ? JSON.parse(report.parameters) : (report.parameters || {});
  } catch {
    params = {};
  }

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <View style={styles.card}>
        <View style={styles.row}>
          <Icon name="document-text" size={28} color={colors.primary} />
          <View style={styles.headerText}>
            <Text style={styles.title}>{(report.report_type || 'Progress Report').replace(/_/g, ' ')}</Text>
            <Text style={styles.meta}>Report ID #{report.report_id || 'N/A'}</Text>
          </View>
        </View>
      </View>

      <View style={styles.card}>
        <Text style={styles.sectionTitle}>Overview</Text>
        <Row label="Generated" value={report.generated_date || 'N/A'} />
        <Row label="Created by" value={report.generated_by_name || 'System'} />
        {report.class_name ? <Row label="Class" value={report.class_name} /> : null}
        {report.course_name ? <Row label="Course" value={report.course_name} /> : null}
      </View>

      {Object.keys(params).length > 0 ? (
        <View style={styles.card}>
          <Text style={styles.sectionTitle}>Parameters</Text>
          {Object.entries(params).map(([key, value]) => (
            <Row key={key} label={key.replace(/_/g, ' ')} value={String(value)} />
          ))}
        </View>
      ) : null}

      <View style={styles.card}>
        <Text style={styles.sectionTitle}>Summary</Text>
        <Text style={styles.summary}>
          This report was generated for the current academic period. It captures the relevant progress and assessment data for the selected record.
        </Text>
      </View>
    </ScrollView>
  );
};

const Row = ({ label, value }: { label: string; value: string }) => (
  <View style={styles.infoRow}>
    <Text style={styles.infoLabel}>{label}</Text>
    <Text style={styles.infoValue}>{value}</Text>
  </View>
);

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  empty: { color: colors.textMuted, fontSize: 14 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16 },
  row: { flexDirection: 'row', alignItems: 'center' },
  headerText: { marginLeft: 12, flex: 1 },
  title: { fontSize: 18, fontWeight: '800', color: colors.text, textTransform: 'capitalize' },
  meta: { fontSize: 12, color: colors.textMuted, marginTop: 4 },
  sectionTitle: { fontSize: 13, fontWeight: '700', color: colors.textSecondary, marginBottom: 12, textTransform: 'uppercase' },
  infoRow: { flexDirection: 'row', justifyContent: 'space-between', paddingVertical: 8, borderBottomWidth: 1, borderBottomColor: colors.border },
  infoLabel: { fontSize: 13, color: colors.textMuted, textTransform: 'capitalize' },
  infoValue: { fontSize: 13, fontWeight: '600', color: colors.text, flexShrink: 1, textAlign: 'right' },
  summary: { fontSize: 14, color: colors.textSecondary, lineHeight: 22 },
});
