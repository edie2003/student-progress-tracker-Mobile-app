
import React from 'react';
import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../../../constants/colors';

interface GradeItemProps {
  moduleName: string;
  assessmentTitle: string;
  score: number;
  totalMarks: number;
  percentage: number;
  letterGrade: string;
}

export const GradeItem: React.FC<GradeItemProps> = ({
  moduleName,
  assessmentTitle,
  score,
  totalMarks,
  percentage,
  letterGrade,
}) => {
  const getGradeColor = (grade: string) => {
    switch (grade) {
      case 'A': return colors.success;
      case 'B': return colors.primary;
      case 'C': return colors.warning;
      case 'D': return colors.orange;
      default: return colors.danger;
    }
  };

  return (
    <View style={styles.container}>
      <View style={styles.left}>
        <Text style={styles.moduleName}>{moduleName}</Text>
        <Text style={styles.assessmentTitle}>{assessmentTitle}</Text>
      </View>
      <View style={styles.right}>
        <Text style={styles.score}>
          {score}/{totalMarks}
        </Text>
        <Text style={styles.percentage}>{percentage}%</Text>
        <View style={[styles.gradeBadge, { backgroundColor: getGradeColor(letterGrade) }]}>
          <Text style={styles.gradeText}>{letterGrade}</Text>
        </View>
      </View>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    paddingVertical: 12,
    borderBottomWidth: 1,
    borderBottomColor: colors.border,
  },
  left: {
    flex: 1,
  },
  moduleName: {
    fontSize: 14,
    fontWeight: '600',
    color: colors.text,
  },
  assessmentTitle: {
    fontSize: 12,
    color: colors.textMuted,
    marginTop: 2,
  },
  right: {
    alignItems: 'flex-end',
    gap: 2,
  },
  score: {
    fontSize: 12,
    color: colors.textSecondary,
  },
  percentage: {
    fontSize: 14,
    fontWeight: '700',
    color: colors.primary,
  },
  gradeBadge: {
    paddingHorizontal: 8,
    paddingVertical: 2,
    borderRadius: 4,
    marginTop: 2,
  },
  gradeText: {
    color: colors.white,
    fontSize: 12,
    fontWeight: '700',
  },
});