import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type GradeItemProps = {
  moduleName: string;
  assessmentTitle?: string;
  score: number;
  totalMarks: number;
  percentage: number;
};

export const GradeItem = ({
  moduleName,
  assessmentTitle,
  score,
  totalMarks,
  percentage,
}: GradeItemProps) => {
  return (
    <View style={styles.container}>
      <View style={{ flex: 1 }}>
        <Text style={styles.title}>{moduleName}</Text>
        <Text style={styles.subtitle}>{assessmentTitle || 'Assessment'}</Text>
      </View>
      <View style={{ alignItems: 'flex-end' }}>
        <Text style={styles.subtitle}>
          {score}/{totalMarks}
        </Text>
        <Text style={styles.percentage}>{percentage}%</Text>
      </View>
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    borderBottomColor: colors.border,
    borderBottomWidth: 1,
    flexDirection: 'row',
    justifyContent: 'space-between',
    paddingVertical: 12,
  },
  title: { color: colors.text, fontSize: 15, fontWeight: '700' },
  subtitle: { color: colors.textLight, fontSize: 12, marginTop: 4 },
  percentage: { color: colors.primary, fontSize: 12, fontWeight: '700', marginTop: 4 },
});