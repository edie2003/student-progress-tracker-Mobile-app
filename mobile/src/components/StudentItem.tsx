import { View, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type StudentItemProps = {
  name: string;
  email: string;
  regNumber?: string;
};

export const StudentItem = ({ name, email, regNumber }: StudentItemProps) => {
  return (
    <View style={styles.container}>
      <View style={{ flex: 1 }}>
        <Text style={styles.title}>{name}</Text>
        <Text style={styles.subtitle}>{email}</Text>
      </View>
      <Text style={styles.regNumber}>{regNumber || 'N/A'}</Text>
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
  regNumber: { color: colors.primary, fontSize: 12, fontWeight: '700' },
});