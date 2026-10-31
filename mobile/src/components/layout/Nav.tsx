import React from 'react';
import { Pressable, StyleSheet, Text, View } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

export type NavItem = {
  key: string;
  label: string;
  icon: string;
};

type NavProps = {
  visible: boolean;
  items: NavItem[];
  onClose: () => void;
  onItemPress: (key: string) => void;
  title?: string;
};

export const Nav = ({
  visible,
  items,
  onClose,
  onItemPress,
  title = 'More',
}: NavProps) => {
  if (!visible) return null;

  return (
    <View style={styles.overlay}>
      <Pressable style={styles.backdrop} onPress={onClose} accessibilityLabel="Close menu" />
      <View style={styles.drawer}>
        <View style={styles.header}>
          <Text style={styles.title}>{title}</Text>
          <Pressable
            onPress={onClose}
            style={styles.closeButton}
            accessibilityRole="button"
            accessibilityLabel="Close menu"
            hitSlop={8}
          >
            <Icon name="close" size={24} color={colors.text} />
          </Pressable>
        </View>
        {items.map((item) => (
          <Pressable
            key={item.key}
            style={styles.item}
            onPress={() => onItemPress(item.key)}
            accessibilityRole="button"
          >
            <Icon name={item.icon} size={22} color={colors.primary} />
            <Text style={styles.itemLabel}>{item.label}</Text>
            <Icon name="chevron-forward" size={18} color={colors.gray400} />
          </Pressable>
        ))}
      </View>
    </View>
  );
};

const styles = StyleSheet.create({
  overlay: {
    ...StyleSheet.absoluteFill,
    bottom: 60,
    zIndex: 100,
    elevation: 100,
  },
  backdrop: { ...StyleSheet.absoluteFill, backgroundColor: 'rgba(15, 23, 42, 0.42)' },
  drawer: {
    position: 'absolute',
    top: 0,
    right: 0,
    bottom: 0,
    width: '82%',
    maxWidth: 360,
    marginLeft: 'auto',
    backgroundColor: colors.white,
    paddingTop: 52,
    paddingHorizontal: 20,
    shadowColor: '#000',
    shadowOpacity: 0.18,
    shadowRadius: 18,
    shadowOffset: { width: -4, height: 0 },
    elevation: 12,
    zIndex: 101,
  },
  header: {
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'space-between',
    paddingBottom: 18,
    borderBottomWidth: 1,
    borderBottomColor: colors.border,
  },
  title: { color: colors.text, fontSize: 24, fontWeight: '800' },
  closeButton: { padding: 4 },
  item: {
    flexDirection: 'row',
    alignItems: 'center',
    gap: 14,
    paddingVertical: 16,
    borderBottomWidth: 1,
    borderBottomColor: colors.gray100,
  },
  itemLabel: { flex: 1, color: colors.text, fontSize: 15, fontWeight: '700' },
});
