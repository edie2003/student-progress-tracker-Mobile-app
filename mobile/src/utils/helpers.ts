
export const helpers = {
  formatDate: (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-UG', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
    });
  },
  
  formatTime: (timeString?: string): string => {
    if (!timeString) return '-';
    const [hours, minutes] = timeString.split(':');
    const date = new Date();
    date.setHours(parseInt(hours), parseInt(minutes));
    return date.toLocaleTimeString('en-US', {
      hour: '2-digit',
      minute: '2-digit',
    });
  },
  
  formatDateTime: (dateString: string): string => {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-UG', {
      year: 'numeric',
      month: 'short',
      day: 'numeric',
      hour: '2-digit',
      minute: '2-digit',
    });
  },
  
  truncateText: (text: string, maxLength: number = 50): string => {
    if (text.length <= maxLength) return text;
    return text.substring(0, maxLength) + '...';
  },
  
  getInitials: (fullName: string): string => {
    return fullName
      .split(' ')
      .map((word) => word.charAt(0).toUpperCase())
      .join('')
      .slice(0, 2);
  },
  
  generateId: (): string => {
    return Date.now().toString(36) + Math.random().toString(36).substring(2);
  },
  
  sleep: (ms: number): Promise<void> => {
    return new Promise((resolve) => setTimeout(resolve, ms));
  },
  
  capitalizeFirst: (text: string): string => {
    return text.charAt(0).toUpperCase() + text.slice(1);
  },
  
  toTitleCase: (text: string): string => {
    return text
      .toLowerCase()
      .split(' ')
      .map((word) => word.charAt(0).toUpperCase() + word.slice(1))
      .join(' ');
  },
  
  getGradeFromPercentage: (percentage: number): string => {
    if (percentage >= 80) return 'A';
    if (percentage >= 70) return 'B';
    if (percentage >= 60) return 'C';
    if (percentage >= 50) return 'D';
    return 'F';
  },
  
  getGradeColor: (percentage: number): string => {
    if (percentage >= 80) return '#22C55E';
    if (percentage >= 70) return '#6C63FF';
    if (percentage >= 60) return '#F59E0B';
    if (percentage >= 50) return '#F97316';
    return '#EF4444';
  },
};