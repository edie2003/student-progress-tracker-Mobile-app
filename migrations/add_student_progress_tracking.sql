-- Add the data structures needed for full student progress tracking.
-- Compatible with the project's MariaDB 10.4 database.
--
-- Existing tables (students, grades, attendance, assignments, activities)
-- remain the source records. These tables hold targets, calculated snapshots,
-- follow-up actions, and contextual notes/alerts.

CREATE TABLE IF NOT EXISTS `student_progress_targets` (
  `target_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `module_id` INT(11) DEFAULT NULL COMMENT 'NULL means a student-wide target',
  `academic_year` VARCHAR(10) NOT NULL,
  `term` INT(11) DEFAULT NULL,
  `metric_key` VARCHAR(50) NOT NULL COMMENT 'Examples: attendance_rate, average_grade, assignment_completion',
  `target_value` DECIMAL(8,2) NOT NULL,
  `unit` VARCHAR(20) DEFAULT NULL COMMENT 'Examples: percent, GPA, points',
  `is_active` TINYINT(1) NOT NULL DEFAULT 1,
  `notes` TEXT DEFAULT NULL,
  `created_by` INT(11) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`target_id`),
  KEY `idx_spt_student_period` (`student_id`, `academic_year`, `term`),
  KEY `idx_spt_module` (`module_id`),
  KEY `idx_spt_active` (`student_id`, `is_active`),
  KEY `idx_spt_created_by` (`created_by`),
  CONSTRAINT `fk_spt_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_spt_module`
    FOREIGN KEY (`module_id`) REFERENCES `modules` (`module_id`) ON DELETE SET NULL,
  CONSTRAINT `fk_spt_creator`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `student_progress_metrics` (
  `metric_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `academic_year` VARCHAR(10) NOT NULL,
  `term` INT(11) DEFAULT NULL,
  `attendance_rate` DECIMAL(5,2) DEFAULT NULL,
  `average_grade_percent` DECIMAL(5,2) DEFAULT NULL,
  `gpa` DECIMAL(5,2) DEFAULT NULL,
  `assignment_completion_rate` DECIMAL(5,2) DEFAULT NULL,
  `participation_score` DECIMAL(5,2) DEFAULT NULL,
  `behavior_score` DECIMAL(5,2) DEFAULT NULL,
  `overall_progress_score` DECIMAL(5,2) DEFAULT NULL,
  `progress_status` ENUM('not_assessed','on_track','watch','at_risk','critical') NOT NULL DEFAULT 'not_assessed',
  `calculation_version` SMALLINT UNSIGNED NOT NULL DEFAULT 1,
  `calculated_by` INT(11) DEFAULT NULL COMMENT 'NULL for an automated calculation',
  `calculated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`metric_id`),
  KEY `idx_spm_student_period` (`student_id`, `academic_year`, `term`, `calculated_at`),
  KEY `idx_spm_status` (`progress_status`, `calculated_at`),
  KEY `idx_spm_calculated_by` (`calculated_by`),
  CONSTRAINT `fk_spm_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_spm_calculator`
    FOREIGN KEY (`calculated_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  CONSTRAINT `chk_spm_overall_progress_range`
    CHECK (`overall_progress_score` IS NULL OR (`overall_progress_score` >= 0 AND `overall_progress_score` <= 100))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `student_progress_history` (
  `history_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `metric_id` BIGINT UNSIGNED DEFAULT NULL COMMENT 'Related calculated snapshot, when applicable',
  `academic_year` VARCHAR(10) DEFAULT NULL,
  `term` INT(11) DEFAULT NULL,
  `record_type` ENUM('metric','target','status','note') NOT NULL,
  `metric_key` VARCHAR(50) DEFAULT NULL,
  `old_value` DECIMAL(8,2) DEFAULT NULL,
  `new_value` DECIMAL(8,2) DEFAULT NULL,
  `unit` VARCHAR(20) DEFAULT NULL,
  `details` TEXT DEFAULT NULL,
  `recorded_by` INT(11) DEFAULT NULL,
  `recorded_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`history_id`),
  KEY `idx_sph_student_time` (`student_id`, `recorded_at`),
  KEY `idx_sph_metric` (`metric_id`),
  KEY `idx_sph_type_period` (`record_type`, `academic_year`, `term`),
  KEY `idx_sph_recorder` (`recorded_by`),
  CONSTRAINT `fk_sph_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_sph_metric`
    FOREIGN KEY (`metric_id`) REFERENCES `student_progress_metrics` (`metric_id`) ON DELETE SET NULL,
  CONSTRAINT `fk_sph_recorder`
    FOREIGN KEY (`recorded_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `student_interventions` (
  `intervention_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `intervention_type` ENUM('academic_support','attendance_follow_up','parent_contact','counselling','other') NOT NULL DEFAULT 'other',
  `title` VARCHAR(150) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `priority` ENUM('low','medium','high','urgent') NOT NULL DEFAULT 'medium',
  `status` ENUM('open','in_progress','completed','cancelled') NOT NULL DEFAULT 'open',
  `assigned_to` INT(11) DEFAULT NULL,
  `created_by` INT(11) DEFAULT NULL,
  `due_date` DATE DEFAULT NULL,
  `completed_at` DATETIME DEFAULT NULL,
  `completed_by` INT(11) DEFAULT NULL,
  `outcome` TEXT DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`intervention_id`),
  KEY `idx_si_student_status` (`student_id`, `status`),
  KEY `idx_si_assignee_status` (`assigned_to`, `status`),
  KEY `idx_si_priority_due` (`priority`, `due_date`),
  KEY `idx_si_creator` (`created_by`),
  KEY `idx_si_completer` (`completed_by`),
  CONSTRAINT `fk_si_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_si_assignee`
    FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  CONSTRAINT `fk_si_creator`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  CONSTRAINT `fk_si_completer`
    FOREIGN KEY (`completed_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `student_progress_comments` (
  `comment_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `comment_type` ENUM('observation','strength','concern','meeting','general') NOT NULL DEFAULT 'general',
  `visibility` ENUM('staff_only','student_visible','parent_visible') NOT NULL DEFAULT 'staff_only',
  `body` TEXT NOT NULL,
  `created_by` INT(11) DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`comment_id`),
  KEY `idx_spc_student_time` (`student_id`, `created_at`),
  KEY `idx_spc_visibility` (`student_id`, `visibility`),
  KEY `idx_spc_creator` (`created_by`),
  CONSTRAINT `fk_spc_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_spc_creator`
    FOREIGN KEY (`created_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

CREATE TABLE IF NOT EXISTS `student_progress_alerts` (
  `alert_id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_id` INT(11) NOT NULL,
  `metric_id` BIGINT UNSIGNED DEFAULT NULL,
  `alert_type` VARCHAR(50) NOT NULL COMMENT 'Examples: low_attendance, low_grade, missing_work, declining_performance',
  `severity` ENUM('info','warning','high','critical') NOT NULL DEFAULT 'warning',
  `status` ENUM('open','acknowledged','resolved','dismissed') NOT NULL DEFAULT 'open',
  `metric_key` VARCHAR(50) DEFAULT NULL,
  `observed_value` DECIMAL(8,2) DEFAULT NULL,
  `threshold_value` DECIMAL(8,2) DEFAULT NULL,
  `message` TEXT NOT NULL,
  `assigned_to` INT(11) DEFAULT NULL,
  `resolved_by` INT(11) DEFAULT NULL,
  `resolution_note` TEXT DEFAULT NULL,
  `resolved_at` DATETIME DEFAULT NULL,
  `created_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`alert_id`),
  KEY `idx_spa_student_status` (`student_id`, `status`, `created_at`),
  KEY `idx_spa_severity_status` (`severity`, `status`, `created_at`),
  KEY `idx_spa_metric` (`metric_id`),
  KEY `idx_spa_assignee` (`assigned_to`, `status`),
  KEY `idx_spa_resolver` (`resolved_by`),
  CONSTRAINT `fk_spa_student`
    FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE,
  CONSTRAINT `fk_spa_metric`
    FOREIGN KEY (`metric_id`) REFERENCES `student_progress_metrics` (`metric_id`) ON DELETE SET NULL,
  CONSTRAINT `fk_spa_assignee`
    FOREIGN KEY (`assigned_to`) REFERENCES `users` (`user_id`) ON DELETE SET NULL,
  CONSTRAINT `fk_spa_resolver`
    FOREIGN KEY (`resolved_by`) REFERENCES `users` (`user_id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
