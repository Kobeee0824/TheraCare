-- Adds a flag indicating if consultant recommends another consultation
ALTER TABLE `appointments_tbl`
  ADD COLUMN `recommend_followup` TINYINT(1) NOT NULL DEFAULT 0 AFTER `diagnosis_by`;


