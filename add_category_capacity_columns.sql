-- Run this in phpMyAdmin (event_db → SQL tab) to add the new columns
-- without losing your existing events/users/rsvps data.

ALTER TABLE `events`
  ADD COLUMN `category` varchar(50) NOT NULL DEFAULT 'General' AFTER `description`,
  ADD COLUMN `capacity` int(11) DEFAULT NULL AFTER `category`;
