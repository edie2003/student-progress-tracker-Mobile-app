
export type ApiResponse<T = any> = {
  success: boolean;
  data?: T;
  message?: string;
  timestamp?: string;
};

export type UserRole = "student" | "instructor" | "parent" | "admin";
export type ApprovalStatus = "pending" | "approved" | "rejected" | "suspended";

export type AuthUser = {
  user_id: number;
  username?: string | null;
  full_name: string;
  email: string;
  phone_number?: string | null;
  profile_pic?: string | null;
  profile_pic_url?: string | null;
  role: UserRole;
  is_active: number;
  approval_status: ApprovalStatus;
  last_login?: string | null;
  created_at: string;

  student_id?: number;
  reg_number?: string;
  course_id?: number;
  course_name?: string;
  class_id?: number | null;
  class_name?: string;
  enrollment_status?: string;
  guardian_name?: string | null;
  parent_guardians?: Array<{
    full_name: string;
    relationship?: string | null;
  }>;

  instructor_id?: number;
  employee_number?: string;
  department_id?: number;
  department_name?: string;
  specialization?: string;
};

export type LoginResponse = {
  token: string;
  user: AuthUser;
  role_data?: any;
};

export type Class = {
  class_id: number;
  class_code: string;
  class_name: string;
  course_id: number;
  course_name?: string;
  year_level: number;
  semester_number: number;
  academic_year: string;
  max_students: number;
  student_count?: number;
  subject_count?: number;
  is_active: number;
};

export type Subject = {
  subject_id: number;
  subject_code: string;
  subject_name: string;
  class_id: number;
  class_name?: string;
  credits: number;
  is_core: number;
  teacher_count?: number;
};

export type Module = {
  module_id: number;
  module_code: string;
  module_name: string;
  subject_id?: number | null;
  subject_name?: string;
  course_id: number;
  course_name?: string;
  class_name?: string;
  instructor_id: number;
  instructor_name?: string;
  credits: number;
  semester: number;
};

export type AttendanceRecord = {
  attendance_id: number;
  student_id: number;
  student_name?: string;
  module_id: number;
  module_name: string;
  date: string;
  check_in_time?: string | null;
  check_out_time?: string | null;
  status: "present" | "absent" | "late" | "excused";
  marked_by_name?: string;
};

export type Grade = {
  grade_id: number;
  student_id: number;
  student_name?: string;
  module_id: number;
  module_name: string;
  assessment_type: string;
  assessment_title?: string;
  score: number;
  total_marks: number;
  percentage: number;
  letter_grade?: string;
  date_entered: string;
  is_published: number;
};
