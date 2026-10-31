import React, { useRef, useState } from 'react';
import {
  View,
  Image,
  Text,
  Pressable,
  StyleSheet,
  ScrollView,
  SafeAreaView,
  ActivityIndicator,
  KeyboardAvoidingView,
  Platform,
  Animated,
} from 'react-native';
import { StatusBar } from 'expo-status-bar';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { colors } from '../../constants/colors';
import { FormInput } from '../../components/FormInput';
import { AuthPageNav } from '../../components/layout/AuthPageNav';

export const LoginScreen = ({ navigation }: any) => {
  const { login, isLoading } = useAuth();
  // Each useState value controls its matching input and any visible status message.
  const [email, setEmail] = useState('');
  const [password, setPassword] = useState('');
  const [showPassword, setShowPassword] = useState(false);
  const [error, setError] = useState('');
  const [remember, setRemember] = useState(false);
  const [success, setSuccess] = useState(false);
  const progress = useRef(new Animated.Value(0)).current;

  const handleLogin = async () => {
    // Stop locally when required fields are empty; PHP also validates credentials server-side.
    if (!email.trim() || !password.trim()) {
      setError('Enter email and password.');
      return;
    }

    setError('');
    Animated.loop(
      Animated.sequence([
        Animated.timing(progress, { toValue: 1, duration: 650, useNativeDriver: true }),
        Animated.timing(progress, { toValue: 0, duration: 650, useNativeDriver: true }),
      ]),
    ).start();
    const result = await login(email, password, remember);
    progress.stopAnimation();

    if (!result.success) {
      setError(result.message || 'Login failed.');
    } else {
      setSuccess(true);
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
              <Animated.View
                style={[
                  styles.iconContainer,
                  { transform: [{ scale: progress.interpolate({ inputRange: [0, 1], outputRange: [1, 1.08] }) }] },
                ]}
              >
                <Image
                  source={require('../../../assets/branding/student-progress-tracker.png')}
                  style={styles.logo}
                  accessibilityLabel="Student Progress Tracker logo"
                />
              </Animated.View>

              {success ? (
                <Animated.View style={styles.successBanner}>
                  <Icon name="checkmark-circle" size={22} color={colors.success} />
                  <Text style={styles.successText}>Login successful! Loading your dashboard...</Text>
                </Animated.View>
              ) : null}
              <Text style={styles.title}>Welcome Back</Text>
              <Text style={styles.subtitle}>Sign in to continue</Text>
            </View>

            {/* value and onChangeText connect the email input to React state. */}
            <FormInput
              label="Email address"
              value={email}
              onChangeText={setEmail}
              placeholder="Enter your email"
              autoCapitalize="none"
              keyboardType="email-address"
              autoCorrect={false}
            />

            {/* Password text is masked unless the eye icon toggles showPassword. */}
            <FormInput
              label="Password"
              value={password}
              onChangeText={setPassword}
              placeholder="Enter your password"
              secureTextEntry={!showPassword}
              autoCorrect={false}
              rightIcon={showPassword ? 'eye-off-outline' : 'eye-outline'}
              onRightIconPress={() => setShowPassword(!showPassword)}
            />

            <View style={styles.loginOptions}>
              <Pressable style={styles.checkboxRow} onPress={() => setRemember((value) => !value)}>
                <View style={[styles.checkbox, remember && styles.checkboxActive]}>
                  {remember ? <Icon name="checkmark" size={14} color={colors.white} /> : null}
                </View>
                <Text style={styles.checkboxLabel}>Remember me</Text>
              </Pressable>
              <Pressable onPress={() => navigation.navigate('ForgotPassword')}>
                <Text style={styles.forgotText}>Forgot password?</Text>
              </Pressable>
            </View>

            {error ? <Text style={styles.errorText}>{error}</Text> : null}

            <Pressable style={styles.primaryButton} onPress={handleLogin} disabled={isLoading}>
              {isLoading ? <ActivityIndicator color={colors.white} /> : <Text style={styles.primaryButtonText}>Sign In</Text>}
            </Pressable>

            <Pressable onPress={() => navigation.navigate('Register')}>
              <Text style={styles.linkText}>Don't have an account? Register</Text>
            </Pressable>

            <View style={styles.divider}>
              <View style={styles.dividerLine} />
              <Text style={styles.dividerText}>or continue with</Text>
              <View style={styles.dividerLine} />
            </View>

            {/* These buttons are visual placeholders; social sign-in is not wired to a provider. */}
            <View style={styles.socialRow}>
              <Pressable style={styles.socialButton} onPress={() => {}}>
                <Icon name="logo-google" size={20} color="#DB4437" />
                <Text style={styles.socialButtonText}>Google</Text>
              </Pressable>
              <Pressable style={styles.socialButton} onPress={() => {}}>
                <Icon name="logo-apple" size={20} color={colors.gray800} />
                <Text style={styles.socialButtonText}>Apple</Text>
              </Pressable>
            </View>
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
    width: 112,
    height: 112,
    borderRadius: 20,
    overflow: 'hidden',
    alignItems: 'center',
    justifyContent: 'center',
    marginBottom: 12,
  },
  logo: { width: '100%', height: '100%', resizeMode: 'cover' },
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
  forgotText: { color: colors.primary, fontSize: 14, marginTop: 12, textAlign: 'center' },
  linkText: { color: colors.primary, fontSize: 14, marginTop: 12, textAlign: 'center' },
  errorText: { color: colors.danger, fontSize: 14, marginBottom: 12 },
  successBanner: { flexDirection: 'row', alignItems: 'center', backgroundColor: '#ECFDF5', borderRadius: 10, padding: 12, marginBottom: 14, gap: 8 },
  successText: { flex: 1, color: '#15803D', fontSize: 13, fontWeight: '600' },
  loginOptions: { flexDirection: 'row', alignItems: 'center', justifyContent: 'space-between', marginBottom: 4 },
  checkboxRow: { flexDirection: 'row', alignItems: 'center', gap: 8 },
  checkbox: { width: 20, height: 20, borderRadius: 5, borderWidth: 1.5, borderColor: colors.gray300, alignItems: 'center', justifyContent: 'center' },
  checkboxActive: { backgroundColor: colors.primary, borderColor: colors.primary },
  checkboxLabel: { color: colors.textSecondary, fontSize: 13 },
  divider: { flexDirection: 'row', alignItems: 'center', marginVertical: 16 },
  dividerLine: { flex: 1, height: 1, backgroundColor: colors.gray200 },
  dividerText: { marginHorizontal: 12, color: colors.gray500, fontSize: 12 },
  socialRow: { flexDirection: 'row', gap: 12 },
  socialButton: {
    flex: 1,
    flexDirection: 'row',
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 12,
    borderColor: colors.gray200,
    borderWidth: 1.5,
    borderRadius: 12,
    gap: 8,
  },
  socialButtonText: { fontSize: 14, fontWeight: '600', color: colors.text },
});