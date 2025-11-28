-- Migration to add missing columns to events table
-- Run this if you already have the database created

USE tickify_db;

-- Add total_tickets column if it doesn't exist
ALTER TABLE events 
ADD COLUMN IF NOT EXISTS total_tickets INT DEFAULT 100 AFTER price;

-- Add organizer_id column if it doesn't exist
ALTER TABLE events 
ADD COLUMN IF NOT EXISTS organizer_id INT AFTER total_tickets;

-- Add foreign key constraint for organizer_id
-- First check if the constraint doesn't already exist
SET @constraint_exists = (
    SELECT COUNT(*)
    FROM information_schema.TABLE_CONSTRAINTS
    WHERE CONSTRAINT_SCHEMA = 'tickify_db'
    AND TABLE_NAME = 'events'
    AND CONSTRAINT_NAME = 'events_ibfk_1'
);

-- Add the foreign key if it doesn't exist
-- Note: You may need to run this separately if the above check doesn't work in your MySQL version
-- ALTER TABLE events 
-- ADD CONSTRAINT events_organizer_fk 
-- FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE SET NULL;

-- Verify the changes
DESCRIBE events;
