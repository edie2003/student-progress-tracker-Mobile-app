


import React, { useState } from 'react';
import { Pressable, ScrollView, StyleSheet, Text, View } from 'react-native';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { useNavigation } from '@react-navigation/native';
import Icon from 'react-native-vector-icons/Ionicons';

import { InstructorDashboardScreen } from '../screens/instructor/InstructorDashboardScreen';
import { EnterGradesScreen } from '../screens/instructor/EnterGradesScreen';
import { InstructorAssignmentsScreen } from '../screens/instructor/InstructorAssignmentsScreen';
import { GenerateQRScreen } from '../screens/instructor/GenerateQRScreen';
import { MyClassesScreen } from '../screens/instructor/MyClassesScreen';
import { InstructorAttendanceScreen } from '../screens/instructor/InstructorAttendanceScreen';
import { StudentRosterScreen } from '../screens/instructor/StudentRosterScreen';
import { ActivitiesScreen } from '../screens/student/ActivitiesScreen';
import { ProfileScreen } from '../screens/student/ProfileScreen';
import { EditProfileScreen } from '../screens/shared/EditProfileScreen';
import { TermsScreen } from '../screens/shared/TermsScreen';
import { PrivacyScreen } from '../screens/shared/PrivacyScreen';
import { NotificationsScreen } from '../screens/shared/NotificationsScreen';
import { FAQScreen } from '../screens/shared/FAQScreen';
import { AboutScreen } from '../screens/shared/AboutScreen';
import { ContactScreen } from '../screens/shared/ContactScreen';
import { ChangePasswordScreen } from '../screens/auth/ChangePasswordScreen';
import { colors } from '../constants/colors';
import { Nav } from '../components/layout/Nav';
import { useAuth } from '../hooks/useAuth';

const Tab = createBottomTabNavigator();
const Stack = createNativeStackNavigator();

const MoreScreen = () => {
  const navigation = useNavigation<any>();
  const items = [
    { label: 'Mark Attendance', icon: 'calendar-check', route: 'InstructorAttendance' },
    { label: 'Student Roster', icon: 'people', route: 'StudentRoster' },
    { label: 'Generate QR Code', icon: 'qr-code', route: 'QR' },
    { label: 'Activities', icon: 'sparkles', route: 'Activities' },
    { label: 'Notifications', icon: 'notifications', route: 'Notifications' },
    { label: 'Profile', icon: 'person', route: 'Profile' },
  ];

  return (
    <ScrollView style={styles.moreScreen} contentContainerStyle={styles.moreContent}>
      <Text style={styles.moreTitle}>More</Text>
      <View style={styles.moreGrid}>
        {items.map((item) => (
          <Pressable
            key={item.route}
            onPress={() => navigation.navigate(item.route)}
            style={styles.moreCard}
          >
            <Icon name={item.icon} size={28} color={colors.primary} />
            <Text style={styles.moreCardLabel}>{item.label}</Text>
          </Pressable>
        ))}
      </View>
    </ScrollView>
  );
};


// CLASSES STACK — My Classes + Roster + Attendance

const ClassesStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="ClassesHome" component={MyClassesScreen} />
    <Stack.Screen name="StudentRoster" component={StudentRosterScreen} />
    <Stack.Screen name="InstructorAttendance" component={InstructorAttendanceScreen} />
  </Stack.Navigator>
);

const MoreStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="MoreHome" component={MoreScreen} />
    <Stack.Screen name="InstructorAttendance" component={InstructorAttendanceScreen} />
    <Stack.Screen name="StudentRoster" component={StudentRosterScreen} />
    <Stack.Screen name="QR" component={GenerateQRScreen} />
    <Stack.Screen name="Activities" component={ActivitiesScreen} />
    <Stack.Screen name="Notifications" component={NotificationsScreen} />
    <Stack.Screen name="Profile" component={ProfileScreen} />
    <Stack.Screen name="EditProfile" component={EditProfileScreen} />
    <Stack.Screen name="Terms" component={TermsScreen} />
    <Stack.Screen name="Privacy" component={PrivacyScreen} />
    <Stack.Screen name="FAQ" component={FAQScreen} />
    <Stack.Screen name="About" component={AboutScreen} />
    <Stack.Screen name="Contact" component={ContactScreen} />
    <Stack.Screen name="ChangePassword" component={ChangePasswordScreen} />
  </Stack.Navigator>
);


// MAIN TABS

export const InstructorTabs = () => {
  const [isMoreOpen, setIsMoreOpen] = useState(false);
  const navigation = useNavigation<any>();
  const { logout } = useAuth();
  const moreItems = [
    { key: 'InstructorAttendance', label: 'Mark Attendance', icon: 'calendar-outline' },
    { key: 'StudentRoster', label: 'Student Roster', icon: 'people-outline' },
    { key: 'QR', label: 'Generate QR Code', icon: 'qr-code-outline' },
    { key: 'Activities', label: 'Activities', icon: 'sparkles-outline' },
    { key: 'Notifications', label: 'Notifications', icon: 'notifications-outline' },
    { key: 'Profile', label: 'Profile', icon: 'person-outline' },
    { key: 'logout', label: 'Logout', icon: 'log-out-outline' },
  ];

  const navigateFromMore = async (route: string) => {
    setIsMoreOpen(false);
    if (route === 'logout') {
      await logout();
      return;
    }
    navigation.navigate('Main', {
      screen: 'More',
      params: { screen: route },
    });
  };

  return (
    <View style={styles.navigatorRoot}>
      <Tab.Navigator
        screenOptions={({ route }) => ({
          tabBarIcon: ({ focused, color, size }) => {
            let icon = 'home-outline';
            if (route.name === 'Dashboard') icon = focused ? 'home' : 'home-outline';
            else if (route.name === 'Grades') icon = focused ? 'create' : 'create-outline';
            else if (route.name === 'Assignments') icon = focused ? 'clipboard' : 'clipboard-outline';
            else if (route.name === 'Classes') icon = focused ? 'people' : 'people-outline';
            else if (route.name === 'More') icon = 'menu-outline';
            return <Icon name={icon} size={size} color={color} />;
          },
          tabBarButton: route.name === 'More'
            ? () => (
              <Pressable style={styles.moreButton} onPress={() => setIsMoreOpen((open) => !open)}>
                <Icon name="menu-outline" size={24} color={isMoreOpen ? colors.primary : colors.gray400} />
                <Text style={[styles.moreLabel, isMoreOpen && styles.moreLabelActive]}>More</Text>
              </Pressable>
            )
            : undefined,
          tabBarActiveTintColor: colors.primary,
          tabBarInactiveTintColor: colors.gray400,
          headerShown: false,
          tabBarStyle: {
            backgroundColor: colors.white,
            borderTopWidth: 1,
            borderTopColor: colors.border,
            height: 60,
            paddingBottom: 8,
          },
          tabBarLabelStyle: { fontSize: 10, fontWeight: '500' },
        })}
      >
        <Tab.Screen name="Dashboard" component={InstructorDashboardScreen} />
        <Tab.Screen name="Grades" component={EnterGradesScreen} />
        <Tab.Screen name="Assignments" component={InstructorAssignmentsScreen} />
        <Tab.Screen name="Classes" component={ClassesStack} />
        <Tab.Screen name="More" component={MoreStack} />
      </Tab.Navigator>
      <Nav
        visible={isMoreOpen}
        items={moreItems}
        onClose={() => setIsMoreOpen(false)}
        onItemPress={navigateFromMore}
      />
    </View>
  );
};

const styles = StyleSheet.create({
  navigatorRoot: { flex: 1 },
  moreButton: { flex: 1, alignItems: 'center', justifyContent: 'center', gap: 2 },
  moreLabel: { color: colors.gray400, fontSize: 10, fontWeight: '500' },
  moreLabelActive: { color: colors.primary },
  moreScreen: { flex: 1, backgroundColor: colors.background },
  moreContent: { padding: 16 },
  moreTitle: { color: colors.text, fontSize: 26, fontWeight: '800', marginBottom: 16 },
  moreGrid: { flexDirection: 'row', flexWrap: 'wrap', gap: 12 },
  moreCard: {
    flex: 1,
    minWidth: '45%',
    alignItems: 'center',
    justifyContent: 'center',
    gap: 8,
    padding: 20,
    borderRadius: 16,
    backgroundColor: colors.white,
  },
  moreCardLabel: { color: colors.text, fontSize: 13, fontWeight: '700', textAlign: 'center' },
});