-- Add eSewa reference ID column to orders table
ALTER TABLE `orders` ADD `esewa_ref_id` VARCHAR(100) NULL AFTER `delivery_status`;