import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type ReportItemProps = {
  type: string;
  date: string;
  id?: number;
};

export const ReportItem = ({ type, date, id }: ReportItemProps) => {
  return (
    <View style={styles.container}>
      <View style={{ flex: 1 }}>
        <Text style={styles.title}>{type}</Text>
        <Text style={styles.subtitle}>{date}</Text>
      </View>
      <Text style={styles.id}>#{id || 'N/A'}</Text>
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
  id: { color: colors.primary, fontSize: 12, fontWeight: '700' },
});