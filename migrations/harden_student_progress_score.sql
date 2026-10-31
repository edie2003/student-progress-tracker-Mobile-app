-- Prevent invalid composite scores from entering existing progress tables.
-- Run once after add_student_progress_tracking.sql.

ALTER TABLE `student_progress_metrics`
  ADD CONSTRAINT `chk_spm_overall_progress_range`
  CHECK (`overall_progress_score` IS NULL OR (`overall_progress_score` >= 0 AND `overall_progress_score` <= 100));
