export type Grade = {
  grade_id?: number;
  student_id: number;
  module_id: number;
  assessment_type: 'quiz' | 'exam' | 'assignment' | 'project' | 'practical' | 'final';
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