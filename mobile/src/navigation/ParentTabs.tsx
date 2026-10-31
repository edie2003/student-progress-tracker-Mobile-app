
import React from 'react';
import { createBottomTabNavigator } from '@react-navigation/bottom-tabs';
import { createNativeStackNavigator } from '@react-navigation/native-stack';
import Icon from 'react-native-vector-icons/Ionicons';
import { ParentDashboardScreen } from '../screens/parent/ParentDashboardScreen';
import { ParentChildDetailsScreen } from '../screens/parent/ParentChildDetailsScreen';
import { ProfileScreen } from '../screens/student/ProfileScreen';
import { EditProfileScreen } from '../screens/shared/EditProfileScreen';
import { NotificationsScreen } from '../screens/shared/NotificationsScreen';
import { AboutScreen } from '../screens/shared/AboutScreen';
import { ContactScreen } from '../screens/shared/ContactScreen';
import { FAQScreen } from '../screens/shared/FAQScreen';
import { TermsScreen } from '../screens/shared/TermsScreen';
import { PrivacyScreen } from '../screens/shared/PrivacyScreen';
import { ChangePasswordScreen } from '../screens/auth/ChangePasswordScreen';
import { ReportsScreen } from '../screens/student/ReportsScreen';
import { ReportDetailScreen } from '../screens/student/ReportDetailScreen';
import { colors } from '../constants/colors';

const Tab = createBottomTabNavigator();
const Stack = createNativeStackNavigator();

const ProfileStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="ProfileHome" component={ProfileScreen} />
    <Stack.Screen name="EditProfile" component={EditProfileScreen} />
    <Stack.Screen name="Notifications" component={NotificationsScreen} />
    <Stack.Screen name="About" component={AboutScreen} />
    <Stack.Screen name="Contact" component={ContactScreen} />
    <Stack.Screen name="FAQ" component={FAQScreen} />
    <Stack.Screen name="Terms" component={TermsScreen} />
    <Stack.Screen name="Privacy" component={PrivacyScreen} />
    <Stack.Screen name="ChangePassword" component={ChangePasswordScreen} />
  </Stack.Navigator>
);

const ChildStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="ChildDetails" component={ParentChildDetailsScreen} />
  </Stack.Navigator>
);

const ReportsStack = () => (
  <Stack.Navigator screenOptions={{ headerShown: false }}>
    <Stack.Screen name="ReportsList" component={ReportsScreen} />
    <Stack.Screen name="ReportDetail" component={ReportDetailScreen} />
  </Stack.Navigator>
);

export const ParentTabs = () => (
  <Tab.Navigator
    screenOptions={({ route }) => ({
      tabBarIcon: ({ focused, color, size }) => {
        let icon = 'home-outline';
        if (route.name === 'Dashboard') icon = focused ? 'home' : 'home-outline';
        else if (route.name === 'Notifications') icon = focused ? 'notifications' : 'notifications-outline';
        else if (route.name === 'Children') icon = focused ? 'people' : 'people-outline';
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
      tabBarLabelStyle: { fontSize: 11, fontWeight: '500' },
    })}
  >
    <Tab.Screen name="Dashboard" component={ParentDashboardScreen} />
    <Tab.Screen name="Children" component={ChildStack} options={{ title: 'Children' }} />
    <Tab.Screen name="Notifications" component={NotificationsScreen} />
    <Tab.Screen name="Reports" component={ReportsStack} />
    <Tab.Screen name="Profile" component={ProfileStack} />
  </Tab.Navigator>
);