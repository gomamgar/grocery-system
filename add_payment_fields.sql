-- Add payment gateway reference fields to orders table
ALTER TABLE `orders` ADD `khalti_token` VARCHAR(100) NULL AFTER `esewa_ref_id`;
ALTER TABLE `orders` ADD `cc_txn_id` VARCHAR(100) NULL AFTER `khalti_token`;