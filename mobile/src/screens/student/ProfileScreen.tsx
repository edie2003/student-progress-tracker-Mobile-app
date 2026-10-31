
import React, { useEffect, useState } from 'react';
import { View, Text, StyleSheet, Pressable, Alert, Image } from 'react-native';
import * as ImagePicker from 'expo-image-picker';
import Icon from 'react-native-vector-icons/Ionicons';
import Constants from 'expo-constants';
import { useNavigation } from '@react-navigation/native';
import { useAuth } from '../../hooks/useAuth';
import { colors } from '../../constants/colors';
import { getMediaUrl } from '../../constants/config';
import { ScreenContainer } from '../../components/ScreenContainer';
import { api } from '../../services/api';

type MenuItemProps = {
  icon: string;
  label: string;
  onPress?: () => void;
  showArrow?: boolean;
  danger?: boolean;
};

const MenuItem = ({ icon, label, onPress, showArrow = true, danger = false }: MenuItemProps) => (
  <Pressable style={styles.menuItem} onPress={onPress}>
    <Icon name={icon} size={22} color={danger ? colors.danger : colors.gray600} />
    <Text style={[styles.menuItemText, danger && styles.menuItemTextDanger]}>{label}</Text>
    {showArrow && (
      <Icon name="chevron-forward-outline" size={20} color={colors.gray400} style={styles.menuItemArrow} />
    )}
  </Pressable>
);

export const ProfileScreen = () => {
  const { user, token, logout, refreshUser } = useAuth();
  const navigation = useNavigation<any>();
  const [profilePictureFailed, setProfilePictureFailed] = useState(false);
  const profilePictureUrl = getMediaUrl(user?.profile_pic_url || user?.profile_pic);

  useEffect(() => {
    setProfilePictureFailed(false);
  }, [profilePictureUrl]);

  const openProfileRoute = (route: string) => {
    if (!route) return;

    const targetRoute = route === 'Notifications' ? 'Notifications' : route;
    navigation.navigate(targetRoute);
  };

  const changeProfilePicture = async () => {
    const permission = await ImagePicker.requestMediaLibraryPermissionsAsync();
    if (!permission.granted) {
      Alert.alert('Permission needed', 'Allow photo access to choose a profile picture.');
      return;
    }

    const result = await ImagePicker.launchImageLibraryAsync({
      mediaTypes: ['images'],
      allowsEditing: true,
      aspect: [1, 1],
      quality: 0.8,
    });
    if (result.canceled || !result.assets[0]?.uri) return;

    const response = await api.uploadProfilePicture(result.assets[0].uri, token);
    if (response.success) {
      await refreshUser();
    } else {
      Alert.alert('Upload failed', response.message || 'Could not update profile picture.');
    }
  };

  return (
    <ScreenContainer title="Profile">
      <View style={styles.profileHeader}>
        <Pressable style={styles.profileAvatar} onPress={changeProfilePicture} accessibilityLabel="Change profile picture">
          {profilePictureUrl && !profilePictureFailed ? (
            <Image
              key={profilePictureUrl}
              source={{ uri: `${profilePictureUrl}${profilePictureUrl.includes('?') ? '&' : '?'}v=${encodeURIComponent(user?.profile_pic_url || user?.profile_pic || '')}` }}
              style={styles.profileImage}
              resizeMode="cover"
              onError={() => setProfilePictureFailed(true)}
              accessibilityLabel={`${user?.full_name || 'User'} profile picture`}
            />
          ) : (
            <Text style={styles.profileAvatarText}>{user?.full_name?.charAt(0) || 'U'}</Text>
          )}
          <View style={styles.cameraBadge}><Icon name="camera" size={14} color={colors.white} /></View>
        </Pressable>
        <Text style={styles.profileName}>{user?.full_name}</Text>
        <Text style={styles.profileEmail}>{user?.email}</Text>
        <View style={styles.profileRole}>
          <Text style={styles.profileRoleText}>{user?.role}</Text>
        </View>
      </View>

      {user?.role === 'student' ? (
        <View style={styles.card}>
          <Text style={styles.sectionTitle}>Parent / Guardian</Text>
          {user.parent_guardians?.length ? (
            user.parent_guardians.map((guardian, index) => (
              <View key={`${guardian.full_name}-${index}`} style={styles.guardianRow}>
                <Icon name="people-outline" size={20} color={colors.primary} />
                <View style={styles.guardianDetails}>
                  <Text style={styles.guardianName}>{guardian.full_name}</Text>
                  <Text style={styles.guardianRelationship}>{guardian.relationship || 'Guardian'}</Text>
                </View>
              </View>
            ))
          ) : user.guardian_name ? (
            <View style={styles.guardianRow}>
              <Icon name="people-outline" size={20} color={colors.primary} />
              <View style={styles.guardianDetails}>
                <Text style={styles.guardianName}>{user.guardian_name}</Text>
                <Text style={styles.guardianRelationship}>Guardian</Text>
              </View>
            </View>
          ) : (
            <Text style={styles.guardianEmpty}>No parent or guardian has been linked to your account.</Text>
          )}
        </View>
      ) : null}

      <View style={styles.card}>
        <MenuItem icon="person-outline" label="Edit Profile" onPress={() => openProfileRoute('EditProfile')} />
        <MenuItem icon="key-outline" label="Change Password" onPress={() => openProfileRoute('ChangePassword')} />
        <MenuItem icon="notifications-outline" label="Notifications" onPress={() => openProfileRoute('Notifications')} />
        <MenuItem icon="document-text-outline" label="Terms of Service" onPress={() => openProfileRoute('Terms')} />
        <MenuItem icon="shield-outline" label="Privacy Policy" onPress={() => openProfileRoute('Privacy')} />
      </View>

      <Pressable style={styles.logoutButton} onPress={() => void logout()}>
        <Icon name="log-out-outline" size={22} color={colors.white} />
        <Text style={styles.logoutButtonText}>Logout</Text>
      </Pressable>

      <View style={styles.card}>
        <MenuItem icon="help-circle-outline" label="FAQ" onPress={() => openProfileRoute('FAQ')} />
        <MenuItem icon="information-circle-outline" label="About" onPress={() => openProfileRoute('About')} />
        <MenuItem icon="mail-outline" label="Contact" onPress={() => openProfileRoute('Contact')} />
      </View>

      <Text style={styles.versionText}>Version {Constants.expoConfig?.version || '1.0.0'}</Text>
    </ScreenContainer>
  );
};

const styles = StyleSheet.create({
  profileHeader: { alignItems: 'center', marginBottom: 20 },
  profileAvatar: { width: 80, height: 80, borderRadius: 40, backgroundColor: colors.primary, alignItems: 'center', justifyContent: 'center' },
  profileImage: { width: '100%', height: '100%', borderRadius: 40 },
  cameraBadge: { position: 'absolute', right: -2, bottom: -2, width: 26, height: 26, borderRadius: 13, backgroundColor: colors.primary, alignItems: 'center', justifyContent: 'center', borderWidth: 2, borderColor: colors.background },
  profileAvatarText: { fontSize: 32, fontWeight: '800', color: colors.white },
  profileName: { fontSize: 22, fontWeight: '700', color: colors.text, marginTop: 12 },
  profileEmail: { fontSize: 14, color: colors.textMuted },
  profileRole: { backgroundColor: colors.primaryLight, paddingHorizontal: 16, paddingVertical: 4, borderRadius: 20, marginTop: 8 },
  profileRoleText: { fontSize: 12, fontWeight: '600', color: colors.primary },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16, shadowColor: '#000', shadowOpacity: 0.04, shadowRadius: 10, shadowOffset: { width: 0, height: 2 } },
  sectionTitle: { fontSize: 13, fontWeight: '700', color: colors.textSecondary, marginBottom: 12, textTransform: 'uppercase' },
  guardianRow: { flexDirection: 'row', alignItems: 'center', paddingVertical: 8, gap: 12 },
  guardianDetails: { flex: 1 },
  guardianName: { color: colors.text, fontSize: 15, fontWeight: '600' },
  guardianRelationship: { color: colors.textMuted, fontSize: 13, marginTop: 2 },
  guardianEmpty: { color: colors.textMuted, fontSize: 14 },
  menuItem: { flexDirection: 'row', alignItems: 'center', paddingVertical: 14, borderBottomColor: colors.gray100, borderBottomWidth: 1 },
  menuItemText: { flex: 1, fontSize: 15, color: colors.text, marginLeft: 12 },
  menuItemTextDanger: { color: colors.danger },
  menuItemArrow: { marginLeft: 'auto' },
  logoutButton: { flexDirection: 'row', alignItems: 'center', justifyContent: 'center', backgroundColor: colors.danger, borderRadius: 12, paddingVertical: 14, gap: 8, marginTop: 8 },
  logoutButtonText: { fontSize: 16, fontWeight: '700', color: colors.white },
  versionText: { textAlign: 'center', color: colors.textMuted, fontSize: 12, marginTop: 16 },
});