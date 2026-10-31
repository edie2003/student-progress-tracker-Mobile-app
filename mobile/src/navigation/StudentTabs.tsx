
import React from 'react';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import Icon from 'react-native-vector-icons/Ionicons';

import { DashboardScreen } from '../screens/student/DashboardScreen';
import { AttendanceScreen } from '../screens/student/AttendanceScreen';
import { GradesScreen } from '../screens/student/GradesScreen';
import { AssignmentsScreen } from '../screens/student/AssignmentsScreen';
import { ActivitiesScreen } from '../screens/student/ActivitiesScreen';
import { ProfileScreen } from '../screens/student/ProfileScreen';
import { AssignmentDetailScreen } from '../screens/student/AssignmentDetailScreen';
import { GradeDetailScreen } from '../screens/student/GradeDetailScreen';
import { EditProfileScreen } from '../screens/shared/EditProfileScreen';
import { TermsScreen } from '../screens/shared/TermsScreen';
import { PrivacyScreen } from '../screens/shared/PrivacyScreen';
import { NotificationsScreen } from '../screens/shared/NotificationsScreen';
import { FAQScreen } from '../screens/shared/FAQScreen';
import { AboutScreen } from '../screens/shared/AboutScreen';
import { ContactScreen } from '../screens/shared/ContactScreen';
import { ChangePasswordScreen } from '../screens/auth/ChangePasswordScreen';
import { ReportsScreen } from '../screens/student/ReportsScreen';
import { ReportDetailScreen } from '../screens/student/ReportDetailScreen';
import { colors } from '../constants/colors';

const Tab = createBottomTabNavigator();
const Stack = createNativeStackNavigator();


// GRADES STACK — Grades list + detail

const GradesStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="GradesList" component={GradesScreen} />
    <Stack.Screen name="GradeDetail" component={GradeDetailScreen} />
  </Stack.Navigator>
);


// ASSIGNMENTS STACK — List + detail

const AssignmentsStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="AssignmentsList" component={AssignmentsScreen} />
    <Stack.Screen name="AssignmentDetail" component={AssignmentDetailScreen} />
  </Stack.Navigator>
);


// PROFILE STACK

const ProfileStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="ProfileHome" component={ProfileScreen} />
    <Stack.Screen name="EditProfile" component={EditProfileScreen} />
    <Stack.Screen name="Terms" component={TermsScreen} />
    <Stack.Screen name="Privacy" component={PrivacyScreen} />
    <Stack.Screen name="Notifications" component={NotificationsScreen} />
    <Stack.Screen name="ChangePassword" component={ChangePasswordScreen} />
    <Stack.Screen name="FAQ" component={FAQScreen} />
    <Stack.Screen name="About" component={AboutScreen} />
    <Stack.Screen name="Contact" component={ContactScreen} />
  </Stack.Navigator>
);

const ReportsStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="ReportsList" component={ReportsScreen} />
    <Stack.Screen name="ReportDetail" component={ReportDetailScreen} />
  </Stack.Navigator>
);


// MAIN TABS

export const StudentTabs = () => (
  <Tab.Navigator
    screenOptions={({ route }) => ({
      tabBarIcon: ({ focused, color, size }) => {
        let icon = 'home-outline';
        if (route.name === 'Dashboard') icon = focused ? 'home' : 'home-outline';
        else if (route.name === 'Attendance') icon = focused ? 'calendar' : 'calendar-outline';
        else if (route.name === 'Grades') icon = focused ? 'book' : 'book-outline';
        else if (route.name === 'Assignments') icon = focused ? 'clipboard' : 'clipboard-outline';
        else if (route.name === 'Activities') icon = focused ? 'sparkles' : 'sparkles-outline';
        else if (route.name === 'Reports') icon = focused ? 'bar-chart' : 'bar-chart-outline';
        else if (route.name === 'Profile') icon = focused ? 'person' : 'person-outline';
        return <Icon name={icon} size={size} color={color} />;
      },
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
      tabBarLabelStyle: { fontSize: 9, fontWeight: '500' },
    })}
  >
    <Tab.Screen name="Dashboard" component={DashboardScreen} />
    <Tab.Screen name="Attendance" component={AttendanceScreen} />
    <Tab.Screen name="Grades" component={GradesStack} />
    <Tab.Screen name="Assignments" component={AssignmentsStack} />
    <Tab.Screen name="Activities" component={ActivitiesScreen} />
    <Tab.Screen name="Reports" component={ReportsStack} />
    <Tab.Screen name="Profile" component={ProfileStack} />
  </Tab.Navigator>
);