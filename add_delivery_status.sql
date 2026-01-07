-- Add delivery_status column to orders table
ALTER TABLE `orders` ADD `delivery_status` VARCHAR(20) NOT NULL DEFAULT 'pending' AFTER `payment_status`;