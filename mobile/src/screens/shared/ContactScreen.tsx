
import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TextInput,
  Pressable,
  Alert,
  ActivityIndicator,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

export const ContactScreen = () => {
  const [form, setForm] = useState({ name: '', email: '', subject: '', message: '' });
  const [loading, setLoading] = useState(false);

  const handleSubmit = () => {
    if (!form.name.trim() || !form.email.trim() || !form.message.trim()) {
      Alert.alert('Error', 'Please fill in all required fields.');
      return;
    }

    setLoading(true);
    // Simulate sending
    setTimeout(() => {
      setLoading(false);
      Alert.alert('Success', 'Your message has been sent. We\'ll get back to you soon!');
      setForm({ name: '', email: '', subject: '', message: '' });
    }, 1500);
  };

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.contentContainer} showsVerticalScrollIndicator={false}>
      <Text style={styles.title}>Contact Us</Text>
      <Text style={styles.subtitle}>We'd love to hear from you</Text>

      <View style={styles.card}>
        <View style={styles.contactItem}>
          <Icon name="mail-outline" size={24} color={colors.primary} />
          <Text style={styles.contactText}>kawumaedward100@gmail.com</Text>
        </View>
        <View style={styles.contactItem}>
          <Icon name="call-outline" size={24} color={colors.primary} />
          <Text style={styles.contactText}>+254 777752482</Text>
        </View>
        <View style={styles.contactItem}>
          <Icon name="location-outline" size={24} color={colors.primary} />
          <Text style={styles.contactText}>123 Education Lane, Knowledge City</Text>
        </View>
      </View>

      <View style={styles.card}>
        <Text style={styles.cardTitle}>Send us a Message</Text>

        <TextInput
          style={styles.input}
          placeholder="Your Name *"
          placeholderTextColor={colors.gray500}
          value={form.name}
          onChangeText={(t) => setForm({ ...form, name: t })}
        />
        <TextInput
          style={styles.input}
          placeholder="Your Email *"
          placeholderTextColor={colors.gray500}
          value={form.email}
          onChangeText={(t) => setForm({ ...form, email: t })}
          keyboardType="email-address"
          autoCapitalize="none"
        />
        <TextInput
          style={styles.input}
          placeholder="Subject"
          placeholderTextColor={colors.gray500}
          value={form.subject}
          onChangeText={(t) => setForm({ ...form, subject: t })}
        />
        <TextInput
          style={[styles.input, styles.textArea]}
          placeholder="Message *"
          placeholderTextColor={colors.gray500}
          value={form.message}
          onChangeText={(t) => setForm({ ...form, message: t })}
          multiline
          numberOfLines={6}
          textAlignVertical="top"
        />

        <Pressable style={styles.submitButton} onPress={handleSubmit} disabled={loading}>
          {loading ? (
            <ActivityIndicator color={colors.white} />
          ) : (
            <Text style={styles.submitButtonText}>Send Message</Text>
          )}
        </Pressable>
      </View>
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  contentContainer: { padding: 16, paddingBottom: 40 },
  title: { fontSize: 28, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 16, color: colors.textMuted, marginBottom: 16 },
  card: { backgroundColor: colors.white, borderRadius: 16, padding: 16, marginBottom: 16, shadowColor: colors.black, shadowOpacity: 0.04, shadowRadius: 10, shadowOffset: { width: 0, height: 2 } },
  cardTitle: { fontSize: 18, fontWeight: '700', color: colors.text, marginBottom: 12 },
  contactItem: { flexDirection: 'row', alignItems: 'center', paddingVertical: 8, gap: 12 },
  contactText: { fontSize: 14, color: colors.textSecondary, flex: 1 },
  input: { backgroundColor: colors.white, borderColor: colors.gray200, borderWidth: 1.5, borderRadius: 12, padding: 14, fontSize: 16, color: colors.text, marginBottom: 12 },
  textArea: { minHeight: 120 },
  submitButton: { backgroundColor: colors.primary, borderRadius: 12, paddingVertical: 14, alignItems: 'center' },
  submitButtonText: { color: colors.white, fontSize: 16, fontWeight: '700' },
});