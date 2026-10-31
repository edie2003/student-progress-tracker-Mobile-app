
import React, { useEffect, useState } from 'react';
import { View, Text, StyleSheet } from 'react-native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { ScreenContainer } from '../../components/ScreenContainer';
import { LoadingSpinner } from '../../components/LoadingSpinner';

export const GradesScreen = () => {
  const { token } = useAuth();
  const [grades, setGrades] = useState<any>(null);
  const [loading, setLoading] = useState(true);

  useEffect(() => {
    fetchGrades();
  }, []);

  const fetchGrades = async () => {
    if (!token) return;
    const result = await api.get('grades', token);
    if (result.success) {
      setGrades(result.data);
    }
    setLoading(false);
  };

  if (loading) {
    return <LoadingSpinner message="Loading grades..." />;
  }

  return (
    <ScreenContainer title="Grades">
      <View style={[styles.card, styles.gpaCard]}>
        <Text style={styles.gpaCardTitle}>Current GPA</Text>
        <Text style={styles.gpaValue}>{(grades?.gpa || 0).toFixed(2)}</Text>
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>All Grades</Text>
        {grades?.grades?.length > 0 ? (
          grades.grades.map((item: any, index: number) => (
            <View key={index} style={styles.gradeItem}>
              <View>
                <Text style={styles.gradeItemTitle}>{item.module_name}</Text>
                <Text style={styles.gradeItemSub}>{item.assessment_title || item.assessment_type}</Text>
              </View>
              <View style={styles.gradeItemRight}>
                <Text style={styles.gradeItemScore}>{item.percentage}%</Text>
                <Text style={styles.gradeItemLetter}>{item.letter_grade}</Text>
              </View>
            </View>
          ))
        ) : (
          <Text style={styles.emptyText}>No grades available.</Text>
        )}
      </View>
    </ScreenContainer>
  );
};

const styles = StyleSheet.create({
  card: {
    backgroundColor: colors.white,
    borderRadius: 16,
    padding: 16,
    marginBottom: 16,
    shadowColor: colors.black,
    shadowOpacity: 0.04,
    shadowRadius: 10,
    shadowOffset: { width: 0, height: 2 },
  },
  cardTitle: {
    fontSize: 18,
    fontWeight: '700',
    color: colors.text,
    marginBottom: 12,
  },
  gpaCard: {
    alignItems: 'center',
    backgroundColor: colors.primary,
    paddingVertical: 24,
  },
  gpaCardTitle: {
    color: colors.white,
    fontSize: 14,
    fontWeight: '600',
  },
  gpaValue: {
    fontSize: 48,
    fontWeight: '800',
    color: colors.white,
  },
  gradeItem: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingVertical: 12,
    borderBottomColor: colors.gray100,
    borderBottomWidth: 1,
  },
  gradeItemTitle: {
    fontSize: 14,
    fontWeight: '600',
    color: colors.text,
  },
  gradeItemSub: {
    fontSize: 12,
    color: colors.textMuted,
  },
  gradeItemRight: {
    alignItems: 'flex-end',
  },
  gradeItemScore: {
    fontSize: 16,
    fontWeight: '700',
    color: colors.primary,
  },
  gradeItemLetter: {
    fontSize: 14,
    fontWeight: '700',
    color: colors.primary,
  },
  emptyText: {
    color: colors.textMuted,
    fontSize: 14,
    textAlign: 'center',
    paddingVertical: 12,
  },
});