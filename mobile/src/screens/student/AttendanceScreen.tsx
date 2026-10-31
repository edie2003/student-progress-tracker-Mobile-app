
import React, { useEffect, useState } from 'react';
import { CameraView, useCameraPermissions } from 'expo-camera';
import { View, Text, StyleSheet, Pressable } from 'react-native';
import { useAuth } from '../../hooks/useAuth';
import { api } from '../../services/api';
import { colors } from '../../constants/colors';
import { ScreenContainer } from '../../components/ScreenContainer';
import { LoadingSpinner } from '../../components/LoadingSpinner';
import { FormInput } from '../../components/FormInput';
import { StatCard } from '../../components/StatCard';

export const AttendanceScreen = () => {
  const { token } = useAuth();
  const [attendance, setAttendance] = useState<any>(null);
  const [loading, setLoading] = useState(true);
  const [qrCode, setQrCode] = useState('');
  const [message, setMessage] = useState('');
  const [scannerVisible, setScannerVisible] = useState(false);
  const [scanLocked, setScanLocked] = useState(false);
  const [cameraPermission, requestCameraPermission] = useCameraPermissions();

  useEffect(() => {
    fetchAttendance();
  }, []);

  const fetchAttendance = async () => {
    if (!token) return;
    const result = await api.get('attendance', token);
    if (result.success) {
      setAttendance(result.data);
    }
    setLoading(false);
  };

  const handleCheckIn = async () => {
    if (!qrCode.trim()) {
      setMessage('Enter QR code.');
      return;
    }

    const result = await api.post('attendance', { qr_code: qrCode }, token);
    if (result.success) {
      setMessage('✅ Checked in successfully!');
      setQrCode('');
      fetchAttendance();
    } else {
      setMessage(result.message || 'Check-in failed.');
    }
  };

  const openScanner = async () => {
    if (!cameraPermission?.granted) {
      const permission = await requestCameraPermission();
      if (!permission.granted) {
        setMessage('Camera permission is required to scan a QR code.');
        return;
      }
    }
    setMessage('');
    setScanLocked(false);
    setScannerVisible(true);
  };

  const handleBarcodeScanned = ({ data }: { data: string }) => {
    if (scanLocked) return;
    setScanLocked(true);
    setQrCode(data);
    setMessage('QR code scanned. Review it below, then tap Check In.');
  };

  const handleCheckOut = async () => {
    const result = await api.post('attendance', { action: 'checkout' }, token);
    if (result.success) {
      setMessage('✅ Checked out successfully!');
      fetchAttendance();
    } else {
      setMessage(result.message || 'Check-out failed.');
    }
  };

  if (loading) {
    return <LoadingSpinner message="Loading attendance..." />;
  }

  return (
    <ScreenContainer title="Attendance">
      <View style={styles.statsGrid}>
        <StatCard label="Total" value={String(attendance?.summary?.total || 0)} tone="primary" />
        <StatCard label="Present" value={String(attendance?.summary?.present || 0)} tone="success" />
        <StatCard label="Absent" value={String((attendance?.summary?.total || 0) - (attendance?.summary?.present || 0))} tone="danger" />
        <StatCard label="Rate" value={`${attendance?.summary?.percentage || 0}%`} tone="warning" />
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>QR Check-in</Text>
        {scannerVisible ? (
          <View style={styles.scannerContainer}>
            <CameraView
              style={styles.camera}
              facing="back"
              barcodeScannerSettings={{ barcodeTypes: ['qr'] }}
              onBarcodeScanned={handleBarcodeScanned}
              onMountError={({ message: cameraError }) => setMessage(`Camera error: ${cameraError}`)}
            />
            <Pressable style={styles.cancelScanButton} onPress={() => setScannerVisible(false)}>
              <Text style={styles.buttonText}>Cancel Scan</Text>
            </Pressable>
            {scanLocked ? (
              <Pressable style={styles.useScanButton} onPress={() => setScannerVisible(false)}>
                <Text style={styles.buttonText}>Use Scanned Code</Text>
              </Pressable>
            ) : null}
          </View>
        ) : (
          <Pressable style={styles.scanButton} onPress={openScanner}>
            <Text style={styles.buttonText}>Scan QR Code</Text>
          </Pressable>
        )}

        <FormInput
          label="QR code"
          value={qrCode}
          onChangeText={setQrCode}
          placeholder="Enter QR code"
          autoCapitalize="none"
          autoCorrect={false}
        />

        <View style={styles.rowButtons}>
          <Pressable style={[styles.button, styles.buttonSuccess]} onPress={handleCheckIn}>
            <Text style={styles.buttonText}>Check In</Text>
          </Pressable>
          <Pressable style={[styles.button, styles.buttonDanger]} onPress={handleCheckOut}>
            <Text style={styles.buttonText}>Check Out</Text>
          </Pressable>
        </View>
        {message ? <Text style={styles.messageText}>{message}</Text> : null}
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Records</Text>
        {attendance?.records?.length > 0 ? (
          attendance.records.map((item: any, index: number) => (
            <View key={index} style={styles.listItem}>
              <Text style={styles.listItemTitle}>{item.module_name}</Text>
              <Text style={styles.listItemSub}>{item.date}</Text>
              <Text
                style={[
                  styles.listItemStatus,
                  { color: item.status === 'present' ? colors.success : colors.danger },
                ]}
              >
                {item.status}
              </Text>
            </View>
          ))
        ) : (
          <Text style={styles.emptyText}>No attendance records.</Text>
        )}
      </View>
    </ScreenContainer>
  );
};

const styles = StyleSheet.create({
  statsGrid: {
    flexDirection: 'row',
    flexWrap: 'wrap',
    gap: 12,
    marginBottom: 16,
  },
  card: {
    backgroundColor: colors.white,
    borderRadius: 16,
    padding: 16,
    marginBottom: 16,
    shadowColor: colors.black,
    shadowOpacity: 0.04,
    shadowRadius: 10,
    shadowOffset: { width: 0, height: 2 },
  },
  cardTitle: {
    fontSize: 18,
    fontWeight: '700',
    color: colors.text,
    marginBottom: 12,
  },
  rowButtons: {
    flexDirection: 'row',
    gap: 12,
  },
  button: {
    flex: 1,
    paddingVertical: 12,
    borderRadius: 10,
    alignItems: 'center',
  },
  buttonSuccess: {
    backgroundColor: colors.success,
  },
  buttonDanger: {
    backgroundColor: colors.danger,
  },
  buttonText: {
    color: colors.white,
    fontSize: 14,
    fontWeight: '700',
  },
  scannerContainer: {
    marginBottom: 12,
    overflow: 'hidden',
    borderRadius: 12,
  },
  camera: {
    height: 240,
    width: '100%',
  },
  scanButton: {
    alignItems: 'center',
    backgroundColor: colors.primary,
    borderRadius: 10,
    paddingVertical: 12,
    marginBottom: 12,
  },
  cancelScanButton: {
    alignItems: 'center',
    backgroundColor: colors.secondary,
    paddingVertical: 10,
  },
  useScanButton: {
    alignItems: 'center',
    backgroundColor: colors.success,
    paddingVertical: 10,
  },
  messageText: {
    color: colors.primary,
    fontSize: 14,
    marginTop: 12,
  },
  listItem: {
    flexDirection: 'row',
    alignItems: 'center',
    paddingVertical: 10,
    borderBottomColor: colors.gray100,
    borderBottomWidth: 1,
  },
  listItemTitle: {
    flex: 1,
    fontSize: 14,
    fontWeight: '600',
    color: colors.text,
  },
  listItemSub: {
    fontSize: 12,
    color: colors.textMuted,
    marginRight: 12,
  },
  listItemStatus: {
    fontSize: 12,
    fontWeight: '600',
  },
  emptyText: {
    color: colors.textMuted,
    fontSize: 14,
    textAlign: 'center',
    paddingVertical: 12,
  },
});