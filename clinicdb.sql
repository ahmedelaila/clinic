-- Database: clinicdb
SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

CREATE DATABASE IF NOT EXISTS `clinicdb` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `clinicdb`;

-- تعطيل مؤقت حتى يمكن حذف الجداول وإعادة إنشائها
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `visits`;

-- 1. Table for admin_login
DROP TABLE IF EXISTS `admin_login`;
CREATE TABLE `admin_login` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_admin_username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `admin_login` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$PD9fGNl8kl17j.5O1eBLM.7TAOCy0X8/Rx/9C.Res/B/sglfX66Bq');

-- 2. Table for clinic_details
DROP TABLE IF EXISTS `clinic_details`;
CREATE TABLE `clinic_details` (
  `clinic_id` int(11) NOT NULL AUTO_INCREMENT,
  `clinic_logo` varchar(255) NOT NULL,
  `clinic_name` varchar(255) NOT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `about_image` varchar(255) NOT NULL,
  `about_title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`clinic_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `clinic_details` (`clinic_id`, `clinic_logo`, `clinic_name`, `doctor_name`, `phone`, `email`, `address`, `about_image`, `about_title`, `description`) VALUES
(1, '1.jpg', 'Al-Shifa Medical Center', 'Dr. Ahmed Elaila', '0599123456', 'info@alshifaclinic.com', 'Gaza - Al-Rimal Street', '2.jpg', 'Welcome to Al-Shifa Medical Center', 'We provide high-quality healthcare services with experienced specialists and modern medical equipment.');

-- 3. Table structure for clinic_services
DROP TABLE IF EXISTS `clinic_services`;
CREATE TABLE `clinic_services` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `services_image` varchar(255) NOT NULL,
  `services_title` varchar(255) NOT NULL,
  `services_description` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `clinic_services` (`id`, `services_image`, `services_title`, `services_description`) VALUES
(2, 'heart-fill.png', 'Heart Care', 'Comprehensive cardiology and heart checkup services.'),
(3, 'eye-fill.png', 'Eye Clinic', 'Complete vision care and ophthalmology treatments.'),
(4, 'ear-fill.png', 'Ear Clinic', 'Specialized ENT and hearing care services.'),
(5, 'tooth-fill.png', 'Dental Clinic', 'Modern dental care, cleaning, and orthodontics.');

-- 4. Table for clinic_doctors (5 Doctors across all specialties)
DROP TABLE IF EXISTS `clinic_doctors`;
CREATE TABLE `clinic_doctors` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `service_id` int(11) NOT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `doctor_image` varchar(255) NOT NULL,
  `bio` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_doctor_email` (`email`),
  CONSTRAINT `fk_doctor_service` FOREIGN KEY (`service_id`) REFERENCES `clinic_services` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `clinic_doctors` (`id`, `service_id`, `doctor_name`, `email`, `password`, `phone`, `doctor_image`, `bio`) VALUES
(1, 5, 'Ahmed Elaila', 'ahmed@email.com', '$2y$10$q4C4oYsCcL385ItdgPTCj.chgQf7kqubqSYEGFofMMaLQyuOa0rGK', '0599000000', '2.jpg', 'Senior Dental Specialist'),
(2, 2, 'Michael Brooks', 'michael@email.com', '$2y$10$t0BlIC1P0Ahh/R0cvQ3C..xtjpdPvhXNtxuLDjNogvRY68fA0ZN.e', '0599111111', '2.jpg', 'Consultant Cardiologist with 12 years of experience'),
(3, 3, 'Sarah Jenkins', 'sarah@email.com', '$2y$10$PSQYvlVXLwX/KD.kp1eia.9iGTeKDvEZLWDu35td5hqiS3gBQ5Z4y', '0599222222', '2.jpg', 'Ophthalmology & Vision Care Specialist'),
(4, 4, 'David Miller', 'david@email.com', '$2y$10$3T6Td.ulzxP10BPU0ZiYW.4guMVCp2f64IluUhBeQJFzphESvaD0m', '0599333333', '2.jpg', 'ENT & Hearing Disorders Specialist'),
(5, 5, 'Emily Carter', 'emily@email.com', '$2y$10$D2wAamgX2h9Tb01HaSQ5K.CBMhmfNZz2vF5DdxuA2v5ihxA2jtgRG', '0599444444', '2.jpg', 'Orthodontics & Cosmetic Dentistry Specialist');

-- 5. Table for doctor_schedules (Working hours for all 5 doctors)
DROP TABLE IF EXISTS `doctor_schedules`;
CREATE TABLE `doctor_schedules` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `doctor_id` int(11) NOT NULL,
  `day_of_week` varchar(20) NOT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL,
  `slot_duration` int(11) NOT NULL DEFAULT 20,
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_schedule_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `clinic_doctors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `doctor_schedules` (`id`, `doctor_id`, `day_of_week`, `start_time`, `end_time`, `slot_duration`) VALUES
-- Dr. Ahmed Elaila (Dental Clinic - Sat to Thu, 09:00 AM - 02:00 PM, 20 mins)
(1, 1, 'Saturday', '09:00:00', '14:00:00', 20),
(2, 1, 'Sunday', '09:00:00', '14:00:00', 20),
(3, 1, 'Monday', '09:00:00', '14:00:00', 20),
(4, 1, 'Tuesday', '09:00:00', '14:00:00', 20),
(5, 1, 'Wednesday', '09:00:00', '14:00:00', 20),
(6, 1, 'Thursday', '09:00:00', '14:00:00', 20),

-- Dr. Michael Brooks (Heart Care - Sun, Tue, Thu, 10:00 AM - 04:00 PM, 30 mins)
(7, 2, 'Sunday', '10:00:00', '16:00:00', 30),
(8, 2, 'Tuesday', '10:00:00', '16:00:00', 30),
(9, 2, 'Thursday', '10:00:00', '16:00:00', 30),

-- Dr. Sarah Jenkins (Eye Clinic - Sat, Mon, Wed, 09:00 AM - 03:00 PM, 20 mins)
(10, 3, 'Saturday', '09:00:00', '15:00:00', 20),
(11, 3, 'Monday', '09:00:00', '15:00:00', 20),
(12, 3, 'Wednesday', '09:00:00', '15:00:00', 20),

-- Dr. David Miller (Ear Clinic - Sun, Mon, Wed, Thu, 11:00 AM - 05:00 PM, 15 mins)
(13, 4, 'Sunday', '11:00:00', '17:00:00', 15),
(14, 4, 'Monday', '11:00:00', '17:00:00', 15),
(15, 4, 'Wednesday', '11:00:00', '17:00:00', 15),
(16, 4, 'Thursday', '11:00:00', '17:00:00', 15),

-- Dr. Emily Carter (Dental Clinic - Sat, Tue, Thu, 02:00 PM - 07:00 PM, 25 mins)
(17, 5, 'Saturday', '14:00:00', '19:00:00', 25),
(18, 5, 'Tuesday', '14:00:00', '19:00:00', 25),
(19, 5, 'Thursday', '14:00:00', '19:00:00', 25);

-- 6. Table for clinic_slider
DROP TABLE IF EXISTS `clinic_slider`;
CREATE TABLE `clinic_slider` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `doctor_name` varchar(255) NOT NULL,
  `appointment` date DEFAULT NULL,
  `time_from` time DEFAULT NULL,
  `time_to` time DEFAULT NULL,
  `description` text NOT NULL,
  `image` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `clinic_slider` (`id`, `title`, `doctor_name`, `appointment`, `time_from`, `time_to`, `description`, `image`) VALUES
(1, 'Advanced Dental Care', 'Dr. Ahmed Elaila', NULL, '09:00:00', '14:00:00', 'Painless dental treatments and modern cosmetic dentistry.', '1.jpg'),
(2, 'Heart & Cardiology Unit', 'Dr. Michael Brooks', NULL, '10:00:00', '16:00:00', 'Complete heart checkups and ECG diagnostics.', '2.jpg');

-- 7. Table for clinic_patients (5 Sample Patients)
DROP TABLE IF EXISTS `clinic_patients`;
CREATE TABLE `clinic_patients` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(255) NOT NULL,
  `Age` int(11) NOT NULL,
  `Phone` varchar(50) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `gender` varchar(20) NOT NULL,
  `vervication_code` varchar(100) DEFAULT NULL,
  `is_verify` varchar(50) NOT NULL DEFAULT 'verified',
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_patient_phone` (`Phone`),
  UNIQUE KEY `uq_patient_email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `clinic_patients` (`id`, `full_name`, `Age`, `Phone`, `email`, `gender`, `is_verify`, `password`) VALUES
(1, 'John Anderson', 34, '0599555555', 'john@email.com', '1', 'verified', '$2y$10$Y7weQG9GzpOJxGyF7jx5g.9q5Bi1X7bZQffCHeq1VjlDr.rlAJt3S'),
(2, 'Emma Watson', 28, '0599666666', 'emma@email.com', '2', 'verified', '$2y$10$2ii1qWZB90jI.FzsSCaEN.EHbcrz7XKe5jDKpo9bHYdywSAIzWIU2'),
(3, 'Liam Smith', 45, '0599777777', 'liam@email.com', '1', 'verified', '$2y$10$AtSjHrec9B.bbkNfOr/V4.//xCzj/Bq.FHj9MrA.iMw3A4aa4k.VK'),
(4, 'Sophia Brown', 22, '0599888888', 'sophia@email.com', '2', 'verified', '$2y$10$6RuG6CXYGErDptQFj8wsw./Ub3WJaYfdu9avYJNYsmQboQPRix7c2'),
(5, 'Noah Wilson', 51, '0599999999', 'noah@email.com', '1', 'verified', '$2y$10$e9AZ8HgZzKni/unvgxIwt.D0FUEHIIL1kx37U9uz8vB5NQdnxe0/m');

-- 8. Table for clinic_appointments (6 Sample Appointments: Approved with Rx, Pending, Reject)
DROP TABLE IF EXISTS `clinic_appointments`;
CREATE TABLE `clinic_appointments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `patient_id` int(11) NOT NULL,
  `doctor_id` int(11) DEFAULT NULL,
  `appointment_date` date NOT NULL,
  `appointment_time` time DEFAULT NULL,
  `description` text NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'pending',
  `created_by` varchar(50) NOT NULL DEFAULT 'patient',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  CONSTRAINT `fk_appointment_patient` FOREIGN KEY (`patient_id`) REFERENCES `clinic_patients` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `fk_appointment_doctor` FOREIGN KEY (`doctor_id`) REFERENCES `clinic_doctors` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `clinic_appointments` (`id`, `patient_id`, `doctor_id`, `appointment_date`, `appointment_time`, `description`, `status`, `created_by`) VALUES
(1, 1, 1, '2026-12-19', '09:20:00', 'Severe toothache in lower left molar and sensitivity to cold drinks.', 'approved', 'patient'),
(2, 2, 3, '2026-12-19', '10:00:00', 'Blurry vision and eye strain after working on computer screens.', 'approved', 'patient'),
(3, 3, 2, '2026-12-20', '11:00:00', 'Routine annual heart checkup and mild shortness of breath during exercise.', 'pending', 'patient'),
(4, 4, 4, '2026-12-21', '12:15:00', 'Ear pain and ringing sound in the right ear for 3 days.', 'pending', 'patient'),
(5, 5, 1, '2026-12-22', '10:40:00', 'Teeth cleaning and routine dental checkup.', 'approved', 'doctor'),
(6, 1, 2, '2026-12-18', '10:30:00', 'Blood pressure checkup.', 'reject', 'patient');

-- 9. Table for visits (زيارة واحدة لكل موعد: التشخيص والوصفة)
CREATE TABLE `visits` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `appointment_id` int(11) NOT NULL,
  `diagnosis` text DEFAULT NULL,
  `prescription` text DEFAULT NULL,
  `visit_date` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_visit_appointment` (`appointment_id`),
  CONSTRAINT `fk_visit_appointment` FOREIGN KEY (`appointment_id`) REFERENCES `clinic_appointments` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO `visits` (`appointment_id`, `diagnosis`, `prescription`, `visit_date`) VALUES
(1, 'Acute Pulpitis - Lower Left First Molar', '1. Amoxicillin 500mg - 1 capsule every 8 hours for 5 days.\n2. Ibuprofen 400mg - 1 tablet after meals when needed for pain.\n3. Follow-up visit for root canal treatment.', '2026-12-19'),
(2, 'Mild Myopia & Digital Eye Strain', '1. Artificial Tears Eye Drops - 2 drops 3 times daily.\n2. Blue-light filter glasses recommended.', '2026-12-19');

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;