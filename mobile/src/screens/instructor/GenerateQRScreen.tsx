
import React, { useEffect, useState, useRef } from 'react';
import {
  View, Text, StyleSheet, ScrollView, ActivityIndicator,
  Pressable, Alert,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import QRCode from 'react-native-qrcode-svg';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';

export const GenerateQRScreen = () => {
  const { token } = useAuth();
  const [modules, setModules] = useState<any[]>([]);
  const [selectedModule, setSelectedModule] = useState<any>(null);
  const [duration, setDuration] = useState(15);
  const [activeQr, setActiveQr] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [countdown, setCountdown] = useState('');
  const countdownRef = useRef<any>(null);

  useEffect(() => {
    (async () => {
      if (!token) return;
      const res = await api.get('modules', token);
      if (res.success && Array.isArray(res.data)) {
        setModules(res.data);
        if (res.data.length > 0) setSelectedModule(res.data[0]);
      }
      setLoading(false);
    })();
    return () => { if (countdownRef.current) clearInterval(countdownRef.current); };
  }, []);

  const generate = async () => {
    if (!selectedModule) return;
    const res = await api.post('generate-qr', {
      module_id: selectedModule.module_id,
      duration_minutes: duration,
      session_date: new Date().toISOString().split('T')[0],
    }, token);

    if (res.success && res.data) {
      setActiveQr(res.data);
      startCountdown(res.data.expires_at);
    } else {
      Alert.alert('Error', res.message || 'Failed to generate QR');
    }
  };

  const startCountdown = (expiresAt: string) => {
    if (countdownRef.current) clearInterval(countdownRef.current);
    const tick = () => {
      const diff = Math.max(0, Math.floor((new Date(expiresAt).getTime() - Date.now()) / 1000));
      if (diff <= 0) {
        setCountdown('Expired');
        if (countdownRef.current) clearInterval(countdownRef.current);
        return;
      }
      const m = Math.floor(diff / 60);
      const s = diff % 60;
      setCountdown(`${m}:${String(s).padStart(2, '0')}`);
    };
    tick();
    countdownRef.current = setInterval(tick, 1000);
  };

  if (loading) return <View style={styles.center}><ActivityIndicator size="large" color={colors.primary} /></View>;

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.content}>
      <Text style={styles.title}>Generate QR</Text>
      <Text style={styles.subtitle}>Let students scan to mark attendance</Text>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Select Module</Text>
        <ScrollView horizontal showsHorizontalScrollIndicator={false}>
          {modules.map((m) => (
            <Pressable
              key={m.module_id}
              style={[styles.chip, selectedModule?.module_id === m.module_id && styles.chipActive]}
              onPress={() => setSelectedModule(m)}
            >
              <Text style={[styles.chipText, selectedModule?.module_id === m.module_id && styles.chipTextActive]}>
                {m.module_name}
              </Text>
            </Pressable>
          ))}
        </ScrollView>

        <Text style={[styles.label, { marginTop: 16 }]}>Duration</Text>
        <View style={styles.row}>
          {[5, 15, 30, 60].map((d) => (
            <Pressable
              key={d}
              style={[styles.chip, duration === d && styles.chipActive]}
              onPress={() => setDuration(d)}
            >
              <Text style={[styles.chipText, duration === d && styles.chipTextActive]}>{d} min</Text>
            </Pressable>
          ))}
        </View>

        <Pressable style={styles.primaryBtn} onPress={generate}>
          <Icon name="qr-code" size={20} color="#fff" />
          <Text style={styles.primaryText}>Generate QR Code</Text>
        </Pressable>
      </View>

      {activeQr && (
        <View style={[styles.card, { alignItems: 'center' }]}>
          <Text style={styles.cardTitle}>{activeQr.module_name}</Text>
          <View style={{ backgroundColor: '#fff', padding: 16, borderRadius: 16, marginBottom: 12 }}>
            <QRCode value={activeQr.qr_code} size={220} />
          </View>
          <Text style={styles.qrCode}>{activeQr.qr_code}</Text>
          <Text style={styles.expiry}>Expires in {countdown}</Text>
        </View>
      )}
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  content: { padding: 16, paddingBottom: 40 },
  center: { flex: 1, justifyContent: 'center', alignItems: 'center', backgroundColor: colors.background },
  title: { fontSize: 26, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 14, color: colors.textMuted, marginBottom: 16 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16 },
  cardTitle: { fontSize: 16, fontWeight: '700', color: colors.text, marginBottom: 12 },
  chip: { paddingHorizontal: 14, paddingVertical: 10, borderRadius: 20, backgroundColor: colors.gray100, marginRight: 8 },
  chipActive: { backgroundColor: colors.primary },
  chipText: { fontSize: 13, fontWeight: '600', color: colors.text },
  chipTextActive: { color: '#fff' },
  label: { fontSize: 12, fontWeight: '600', color: colors.textSecondary, marginBottom: 8 },
  row: { flexDirection: 'row', gap: 8, flexWrap: 'wrap' },
  primaryBtn: { flexDirection: 'row', gap: 8, backgroundColor: colors.primary, paddingVertical: 14, borderRadius: 12, alignItems: 'center', justifyContent: 'center', marginTop: 16 },
  primaryText: { color: '#fff', fontWeight: '700', fontSize: 15 },
  qrCode: { fontSize: 18, fontWeight: '800', letterSpacing: 2, color: colors.primary, marginBottom: 6 },
  expiry: { fontSize: 14, color: colors.textMuted, fontWeight: '600' },
});