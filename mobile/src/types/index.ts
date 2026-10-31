export type User = {
  user_id?: number;
  full_name: string;
  email: string;
  role: string;
  phone_number?: string;
  profile_pic?: string;
  profile_pic_url?: string;
  is_active?: boolean;
  created_at?: string;
  last_login?: string;
};

export type Student = {
  student_id?: number;
  user_id?: number;
  reg_number: string;
  course_id: number;
  enrollment_date: string;
  date_of_birth?: string;
  gender?: string;
  address?: string;
  guardian_name?: string;
  guardian_contact?: string;
  guardian_email?: string;
  full_name?: string;
  email?: string;
  course_name?: string;
  department_name?: string;
};

export type Module = {
  module_id?: number;
  module_code: string;
  module_name: string;
  course_id: number;
  instructor_id: number;
  credits: number;
  semester: number;
  description?: string;
  course_name?: string;
  instructor_name?: string;
};

export type AttendanceRecord = {
  attendance_id?: number;
  student_id: number;
  module_id: number;
  date: string;
  check_in_time?: string;
  check_out_time?: string;
  status: "present" | "absent" | "late" | "excused";
  marked_by: number;
  qr_code?: string;
  module_name?: string;
  marked_by_name?: string;
};

export type Grade = {
  grade_id?: number;
  student_id: number;
  module_id: number;
  assessment_type:
    | "quiz"
    | "exam"
    | "assignment"
    | "project"
    | "practical"
    | "final";
  assessment_title?: string;
  score: number;
  total_marks: number;
  percentage: number;
  grade_point?: number;
  letter_grade?: string;
  term: number;
  academic_year: string;
  entered_by: number;
  date_entered: string;
  is_published: boolean;
  module_name?: string;
  credits?: number;
};

export type DashboardStats = {
  attendance: number;
  gpa: number;
  courses: number;
  notifications: number;
};

export type DashboardActivity = {
  status: string;
  module_name: string;
  date: string;
};

export type DashboardData = {
  stats: DashboardStats;
  activities: DashboardActivity[];
};

export type ApiResponse<T = any> = {
  success: boolean;
  data?: T;
  message?: string;
  timestamp?: string;
};

export type Report = {
  report_id?: number;
  report_type: "attendance" | "grades" | "performance" | "custom";
  title: string;
  content: string;
  generated_by: number;
  generated_at: string;
  file_path?: string;
  module_id?: number;
  student_id?: number;
};

export type Setting = {
  setting_id?: number;
  setting_key: string;
  setting_value: string;
  description?: string;
  created_at?: string;
  updated_at?: string;
};
