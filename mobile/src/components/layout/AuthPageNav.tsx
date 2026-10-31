import React, { useState } from 'react';
import { Pressable, StyleSheet, View } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';
import { BottomNav } from './BottomNav';
import { Nav } from './Nav';

type AuthPageNavProps = {
  navigation: any;
  showBack?: boolean;
};

export const AuthPageNav = ({ navigation, showBack = true }: AuthPageNavProps) => {
  const [isMoreOpen, setIsMoreOpen] = useState(false);
  const tabs = [
    { key: 'home', label: 'Home', icon: 'home-outline', activeIcon: 'home' },
    { key: 'login', label: 'Login', icon: 'log-in-outline', activeIcon: 'log-in' },
    { key: 'register', label: 'Register', icon: 'person-add-outline', activeIcon: 'person-add' },
    { key: 'more', label: 'More', icon: 'menu-outline', activeIcon: 'menu' },
  ];
  const items = [
    { key: 'home', label: 'Landing page', icon: 'home-outline' },
    { key: 'forgot', label: 'Forgot password', icon: 'key-outline' },
    { key: 'login', label: 'Sign in', icon: 'log-in-outline' },
    { key: 'register', label: 'Create account', icon: 'person-add-outline' },
    { key: 'about', label: 'About', icon: 'information-circle-outline' },
    { key: 'contact', label: 'Contact', icon: 'mail-outline' },
    { key: 'faq', label: 'FAQ', icon: 'help-circle-outline' },
  ];

  const navigate = (key: string) => {
    setIsMoreOpen(false);
    if (key === 'home') navigation.navigate('Landing');
    if (key === 'login') navigation.navigate('Login');
    if (key === 'register') navigation.navigate('Register');
    if (key === 'forgot') navigation.navigate('ForgotPassword');
    if (key === 'about') navigation.navigate('About');
    if (key === 'contact') navigation.navigate('Contact');
    if (key === 'faq') navigation.navigate('FAQ');
  };

  return (
    <View style={styles.root} pointerEvents="box-none">
      {showBack && navigation.canGoBack() && (
        <Pressable
          style={styles.backButton}
          onPress={() => navigation.goBack()}
          accessibilityRole="button"
          accessibilityLabel="Go back"
          hitSlop={8}
        >
          <Icon name="arrow-back" size={24} color={colors.text} />
        </Pressable>
      )}
      <View style={styles.bottomArea}>
        <BottomNav
          tabs={tabs}
          activeTab=""
          onTabPress={(key) => key === 'more' ? setIsMoreOpen((open) => !open) : navigate(key)}
        />
      </View>
      <Nav
        visible={isMoreOpen}
        items={items}
        onClose={() => setIsMoreOpen(false)}
        onItemPress={navigate}
      />
    </View>
  );
};

const styles = StyleSheet.create({
  root: { ...StyleSheet.absoluteFill, justifyContent: 'flex-end' },
  backButton: { position: 'absolute', top: 16, left: 18, zIndex: 2, padding: 8 },
  bottomArea: { backgroundColor: colors.white },
});
