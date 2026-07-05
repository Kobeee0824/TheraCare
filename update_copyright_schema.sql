-- Simple database update for copyright protection and uploader tracking
-- Run this SQL to add the new columns to your learning_materials table

ALTER TABLE learning_materials 
ADD COLUMN source VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Source/creator attribution',
ADD COLUMN copyright_agreement TINYINT(1) NOT NULL DEFAULT 0 COMMENT 'User agreed to copyright compliance',
ADD COLUMN uploader_name VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Name of the consultant who uploaded',
ADD COLUMN upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'When the material was uploaded';

-- Update existing records
UPDATE learning_materials 
SET source = 'Unknown Source', 
    copyright_agreement = 0,
    uploader_name = 'Unknown Consultant',
    upload_date = NOW()
WHERE source IS NULL OR source = '';
