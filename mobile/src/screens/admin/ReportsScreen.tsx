
import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  Pressable,
  TextInput,
  Alert,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const ReportsScreen = () => {
  const { token } = useAuth();
  const [reportType, setReportType] = useState('');
  const [studentId, setStudentId] = useState('');
  const [courseId, setCourseId] = useState('');
  const [moduleId, setModuleId] = useState('');
  const [loading, setLoading] = useState(false);

  const handleGenerateReport = async () => {
    if (!reportType) {
      Alert.alert('Error', 'Please select a report type.');
      return;
    }

    const payload: any = { report_type: reportType };
    if (reportType === 'individual' || reportType === 'attendance') {
      if (!studentId) { Alert.alert('Error', 'Student ID required.'); return; }
      payload.student_id = parseInt(studentId);
    }
    if (reportType === 'class') {
      if (!courseId) { Alert.alert('Error', 'Course ID required.'); return; }
      payload.class_id = parseInt(courseId);
    }
    if (reportType === 'performance') {
      if (!moduleId) { Alert.alert('Error', 'Module ID required.'); return; }
      payload.module_id = parseInt(moduleId);
    }

    setLoading(true);
    const result = await api.post('reports', payload, token);
    setLoading(false);

    if (result.success) {
      Alert.alert('Success', 'Report generated successfully!');
    } else {
      Alert.alert('Error', result.message || 'Failed to generate report.');
    }
  };

  const reportTypes = [
    { key: 'individual', label: 'Individual Student' },
    { key: 'class', label: 'Class Report' },
    { key: 'attendance', label: 'Attendance Report' },
    { key: 'performance', label: 'Performance Report' },
    { key: 'summary', label: 'Summary Report' },
  ];

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.contentContainer} showsVerticalScrollIndicator={false}>
      <Text style={styles.title}>Reports</Text>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Generate Report</Text>

        <Text style={styles.label}>Report Type</Text>
        <View style={styles.typeGrid}>
          {reportTypes.map((type) => (
            <Pressable
              key={type.key}
              style={[styles.typeButton, reportType === type.key && styles.typeButtonActive]}
              onPress={() => setReportType(type.key)}
            >
              <Text style={[styles.typeButtonText, reportType === type.key && styles.typeButtonTextActive]}>
                {type.label}
              </Text>
            </Pressable>
          ))}
        </View>

        {(reportType === 'individual' || reportType === 'attendance') && (
          <TextInput
            style={styles.input}
            placeholder="Student ID"
            keyboardType="numeric"
            value={studentId}
            onChangeText={setStudentId}
          />
        )}
        {reportType === 'class' && (
          <TextInput
            style={styles.input}
            placeholder="Course ID"
            keyboardType="numeric"
            value={courseId}
            onChangeText={setCourseId}
          />
        )}
        {reportType === 'performance' && (
          <TextInput
            style={styles.input}
            placeholder="Module ID"
            keyboardType="numeric"
            value={moduleId}
            onChangeText={setModuleId}
          />
        )}

        <Pressable style={styles.generateButton} onPress={handleGenerateReport} disabled={loading}>
          <Text style={styles.generateButtonText}>
            {loading ? 'Generating...' : 'Generate Report'}
          </Text>
        </Pressable>
      </View>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  contentContainer: { padding: 16, paddingBottom: 40 },
  title: { fontSize: 28, fontWeight: '800', color: colors.text, marginBottom: 16 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 10, shadowOffset: { width: 0, height: 2 } },
  cardTitle: { fontSize: 18, fontWeight: '700', color: colors.text, marginBottom: 12 },
  label: { fontSize: 14, fontWeight: '600', color: colors.text, marginBottom: 8 },
  typeGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 8, marginBottom: 12 },
  typeButton: { paddingHorizontal: 14, paddingVertical: 8, borderRadius: 8, backgroundColor: colors.gray100 },
  typeButtonActive: { backgroundColor: colors.primary },
  typeButtonText: { fontSize: 13, color: colors.text },
  typeButtonTextActive: { color: colors.white },
  input: { backgroundColor: colors.white, borderColor: colors.gray200, borderWidth: 1.5, borderRadius: 12, padding: 14, fontSize: 16, color: colors.text, marginBottom: 12 },
  generateButton: { backgroundColor: colors.primary, borderRadius: 12, paddingVertical: 14, alignItems: 'center' },
  generateButtonText: { color: colors.white, fontSize: 16, fontWeight: '700' },
});