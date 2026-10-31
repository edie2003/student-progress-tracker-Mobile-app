
import React from 'react';
import { View, Text, StyleSheet, ScrollView } from 'react-native';
import { colors } from '../../constants/colors';

const SECTIONS = [
  {
    title: 'Information We Collect',
    body: 'We collect personal information (name, email, phone, DOB), academic information (grades, attendance, enrollments), and technical information (IP, device, usage patterns).',
  },
  {
    title: 'How We Use Your Information',
    body: 'We use your information to: provide the Service, track academic progress, generate reports, send notifications, communicate with parents/guardians, improve the Service, and comply with legal obligations.',
  },
  {
    title: 'Data Security',
    body: 'We implement industry-standard security: bcrypt password hashing, JWT authentication, PDO prepared statements (SQL injection protection), input sanitization (XSS protection), role-based access control, HTTPS encryption, and rate limiting.',
  },
  {
    title: 'Information Sharing',
    body: 'We do NOT sell, trade, or rent your personal information. We share only with instructors (progress tracking), parents (for students), administrators (management), and when required by law.',
  },
  {
    title: 'Cookies and Tracking',
    body: 'We use cookies to keep you logged in, remember preferences, analyze usage patterns, and improve user experience. You can control cookies through your browser settings.',
  },
  {
    title: 'Your Rights',
    body: 'You have the right to: access your personal data, correct information, delete your account, receive portable data, object to processing, and withdraw consent at any time.',
  },
  {
    title: "Children's Privacy",
    body: 'Our Service is designed for students of all ages. For users under 18, we require parental consent. Parents have the right to review, update, or delete their child\'s information.',
  },
  {
    title: 'Data Retention',
    body: 'We retain your personal information as long as your account is active or as needed to provide the Service. Academic records may be retained longer to comply with educational regulations.',
  },
  {
    title: 'Updates to This Policy',
    body: 'We may update this Privacy Policy from time to time. We will notify you of material changes by posting the new policy and updating the "Last updated" date.',
  },
];

export const PrivacyScreen = () => (
  <ScrollView style={styles.container} contentContainerStyle={styles.content}>
    <Text style={styles.title}>Privacy Policy</Text>
    <Text style={styles.date}>Last updated: {new Date().toLocaleDateString()}</Text>

    {SECTIONS.map((s, i) => (
      <View key={i} style={styles.section}>
        <Text style={styles.sectionTitle}>{s.title}</Text>
        <Text style={styles.sectionBody}>{s.body}</Text>
      </View>
    ))}

    <Text style={styles.footer}>
      Privacy questions? Contact: privacy@studentprogresstracker.com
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