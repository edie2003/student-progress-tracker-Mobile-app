
export const validators = {
  isValidEmail: (email: string): boolean => {
    const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    return regex.test(email);
  },
  
  isValidPhone: (phone: string): boolean => {
    return /^0[0-9]{9}$/.test(phone);
  },
  
  isValidPassword: (password: string): boolean => {
    return password.length >= 8 && password.length <= 16;
  },
  
  isStrongPassword: (password: string): boolean => {
    return /^(?=.{8,16}$)(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^A-Za-z\d])\S+$/.test(password);
  },
  
  isRequired: (value: any): boolean => {
    if (typeof value === 'string') return value.trim().length > 0;
    if (typeof value === 'number') return !isNaN(value);
    if (Array.isArray(value)) return value.length > 0;
    return value !== null && value !== undefined;
  },
  
  isNumber: (value: any): boolean => {
    return !isNaN(parseFloat(value)) && isFinite(value);
  },
  
  isValidDate: (date: string): boolean => {
    const d = new Date(date);
    return d instanceof Date && !isNaN(d.getTime());
  },
  
  isValidURL: (url: string): boolean => {
    try {
      new URL(url);
      return true;
    } catch {
      return false;
    }
  },
  
  validateRequiredFields: (data: any, fields: string[]): string[] => {
    const errors: string[] = [];
    fields.forEach((field) => {
      if (!validators.isRequired(data[field])) {
        errors.push(`${field} is required`);
      }
    });
    return errors;
  },
};