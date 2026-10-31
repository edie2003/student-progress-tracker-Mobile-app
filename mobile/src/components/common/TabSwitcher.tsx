
import React from 'react';
import { View, Text, Pressable, StyleSheet } from 'react-native';
import { colors } from '../../constants/colors';

type Tab = { key: string; label: string; badge?: number };

type Props = {
  tabs: Tab[];
  active: string;
  onChange: (key: string) => void;
};

export const TabSwitcher = ({ tabs, active, onChange }: Props) => (
  <View style={styles.container}>
    {tabs.map((t) => {
      const isActive = t.key === active;
      return (
        <Pressable
          key={t.key}
          style={[styles.tab, isActive && styles.tabActive]}
          onPress={() => onChange(t.key)}
        >
          <Text style={[styles.label, isActive && styles.labelActive]}>
            {t.label}
            {t.badge !== undefined && t.badge > 0 ? ` (${t.badge})` : ''}
          </Text>
        </Pressable>
      );
    })}
  </View>
);

const styles = StyleSheet.create({
  container: { flexDirection: 'row', gap: 6, flexWrap: 'wrap' },
  tab: { paddingHorizontal: 14, paddingVertical: 8, borderRadius: 20, backgroundColor: colors.gray100 },
  tabActive: { backgroundColor: colors.primary },
  label: { fontSize: 12, fontWeight: '600', color: colors.text },
  labelActive: { color: '#fff' },
});