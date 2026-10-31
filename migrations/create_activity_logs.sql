-- ============================================================
-- ACTIVITY LOGGING SYSTEM - MIGRATION
-- ============================================================
-- This migration creates comprehensive activity logging tables
-- to track all system actions for audit and compliance

USE `student_progress_tracker`;

-- ============================================================
-- Main Activity Logs Table
-- ============================================================
CREATE TABLE IF NOT EXISTS `activity_logs` (
  `log_id` BIGINT AUTO_INCREMENT PRIMARY KEY,
  
  -- Actor Information
  `user_id` INT NOT NULL,
  `actor_role` VARCHAR(50) NOT NULL COMMENT 'admin, instructor, student, parent',
  `actor_name` VARCHAR(100) NOT NULL,
  
  -- Action Information
  `action` VARCHAR(100) NOT NULL COMMENT 'create, update, delete, view, login, logout, approve, reject',
  `entity_type` VARCHAR(50) NOT NULL COMMENT 'student, grade, attendance, assignment, class, user, etc.',
  `entity_id` INT DEFAULT NULL,
  
  -- Resource Information
  `resource_name` VARCHAR(200) DEFAULT NULL COMMENT 'e.g., "Student Name", "Module Title"',
  `resource_details` LONGTEXT DEFAULT NULL COMMENT 'JSON details of what changed',
  
  -- Previous and New Values (for auditing changes)
  `old_values` LONGTEXT DEFAULT NULL COMMENT 'JSON of old values before change',
  `new_values` LONGTEXT DEFAULT NULL COMMENT 'JSON of new values after change',
  
  -- Context Information
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `http_method` VARCHAR(10) DEFAULT NULL COMMENT 'GET, POST, PUT, DELETE',
  `api_endpoint` VARCHAR(255) DEFAULT NULL,
  `status_code` INT DEFAULT NULL COMMENT '200, 400, 403, 500, etc.',
  
  -- Result Information
  `status` VARCHAR(20) NOT NULL DEFAULT 'success' COMMENT 'success, failure, warning',
  `message` TEXT DEFAULT NULL COMMENT 'Success or error message',
  
  -- Time and Date
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `duration_ms` INT DEFAULT NULL COMMENT 'Request duration in milliseconds',
  
  -- Indexes for fast queries
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_action` (`action`),
  INDEX `idx_entity_type` (`entity_type`),
  INDEX `idx_entity_id` (`entity_type`, `entity_id`),
  INDEX `idx_created_at` (`created_at`),
  INDEX `idx_user_action` (`user_id`, `action`, `created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Grade Change History Table
-- ============================================================
CREATE TABLE IF NOT EXISTS `grade_change_history` (
  `change_id` INT AUTO_INCREMENT PRIMARY KEY,
  `grade_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  `module_id` INT NOT NULL,
  
  -- Change Details
  `changed_by` INT NOT NULL,
  `old_score` DECIMAL(5,2) DEFAULT NULL,
  `new_score` DECIMAL(5,2) DEFAULT NULL,
  `old_letter_grade` VARCHAR(2) DEFAULT NULL,
  `new_letter_grade` VARCHAR(2) DEFAULT NULL,
  `old_published` TINYINT(1) DEFAULT NULL,
  `new_published` TINYINT(1) DEFAULT NULL,
  
  -- Reason and Notes
  `reason` VARCHAR(200) DEFAULT NULL,
  `change_reason` TEXT DEFAULT NULL,
  
  `changed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  INDEX `idx_grade_id` (`grade_id`),
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_changed_by` (`changed_by`),
  INDEX `idx_changed_at` (`changed_at`),
  FOREIGN KEY (`grade_id`) REFERENCES `grades`(`grade_id`) ON DELETE CASCADE,
  FOREIGN KEY (`student_id`) REFERENCES `students`(`student_id`) ON DELETE CASCADE,
  FOREIGN KEY (`changed_by`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Attendance Change History Table
-- ============================================================
CREATE TABLE IF NOT EXISTS `attendance_change_history` (
  `change_id` INT AUTO_INCREMENT PRIMARY KEY,
  `attendance_id` INT NOT NULL,
  `student_id` INT NOT NULL,
  
  -- Change Details
  `changed_by` INT NOT NULL,
  `old_status` VARCHAR(20) DEFAULT NULL,
  `new_status` VARCHAR(20) DEFAULT NULL,
  `old_check_in_time` TIME DEFAULT NULL,
  `new_check_in_time` TIME DEFAULT NULL,
  `old_check_out_time` TIME DEFAULT NULL,
  `new_check_out_time` TIME DEFAULT NULL,
  
  -- Reason
  `reason` VARCHAR(200) DEFAULT NULL COMMENT 'why attendance was changed',
  
  `changed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  INDEX `idx_attendance_id` (`attendance_id`),
  INDEX `idx_student_id` (`student_id`),
  INDEX `idx_changed_by` (`changed_by`),
  INDEX `idx_changed_at` (`changed_at`),
  FOREIGN KEY (`attendance_id`) REFERENCES `attendance`(`attendance_id`) ON DELETE CASCADE,
  FOREIGN KEY (`student_id`) REFERENCES `students`(`student_id`) ON DELETE CASCADE,
  FOREIGN KEY (`changed_by`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- User Action History (Login, Logout, etc.)
-- ============================================================
CREATE TABLE IF NOT EXISTS `user_session_logs` (
  `session_id` INT AUTO_INCREMENT PRIMARY KEY,
  `user_id` INT NOT NULL,
  `action` VARCHAR(20) NOT NULL COMMENT 'login, logout, failed_login, password_reset',
  
  -- Session Information
  `ip_address` VARCHAR(45) DEFAULT NULL,
  `device_info` VARCHAR(255) DEFAULT NULL,
  `browser_info` VARCHAR(255) DEFAULT NULL,
  `session_token` VARCHAR(255) DEFAULT NULL,
  
  -- Login/Logout Times
  `login_time` TIMESTAMP NULL,
  `logout_time` TIMESTAMP NULL,
  `session_duration_minutes` INT DEFAULT NULL,
  
  -- Status
  `status` VARCHAR(20) NOT NULL COMMENT 'success, failure',
  `reason` TEXT DEFAULT NULL COMMENT 'reason for failure or logout',
  
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  INDEX `idx_user_id` (`user_id`),
  INDEX `idx_action` (`action`),
  INDEX `idx_created_at` (`created_at`),
  FOREIGN KEY (`user_id`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Data Deletion/Soft Delete Audit
-- ============================================================
CREATE TABLE IF NOT EXISTS `deletion_logs` (
  `deletion_id` INT AUTO_INCREMENT PRIMARY KEY,
  `entity_type` VARCHAR(50) NOT NULL,
  `entity_id` INT NOT NULL,
  `entity_name` VARCHAR(200) DEFAULT NULL,
  
  -- Who deleted and when
  `deleted_by` INT NOT NULL,
  `deleted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  -- Reason
  `deletion_reason` TEXT DEFAULT NULL,
  
  -- Backup of deleted data
  `deleted_data` LONGTEXT DEFAULT NULL COMMENT 'JSON backup of deleted record',
  `is_recoverable` TINYINT(1) DEFAULT 1,
  
  INDEX `idx_entity_type_id` (`entity_type`, `entity_id`),
  INDEX `idx_deleted_by` (`deleted_by`),
  INDEX `idx_deleted_at` (`deleted_at`),
  FOREIGN KEY (`deleted_by`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Approval and Workflow Changes
-- ============================================================
ALTER TABLE `approval_log` ADD COLUMN IF NOT EXISTS `details` LONGTEXT DEFAULT NULL COMMENT 'JSON with additional approval details';
ALTER TABLE `approval_log` ADD COLUMN IF NOT EXISTS `ip_address` VARCHAR(45) DEFAULT NULL;
ALTER TABLE `approval_log` ADD COLUMN IF NOT EXISTS `notes` TEXT DEFAULT NULL;

-- ============================================================
-- Settings Change History
-- ============================================================
CREATE TABLE IF NOT EXISTS `settings_change_history` (
  `change_id` INT AUTO_INCREMENT PRIMARY KEY,
  `setting_id` INT NOT NULL,
  `setting_key` VARCHAR(50) NOT NULL,
  
  -- Change Details
  `old_value` TEXT DEFAULT NULL,
  `new_value` TEXT DEFAULT NULL,
  `changed_by` INT NOT NULL,
  
  `changed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  
  INDEX `idx_setting_id` (`setting_id`),
  INDEX `idx_setting_key` (`setting_key`),
  INDEX `idx_changed_by` (`changed_by`),
  INDEX `idx_changed_at` (`changed_at`),
  FOREIGN KEY (`changed_by`) REFERENCES `users`(`user_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- ============================================================
-- Verification: Tables created successfully
-- ============================================================
COMMIT;
