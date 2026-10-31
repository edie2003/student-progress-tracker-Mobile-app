
export const colors = {
  // ===== PRIMARY - Purple/Blue Theme =====
  primary: '#6C63FF',
  primaryDark: '#5A52D5',
  primaryLight: '#8B83FF',
  primaryGradient: ['#6C63FF', '#7C3AED'],
  
  // ===== SECONDARY =====
  secondary: '#2D2B4A',
  secondaryLight: '#4A4A6A',
  secondaryDark: '#1A1A2E',
  
  // ===== ACCENTS =====
  success: '#22C55E',
  successLight: '#86EFAC',
  warning: '#F59E0B',
  warningLight: '#FCD34D',
  danger: '#EF4444',
  dangerLight: '#FCA5A5',
  info: '#06B6D4',
  infoLight: '#67E8F9',
  pink: '#EC4899',
  pinkLight: '#F9A8D4',
  purple: '#7C3AED',
  purpleLight: '#A78BFA',
  orange: '#F97316',
  teal: '#14B8A6',
  
  // ===== NEUTRALS =====
  white: '#FFFFFF',
  black: '#000000',
  gray50: '#F8F7FF',
  gray100: '#F0EFF8',
  gray200: '#E8E7F0',
  gray300: '#D0CFE0',
  gray400: '#A8A7C0',
  gray500: '#8A8AA8',
  gray600: '#6A6A8A',
  gray700: '#4A4A6A',
  gray800: '#2D2B4A',
  gray900: '#1A1A2E',
  
  // ===== SURFACES =====
  background: '#F5F5FA',
  card: '#FFFFFF',
  border: '#E8E7F0',
  
  // ===== TEXT =====
  text: '#1A1A2E',
  textSecondary: '#4A4A6A',
  textMuted: '#8A8AA8',
  textLight: '#C4C3D6',
  textWhite: '#FFFFFF',
  
  // ===== SHADOWS =====
  shadowLight: 'rgba(108, 99, 255, 0.08)',
  shadowMedium: 'rgba(108, 99, 255, 0.16)',
  shadowDark: 'rgba(108, 99, 255, 0.25)',
  
  transparent: 'transparent',
  overlay: 'rgba(0,0,0,0.5)',
};

export type Color = keyof typeof colors;