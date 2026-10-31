
import React from 'react';
import { View, TextInput, StyleSheet, Pressable } from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

type Props = {
  value: string;
  onChangeText: (text: string) => void;
  placeholder?: string;
};

export const SearchBar = ({ value, onChangeText, placeholder = 'Search...' }: Props) => (
  <View style={styles.container}>
    <Icon name="search-outline" size={20} color={colors.gray500} />
    <TextInput
      style={styles.input}
      placeholder={placeholder}
      placeholderTextColor={colors.gray500}
      value={value}
      onChangeText={onChangeText}
      autoCapitalize="none"
      autoCorrect={false}
    />
    {value.length > 0 && (
      <Pressable onPress={() => onChangeText('')}>
        <Icon name="close-circle" size={20} color={colors.gray400} />
      </Pressable>
    )}
  </View>
);

const styles = StyleSheet.create({
  container: {
    flexDirection: 'row', alignItems: 'center', gap: 8,
    backgroundColor: colors.white, borderRadius: 12,
    paddingHorizontal: 14, paddingVertical: 4,
    borderWidth: 1, borderColor: colors.border,
  },
  input: { flex: 1, paddingVertical: 12, paddingHorizontal: 4, fontSize: 15, color: colors.text },
});