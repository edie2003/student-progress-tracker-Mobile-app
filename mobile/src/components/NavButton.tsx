import { Pressable, Text, StyleSheet } from 'react-native';
import { colors } from '../constants/colors';

type NavButtonProps = {
  label: string;
  active: boolean;
  onPress: () => void;
};

export const NavButton = ({ label, active, onPress }: NavButtonProps) => {
  return (
    <Pressable
      onPress={onPress}
      style={[styles.button, active && styles.buttonActive]}
    >
      <Text style={active ? styles.textActive : styles.text}>{label}</Text>
    </Pressable>
  );
};

const styles = StyleSheet.create({
  button: {
    backgroundColor: colors.white,
    borderRadius: 8,
    paddingHorizontal: 12,
    paddingVertical: 8,
  },
  buttonActive: {
    backgroundColor: colors.primary,
  },
  text: {
    color: colors.primary,
    fontSize: 12,
    fontWeight: '700',
  },
  textActive: {
    color: colors.white,
    fontSize: 12,
    fontWeight: '700',
  },
});