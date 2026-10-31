
import React from 'react';
import { View, Text, StyleSheet, TouchableOpacity } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../../constants/colors';

interface ModuleItemProps {
  code: string;
  name: string;
  instructor: string;
  credits: number;
  semester: number;
  onPress?: () => void;
}

export const ModuleItem: React.FC<ModuleItemProps> = ({
  code,
  name,
  instructor,
  credits,
  semester,
  onPress,
}) => {
  return (
    <TouchableOpacity style={styles.container} onPress={onPress} activeOpacity={0.7}>
      <View style={styles.header}>
        <View style={styles.codeBadge}>
          <Text style={styles.codeText}>{code}</Text>
        </View>
        <Text style={styles.credits}>{credits} credits</Text>
      </View>
      <Text style={styles.name}>{name}</Text>
      <Text style={styles.instructor}>👨‍🏫 {instructor}</Text>
      <Text style={styles.semester}>Semester {semester}</Text>
      <Icon name="chevron-forward-outline" size={20} color={colors.gray400} style={styles.arrow} />
    </TouchableOpacity>
  );
};

const styles = StyleSheet.create({
  container: {
    backgroundColor: colors.card,
    borderRadius: 12,
    padding: 16,
    marginBottom: 12,
    borderWidth: 1,
    borderColor: colors.border,
    position: 'relative',
  },
  header: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
    marginBottom: 8,
  },
  codeBadge: {
    backgroundColor: colors.primaryLight,
    paddingHorizontal: 10,
    paddingVertical: 4,
    borderRadius: 6,
  },
  codeText: {
    color: colors.primary,
    fontSize: 12,
    fontWeight: '600',
  },
  credits: {
    fontSize: 12,
    color: colors.textMuted,
  },
  name: {
    fontSize: 16,
    fontWeight: '700',
    color: colors.text,
    marginBottom: 4,
  },
  instructor: {
    fontSize: 13,
    color: colors.textSecondary,
  },
  semester: {
    fontSize: 12,
    color: colors.textMuted,
    marginTop: 4,
  },
  arrow: {
    position: 'absolute',
    right: 16,
    top: 16,
  },
});