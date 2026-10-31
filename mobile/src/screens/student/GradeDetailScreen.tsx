
import React from 'react';
import { View, Text, StyleSheet, ScrollView } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

export const GradeDetailScreen = ({ route }: any) => {
  const { grade } = route.params || {};

  if (!grade) {
    return (
      <View style={styles.center}>
        <Text style={styles.empty}>Grade not found.</Text>
      </View>
    );
  }

  const pct = parseFloat(grade.percentage || 0);
  const pctColor = pct >= 70 ? colors.success : pct >= 50 ? colors.warning : colors.danger;

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <View style={[styles.heroCard, { backgroundColor: pctColor }]}>
        <Text style={styles.heroLabel}>{grade.module_name}</Text>
        <Text style={styles.heroPercent}>{pct}%</Text>
        <Text style={styles.heroGrade}>Grade {grade.letter_grade || '—'}</Text>
      </View>

      <View style={styles.card}>
        <Text style={styles.sectionTitle}>Assessment Details</Text>
        <Row label="Assessment" value={grade.assessment_title || grade.assessment_type || 'N/A'} />
        <Row label="Type" value={grade.assessment_type || 'N/A'} />
        <Row label="Score" value={`${grade.score}/${grade.total_marks}`} />
        <Row label="Percentage" value={`${pct}%`} />
        <Row label="Date" value={grade.date_entered || 'N/A'} />
      </View>

      <View style={styles.card}>
        <Text style={styles.sectionTitle}>Performance</Text>
        <View style={styles.progressTrack}>
          <View style={[styles.progressFill, { width: `${pct}%`, backgroundColor: pctColor }]} />
        </View>
        <Text style={styles.progressHint}>
          {pct >= 80 ? 'Excellent work!' : pct >= 70 ? 'Very good performance.' : pct >= 50 ? 'Satisfactory. Keep improving.' : 'Needs improvement.'}
        </Text>
      </View>
    </ScrollView>
  );
};

const Row = ({ label, value }: { label: string; value: string }) => (
  <View style={styles.row}>
    <Text style={styles.rowLabel}>{label}</Text>
    <Text style={styles.rowValue}>{value}</Text>
  </View>
);

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  empty: { color: colors.textMuted, fontSize: 14 },
  heroCard: { borderRadius: 20, padding: 28, marginBottom: 16, alignItems: 'center' },
  heroLabel: { color: '#fff', fontSize: 14, fontWeight: '600', opacity: 0.9 },
  heroPercent: { color: '#fff', fontSize: 56, fontWeight: '800', marginVertical: 8 },
  heroGrade: { color: '#fff', fontSize: 16, fontWeight: '700', opacity: 0.95 },
  card: {
    backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16,
    shadowColor: '#000', shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 },
  },
  sectionTitle: { fontSize: 13, fontWeight: '700', color: colors.textSecondary, marginBottom: 12, textTransform: 'uppercase' },
  row: { flexDirection: 'row', justifyContent: 'space-between', paddingVertical: 10, borderBottomWidth: 1, borderBottomColor: colors.border },
  rowLabel: { fontSize: 13, color: colors.textMuted, textTransform: 'capitalize' },
  rowValue: { fontSize: 13, fontWeight: '700', color: colors.text },
  progressTrack: { height: 12, backgroundColor: colors.gray200, borderRadius: 6, overflow: 'hidden', marginBottom: 10 },
  progressFill: { height: '100%', borderRadius: 6 },
  progressHint: { fontSize: 13, color: colors.textSecondary, textAlign: 'center' },
});