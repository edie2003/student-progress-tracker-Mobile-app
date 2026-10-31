export type Setting = {
  setting_id?: number;
  setting_key: string;
  setting_value: string;
  setting_group?: string;
  description?: string;
  updated_by?: number;
  updated_at?: string;
};