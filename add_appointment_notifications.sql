-- Add column to track when student last viewed their appointments
-- This helps identify unread notifications (status changes, new diagnosis, etc.)

ALTER TABLE `appointments_tbl` 
ADD COLUMN `student_last_viewed_at` datetime DEFAULT NULL 
COMMENT 'Timestamp when student last viewed this appointment to track unread notifications';

-- Create index for better query performance
CREATE INDEX `idx_student_viewed` ON `appointments_tbl` (`username`, `student_last_viewed_at`, `dateUpdated`);

