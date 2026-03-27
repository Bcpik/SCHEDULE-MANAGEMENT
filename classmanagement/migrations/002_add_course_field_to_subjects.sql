-- Add course field to subjects table
ALTER TABLE subjects 
ADD COLUMN course VARCHAR(50) DEFAULT NULL AFTER category;

-- Create index for faster queries
CREATE INDEX idx_subjects_course ON subjects(course);
