export type AttendanceRecord = {
  attendance_id?: number;
  student_id: number;
  module_id: number;
  date: string;
  check_in_time?: string;
  check_out_time?: string;
  status: 'present' | 'absent' | 'late' | 'excused';
  marked_by: number;
  qr_code?: string;
  location_lat?: number;
  location_long?: number;
  notes?: string;
  module_name?: string;
  marked_by_name?: string;
};