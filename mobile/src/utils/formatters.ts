
export const formatters = {
  currency: (amount: number): string => {
    return `UGX ${amount.toLocaleString()}`;
  },
  
  percentage: (value: number, decimals: number = 1): string => {
    return `${value.toFixed(decimals)}%`;
  },
  
  decimal: (value: number, decimals: number = 2): string => {
    return value.toFixed(decimals);
  },
  
  phone: (phone: string): string => {
    if (phone.length === 10) {
      return `${phone.slice(0, 4)} ${phone.slice(4)}`;
    }
    return phone;
  },
  
  regNumber: (regNumber: string): string => {
    return regNumber.toUpperCase();
  },
  
  moduleCode: (code: string): string => {
    return code.toUpperCase();
  },
  
  status: (status: string): string => {
    return status.charAt(0).toUpperCase() + status.slice(1);
  },
  
  truncate: (text: string, maxLength: number = 50): string => {
    if (text.length <= maxLength) return text;
    return text.substring(0, maxLength) + '...';
  },
  
  capitalize: (text: string): string => {
    return text.charAt(0).toUpperCase() + text.slice(1).toLowerCase();
  },
  
  titleCase: (text: string): string => {
    return text
      .toLowerCase()
      .split(' ')
      .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
      .join(' ');
  },
};