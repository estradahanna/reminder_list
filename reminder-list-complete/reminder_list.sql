-- ============================================
-- ReminderList Database
-- ============================================

CREATE DATABASE IF NOT EXISTS `reminder_list`
  DEFAULT CHARACTER SET utf8mb4
  COLLATE utf8mb4_unicode_ci;

USE `reminder_list`;

-- ============================================
-- Table: users
-- ============================================
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) NOT NULL UNIQUE,
  `password` VARCHAR(255) NOT NULL,
  `avatar` VARCHAR(255) DEFAULT 'default.png',
  `address` TEXT DEFAULT NULL,
  `gender` ENUM('Male','Female','Other') DEFAULT NULL,
  `phone` VARCHAR(20) DEFAULT NULL,
  `role` ENUM('admin','user') NOT NULL DEFAULT 'user',
  `remember_token` VARCHAR(100) DEFAULT NULL,
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Table: reminders
-- ============================================
CREATE TABLE `reminders` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `description` TEXT DEFAULT NULL,
  `remind_at` DATETIME NOT NULL,
  `priority` ENUM('Low','Medium','High') NOT NULL DEFAULT 'Medium',
  `status` ENUM('Pending','Done','Overdue') NOT NULL DEFAULT 'Pending',
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_reminders_user`
    FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
    ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================
-- Sample Data: users
-- Passwords are bcrypt of "password"
-- ============================================
INSERT INTO `users` (`name`, `email`, `password`, `role`, `gender`, `address`, `phone`) VALUES
(
  'Admin User',
  'admin@reminder.com',
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'admin',
  'Male',
  'Manila, Philippines',
  '09171234567'
),
(
  'Juan Dela Cruz',
  'juan@reminder.com',
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'user',
  'Male',
  'Quezon City, Philippines',
  '09281234567'
),
(
  'Maria Santos',
  'maria@reminder.com',
  '$2y$12$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
  'user',
  'Female',
  'Cebu City, Philippines',
  '09391234567'
);

-- ============================================
-- Sample Data: reminders (for Admin - id=1)
-- ============================================
INSERT INTO `reminders` (`user_id`, `title`, `description`, `remind_at`, `priority`, `status`) VALUES
(1, 'Team Meeting',        'Weekly sync with the development team',     DATE_ADD(NOW(), INTERVAL 1 DAY),   'High',   'Pending'),
(1, 'Submit Monthly Report','Submit progress report to management',      DATE_ADD(NOW(), INTERVAL 2 DAY),   'High',   'Pending'),
(1, 'Doctor Appointment',  'Annual physical check-up at St. Luke''s',   DATE_ADD(NOW(), INTERVAL 5 DAY),   'Medium', 'Pending'),
(1, 'Call Parents',        'Sunday evening call',                        DATE_ADD(NOW(), INTERVAL 3 DAY),   'Medium', 'Pending'),
(1, 'Pay Electric Bill',   'Meralco bill due this week',                DATE_SUB(NOW(), INTERVAL 1 DAY),   'High',   'Done'),
(1, 'Buy Groceries',       'Weekly grocery at SM Supermarket',          DATE_SUB(NOW(), INTERVAL 2 DAY),   'Low',    'Done'),
(1, 'Renew Domain',        'Website domain renewal',                    DATE_SUB(NOW(), INTERVAL 3 DAY),   'High',   'Overdue'),

-- Reminders for Juan (id=2)
(2, 'Project Deadline',    'Submit final Laravel project',              DATE_ADD(NOW(), INTERVAL 7 DAY),   'High',   'Pending'),
(2, 'Study for Exam',      'Review Laravel and PHP topics',             DATE_ADD(NOW(), INTERVAL 1 DAY),   'Medium', 'Pending'),
(2, 'Gym Session',         'Leg day at the gym',                        DATE_ADD(NOW(), INTERVAL 2 DAY),   'Low',    'Pending'),
(2, 'Pay Tuition',         'Semester tuition fee payment',              DATE_SUB(NOW(), INTERVAL 1 DAY),   'High',   'Done'),

-- Reminders for Maria (id=3)
(3, 'Client Presentation', 'Q3 review presentation for client',        DATE_ADD(NOW(), INTERVAL 4 DAY),   'High',   'Pending'),
(3, 'Update Portfolio',    'Add new projects to online portfolio',      DATE_ADD(NOW(), INTERVAL 6 DAY),   'Medium', 'Pending'),
(3, 'Water Plants',        'Water the house plants',                    DATE_SUB(NOW(), INTERVAL 1 DAY),   'Low',    'Done');
