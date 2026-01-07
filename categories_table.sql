-- Add this to your existing database

CREATE TABLE `categories` (
  `id` int(100) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Insert default categories
INSERT INTO `categories` (`name`) VALUES
('fruits'),
('meat'),
('vegitables'),
('fish');