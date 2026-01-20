-- Create application_details table to store detailed application form data
CREATE TABLE `application_details` (
    `id` int(11) NOT NULL AUTO_INCREMENT,
    `application_id` int(11) NOT NULL,
    `full_name` varchar(255) NOT NULL,
    `email` varchar(255) NOT NULL,
    `phone` varchar(20) DEFAULT NULL,
    `location` varchar(255) DEFAULT NULL,
    `university` varchar(255) DEFAULT NULL,
    `degree` varchar(255) DEFAULT NULL,
    `graduation_year` int(4) DEFAULT NULL,
    `gpa` decimal(3,2) DEFAULT NULL,
    `skills` text DEFAULT NULL,
    `experience` text DEFAULT NULL,
    `availability` varchar(255) DEFAULT NULL,
    `expected_salary` varchar(100) DEFAULT NULL,
    `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
    `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    PRIMARY KEY (`id`),
    FOREIGN KEY (`application_id`) REFERENCES `applications`(`id`) ON DELETE CASCADE,
    INDEX `idx_application_id` (`application_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
