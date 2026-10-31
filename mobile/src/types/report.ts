export type Report = {
  report_id?: number;
  student_id?: number;
  course_id?: number;
  report_type: 'individual' | 'class' | 'cohort' | 'attendance' | 'performance';
  generated_by: number;
  file_path?: string;
  generated_date: string;
  parameters?: any;
  generated_by_name?: string;
};