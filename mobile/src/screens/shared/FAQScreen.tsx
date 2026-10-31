
import React, { useState } from 'react';
import {
  View,
  Text,
  StyleSheet,
  ScrollView,
  TouchableOpacity,
} from 'react-native';
import Icon from 'react-native-vector-icons/Ionicons';
import { colors } from '../../constants/colors';

export const FAQScreen = () => {
  const [expandedIndex, setExpandedIndex] = useState<number | null>(null);

  const faqs = [
    {
      question: 'What is Student Progress Tracker?',
      answer: 'Student Progress Tracker is a comprehensive platform designed for vocational institutions to monitor student attendance, grades, and overall academic performance. It provides real-time insights for students, instructors, and administrators.',
    },
    {
      question: 'How do I create an account?',
      answer: 'Click on the "Register" button in the navigation. Fill in your full name, email, password, and select your role (Student, Instructor, or Admin). After registration, you\'ll be redirected to the login page.',
    },
    {
      question: 'How does QR check-in work?',
      answer: 'Instructors generate a unique QR code for each class session. Students scan the QR code using the mobile app or enter the code manually on the attendance page to check in. The system automatically records attendance with timestamp.',
    },
    {
      question: 'Who can access grades?',
      answer: 'Students can view their own grades. Instructors can enter and manage grades for their modules. Parents can view their child\'s grades. Administrators have full access to all grades.',
    },
    {
      question: 'Is my data secure?',
      answer: 'Yes! We use industry-standard security measures including JWT authentication, bcrypt password hashing, PDO prepared statements to prevent SQL injection, and role-based access control. Your data is encrypted and protected.',
    },
    {
      question: 'Is there a mobile app?',
      answer: 'Yes! We have a dedicated mobile app built with Expo React Native. It\'s available for both iOS and Android devices, providing full access to attendance, grades, and notifications on the go.',
    },
  ];

  const toggleExpand = (index: number) => {
    setExpandedIndex(expandedIndex === index ? null : index);
  };

  return (
    <ScrollView style={styles.container} contentContainerStyle={styles.contentContainer} showsVerticalScrollIndicator={false}>
      <View style={styles.header}>
        <Text style={styles.title}>Frequently Asked Questions</Text>
        <Text style={styles.subtitle}>Find answers to common questions</Text>
      </View>

      {faqs.map((faq, index) => (
        <TouchableOpacity
          key={index}
          style={[styles.faqItem, expandedIndex === index && styles.faqItemExpanded]}
          onPress={() => toggleExpand(index)}
          activeOpacity={0.7}
        >
          <View style={styles.faqHeader}>
            <Text style={styles.faqQuestion}>{faq.question}</Text>
            <Icon
              name={expandedIndex === index ? 'chevron-up-outline' : 'chevron-down-outline'}
              size={20}
              color={colors.primary}
            />
          </View>
          {expandedIndex === index && (
            <Text style={styles.faqAnswer}>{faq.answer}</Text>
          )}
        </TouchableOpacity>
      ))}
    </ScrollView>
  );
};

const styles = StyleSheet.create({
  container: { flex: 1, backgroundColor: colors.background },
  contentContainer: { padding: 16, paddingBottom: 40 },
  header: { marginBottom: 20 },
  title: { fontSize: 28, fontWeight: '800', color: colors.text },
  subtitle: { fontSize: 16, color: colors.textMuted, marginTop: 4 },
  faqItem: {
    backgroundColor: colors.white,
    borderRadius: 12,
    padding: 16,
    marginBottom: 12,
    borderWidth: 1,
    borderColor: colors.border,
    shadowColor: colors.black,
    shadowOpacity: 0.04,
    shadowRadius: 6,
    shadowOffset: { width: 0, height: 2 },
  },
  faqItemExpanded: {
    borderColor: colors.primary,
    borderWidth: 2,
  },
  faqHeader: {
    flexDirection: 'row',
    justifyContent: 'space-between',
    alignItems: 'center',
  },
  faqQuestion: {
    fontSize: 15,
    fontWeight: '600',
    color: colors.text,
    flex: 1,
    marginRight: 12,
  },
  faqAnswer: {
    fontSize: 14,
    color: colors.textSecondary,
    marginTop: 12,
    lineHeight: 22,
    paddingTop: 12,
    borderTopWidth: 1,
    borderTopColor: colors.border,
  },
});