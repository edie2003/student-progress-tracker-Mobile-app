
import { colors } from './colors';

export const themes = {
  light: {
    background: colors.background,
    card: colors.card,
    text: colors.text,
    textSecondary: colors.textSecondary,
    textMuted: colors.textMuted,
    border: colors.border,
    primary: colors.primary,
    primaryLight: colors.primaryLight,
    shadow: colors.shadowLight,
  },
  dark: {
    background: colors.gray900,
    card: colors.gray800,
    text: colors.white,
    textSecondary: colors.gray300,
    textMuted: colors.gray500,
    border: colors.gray700,
    primary: colors.primaryLight,
    primaryLight: colors.primary,
    shadow: 'rgba(0,0,0,0.3)',
  },
};

export type ThemeMode = 'light' | 'dark';