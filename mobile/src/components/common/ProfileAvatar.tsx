import React, { useState } from 'react';
import { Image, StyleSheet, Text, View } from 'react-native';
import { colors } from '../../constants/colors';
import { getMediaUrl } from '../../constants/config';

type Props = {
  name?: string | null;
  path?: string | null;
  size?: number;
};

export const ProfileAvatar = ({ name, path, size = 44 }: Props) => {
  const [failed, setFailed] = useState(false);
  const mediaUrl = getMediaUrl(path);
  const uri = mediaUrl ? `${mediaUrl}${mediaUrl.includes('?') ? '&' : '?'}v=${encodeURIComponent(path || '')}` : null;
  const initial = (name || 'U').trim().charAt(0).toUpperCase() || 'U';

  return (
    <View style={[styles.avatar, { width: size, height: size, borderRadius: size / 2 }]}>
      {uri && !failed ? (
        <Image
          source={{ uri }}
          resizeMode="cover"
          style={{ width: size, height: size, borderRadius: size / 2 }}
          onError={() => setFailed(true)}
          accessibilityLabel={`${name || 'User'} profile picture`}
        />
      ) : (
        <Text style={[styles.initial, { fontSize: Math.max(14, size * 0.4) }]}>{initial}</Text>
      )}
    </View>
  );
};

const styles = StyleSheet.create({
  avatar: { backgroundColor: colors.primary, alignItems: 'center', justifyContent: 'center', overflow: 'hidden' },
  initial: { color: colors.white, fontWeight: '800' },
});
