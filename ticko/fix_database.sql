-- Quick Fix: Add missing columns to events table
-- Copy and paste this into phpMyAdmin SQL tab

USE tickify_db;

-- Add total_tickets column
ALTER TABLE events ADD COLUMN total_tickets INT DEFAULT 100 AFTER price;

-- Add organizer_id column
ALTER TABLE events ADD COLUMN organizer_id INT AFTER total_tickets;

-- Add foreign key constraint
ALTER TABLE events ADD CONSTRAINT fk_events_organizer 
FOREIGN KEY (organizer_id) REFERENCES users(id) ON DELETE SET NULL;
