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