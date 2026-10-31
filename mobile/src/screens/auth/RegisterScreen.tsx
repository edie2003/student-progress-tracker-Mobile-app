import React, { useMemo, useRef, useState } from 'react';
import {
  View,
  Text,
  TextInput,
  Pressable,
  StyleSheet,
  ScrollView,
  SafeAreaView,
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
  Linking,
  Animated,
} from 'react-native';
import { StatusBar } from 'expo-status-bar';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { colors } from '../../constants/colors';
import { validators } from '../../utils/validators';
import { AuthPageNav } from '../../components/layout/AuthPageNav';
import { config } from '../../constants/config';

export const RegisterScreen = ({ navigation }: any) => {
  const { register, isLoading } = useAuth();
  const apiBaseUrl = config.API_URL.replace(/\/api\/apis\.php.*$/, '');
  const termsUrl = `${apiBaseUrl}/public/terms.php?from=app`;
  const privacyUrl = `${apiBaseUrl}/public/privacy.php?from=app`;

  // Form fields are controlled inputs; handleRegister sends this object to the API.
  const [form, setForm] = useState({
    full_name: '',
    email: '',
    password: '',
    confirm_password: '',
    role: 'student',
    child_reg_number: '',
    relationship: 'Guardian',
  });

  const [showPassword, setShowPassword] = useState(false);
  const [showConfirmPassword, setShowConfirmPassword] = useState(false);
  const [termsAccepted, setTermsAccepted] = useState(false);
  const [error, setError] = useState('');
  const [success, setSuccess] = useState(false);
  const successScale = useRef(new Animated.Value(0.8)).current;

  // Derive password strength whenever the password changes.
  const passwordStrength = useMemo(() => {
    const password = form.password;
    let score = 0;
    if (password.length >= 8) score += 20;
    if (password.length >= 12) score += 20;
    if (/[a-z]/.test(password)) score += 20;
    if (/[A-Z]/.test(password)) score += 20;
    if (/\d/.test(password)) score += 10;
    if (/[^A-Za-z\d\s]/.test(password)) score += 10;
    return {
      score,
      label: score < 30 ? 'Weak' : score < 60 ? 'Fair' : score < 80 ? 'Good' : 'Strong',
      color: score < 30 ? colors.danger : score < 60 ? colors.warning : score < 80 ? colors.info : colors.success,
    };
  }, [form.password]);

  const handleRegister = async () => {
    // Validate before the network request; server-side validation remains authoritative.
    if (!form.full_name.trim() || !form.email.trim() || !form.password.trim()) {
      setError('Fill in all required fields.');
      return;
    }
    if (!validators.isValidEmail(form.email)) {
      setError('Please enter a valid email address.');
      return;
    }
    if (!validators.isStrongPassword(form.password)) {
      setError('Password must be 8-16 characters and include uppercase, lowercase, a number, and a special character, with no spaces.');
      return;
    }
    if (form.password !== form.confirm_password) {
      setError('Passwords do not match.');
      return;
    }
    if (form.role === 'parent' && !form.child_reg_number.trim()) {
      setError("Enter your child's registration number.");
      return;
    }
    if (!termsAccepted) {
      setError('Please accept the Terms of Service and Privacy Policy to continue.');
      return;
    }

    setError('');
    const result = await register(form);

    if (result.success) {
      setSuccess(true);
      Animated.spring(successScale, { toValue: 1, useNativeDriver: true }).start();
      setTimeout(() => navigation.navigate('Login'), 1800);
    } else {
      setError(result.message || 'Registration failed.');
    }
  };

  return (
    <SafeAreaView style={styles.safeArea}>
      <StatusBar style="dark" />
      <KeyboardAvoidingView
        style={styles.container}
        behavior={Platform.OS === 'ios' ? 'padding' : 'height'}
      >
        <ScrollView contentContainerStyle={styles.scrollContainer} keyboardShouldPersistTaps="handled">
          <View style={styles.card}>
            <View style={styles.header}>
              <View style={styles.iconContainer}>
                <Icon name="person-add-outline" size={32} color={colors.white} />
              </View>

              {success ? (
                <Animated.View style={[styles.successPanel, { transform: [{ scale: successScale }] }]}>
                  <Icon name="checkmark-circle" size={48} color={colors.success} />
                  <Text style={styles.successTitle}>Account created successfully!</Text>
                  <Text style={styles.successBody}>Taking you to the login screen...</Text>
                </Animated.View>
              ) : null}
              <Text style={styles.title}>Create New Account</Text>
              <Text style={styles.subtitle}>Join the community</Text>
            </View>

            {/* value reads the form state; onChangeText updates only this field. */}
            <TextInput
              style={styles.input}
              placeholder="Full name"
              placeholderTextColor={colors.gray500}
              value={form.full_name}
              onChangeText={(t) => setForm({ ...form, full_name: t })}
            />

            <TextInput
              style={styles.input}
              placeholder="Email address"
              placeholderTextColor={colors.gray500}
              value={form.email}
              onChangeText={(t) => setForm({ ...form, email: t })}
              autoCapitalize="none"
              keyboardType="email-address"
              autoCorrect={false}
            />

            {/* Password inputs keep values in component state; only the backend hashes/stores them. */}
            <View style={styles.passwordWrapper}>
              <TextInput
                style={styles.inputPassword}
                placeholder="Password (min 8 chars)"
                placeholderTextColor={colors.gray500}
                value={form.password}
                onChangeText={(t) => setForm({ ...form, password: t })}
                secureTextEntry={!showPassword}
                autoCorrect={false}
              />
              <Pressable style={styles.eyeButton} onPress={() => setShowPassword(!showPassword)}>
                <Icon name={showPassword ? 'eye-off-outline' : 'eye-outline'} size={22} color={colors.gray500} />
              </Pressable>
            </View>
            <View style={styles.strengthTrack}>
              <Animated.View style={[styles.strengthFill, { width: `${passwordStrength.score}%`, backgroundColor: passwordStrength.color }]} />
            </View>
            <View style={styles.strengthMeta}>
              <Text style={[styles.strengthText, { color: passwordStrength.color }]}>
                {form.password ? passwordStrength.label : 'Password strength'}
              </Text>
              <Text style={styles.passwordHint}>8-16 chars, upper/lowercase, number + symbol</Text>
            </View>

            <View style={styles.passwordWrapper}>
              <TextInput
                style={styles.inputPassword}
                placeholder="Confirm password"
                placeholderTextColor={colors.gray500}
                value={form.confirm_password}
                onChangeText={(t) => setForm({ ...form, confirm_password: t })}
                secureTextEntry={!showConfirmPassword}
                autoCorrect={false}
              />
              <Pressable style={styles.eyeButton} onPress={() => setShowConfirmPassword(!showConfirmPassword)}>
                <Icon name={showConfirmPassword ? 'eye-off-outline' : 'eye-outline'} size={22} color={colors.gray500} />
              </Pressable>
            </View>

            {/* Selecting a role controls both the registration payload and role-specific fields. */}
            <View style={styles.roleSelector}>
              <Text style={styles.label}>Register as</Text>
              <View style={styles.roleRow}>
                {['student', 'instructor', 'parent'].map((role) => (
                  <Pressable
                    key={role}
                    style={[
                      styles.roleButton,
                      form.role === role && styles.roleButtonActive,
                    ]}
                    onPress={() => setForm({ ...form, role })}
                  >
                    <Text
                      style={[
                        styles.roleButtonText,
                        form.role === role && styles.roleButtonTextActive,
                      ]}
                    >
                      {role.charAt(0).toUpperCase() + role.slice(1)}
                    </Text>
                  </Pressable>
                ))}
              </View>
            </View>

            {form.role === 'parent' ? (
              <View>
                {/* Parent registration uses the child's existing registration number for linking. */}
                <TextInput
                  style={styles.input}
                  placeholder="Child registration number (e.g. REG-2026-001)"
                  placeholderTextColor={colors.gray500}
                  value={form.child_reg_number}
                  onChangeText={(t) => setForm({ ...form, child_reg_number: t.toUpperCase() })}
                  autoCapitalize="characters"
                  autoCorrect={false}
                />
                <TextInput
                  style={styles.input}
                  placeholder="Relationship (Guardian, Mother, Father)"
                  placeholderTextColor={colors.gray500}
                  value={form.relationship}
                  onChangeText={(relationship) => setForm({ ...form, relationship })}
                />
              </View>
            ) : null}

            <View style={styles.termsRow}>
              <Pressable
                style={[styles.checkbox, termsAccepted && styles.checkboxActive]}
                onPress={() => setTermsAccepted((value) => !value)}
              >
                {termsAccepted ? <Icon name="checkmark" size={14} color={colors.white} /> : null}
              </Pressable>
              <Text style={styles.termsText}>
                I agree to the{' '}
                <Text style={styles.inlineLink} onPress={() => Linking.openURL(termsUrl)}>
                  Terms of Service
                </Text>
                {' '}and{' '}
                <Text style={styles.inlineLink} onPress={() => Linking.openURL(privacyUrl)}>
                  Privacy Policy
                </Text>
              </Text>
            </View>

            {error ? <Text style={styles.errorText}>{error}</Text> : null}

            <Pressable style={styles.primaryButton} onPress={handleRegister} disabled={isLoading}>
              {isLoading ? <ActivityIndicator color={colors.white} /> : <Text style={styles.primaryButtonText}>Create New Account</Text>}
            </Pressable>

            <Pressable onPress={() => navigation.navigate('Login')}>
              <Text style={styles.linkText}>Already have an account? Sign in here</Text>
            </Pressable>
          </View>
        </ScrollView>
      </KeyboardAvoidingView>
      <AuthPageNav navigation={navigation} />
    </SafeAreaView>
  );
};

const styles = StyleSheet.create({
  safeArea: { flex: 1, backgroundColor: colors.background },
  container: { flex: 1 },
  scrollContainer: { flexGrow: 1, justifyContent: 'center', padding: 20 },
  card: {
    backgroundColor: colors.white,
    borderRadius: 24,
    padding: 24,
    shadowColor: colors.primary,
    shadowOpacity: 0.1,
    shadowRadius: 18,
    shadowOffset: { width: 0, height: 10 },
  },
  header: { alignItems: 'center', marginBottom: 24 },
  iconContainer: {
    width: 64,
    height: 64,
    borderRadius: 32,
    backgroundColor: colors.primary,
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 12,
  },
  title: { fontSize: 28, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 16, color: colors.textMuted },
  input: {
    backgroundColor: colors.white,
    borderColor: colors.gray200,
    borderWidth: 1.5,
    borderRadius: 12,
    padding: 14,
    fontSize: 16,
    color: colors.text,
    marginBottom: 12,
  },
  passwordWrapper: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.white,
    borderColor: colors.gray200,
    borderWidth: 1.5,
    borderRadius: 12,
    marginBottom: 12,
  },
  inputPassword: { flex: 1, padding: 14, fontSize: 16, color: colors.text },
  eyeButton: { padding: 14 },
  primaryButton: {
    backgroundColor: colors.primary,
    borderRadius: 12,
    paddingVertical: 16,
    alignItems: 'center',
    marginTop: 8,
  },
  primaryButtonText: { color: colors.white, fontSize: 16, fontWeight: '700' },
  linkText: { color: colors.primary, fontSize: 14, marginTop: 12, textAlign: 'center' },
  termsRow: {
    flexDirection: 'row',
    alignItems: 'flex-start',
    marginBottom: 12,
    marginTop: 4,
  },
  checkbox: {
    width: 18,
    height: 18,
    borderRadius: 4,
    borderWidth: 1.5,
    borderColor: colors.gray300,
    backgroundColor: colors.white,
    alignItems: 'center',
    justifyContent: 'center',
    marginRight: 10,
    marginTop: 3,
  },
  checkboxActive: {
    backgroundColor: colors.primary,
    borderColor: colors.primary,
  },
  termsText: {
    flex: 1,
    color: colors.textSecondary,
    fontSize: 13,
    lineHeight: 20,
  },
  inlineLink: {
    color: colors.primary,
    fontWeight: '700',
    textDecorationLine: 'underline',
  },
  errorText: { color: colors.danger, fontSize: 14, marginBottom: 12 },
  strengthTrack: { height: 5, borderRadius: 3, backgroundColor: colors.gray200, overflow: 'hidden', marginTop: -5, marginBottom: 5 },
  strengthFill: { height: '100%', borderRadius: 3 },
  strengthMeta: { flexDirection: 'row', justifyContent: 'space-between', marginBottom: 10 },
  strengthText: { fontSize: 12, fontWeight: '700' },
  passwordHint: { flex: 1, textAlign: 'right', color: colors.textMuted, fontSize: 10, marginLeft: 8 },
  successPanel: { alignItems: 'center', backgroundColor: '#ECFDF5', borderRadius: 16, padding: 18, marginBottom: 16 },
  successTitle: { color: '#15803D', fontSize: 16, fontWeight: '800', marginTop: 8 },
  successBody: { color: colors.textSecondary, fontSize: 13, marginTop: 4 },

  roleSelector: {
    marginBottom: 12,
  },
  label: {
    fontSize: 14,
    fontWeight: '600',
    color: colors.text,
    marginBottom: 8,
  },
  roleRow: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 8,
  },
  roleButton: {
    flex: 1,
    minWidth: '22%',
    paddingVertical: 10,
    paddingHorizontal: 8,
    borderRadius: 8,
    backgroundColor: colors.gray100,
    alignItems: 'center',
  },
  roleButtonActive: {
    backgroundColor: colors.primary,
  },
  roleButtonText: {
    fontSize: 12,
    fontWeight: '600',
    color: colors.text,
  },
  roleButtonTextActive: {
    color: colors.white,
  },
});