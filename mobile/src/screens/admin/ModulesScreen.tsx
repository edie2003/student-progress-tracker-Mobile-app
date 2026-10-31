
import React, { useEffect, useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  ActivityIndicator,
  TextInput,
  Pressable,
  Alert,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { ModuleItem } from '../../components/layout/specific/ModuleItem';

export const ModulesScreen = () => {
  const { token } = useAuth();
  const [modules, setModules] = useState<any[]>([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');

  useEffect(() => {
    fetchModules();
  }, []);

  const fetchModules = async () => {
    if (!token) return;
    const result = await api.get('modules', token);
    if (result.success) {
      setModules(Array.isArray(result.data) ? result.data : []);
    }
    setLoading(false);
  };

  const handleDelete = (id: number) => {
    Alert.alert('Delete Module', 'Are you sure you want to delete this module?', [
      { text: 'Cancel', style: 'cancel' },
      {
        text: 'Delete',
        style: 'destructive',
        onPress: async () => {
          const result = await api.delete(`modules&id=${id}`, token);
          if (result.success) {
            fetchModules();
          }
        },
      },
    ]);
  };

  const filteredModules = modules.filter((m) =>
    m.module_name?.toLowerCase().includes(search.toLowerCase()) ||
    m.module_code?.toLowerCase().includes(search.toLowerCase())
  );

  if (loading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color={colors.primary} />
      </View>
    );
  }

  return (
    <View style={styles.container}>
      <View style={styles.header}>
        <Text style={styles.title}>Modules</Text>
        <Pressable style={styles.addButton}>
          <Icon name="add-outline" size={24} color={colors.white} />
        </Pressable>
      </View>

      <View style={styles.searchContainer}>
        <Icon name="search-outline" size={20} color={colors.gray500} />
        <TextInput
          style={styles.searchInput}
          placeholder="Search modules..."
          placeholderTextColor={colors.gray500}
          value={search}
          onChangeText={setSearch}
        />
      </View>

      <ScrollView contentContainerStyle={styles.contentContainer} showsVerticalScrollIndicator={false}>
        {filteredModules.length > 0 ? (
          filteredModules.map((module) => (
            <ModuleItem
              key={module.module_id}
              code={module.module_code}
              name={module.module_name}
              instructor={module.instructor_name}
              credits={module.credits || 0}
              semester={module.semester || 1}
              onPress={() => {}}
            />
          ))
        ) : (
          <Text style={styles.emptyText}>No modules found.</Text>
        )}
      </ScrollView>
    </View>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  loadingContainer: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  header: { flexDirection: 'row', justifyContent: 'space-between', alignItems: 'center', paddingHorizontal: 16, paddingTop: 16 },
  title: { fontSize: 28, fontWeight: '800', color: colors.text },
  addButton: { backgroundColor: colors.primary, width: 44, height: 44, borderRadius: 22, justifyContent: 'center', alignItems: 'center' },
  searchContainer: { flexDirection: 'row', alignItems: 'center', backgroundColor: colors.white, borderRadius: 12, margin: 16, paddingHorizontal: 14, borderWidth: 1, borderColor: colors.border },
  searchInput: { flex: 1, paddingVertical: 12, paddingHorizontal: 8, fontSize: 16, color: colors.text },
  contentContainer: { paddingHorizontal: 16, paddingBottom: 40 },
  emptyText: { color: colors.textMuted, fontSize: 14, textAlign: 'center', marginTop: 40 },
});