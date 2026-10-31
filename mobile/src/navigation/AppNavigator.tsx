import React from 'react';
import { View, ActivityIndicator, StyleSheet } from 'react-native';
import { NavigationContainer } from '@react-navigation/native';
import { createNativeStackNavigator } from '@react-navigation/native-stack';

import { useAuth } from '../hooks/useAuth';
import { AuthStack } from './AuthStack';
import { StudentTabs } from './StudentTabs';
import { AdminTabs } from './AdminTabs';
import { ParentTabs } from './ParentTabs';
import { InstructorTabs } from './InstructorTabs';
import { colors } from '../constants/colors';
import { LandingScreen } from '../screens/auth/LandingScreen';
import { AboutScreen } from '../screens/shared/AboutScreen';
import { FAQScreen } from '../screens/shared/FAQScreen';
import { ContactScreen } from '../screens/shared/ContactScreen';

const Stack = createNativeStackNavigator();

export const AppNavigator = () => {
  const { user, token, isLoading } = useAuth();

  // Wait for saved-session restoration before choosing the public or signed-in routes.
  if (isLoading) {
    return (
      <View style={styles.loading}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  const isAuthenticated = Boolean(token && user);
  const navigationKey = isAuthenticated ? `authenticated-${user?.role}` : 'anonymous';

  return (
    <NavigationContainer key={navigationKey}>
      {token && user ? (
        <Stack.Navigator initialRouteName="Main" screenOptions={{ headerShown: false }}>
          <Stack.Screen name="Main">
            {() => {
              // The authenticated user's role determines which dashboard opens first.
              switch (user.role) {
                case 'admin': return <AdminTabs />;
                case 'instructor': return <InstructorTabs />;
                case 'parent': return <ParentTabs />;
                case 'student':
                default: return <StudentTabs />;
              }
            }}
          </Stack.Screen>
          <Stack.Screen name="Landing" component={LandingScreen} />
          <Stack.Screen name="About" component={AboutScreen} />
          <Stack.Screen name="FAQ" component={FAQScreen} />
          <Stack.Screen name="Contact" component={ContactScreen} />
        </Stack.Navigator>
      ) : (
        <AuthStack />
      )}
    </NavigationContainer>
  );
};

const styles = StyleSheet.create({
  loading: {
    flex: 1, justifyContent: 'center', alignItems: 'center',
    backgroundColor: colors.background,
  },
});