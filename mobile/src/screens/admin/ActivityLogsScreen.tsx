
import React, { useState, useEffect } from 'react';
import {
  View,
  Text,
  FlatList,
  TouchableOpacity,
  StyleSheet,
  ActivityIndicator,
  Alert,
  TextInput,
  ScrollView,
  Dimensions
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import axios from 'axios';
import { colors } from '../../constants/colors';
import { config } from '../../constants/config';
import { useAuth } from '../../hooks/useAuth';

interface ActivityLog {
  log_id: number;
  user_id: number;
  actor_name: string;
  actor_role: string;
  action: string;
  entity_type: string;
  entity_id: number | null;
  resource_name: string | null;
  status: string;
  message: string | null;
  ip_address: string | null;
  api_endpoint: string | null;
  http_method: string;
  status_code: number;
  created_at: string;
}

export const ActivityLogsScreen = () => {
  const { token } = useAuth();
  const [logs, setLogs] = useState<ActivityLog[]>([]);
  const [filteredLogs, setFilteredLogs] = useState<ActivityLog[]>([]);
  const [loading, setLoading] = useState(true);
  const [search, setSearch] = useState('');
  const [selectedFilter, setSelectedFilter] = useState<'all' | 'success' | 'failure'>('all');
  const [refreshing, setRefreshing] = useState(false);

  useEffect(() => {
    fetchLogs();
  }, []);

  useEffect(() => {
    filterLogs();
  }, [search, selectedFilter]);

  const fetchLogs = async () => {
    try {
      setLoading(true);
      const logsUrl = config.API_URL.replace(/\/apis\.php.*$/, '/activity_logs.php?action=all-logs');
      const response = await axios.get(logsUrl, {
        headers: { Authorization: `Bearer ${token}` }
      });

      if (response.data.success) {
        setLogs(response.data.data.logs || []);
      }
    } catch (error) {
      console.error('Error fetching logs:', error);
      Alert.alert('Error', 'Failed to fetch activity logs');
    } finally {
      setLoading(false);
    }
  };

  const filterLogs = () => {
    let filtered = logs;

    // Filter by search
    if (search.trim()) {
      const searchLower = search.toLowerCase();
      filtered = filtered.filter(log =>
        log.actor_name?.toLowerCase().includes(searchLower) ||
        log.action?.toLowerCase().includes(searchLower) ||
        log.entity_type?.toLowerCase().includes(searchLower) ||
        log.resource_name?.toLowerCase().includes(searchLower)
      );
    }

    // Filter by status
    if (selectedFilter !== 'all') {
      filtered = filtered.filter(log => log.status === selectedFilter);
    }

    setFilteredLogs(filtered);
  };

  const handleRefresh = async () => {
    setRefreshing(true);
    await fetchLogs();
    setRefreshing(false);
  };

  const getActionIcon = (action: string) => {
    switch (action) {
      case 'create': return 'add-circle-outline';
      case 'update': return 'create-outline';
      case 'delete': return 'trash-outline';
      case 'view': return 'eye-outline';
      case 'login': return 'log-in-outline';
      case 'logout': return 'log-out-outline';
      case 'approve': return 'checkmark-circle-outline';
      case 'reject': return 'close-circle-outline';
      default: return 'help-circle-outline';
    }
  };

  const getActionColor = (action: string) => {
    switch (action) {
      case 'create': return colors.success;
      case 'update': return colors.info;
      case 'delete': return colors.danger;
      case 'approve': return colors.success;
      case 'reject': return colors.danger;
      default: return colors.gray500;
    }
  };

  const getStatusBadgeColor = (status: string) => {
    return status === 'success' ? colors.success : colors.danger;
  };

  const formatDate = (dateString: string) => {
    const date = new Date(dateString);
    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' });
  };

  const renderLog = ({ item }: { item: ActivityLog }) => (
    <TouchableOpacity
      style={[styles.logCard, { borderLeftColor: getActionColor(item.action) }]}
      onPress={() => showLogDetails(item)}
    >
      <View style={styles.logHeader}>
        <View style={styles.logIconContainer}>
          <Icon name={getActionIcon(item.action)} size={24} color={getActionColor(item.action)} />
        </View>
        <View style={styles.logInfo}>
          <Text style={styles.logAction}>{item.action.toUpperCase()}</Text>
          <Text style={styles.logActor}>{item.actor_name} ({item.actor_role})</Text>
        </View>
        <View style={[
          styles.statusBadge,
          { backgroundColor: getStatusBadgeColor(item.status) }
        ]}>
          <Text style={styles.statusText}>{item.status}</Text>
        </View>
      </View>

      <View style={styles.logDetails}>
        <Text style={styles.detailText}>
          <Text style={styles.detailLabel}>Type:</Text> {item.entity_type}
          {item.entity_id && ` (ID: ${item.entity_id})`}
        </Text>
        {item.resource_name && (
          <Text style={styles.detailText}>
            <Text style={styles.detailLabel}>Resource:</Text> {item.resource_name}
          </Text>
        )}
        <Text style={styles.detailText}>
          <Text style={styles.detailLabel}>Time:</Text> {formatDate(item.created_at)}
        </Text>
        {item.ip_address && (
          <Text style={styles.detailText}>
            <Text style={styles.detailLabel}>IP:</Text> {item.ip_address}
          </Text>
        )}
      </View>
    </TouchableOpacity>
  );

  const showLogDetails = (log: ActivityLog) => {
    Alert.alert('Activity Details', 
      `User: ${log.actor_name}\nAction: ${log.action}\nEntity: ${log.entity_type}\nStatus: ${log.status}\nTime: ${formatDate(log.created_at)}${log.message ? `\nMessage: ${log.message}` : ''}`,
      [{ text: 'Close', style: 'default' }]
    );
  };

  if (loading) {
    return (
      <View style={styles.loadingContainer}>
        <ActivityIndicator size="large" color={colors.primary} />
        <Text style={styles.loadingText}>Loading activity logs...</Text>
      </View>
    );
  }

  return (
    <View style={styles.container}>
      {/* Header */}
      <View style={styles.header}>
        <Text style={styles.headerTitle}>Activity Logs</Text>
        <Text style={styles.headerSubtitle}>System audit trail</Text>
      </View>

      {/* Search Box */}
      <View style={styles.searchContainer}>
        <Icon name="search" size={20} color={colors.gray500} style={styles.searchIcon} />
        <TextInput
          style={styles.searchInput}
          placeholder="Search logs..."
          placeholderTextColor={colors.gray500}
          value={search}
          onChangeText={setSearch}
        />
      </View>

      {/* Filter Buttons */}
      <ScrollView horizontal showsHorizontalScrollIndicator={false} style={styles.filterContainer}>
        {['all', 'success', 'failure'].map((filter) => (
          <TouchableOpacity
            key={filter}
            style={[
              styles.filterButton,
              selectedFilter === filter && styles.filterButtonActive
            ]}
            onPress={() => setSelectedFilter(filter as any)}
          >
            <Text style={[
              styles.filterButtonText,
              selectedFilter === filter && styles.filterButtonTextActive
            ]}>
              {filter.charAt(0).toUpperCase() + filter.slice(1)}
            </Text>
          </TouchableOpacity>
        ))}
      </ScrollView>

      {/* Logs List */}
      <FlatList
        data={filteredLogs}
        renderItem={renderLog}
        keyExtractor={(item) => item.log_id.toString()}
        contentContainerStyle={styles.listContainer}
        onRefresh={handleRefresh}
        refreshing={refreshing}
        ListEmptyComponent={
          <View style={styles.emptyContainer}>
            <Icon name="document-text-outline" size={48} color={colors.gray300} />
            <Text style={styles.emptyText}>No activity logs found</Text>
          </View>
        }
      />
    </View>
  );
};

const styles = StyleSheet.create({
  container: {
    flex: 1,
    backgroundColor: colors.background,
  },
  header: {
    backgroundColor: colors.primary,
    padding: 20,
    paddingTop: 40,
  },
  headerTitle: {
    fontSize: 24,
    fontWeight: 'bold',
    color: colors.white,
  },
  headerSubtitle: {
    fontSize: 14,
    color: colors.white,
    opacity: 0.8,
    marginTop: 4,
  },
  searchContainer: {
    flexDirection: 'row',
    alignItems: 'center',
    backgroundColor: colors.white,
    marginHorizontal: 12,
    marginTop: 12,
    marginBottom: 8,
    paddingHorizontal: 12,
    borderRadius: 8,
    borderColor: colors.border,
    borderWidth: 1,
  },
  searchIcon: {
    marginRight: 8,
  },
  searchInput: {
    flex: 1,
    paddingVertical: 10,
    fontSize: 14,
    color: colors.text,
  },
  filterContainer: {
    paddingHorizontal: 12,
    marginBottom: 12,
    maxHeight: 50,
  },
  filterButton: {
    paddingHorizontal: 12,
    paddingVertical: 6,
    borderRadius: 20,
    backgroundColor: colors.white,
    borderColor: colors.border,
    borderWidth: 1,
    marginRight: 8,
  },
  filterButtonActive: {
    backgroundColor: colors.primary,
    borderColor: colors.primary,
  },
  filterButtonText: {
    fontSize: 12,
    color: colors.text,
    fontWeight: '500',
  },
  filterButtonTextActive: {
    color: colors.white,
  },
  listContainer: {
    paddingHorizontal: 12,
    paddingBottom: 20,
  },
  logCard: {
    backgroundColor: colors.white,
    borderRadius: 8,
    borderLeftWidth: 4,
    marginBottom: 12,
    padding: 12,
    shadowColor: colors.black,
    shadowOpacity: 0.05,
    shadowRadius: 3,
    shadowOffset: { width: 0, height: 1 },
    elevation: 2,
  },
  logHeader: {
    flexDirection: 'row',
    alignItems: 'center',
    marginBottom: 8,
  },
  logIconContainer: {
    width: 40,
    height: 40,
    borderRadius: 20,
    backgroundColor: colors.gray100,
    justifyContent: 'center',
    alignItems: 'center',
    marginRight: 12,
  },
  logInfo: {
    flex: 1,
  },
  logAction: {
    fontSize: 12,
    fontWeight: 'bold',
    color: colors.text,
    textTransform: 'uppercase',
  },
  logActor: {
    fontSize: 12,
    color: colors.gray600,
    marginTop: 2,
  },
  statusBadge: {
    paddingHorizontal: 8,
    paddingVertical: 4,
    borderRadius: 4,
    justifyContent: 'center',
    alignItems: 'center',
  },
  statusText: {
    fontSize: 10,
    color: colors.white,
    fontWeight: '600',
    textTransform: 'uppercase',
  },
  logDetails: {
    marginLeft: 52,
    gap: 4,
  },
  detailText: {
    fontSize: 11,
    color: colors.gray600,
    lineHeight: 16,
  },
  detailLabel: {
    fontWeight: '600',
    color: colors.text,
  },
  loadingContainer: {
    flex: 1,
    justifyContent: 'center',
    alignItems: 'center',
    backgroundColor: colors.background,
  },
  loadingText: {
    marginTop: 12,
    fontSize: 14,
    color: colors.gray600,
  },
  emptyContainer: {
    alignItems: 'center',
    justifyContent: 'center',
    paddingVertical: 40,
  },
  emptyText: {
    marginTop: 12,
    fontSize: 14,
    color: colors.gray500,
  },
});
