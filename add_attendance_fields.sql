-- Attendance/confirmation support for appointments_tbl
ALTER TABLE appointments_tbl
  ADD COLUMN confirmed_at DATETIME NULL AFTER status,
  ADD COLUMN attended_marked_at DATETIME NULL AFTER confirmed_at,
  ADD COLUMN no_show_marked_at DATETIME NULL AFTER attended_marked_at,
  ADD COLUMN cancelled_reason VARCHAR(255) NULL AFTER no_show_marked_at;

-- Optional helpful index
CREATE INDEX idx_appointments_status_date ON appointments_tbl (status, datepicked, timeslot);

