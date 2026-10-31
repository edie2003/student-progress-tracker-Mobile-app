import React, { useState } from 'react';
import {
  ImageBackground,
  Image,
  Pressable,
  ScrollView,
  StyleSheet,
  Text,
  View,
} from 'react-native';
import { LinearGradient } from 'expo-linear-gradient';
import Icon from 'react-native-vector-icons/Ionicons';
import { StatusBar } from 'expo-status-bar';
import { colors } from '../../constants/colors';
import { BottomNav } from '../../components/layout/BottomNav';
import { Nav } from '../../components/layout/Nav';
import { api } from '../../services/api';
import { useAuth } from '../../hooks/useAuth';

const HERO_IMAGE = 'https://images.unsplash.com/photo-1580582932707-520aed937b7b?w=1600&q=80';
const CTA_IMAGE = 'https://images.unsplash.com/photo-1541339907198-e08756dedf3f?w=1600&q=80';

export const LandingScreen = ({ navigation }: any) => {
  const [isMoreOpen, setIsMoreOpen] = useState(false);
  const { user, logout } = useAuth();
  const [stats, setStats] = useState({ students: 0, instructors: 0, attendance_rate: 0, average_gpa: 0 });
  const [statsLoading, setStatsLoading] = useState(true);
  const scrollRef = React.useRef<React.ComponentRef<typeof ScrollView>>(null);

  React.useEffect(() => {
    let mounted = true;
    api.get<typeof stats>('landing-stats').then((result) => {
      if (mounted) {
        if (result.success && result.data) setStats(result.data);
        setStatsLoading(false);
      }
    });
    return () => { mounted = false; };
  }, []);

  const landingTabs = user
    ? [
        { key: 'home', label: 'Home', icon: 'home-outline', activeIcon: 'home' },
        { key: 'more', label: 'More', icon: 'menu-outline', activeIcon: 'menu' },
      ]
    : [
        { key: 'home', label: 'Home', icon: 'home-outline', activeIcon: 'home' },
        { key: 'login', label: 'Login', icon: 'log-in-outline', activeIcon: 'log-in' },
        { key: 'register', label: 'Register', icon: 'person-add-outline', activeIcon: 'person-add' },
        { key: 'more', label: 'More', icon: 'menu-outline', activeIcon: 'menu' },
      ];

  const moreItems = user
    ? [
        { key: 'about', label: 'About Us', icon: 'information-circle-outline' },
        { key: 'faq', label: 'FAQ', icon: 'help-circle-outline' },
      { key: 'contact', label: 'Contact', icon: 'mail-outline' },
      { key: 'logout', label: 'Sign out', icon: 'log-out-outline' },
    ]
    : [
        { key: 'login', label: 'Sign in', icon: 'log-in-outline' },
        { key: 'register', label: 'Create account', icon: 'person-add-outline' },
        { key: 'about', label: 'About Us', icon: 'information-circle-outline' },
        { key: 'faq', label: 'FAQ', icon: 'help-circle-outline' },
        { key: 'contact', label: 'Contact', icon: 'mail-outline' },
      ];

  const handleTabPress = (key: string) => {
    if (key === 'home') return;
    if (key === 'more') {
      setIsMoreOpen((open) => !open);
      return;
    }
    navigation.navigate(key === 'login' ? 'Login' : 'Register');
  };

  const handleMoreItemPress = async (key: string) => {
    setIsMoreOpen(false);
    if (key === 'logout') {
      await logout();
      return;
    }
    if (key === 'about' || key === 'faq' || key === 'contact') {
      const routes: Record<string, string> = {
        about: 'About',
        faq: 'FAQ',
        contact: 'Contact',
      };
      navigation.navigate(routes[key]);
      return;
    }
    navigation.navigate(key === 'login' ? 'Login' : 'Register');
  };

  return (
  <View style={styles.container}>
    <StatusBar style="light" />
    {user && (
      <Pressable
        style={styles.backButton}
        onPress={() => navigation.canGoBack() ? navigation.goBack() : navigation.navigate('Main')}
        accessibilityRole="button"
        accessibilityLabel="Back to dashboard"
        hitSlop={8}
      >
        <Icon name="arrow-back" size={23} color={colors.white} />
      </Pressable>
    )}
    <ScrollView ref={scrollRef} contentContainerStyle={styles.content} showsVerticalScrollIndicator={false}>
      <ImageBackground source={{ uri: HERO_IMAGE }} style={styles.hero} imageStyle={styles.heroImage}>
        <LinearGradient
          colors={['rgba(26,26,46,0.18)', 'rgba(26,26,46,0.88)']}
          style={StyleSheet.absoluteFill}
        />
        <View style={styles.heroContent}>
          <View style={styles.brandRow}>
            <Image
              source={require('../../../assets/branding/student-progress-tracker.png')}
              style={styles.brandIcon}
              accessibilityLabel="Student Progress Tracker logo"
            />
            <Text style={styles.brand}>Student Progress Tracker</Text>
          </View>
          <View style={styles.heroCopy}>
            <Text style={styles.badge}>ACADEMIC SUCCESS PLATFORM</Text>
            <Text style={styles.title}>Track Attendance, Grades & Student Growth</Text>
            <Text style={styles.subtitle}>
              The all-in-one platform for institutions to monitor performance, identify at-risk learners, and keep academic records organized.
            </Text>
            <View style={styles.actions}>
              {!user ? (
                <>
                  <Pressable style={styles.primaryButton} onPress={() => navigation.navigate('Login')}>
                    <Text style={styles.primaryButtonText}>Get Started</Text>
                    <Icon name="arrow-forward" size={18} color={colors.white} />
                  </Pressable>
                  <Pressable style={styles.secondaryButton} onPress={() => navigation.navigate('Register')}>
                    <Text style={styles.secondaryButtonText}>Create Account</Text>
                  </Pressable>
                </>
              ) : null}
              <Pressable style={styles.exploreButton} onPress={() => scrollRef.current?.scrollTo({ y: 680, animated: true })}>
                <Text style={styles.exploreButtonText}>Explore</Text>
                <Icon name="chevron-down" size={17} color={colors.primary} />
              </Pressable>
            </View>
          </View>
        </View>
      </ImageBackground>

      <View style={styles.statsRow}>
        <Stat value={statsLoading ? '—' : `${stats.students}+`} label="Active Students" />
        <Stat value={statsLoading ? '—' : `${stats.attendance_rate}%`} label="Attendance Rate" />
        <Stat value={statsLoading ? '—' : stats.average_gpa.toFixed(2)} label="Average GPA" />
        <Stat value={statsLoading ? '—' : `${stats.instructors}+`} label="Instructors" />
      </View>

      <View style={styles.previewSection}>
        <Text style={styles.sectionKicker}>ONE CLEAR VIEW</Text>
        <Text style={styles.sectionTitle}>Built for real academic management</Text>
        <Text style={styles.sectionBody}>Give every learner, instructor, and administrator the information they need to move forward.</Text>
        <View style={styles.previewCard}>
          <View style={styles.previewHeader}>
            <View>
              <Text style={styles.previewLabel}>Dashboard overview</Text>
              <Text style={styles.previewHeading}>Student performance</Text>
            </View>
            <Icon name="trending-up" size={25} color={colors.success} />
          </View>
          <View style={styles.previewMetrics}>
            <Metric icon="calendar" value={statsLoading ? '—' : `${stats.attendance_rate}%`} label="Attendance" color={colors.primary} />
            <Metric icon="star" value={statsLoading ? '—' : stats.average_gpa.toFixed(2)} label="Average GPA" color={colors.warning} />
          </View>
          <View style={styles.progressTrack}><View style={[styles.progressValue, { width: `${statsLoading ? 0 : Math.min(100, stats.attendance_rate)}%` }]} /></View>
          <Text style={styles.progressLabel}>Institution attendance goal</Text>
        </View>
      </View>

      <View style={styles.featureSection}>
        <Text style={styles.sectionKicker}>WHY INSTITUTIONS CHOOSE US</Text>
        <Text style={styles.sectionTitle}>Built for real academic management</Text>
        <Text style={styles.sectionBody}>Everything you need to track, monitor, and improve student academic performance.</Text>
        <Feature icon="person" color={colors.primary} title="Student Visibility" body="Students can see attendance, grade trends, and academic progress in a simple daily dashboard." />
        <Feature icon="qr-code" color={colors.success} title="QR Attendance Tracking" body="Quick check-in and check-out reduce manual records and improve transparency." />
        <Feature icon="trending-up" color={colors.purple} title="Performance Monitoring" body="Track GPA, module performance, and improvement areas across classes." />
      </View>

      <View style={styles.featureSection}>
        <Text style={styles.sectionKicker}>HOW IT WORKS</Text>
        <Text style={styles.sectionTitle}>Three simple steps to better outcomes</Text>

        <View style={styles.stepsGrid}>
          <View style={styles.stepCard}>
            <View style={styles.stepBadge}><Text style={styles.stepBadgeText}>01</Text></View>
            <Icon name="person-add-outline" size={28} color={colors.primary} />
            <Text style={styles.stepTitle}>Create Account</Text>
            <Text style={styles.stepBody}>Register as a student, instructor, or admin to access your personalized workspace.</Text>
          </View>

          <View style={styles.stepCard}>
            <View style={styles.stepBadge}><Text style={styles.stepBadgeText}>02</Text></View>
            <Icon name="bar-chart-outline" size={28} color={colors.success} />
            <Text style={styles.stepTitle}>Track Progress</Text>
            <Text style={styles.stepBody}>Review attendance, module performance, grades, and notifications from one place.</Text>
          </View>

          <View style={styles.stepCard}>
            <View style={styles.stepBadge}><Text style={styles.stepBadgeText}>03</Text></View>
            <Icon name="rocket-outline" size={28} color={colors.warning} />
            <Text style={styles.stepTitle}>Improve Outcomes</Text>
            <Text style={styles.stepBody}>Use data-driven insights to intervene early, support learners, and grow stronger results.</Text>
          </View>
        </View>
      </View>

      {!user ? (
        <ImageBackground source={{ uri: CTA_IMAGE }} style={styles.ctaSection} imageStyle={styles.ctaImage}>
          <LinearGradient colors={['rgba(34, 31, 70, 0.68)', 'rgba(34, 31, 70, 0.9)']} style={StyleSheet.absoluteFill} />
          <Text style={styles.ctaTag}>Ready to Get Started?</Text>
          <Text style={styles.ctaTitle}>Empower Your Academic Community Today</Text>
          <Text style={styles.ctaBody}>Bring structure, accountability, and visibility to your student tracking process.</Text>
          <View style={styles.ctaActions}>
            <Pressable style={styles.primaryButton} onPress={() => navigation.navigate('Login')}>
              <Text style={styles.primaryButtonText}>Login</Text>
            </Pressable>
            <Pressable style={styles.secondaryCtaButton} onPress={() => navigation.navigate('Register')}>
              <Text style={styles.secondaryCtaText}>Register</Text>
            </Pressable>
          </View>
        </ImageBackground>
      ) : null}
    </ScrollView>
    <BottomNav tabs={landingTabs} activeTab="home" onTabPress={handleTabPress} />
    <Nav
      visible={isMoreOpen}
      items={moreItems}
      onClose={() => setIsMoreOpen(false)}
      onItemPress={handleMoreItemPress}
    />
  </View>
  );

};

const Stat = ({ value, label }: { value: string; label: string }) => (
  <View style={styles.stat}>
    <Text style={styles.statValue}>{value}</Text>
    <Text style={styles.statLabel}>{label}</Text>
  </View>
);

const Feature = ({ icon, color, title, body }: { icon: string; color: string; title: string; body: string }) => (
  <View style={styles.featureCard}>
    <View style={[styles.featureIcon, { backgroundColor: `${color}18` }]}><Icon name={icon} size={24} color={color} /></View>
    <Text style={styles.featureTitle}>{title}</Text>
    <Text style={styles.featureBody}>{body}</Text>
  </View>
);

const Metric = ({ icon, value, label, color }: { icon: string; value: string; label: string; color: string }) => (
  <View style={styles.metric}>
    <Icon name={icon} size={18} color={color} />
    <Text style={styles.metricValue}>{value}</Text>
    <Text style={styles.metricLabel}>{label}</Text>
  </View>
);

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  backButton: { position: 'absolute', top: 48, left: 16, zIndex: 5, width: 40, height: 40, borderRadius: 20, backgroundColor: 'rgba(26, 26, 46, 0.55)', alignItems: 'center', justifyContent: 'center' },
  content: { paddingBottom: 12 },
  hero: {
    width: '100%',
    overflow: 'hidden',
    backgroundColor: '#E8E7F5',
  },
  heroImage: {
    resizeMode: 'cover',
  },
  heroContent: {
    paddingHorizontal: 22,
    paddingTop: 12,
    paddingBottom: 16,
    justifyContent: 'flex-start',
  },
  brandRow: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 15,
  },
  brandIcon: {
    width: 40,
    height: 40,
    borderRadius: 10,
    resizeMode: 'cover',
    marginRight: 10,
  },
  brand: { color: colors.white, fontSize: 15, fontWeight: '800' },
  heroCopy: { paddingTop: 10 },
  badge: { color: '#C8C4FF', fontSize: 11, fontWeight: '800', letterSpacing: 1.2, marginBottom: 12 },
  title: { color: colors.white, fontSize: 38, lineHeight: 44, fontWeight: '900', maxWidth: 520 },
  subtitle: { color: '#E5E4EF', fontSize: 15, lineHeight: 23, marginTop: 16, maxWidth: 520 },
  actions: { flexDirection: 'row', marginTop: 24, flexWrap: 'wrap' },
  primaryButton: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.primary,
    paddingHorizontal: 18,
    paddingVertical: 13,
    borderRadius: 10,
    marginRight: 10,
    marginBottom: 10,
  },
  primaryButtonText: { color: colors.white, fontWeight: '800', fontSize: 14 },
  secondaryButton: {
    borderWidth: 1,
    borderColor: '#D7D5FF',
    paddingHorizontal: 18,
    paddingVertical: 13,
    borderRadius: 10,
    marginBottom: 10,
  },
  secondaryButtonText: { color: colors.white, fontWeight: '800', fontSize: 14 },
  exploreButton: { flexDirection: 'row', alignItems: 'center', borderWidth: 1, borderColor: '#D7D5FF', paddingHorizontal: 16, paddingVertical: 8, borderRadius: 10, marginBottom: 0 },
  exploreButtonText: { color: colors.white, fontWeight: '800', fontSize: 14, marginRight: 5 },
  statsRow: { flexDirection: 'row', backgroundColor: colors.white, paddingVertical: 20, paddingHorizontal: 8, borderBottomWidth: 1, borderBottomColor: colors.border },
  stat: { flex: 1, alignItems: 'center', borderRightWidth: 1, borderRightColor: colors.border },
  statValue: { color: colors.primary, fontSize: 20, fontWeight: '900' },
  statLabel: { color: colors.textMuted, fontSize: 10, marginTop: 4, textAlign: 'center' },
  previewSection: { padding: 22 },
  sectionKicker: { color: colors.primary, fontSize: 11, fontWeight: '900', letterSpacing: 1.2 },
  sectionTitle: { color: colors.text, fontSize: 25, lineHeight: 31, fontWeight: '900', marginTop: 8 },
  sectionBody: { color: colors.textSecondary, fontSize: 14, lineHeight: 21, marginTop: 8 },
  previewCard: { backgroundColor: colors.white, borderRadius: 16, padding: 18, marginTop: 20, shadowColor: colors.primary, shadowOpacity: 0.1, shadowRadius: 14, shadowOffset: { width: 0, height: 6 }, elevation: 3 },
  previewHeader: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center' },
  previewLabel: { color: colors.textMuted, fontSize: 11, textTransform: 'uppercase', fontWeight: '700' },
  previewHeading: { color: colors.text, fontSize: 17, fontWeight: '800', marginTop: 4 },
  previewMetrics: { flexDirection: 'row', marginTop: 18 },
  metric: { flex: 1, backgroundColor: colors.gray50, borderRadius: 10, padding: 12, marginRight: 10 },
  metricValue: { color: colors.text, fontSize: 22, fontWeight: '900', marginTop: 7 },
  metricLabel: { color: colors.textMuted, fontSize: 11, marginTop: 2 },
  progressTrack: { height: 8, backgroundColor: colors.gray100, borderRadius: 8, marginTop: 18, overflow: 'hidden' },
  progressValue: { width: '78%', height: '100%', backgroundColor: colors.success, borderRadius: 8 },
  progressLabel: { color: colors.textMuted, fontSize: 11, marginTop: 7 },
  featureSection: { paddingHorizontal: 22, paddingTop: 10, paddingBottom: 18 },
  featureCard: { backgroundColor: colors.white, borderRadius: 16, padding: 18, marginTop: 14, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 }, elevation: 2 },
  featureIcon: { width: 48, height: 48, borderRadius: 14, alignItems: 'center', justifyContent: 'center', marginBottom: 10 },
  featureTitle: { color: colors.text, fontSize: 17, fontWeight: '800' },
  featureBody: { color: colors.textSecondary, fontSize: 13, lineHeight: 20, marginTop: 6 },
  stepsGrid: { marginTop: 18 },
  stepCard: { backgroundColor: colors.white, borderRadius: 16, padding: 18, marginBottom: 12, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 8, shadowOffset: { width: 0, height: 2 }, elevation: 2 },
  stepBadge: { alignSelf: 'flex-start', backgroundColor: colors.primaryLight, borderRadius: 20, paddingHorizontal: 8, paddingVertical: 4, marginBottom: 12 },
  stepBadgeText: { color: colors.white, fontSize: 11, fontWeight: '800' },
  stepTitle: { color: colors.text, fontSize: 18, fontWeight: '800', marginTop: 12, marginBottom: 6 },
  stepBody: { color: colors.textSecondary, fontSize: 13, lineHeight: 20 },
  ctaSection: { backgroundColor: colors.secondary, paddingVertical: 36, paddingHorizontal: 22, marginTop: 12, alignItems: 'center', overflow: 'hidden' },
  ctaImage: { resizeMode: 'cover' },
  ctaTag: { color: '#C8C4FF', fontSize: 11, fontWeight: '800', letterSpacing: 1.2, textTransform: 'uppercase' },
  ctaTitle: { color: colors.white, fontSize: 25, fontWeight: '900', textAlign: 'center', marginTop: 10 },
  ctaBody: { color: '#D9D7F3', fontSize: 14, textAlign: 'center', marginTop: 10, maxWidth: 460 },
  ctaActions: { flexDirection: 'row', marginTop: 20, flexWrap: 'wrap', justifyContent: 'center' },
  secondaryCtaButton: { borderWidth: 1, borderColor: '#D7D5FF', paddingHorizontal: 18, paddingVertical: 12, borderRadius: 10, marginLeft: 12 },
  secondaryCtaText: { color: colors.white, fontWeight: '800', fontSize: 14 },
});