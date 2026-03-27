-- Migrate: Add is_block_section field to sections table
-- This field identifies whether a section is a block section (fixed group) or irregular (flexible)

ALTER TABLE sections 
ADD COLUMN is_block_section TINYINT(1) DEFAULT 1 
COMMENT '1 = Block Section (fixed group with same subjects & schedule), 0 = Irregular (flexible subject selection)';

-- Default is_block_section = 1 for existing sections (treat as block sections)
UPDATE sections SET is_block_section = 1;

-- Verify the migration
SELECT id, section_name, is_block_section FROM sections LIMIT 5;
