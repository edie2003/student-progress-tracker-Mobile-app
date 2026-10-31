
import React from 'react';
import { View, Pressable, Text, StyleSheet } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

export interface BottomNavTab {
  key: string;
  label: string;
  icon: string;
  activeIcon: string;
}

export interface BottomNavProps {
  tabs: BottomNavTab[];
  activeTab: string;
  onTabPress: (key: string) => void;
  testID?: string;
}

export const BottomNav: React.FC<BottomNavProps> = ({
  tabs,
  activeTab,
  onTabPress,
  testID,
}) => {
  return (
    <View style={styles.container} testID={testID}>
      {tabs.map((tab) => {
        const isActive = tab.key === activeTab;
        return (
          <Pressable
            key={tab.key}
            style={styles.tab}
            onPress={() => onTabPress(tab.key)}
            accessibilityRole="button"
            accessibilityLabel={tab.label}
          >
            <Icon
              name={isActive ? tab.activeIcon : tab.icon}
              size={24}
              color={isActive ? colors.primary : colors.gray500}
            />
            <Text
              style={[
                styles.label,
                { color: isActive ? colors.primary : colors.gray500 },
              ]}
            >
              {tab.label}
            </Text>
          </Pressable>
        );
      })}
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flexDirection: 'row',
    backgroundColor: colors.white,
    borderTopWidth: 1,
    borderTopColor: colors.border,
    paddingVertical: 8,
    paddingBottom: 12,
  },
  tab: {
    flex: 1,
    alignItems: 'center',
    justifyContent: 'center',
    gap: 2,
  },
  label: {
    fontSize: 11,
    fontWeight: '500',
  },
});