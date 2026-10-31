
import React, { useState } from 'react';
import { View, Text, StyleSheet, ScrollView, Pressable } from 'react-native';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import { useNavigation } from '@react-navigation/native';
import Icon from 'react-native-vector-icons/Ionicons';

import { AdminDashboardScreen } from '../screens/admin/AdminDashboardScreen';
import { ManageUsersScreen } from '../screens/admin/ManageUsersScreen';
import { ApprovalsScreen } from '../screens/admin/ApprovalsScreen';
import { ClassesScreen } from '../screens/admin/ClassesScreen';
import { SubjectsScreen } from '../screens/admin/SubjectsScreen';
import { ModulesScreen } from '../screens/admin/ModulesScreen';
import { ActivitiesScreen } from '../screens/admin/ActivitiesScreen';
import { AdminAssignmentsScreen } from '../screens/admin/AdminAssignmentsScreen';
import { AdminReportsScreen } from '../screens/admin/AdminReportsScreen';
import { AdminSettingsScreen } from '../screens/admin/AdminSettingsScreen';
import { TeacherAssignScreen } from '../screens/admin/TeacherAssignScreen';
import { BulkEnrollScreen } from '../screens/admin/BulkEnrollScreen';
import { ReportDetailScreen } from '../screens/admin/ReportDetailScreen';
import { NotificationsScreen } from '../screens/shared/NotificationsScreen';
import { ProfileScreen } from '../screens/student/ProfileScreen';
import { EditProfileScreen } from '../screens/shared/EditProfileScreen';
import { TermsScreen } from '../screens/shared/TermsScreen';
import { PrivacyScreen } from '../screens/shared/PrivacyScreen';
import { AboutScreen } from '../screens/shared/AboutScreen';
import { ContactScreen } from '../screens/shared/ContactScreen';
import { FAQScreen } from '../screens/shared/FAQScreen';
import { ChangePasswordScreen } from '../screens/auth/ChangePasswordScreen';
import { colors } from '../constants/colors';
import { Nav } from '../components/layout/Nav';
import { useAuth } from '../hooks/useAuth';

const Tab = createBottomTabNavigator();
const Stack = createNativeStackNavigator();


// MORE SCREEN

const MoreScreen = () => {
  const navigation = useNavigation<any>();
  const items = [
    { label: 'Modules', icon: 'layers', route: 'Modules' },
    { label: 'Activities', icon: 'sparkles', route: 'Activities' },
    { label: 'Assignments', icon: 'clipboard', route: 'AdminAssignments' },
    { label: 'Teacher Assign', icon: 'people-circle', route: 'TeacherAssign' },
    { label: 'Bulk Enroll', icon: 'git-merge', route: 'BulkEnroll' },
    { label: 'Notifications', icon: 'notifications', route: 'Notifications' },
    { label: 'Settings', icon: 'settings', route: 'Settings' },
    { label: 'Profile', icon: 'person', route: 'Profile' },
  ];
  return (
    <ScrollView
      style={{ flex: 1, backgroundColor: colors.background }}
      contentContainerStyle={{ padding: 16 }}
    >
      <Text style={{ fontSize: 26, fontWeight: '800', color: colors.text, marginBottom: 16 }}>
        More
      </Text>
      <View style={{ flexDirection: 'row', flexWrap: 'wrap', gap: 12 }}>
        {items.map((it) => (
          <Pressable
            key={it.route}
            onPress={() => navigation.navigate(it.route)}
            style={{
              flex: 1,
              minWidth: '45%',
              backgroundColor: colors.white,
              borderRadius: 16,
              padding: 20,
              alignItems: 'center',
              gap: 8,
            }}
          >
            <Icon name={it.icon as any} size={28} color={colors.primary} />
            <Text style={{ fontSize: 13, fontWeight: '700', color: colors.text }}>{it.label}</Text>
          </Pressable>
        ))}
      </View>
    </ScrollView>
  );
};


// STACKS

const UsersStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="ManageUsersHome" component={ManageUsersScreen} />
    <Stack.Screen name="TeacherAssign" component={TeacherAssignScreen} />
    <Stack.Screen name="BulkEnroll" component={BulkEnrollScreen} />
  </Stack.Navigator>
);

const ReportsStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="ReportsHome" component={AdminReportsScreen} />
    <Stack.Screen name="ReportDetail" component={ReportDetailScreen} />
  </Stack.Navigator>
);

const MoreStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="MoreHome" component={MoreScreen} />
    <Stack.Screen name="Modules" component={ModulesScreen} />
    <Stack.Screen name="Classes" component={ClassesScreen} />
    <Stack.Screen name="Subjects" component={SubjectsScreen} />
    <Stack.Screen name="Activities" component={ActivitiesScreen} />
    <Stack.Screen name="AdminAssignments" component={AdminAssignmentsScreen} />
    <Stack.Screen name="TeacherAssign" component={TeacherAssignScreen} />
    <Stack.Screen name="BulkEnroll" component={BulkEnrollScreen} />
    <Stack.Screen name="Notifications" component={NotificationsScreen} />
    <Stack.Screen name="Settings" component={AdminSettingsScreen} />
    <Stack.Screen name="Profile" component={ProfileScreen} />
    <Stack.Screen name="EditProfile" component={EditProfileScreen} />
    <Stack.Screen name="Terms" component={TermsScreen} />
    <Stack.Screen name="Privacy" component={PrivacyScreen} />
    <Stack.Screen name="About" component={AboutScreen} />
    <Stack.Screen name="Contact" component={ContactScreen} />
    <Stack.Screen name="FAQ" component={FAQScreen} />
    <Stack.Screen name="ChangePassword" component={ChangePasswordScreen} />
  </Stack.Navigator>
);


// MAIN TABS

export const AdminTabs = () => {
  const [isMoreOpen, setIsMoreOpen] = useState(false);
  const navigation = useNavigation<any>();
  const { logout } = useAuth();
  const moreItems = [
    { key: 'Modules', label: 'Modules', icon: 'layers-outline' },
    { key: 'Classes', label: 'Classes', icon: 'school-outline' },
    { key: 'Subjects', label: 'Subjects', icon: 'book-outline' },
    { key: 'Activities', label: 'Activities', icon: 'sparkles-outline' },
    { key: 'AdminAssignments', label: 'Assignments', icon: 'clipboard-outline' },
    { key: 'TeacherAssign', label: 'Teacher Assign', icon: 'people-circle-outline' },
    { key: 'BulkEnroll', label: 'Bulk Enroll', icon: 'git-merge-outline' },
    { key: 'Notifications', label: 'Notifications', icon: 'notifications-outline' },
    { key: 'Settings', label: 'Settings', icon: 'settings-outline' },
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
        else if (route.name === 'Users') icon = focused ? 'people' : 'people-outline';
        else if (route.name === 'Approvals') icon = focused ? 'checkmark-done' : 'checkmark-done-outline';
        else if (route.name === 'Reports') icon = focused ? 'bar-chart' : 'bar-chart-outline';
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
        <Tab.Screen name="Dashboard" component={AdminDashboardScreen} />
        <Tab.Screen name="Users" component={UsersStack} />
        <Tab.Screen name="Approvals" component={ApprovalsScreen} />
        <Tab.Screen name="Reports" component={ReportsStack} />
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
});