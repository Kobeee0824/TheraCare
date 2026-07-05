-- Additional SQL commands for uploader information
-- Run these commands to add uploader tracking to your existing learning_materials table

ALTER TABLE learning_materials 
ADD COLUMN uploader_name VARCHAR(255) NOT NULL DEFAULT '' COMMENT 'Name of the consultant who uploaded',
ADD COLUMN upload_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP COMMENT 'When the material was uploaded';

-- Update existing records with default values
UPDATE learning_materials 
SET uploader_name = 'Unknown Consultant',
    upload_date = NOW()
WHERE uploader_name IS NULL OR uploader_name = '';
