
import React from 'react';
import { View, Text, StyleSheet, ScrollView } from 'react-native';
import { colors } from '../../constants/colors';

const SECTIONS = [
  {
    title: '1. Acceptance of Terms',
    body: 'By accessing or using the Student Progress Tracker platform ("the Service"), you agree to be bound by these Terms of Service. If you do not agree to these terms, please do not use the Service.',
  },
  {
    title: '2. User Accounts',
    body: 'To use certain features of the Service, you must register for an account. You agree to: provide accurate information, maintain the security of your credentials, notify us of unauthorized use, and be responsible for all activities under your account.',
  },
  {
    title: '3. Privacy and Data Protection',
    body: 'Your privacy is important to us. We collect and process personal information in accordance with our Privacy Policy. By using the Service, you consent to such processing.',
  },
  {
    title: '4. Acceptable Use',
    body: 'You agree NOT to: use the Service for unlawful purposes, attempt unauthorized access, interfere with the Service, impersonate others, upload viruses, or harvest information about other users.',
  },
  {
    title: '5. Academic Records',
    body: 'All academic records, grades, attendance, and related data are the property of the educational institution. The Service provides a platform to manage this information.',
  },
  {
    title: '6. Intellectual Property',
    body: 'The Service and its original content are owned by Student Progress Tracker and are protected by international copyright, trademark, and other laws.',
  },
  {
    title: '7. Termination',
    body: 'We may terminate or suspend your account immediately, without prior notice, for conduct that violates these Terms or is harmful to other users.',
  },
  {
    title: '8. Disclaimer',
    body: 'The Service is provided on an "AS IS" and "AS AVAILABLE" basis. We make no warranties regarding the operation of the Service.',
  },
  {
    title: '9. Limitation of Liability',
    body: 'In no event shall Student Progress Tracker be liable for any indirect, incidental, special, consequential, or punitive damages.',
  },
  {
    title: '10. Changes to Terms',
    body: 'We reserve the right to modify these terms at any time. Your continued use after changes constitutes acceptance of the new terms.',
  },
];

export const TermsScreen = () => (
  <ScrollView style={styles.container} contentContainerStyle={styles.content}>
    <Text style={styles.title}>Terms of Service</Text>
    <Text style={styles.date}>Last updated: {new Date().toLocaleDateString()}</Text>

    {SECTIONS.map((s, i) => (
      <View key={i} style={styles.section}>
        <Text style={styles.sectionTitle}>{s.title}</Text>
        <Text style={styles.sectionBody}>{s.body}</Text>
      </View>
    ))}

    <Text style={styles.footer}>
      Questions about these Terms? Contact: legal@studentprogresstracker.com
    </Text>
  </ScrollView>
);

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  date: { fontSize: 12, color: colors.textMuted, marginTop: 4, marginBottom: 20 },
  section: { marginBottom: 20 },
  sectionTitle: { fontSize: 15, fontWeight: '700', color: colors.primary, marginBottom: 6 },
  sectionBody: { fontSize: 14, color: colors.textSecondary, lineHeight: 22 },
  footer: { fontSize: 13, color: colors.textMuted, textAlign: 'center', marginTop: 20, fontStyle: 'italic' },
});