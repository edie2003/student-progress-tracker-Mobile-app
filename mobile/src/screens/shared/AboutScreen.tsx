
import React from 'react';
import { View, Text, StyleSheet, ScrollView } from 'react-native';
import Constants from 'expo-constants';
import { colors } from '../../constants/colors';

export const AboutScreen = () => {
  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.contentContainer} showsVerticalScrollIndicator={false}>
      <View style={styles.header}>
        <View style={styles.iconContainer}>
          <Text style={styles.iconText}>🎓</Text>
        </View>
        <Text style={styles.title}>Student Progress Tracker</Text>
        <Text style={styles.version}>Version {Constants.expoConfig?.version || '1.0.0'}</Text>
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>About</Text>
        <Text style={styles.description}>
          Student Progress Tracker is a comprehensive platform designed for vocational institutions
          to monitor student attendance, grades, and overall academic performance.
        </Text>
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Features</Text>
        <View style={styles.featureItem}>
          <Text style={styles.featureBullet}>📊</Text>
          <Text style={styles.featureText}>Real-time attendance tracking with QR check-in</Text>
        </View>
        <View style={styles.featureItem}>
          <Text style={styles.featureBullet}>📚</Text>
          <Text style={styles.featureText}>Grade management and GPA calculation</Text>
        </View>
        <View style={styles.featureItem}>
          <Text style={styles.featureBullet}>📈</Text>
          <Text style={styles.featureText}>Performance analytics and reports</Text>
        </View>
        <View style={styles.featureItem}>
          <Text style={styles.featureBullet}>👨‍🏫</Text>
          <Text style={styles.featureText}>Student and instructor management</Text>
        </View>
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Contact</Text>
        <Text style={styles.contactText}>📧 kawumaedward100@gmail.com</Text>
        <Text style={styles.contactText}>📞 +256 777752484</Text>
        <Text style={styles.contactText}>🌐 https://studentprogresstracker.com</Text>
      </View>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  contentContainer: { padding: 16, paddingBottom: 40 },
  header: { alignItems: 'center', marginBottom: 24 },
  iconContainer: { width: 80, height: 80, borderRadius: 40, backgroundColor: colors.primaryLight, justifyContent: 'center', alignItems: 'center' },
  iconText: { fontSize: 40 },
  title: { fontSize: 24, fontWeight: '800', color: colors.text, marginTop: 12 },
  version: { fontSize: 14, color: colors.textMuted, marginTop: 4 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 10, shadowOffset: { width: 0, height: 2 } },
  cardTitle: { fontSize: 18, fontWeight: '700', color: colors.text, marginBottom: 12 },
  description: { fontSize: 15, color: colors.textSecondary, lineHeight: 24 },
  featureItem: { flexDirection: 'row', alignItems: 'center', paddingVertical: 6 },
  featureBullet: { fontSize: 18, marginRight: 12 },
  featureText: { fontSize: 14, color: colors.textSecondary, flex: 1 },
  contactText: { fontSize: 14, color: colors.textSecondary, paddingVertical: 4 },
});