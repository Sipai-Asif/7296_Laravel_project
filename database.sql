-- Optional: import in HeidiSQL (Laragon) instead of running migrations
CREATE DATABASE IF NOT EXISTS `my_bonafide_app` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `my_bonafide_app`;

DROP TABLE IF EXISTS `bonafide_certificates`;
CREATE TABLE `bonafide_certificates` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `certificate_no` varchar(255) NOT NULL,
  `student_name` varchar(255) NOT NULL,
  `enrollment_no` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `academic_year` varchar(255) NOT NULL,
  `issue_date` date NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bonafide_certificates_certificate_no_unique` (`certificate_no`),
  UNIQUE KEY `bonafide_certificates_enrollment_no_unique` (`enrollment_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
