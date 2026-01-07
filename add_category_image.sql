-- Add image and description columns to categories table
ALTER TABLE `categories` ADD COLUMN `image` VARCHAR(255) DEFAULT 'default-category.jpg' AFTER `name`;
ALTER TABLE `categories` ADD COLUMN `description` TEXT AFTER `image`;

-- Update existing categories with default images and descriptions
UPDATE `categories` SET `image` = 'cat-1.png', `description` = 'Fresh seasonal fruits delivered daily' WHERE `name` = 'fruits';
UPDATE `categories` SET `image` = 'cat-3.png', `description` = 'Organic vegetables straight from local farms' WHERE `name` = 'vegitables';
UPDATE `categories` SET `image` = 'cat-2.png', `description` = 'Fresh, premium quality meat and poultry' WHERE `name` = 'meat';
UPDATE `categories` SET `image` = 'cat-4.png', `description` = 'Daily catch from trusted local suppliers' WHERE `name` = 'fish';
UPDATE `categories` SET `image` = 'default-category.jpg', `description` = 'Quality products for your needs' WHERE `image` IS NULL;