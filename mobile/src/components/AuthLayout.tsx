import { View, Text, StyleSheet, Pressable } from 'react-native';
import { ReactNode } from 'react';
import { colors } from '../constants/colors';

type AuthLayoutProps = {
  title: string;
  subtitle: string;
  children: ReactNode;
  onBack?: () => void;
};

export const AuthLayout = ({ title, subtitle, children, onBack }: AuthLayoutProps) => {
  return (
    <View style={styles.card}>
      <View style={styles.badge}>
        <Text style={styles.badgeText}>STUDENT PROGRESS TRACKER</Text>
      </View>
      {onBack && (
        <Pressable onPress={onBack}>
          <Text style={styles.backText}>← Back</Text>
        </Pressable>
      )}
      <Text style={styles.title}>{title}</Text>
      <Text style={styles.subtitle}>{subtitle}</Text>
      {children}
    </View>
  );
};

const styles = StyleSheet.create({
  card: {
    backgroundColor: colors.white,
    borderRadius: 22,
    padding: 24,
    shadowColor: colors.primary,
    shadowOpacity: 0.1,
    shadowRadius: 18,
    shadowOffset: { width: 0, height: 10 },
  },
  badge: {
    alignSelf: 'flex-start',
    backgroundColor: colors.primaryLight,
    borderRadius: 999,
    paddingHorizontal: 12,
    paddingVertical: 6,
    marginBottom: 16,
  },
  badgeText: {
    color: colors.primary,
    fontSize: 11,
    fontWeight: '800',
    letterSpacing: 1.4,
  },
  backText: {
    color: colors.primary,
    fontSize: 14,
    marginBottom: 10,
  },
  title: {
    color: colors.text,
    fontSize: 30,
    fontWeight: '800',
    marginBottom: 8,
  },
  subtitle: {
    color: colors.textLight,
    fontSize: 16,
    marginBottom: 20,
  },
});