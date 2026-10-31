
import React, { useState } from 'react';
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
  Alert,
} from 'react-native';
import { StatusBar } from 'expo-status-bar';
import Icon from 'react-native-vector-icons/Ionicons';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { validators } from '../../utils/validators';
import { AuthPageNav } from '../../components/layout/AuthPageNav';

export const ForgotPasswordScreen = ({ navigation }: any) => {
  const [email, setEmail] = useState('');
  const [loading, setLoading] = useState(false);
  const [error, setError] = useState('');
  const [step, setStep] = useState<1 | 2>(1);
  const [resetCode, setResetCode] = useState('');

  const handleSendReset = async () => {
    if (!email.trim() || !validators.isValidEmail(email)) {
      setError('Please enter a valid email address.');
      return;
    }

    setLoading(true);
    setError('');

    try {
      const result = await api.request('forgot-password', {
        method: 'POST',
        body: { email },
      });

      if (result.success) {
        Alert.alert(
          'Check Your Email',
          'We sent a reset link and a six-digit code. You can use either option.',
          [{ text: 'OK', onPress: () => setStep(2) }]
        );
      } else {
        setError(result.message || 'Failed to send reset link.');
      }
    } catch (err: any) {
      setError('Network error. Please try again.');
    } finally {
      setLoading(false);
    }
  };

  const handleVerifyCode = async () => {
    if (!/^\d{6}$/.test(resetCode)) {
      setError('Enter the six-digit code from your email.');
      return;
    }
    setLoading(true);
    setError('');
    const result = await api.request('verify-reset-code', {
      method: 'POST',
      body: { email, reset_code: resetCode },
    });
    setLoading(false);
    if (result.success) {
      navigation.navigate('ResetPassword', { email, reset_code: resetCode });
    } else {
      setError(result.message || 'Invalid or expired reset code.');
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
                <Icon name="key-outline" size={32} color={colors.white} />
              </View>
              <Text style={styles.title}>{step === 1 ? 'Forgot Password?' : 'Enter Code'}</Text>
              <Text style={styles.subtitle}>{step === 1 ? "We'll send a link and a six-digit code" : 'Enter the code from your email'}</Text>
            </View>

            <TextInput
              editable={step === 1}
              style={styles.input}
              placeholder="Email address"
              placeholderTextColor={colors.gray500}
              value={email}
              onChangeText={setEmail}
              autoCapitalize="none"
              keyboardType="email-address"
              autoCorrect={false}
            />

            {step === 2 && (
              <TextInput
                style={styles.codeInput}
                placeholder="000000"
                placeholderTextColor={colors.gray400}
                value={resetCode}
                onChangeText={setResetCode}
                keyboardType="numeric"
                maxLength={6}
                textAlign="center"
              />
            )}

            {error ? <Text style={styles.errorText}>{error}</Text> : null}

            <Pressable style={styles.primaryButton} onPress={step === 1 ? handleSendReset : handleVerifyCode} disabled={loading}>
              {loading ? <ActivityIndicator color={colors.white} /> : <Text style={styles.primaryButtonText}>{step === 1 ? 'Send Reset Link & Code' : 'Verify Code'}</Text>}
            </Pressable>

            {step === 2 && <Pressable onPress={() => setStep(1)}><Text style={styles.linkText}>Resend code</Text></Pressable>}

            <Pressable onPress={() => navigation.navigate('Login')}>
              <Text style={styles.linkText}>Back to Login</Text>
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
  primaryButton: {
    backgroundColor: colors.primary,
    borderRadius: 12,
    paddingVertical: 16,
    alignItems: 'center',
    marginTop: 8,
  },
  primaryButtonText: { color: colors.white, fontSize: 16, fontWeight: '700' },
  linkText: { color: colors.primary, fontSize: 14, marginTop: 12, textAlign: 'center' },
  errorText: { color: colors.danger, fontSize: 14, marginBottom: 12 },
  codeInput: { backgroundColor: colors.white, borderColor: colors.primary, borderWidth: 2, borderRadius: 12, padding: 16, fontSize: 28, fontWeight: '700', color: colors.primary, letterSpacing: 8, marginBottom: 12 },
});