
import React, { useState } from 'react';
import {
  View, Text, StyleSheet, ScrollView, TextInput, Alert,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { Button } from '../../components/common/Button';

export const AssignmentDetailScreen = ({ route, navigation }: any) => {
  const { assignment } = route.params || {};
  const { token } = useAuth();
  const [notes, setNotes] = useState('');
  const [submitting, setSubmitting] = useState(false);

  if (!assignment) {
    return (
      <View style={styles.center}>
        <Text style={styles.empty}>Assignment not found.</Text>
      </View>
    );
  }

  const due = assignment.due_date ? new Date(assignment.due_date) : null;
  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const daysLeft = due ? Math.floor((due.getTime() - today.getTime()) / (1000 * 60 * 60 * 24)) : null;

  const submit = async () => {
    setSubmitting(true);
    const res = await api.post('assignment-submissions', {
      assignment_id: assignment.assignment_id,
      notes,
    }, token);
    setSubmitting(false);
    if (res.success) {
      Alert.alert('Submitted', 'Your assignment has been submitted.');
      navigation.goBack();
    } else {
      Alert.alert('Error', res.message || 'Submission failed.');
    }
  };

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <View style={styles.card}>
        <View style={styles.headerRow}>
          <Icon name="document-text" size={28} color={colors.primary} />
          <Text style={styles.title}>{assignment.title}</Text>
        </View>
        <Text style={styles.subtitle}>
          {assignment.subject_name} • {assignment.class_name}
        </Text>
      </View>

      <View style={styles.card}>
        <Text style={styles.sectionTitle}>Details</Text>
        <Row icon="book-outline" label="Subject" value={assignment.subject_name || 'N/A'} />
        <Row icon="albums-outline" label="Type" value={assignment.assignment_type || 'homework'} />
        <Row icon="calendar-outline" label="Due Date" value={assignment.due_date || 'N/A'} />
        <Row
          icon="time-outline"
          label="Days Left"
          value={
            daysLeft === null
              ? 'No deadline'
              : daysLeft < 0
              ? `${Math.abs(daysLeft)} days overdue`
              : daysLeft === 0
              ? 'Due today'
              : `${daysLeft} days`
          }
          color={daysLeft !== null && daysLeft < 0 ? colors.danger : colors.success}
        />
        <Row icon="trophy-outline" label="Total Marks" value={String(assignment.total_marks || 100)} />
      </View>

      {assignment.description && (
        <View style={styles.card}>
          <Text style={styles.sectionTitle}>Description</Text>
          <Text style={styles.description}>{assignment.description}</Text>
        </View>
      )}

      <View style={styles.card}>
        <Text style={styles.sectionTitle}>Submit Your Work</Text>
        <TextInput
          style={styles.notesInput}
          placeholder="Add notes (optional)..."
          placeholderTextColor={colors.gray500}
          value={notes}
          onChangeText={setNotes}
          multiline
          numberOfLines={4}
          textAlignVertical="top"
        />
        <Button
          title={submitting ? 'Submitting...' : 'Submit Assignment'}
          onPress={submit}
          loading={submitting}
          fullWidth
          style={{ marginTop: 12 }}
        />
      </View>
    </ScrollView>
  );
};

const Row = ({ icon, label, value, color }: any) => (
  <View style={styles.row}>
    <Icon name={icon} size={18} color={colors.textMuted} style={{ marginRight: 8 }} />
    <Text style={styles.rowLabel}>{label}</Text>
    <Text style={[styles.rowValue, color && { color }]}>{value}</Text>
  </View>
);

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  empty: { color: colors.textMuted, fontSize: 14 },
  card: {
    backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16,
    shadowColor: '#000', shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 },
  },
  headerRow: { flexDirection: 'row', alignItems: 'center', gap: 12, marginBottom: 6 },
  title: { fontSize: 20, fontWeight: '800', color: colors.text, flex: 1 },
  subtitle: { fontSize: 13, color: colors.textMuted },
  sectionTitle: { fontSize: 13, fontWeight: '700', color: colors.textSecondary, marginBottom: 12, textTransform: 'uppercase' },
  row: { flexDirection: 'row', alignItems: 'center', paddingVertical: 10, borderBottomWidth: 1, borderBottomColor: colors.border },
  rowLabel: { fontSize: 13, color: colors.textMuted, flex: 1 },
  rowValue: { fontSize: 13, fontWeight: '700', color: colors.text },
  description: { fontSize: 14, color: colors.textSecondary, lineHeight: 22 },
  notesInput: {
    backgroundColor: colors.gray50, borderRadius: 12, padding: 14, fontSize: 14,
    color: colors.text, borderWidth: 1, borderColor: colors.border, minHeight: 100,
  },
});