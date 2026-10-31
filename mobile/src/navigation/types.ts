
import { NavigatorScreenParams } from '@react-navigation/native';

export type AuthStackParamList = {
  Login: undefined;
  Register: undefined;
  ForgotPassword: undefined;
  ResetPassword: { token: string };
};

export type StudentTabParamList = {
  Dashboard: undefined;
  Attendance: undefined;
  Grades: undefined;
  Profile: undefined;
};

export type AdminTabParamList = {
  Admin: undefined;
  Students: undefined;
  Modules: undefined;
  Reports: undefined;
  Settings: undefined;
};

export type RootStackParamList = {
  Auth: NavigatorScreenParams<AuthStackParamList>;
  StudentTabs: NavigatorScreenParams<StudentTabParamList>;
  AdminTabs: NavigatorScreenParams<AdminTabParamList>;
};