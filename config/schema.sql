-- Create tabs table if not exists
CREATE TABLE IF NOT EXISTS `tabs` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(100) NOT NULL,
  `icon` VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Create slides table if not exists
CREATE TABLE IF NOT EXISTS `slides` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `tab_id` INT NOT NULL,
  `subtitle` VARCHAR(255) NOT NULL,
  `description` TEXT NOT NULL,
  `image` VARCHAR(255) NOT NULL,
  `sort_order` INT DEFAULT 0,
  FOREIGN KEY (`tab_id`) REFERENCES `tabs`(`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
