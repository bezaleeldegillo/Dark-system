-- Run once in phpMyAdmin: capstone_grading > SQL tab > Go.
USE capstone_grading;
ALTER TABLE users ADD COLUMN IF NOT EXISTS approval_status ENUM('approved','pending','rejected') NOT NULL DEFAULT 'approved' AFTER is_active;
