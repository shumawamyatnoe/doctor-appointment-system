-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:8889
-- Generation Time: Jun 09, 2025 at 05:55 PM
-- Server version: 5.7.39
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `bloominggarden_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `aid` int(11) NOT NULL,
  `a_email` varchar(255) NOT NULL,
  `a_password` varchar(255) NOT NULL,
  `a_contact` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`aid`, `a_email`, `a_password`, `a_contact`) VALUES
(1, 'shumawa03@admin.com', 'admin123', '09123456789');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `ap_id` int(11) NOT NULL,
  `ap_date` date NOT NULL,
  `ap_time` time NOT NULL,
  `p_id` int(11) NOT NULL,
  `docid` int(11) NOT NULL,
  `slot_id` int(11) NOT NULL,
  `t_id` int(11) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'booked',
  `doctor_remark` text
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `appointment`
--

INSERT INTO `appointment` (`ap_id`, `ap_date`, `ap_time`, `p_id`, `docid`, `slot_id`, `t_id`, `status`, `doctor_remark`) VALUES
(12, '2025-06-12', '09:00:00', 2, 3, 22, NULL, 'confirmed', NULL),
(13, '2025-06-02', '12:00:00', 2, 3, 27, NULL, 'confirmed', NULL),
(17, '2025-06-12', '11:00:00', 2, 12, 9, NULL, 'confirmed', 'Advised rest and increased fluid intake; follow-up in 7 days'),
(19, '2025-06-11', '11:30:00', 62, 12, 7, NULL, 'pending', NULL),
(20, '2025-03-12', '11:00:00', 62, 5, 44, NULL, 'pending', NULL),
(21, '2025-03-08', '10:00:00', 62, 5, 43, NULL, 'pending', NULL),
(22, '2025-06-30', '09:00:00', 62, 12, 55, NULL, 'pending', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `contact_info`
--

CREATE TABLE `contact_info` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `contact_info`
--

INSERT INTO `contact_info` (`id`, `name`, `email`, `subject`, `message`, `created_at`) VALUES
(1, 'Rick Grimes ', 'rickygrimes@gmail.com', 'Report Error ', 'I can\'t book an appointment for some reason', '2025-06-06 14:20:51'),
(2, 'Shane Walsh ', 'shanewalsh@gmail.com', 'Issue with Account Login', 'Hi,I’m having trouble logging into my account. I’ve tried resetting the password, but I still can’t access my dashboard. Can you please assist?\r\n', '2025-06-09 11:30:31');

-- --------------------------------------------------------

--
-- Table structure for table `doctor`
--

CREATE TABLE `doctor` (
  `docid` int(11) NOT NULL,
  `docname` varchar(255) NOT NULL,
  `docpassword` varchar(255) NOT NULL,
  `docemail` varchar(255) NOT NULL,
  `docphone` varchar(15) NOT NULL,
  `degree` varchar(50) NOT NULL,
  `s_id` int(11) NOT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `description` text,
  `appointment_fee` decimal(10,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `doctor`
--

INSERT INTO `doctor` (`docid`, `docname`, `docpassword`, `docemail`, `docphone`, `degree`, `s_id`, `photo`, `description`, `appointment_fee`) VALUES
(3, 'Dr. Sylus Qin', '$2y$10$hmYzFRk0b44UiprLO3LMqudeR/Xqq.pZo41rvOHdGiBqxbrpvK4Ce', 'qinqin@doctor.com', '', 'MBBS, MS (Orthopedics)', 5, 'doc_683358ea05746.png', 'Dr. Qin is a skilled orthopedic surgeon with over 15 years of experience treating joint problems, fractures, and sports injuries. He specializes in knee and hip replacements, using both traditional and minimally invasive techniques. Known for his patient-focused care, he helps individuals recover mobility and live pain-free.', '50.00'),
(5, 'Dr. Lucas Fin', '$2y$10$edx0xQ39b3/exxS15rH8YunVWoLiRjJOkqsLlpaQxTZvzpcTnGaOG', 'fernet@doctor.com', '5145566111', 'MBBS, MD (Cardiology)', 1, 'doc_683359b4ca1b9.png', 'Dr. Lucas Fernandez is a board-certified cardiologist known for his patient-centered approach to heart health. He treats conditions like hypertension, arrhythmias, heart failure, and provides preventive heart care.', '50.00'),
(7, 'Dr. Lisa Nguyen', '$2y$10$rc6x/n.5v2twz0PgKIpYp.EZqCakHjIe5X09ofPiNyuuo1oY9G/aS', 'lisasa@doctor.com', '(555) 654-1122', 'MD, DM (Cardiology)', 1, 'doc_683d3bf83bbe0.png', 'Dr. Nguyen is an experienced cardiologist specializing in heart failure, arrhythmias, and coronary artery disease. He provides advanced diagnostic testing, non-invasive treatments, and personalized heart care with a focus on prevention and long-term wellness.', '50.00'),
(8, 'Dr. Michael Carter', '$2y$10$uJBFhYz.AeCWNSEsX5O.1.TkfeZZRW.6eQBeY4BHJSGJqgBx10R5u', 'michaelcarter@doctor.com', '(555) 443-7788', 'MD, PhD', 4, 'doc_683d3c2c82212.png', 'Dr. Carter specializes in diagnosing and treating neurological conditions such as epilepsy, migraines, and Parkinson’s disease. He combines clinical expertise with a compassionate approach to help patients manage complex brain and nerve disorders.', '70.00'),
(9, 'Dr. Sofia Martinez', '$2y$10$0VJsR2XJJigGD6.9bJefGePOHxLLmplBocnTcdgRT8c/Hxi2kTTiS', 'sofiawtd@doctor.com', '(555) 232-9090', 'MD, FACOG', 7, 'doc_683d3c5fd698c.png', 'Dr. Martinez offers comprehensive women’s health services and has extensive experience in high-risk pregnancies.', '50.00'),
(10, 'Dr. Ethan Kim', '$2y$10$csvokkO6eIjg7/aT9JeYf.T5cSqxpRTpqGNEpB8NQTCijG80NEjUC', 'kimmy@doctor.com', '(555) 212-3344', 'MD, FACS', 6, 'doc_683d3cc9612f6.png', 'Dr. Kim is a board-certified general surgeon known for minimally invasive procedures and surgical oncology.', '80.00'),
(11, 'Dr. Jason Walsh', '$2y$10$fT/2V3mOUr0oh2QDI8Bg3uCJ.LbRnm1yOqN/HPVXyRDu7yIHG0mHS', 'jasonwalsh@doctor.com', '(555) 321-6789', 'MD, FACS', 6, 'doc_683d3d6153e9a.png', 'Dr. Walsh is a board-certified general surgeon known for minimally invasive procedures and surgical oncology.', '80.00'),
(12, 'Dr. Zayne Lishen', '$2y$10$3pMYwuTocQIo4aU1chz57.AGEhxYwcKAZmFTDFvsoMiwYTN08bUHi', 'zayn@doctor.com', '(555) 654-1122', 'DO', 1, 'doc_683d752939877.png', 'Dr. Li cares for children from infancy through adolescence, providing routine check-ups, vaccinations, and developmental screenings. He is known for his gentle approach and dedication to pediatric wellness and preventive care.', '60.00'),
(13, 'Dr. Glenn Rhee', '$2y$10$qU8xn0Jlb.orauoHjRPopuTummqqRSQnRqlpciH5J8PKnpMkBI0yG', 'glenn@doctor.com', '(555) 624-1922', 'DO', 3, 'doc_683d75a6487a9.png', 'Dr. Rhee provides specialized care for patients with heart conditions, including high blood pressure, arrhythmias, and heart failure. He focuses on early detection, lifestyle management, and non-invasive treatments to support long-term heart health.', '50.00'),
(14, 'Dr. Maya Collins', '$2y$10$hWvBQrYZzh5cJnmuApp1Hup2e1mlB5hBzu6suf/NNSSX81k3rUFLK', 'collines@doctor.com', '(555) 403-7088', 'MD, DABR', 11, 'doc_683d75fddc9e6.png', 'Dr. Collins specializes in diagnostic imaging, including X-rays, CT scans, MRIs, and ultrasounds. She works closely with other physicians to interpret imaging results accurately and supports timely diagnosis and treatment planning.', '60.00'),
(15, 'Dr. Amy Rahman', '$2y$10$PjEoqLxeeRRK6AuyKxeHauR0M0DahAYkXofudTNCGwLp1EydHeIYW', 'amyrahman@doctor.com', '(555) 377-1212', 'MD, Psychiatry', 8, 'doc_683d7798333b1.png', 'Dr. Rahman provides compassionate mental health care for adults and adolescents, treating conditions such as depression, anxiety, bipolar disorder, and PTSD. She combines therapy and medication management to support each patient’s emotional well-being and recovery.', '60.00'),
(16, 'Dr. Yuki Tanaka', '$2y$10$5W7RiBzAcUg4YPgKlOC7be/zeJXoPfKaH2P.213FZcFkr19QDjMsa', 'yukisan@doctor.com', '(555) 729-2602', 'MD, PhD', 9, 'doc_683d77f50d7f7.png', 'Dr. Tanaka specializes in the diagnosis and treatment of cancer, including breast, lung, and gastrointestinal cancers. She works closely with patients to create personalized treatment plans using chemotherapy, immunotherapy, and targeted therapies, offering both medical expertise and compassionate care.', '70.00'),
(19, 'Gloria Bloomy', '$2y$10$Bi9J4tCE3l5Bb2e2vkftPO0DLfdprVfDQyEYuuaQzbdI/fSZ7htS6', 'bloomy@gmail.com', '(555) 987-1234', 'MD', 5, 'doc_6846fd53908c5.png', 'Dr. Bloomy is a skilled orthopedic surgeon with over 15 years of experience treating joint problems, fractures, and sports injuries. He specializes in knee and hip replacements, using both traditional and minimally invasive techniques.\r\n', '60.00');

-- --------------------------------------------------------

--
-- Table structure for table `doctor_availability`
--

CREATE TABLE `doctor_availability` (
  `slot_id` int(11) NOT NULL,
  `docid` int(11) NOT NULL,
  `slot_date` date NOT NULL,
  `slot_time` time NOT NULL,
  `status` enum('available','booked') DEFAULT 'available'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `doctor_availability`
--

INSERT INTO `doctor_availability` (`slot_id`, `docid`, `slot_date`, `slot_time`, `status`) VALUES
(1, 12, '2025-06-07', '09:00:00', 'booked'),
(2, 12, '2025-06-11', '09:00:00', 'available'),
(3, 12, '2025-06-11', '09:30:00', 'booked'),
(4, 12, '2025-06-11', '10:00:00', 'booked'),
(5, 12, '2025-06-11', '10:30:00', 'booked'),
(6, 12, '2025-06-11', '11:30:00', 'booked'),
(7, 12, '2025-06-11', '11:30:00', 'booked'),
(8, 12, '2025-06-11', '12:00:00', 'booked'),
(9, 12, '2025-06-12', '11:00:00', 'booked'),
(10, 12, '2025-06-12', '10:00:00', 'booked'),
(11, 12, '2025-06-12', '01:00:00', 'available'),
(12, 12, '2025-06-12', '01:30:00', 'available'),
(13, 12, '2025-06-12', '02:00:00', 'available'),
(14, 12, '2025-06-12', '02:30:00', 'available'),
(15, 12, '2025-06-13', '11:00:00', 'booked'),
(16, 12, '2025-06-13', '11:30:00', 'booked'),
(17, 12, '2025-06-13', '12:00:00', 'booked'),
(19, 12, '2025-06-14', '04:00:00', 'available'),
(20, 12, '2025-06-14', '04:30:00', 'available'),
(21, 12, '2025-06-13', '10:00:00', 'booked'),
(22, 3, '2025-06-12', '09:00:00', 'booked'),
(23, 3, '2025-06-13', '09:00:00', 'booked'),
(24, 12, '2025-06-09', '11:00:00', 'booked'),
(25, 12, '2025-06-04', '10:00:00', 'booked'),
(26, 12, '2025-06-03', '09:00:00', 'booked'),
(27, 3, '2025-06-02', '12:00:00', 'booked'),
(28, 12, '2025-06-16', '12:00:00', 'available'),
(29, 12, '2025-06-20', '11:00:00', 'available'),
(31, 12, '2025-06-14', '12:30:00', 'available'),
(32, 3, '2025-06-20', '09:00:00', 'available'),
(33, 3, '2025-06-20', '09:30:00', 'available'),
(34, 3, '2025-06-20', '10:00:00', 'available'),
(35, 3, '2025-06-20', '11:00:00', 'available'),
(36, 3, '2025-06-21', '12:00:00', 'available'),
(37, 3, '2025-06-21', '11:30:00', 'available'),
(38, 3, '2025-06-21', '09:30:00', 'available'),
(39, 3, '2025-06-22', '09:00:00', 'available'),
(40, 5, '2024-12-18', '09:30:00', 'available'),
(41, 5, '2025-02-13', '12:00:00', 'available'),
(42, 5, '2025-03-08', '11:30:00', 'available'),
(43, 5, '2025-03-08', '10:00:00', 'booked'),
(44, 5, '2025-03-12', '11:00:00', 'booked'),
(45, 5, '2025-03-12', '10:00:00', 'available'),
(46, 7, '2025-06-28', '09:00:00', 'available'),
(47, 7, '2025-06-28', '12:00:00', 'available'),
(48, 7, '2025-06-25', '02:00:00', 'available'),
(49, 8, '2025-06-28', '09:00:00', 'available'),
(50, 8, '2025-06-28', '11:00:00', 'available'),
(51, 8, '2025-06-28', '11:30:00', 'available'),
(52, 8, '2025-06-28', '12:00:00', 'available'),
(53, 8, '2025-06-29', '11:30:00', 'available'),
(54, 8, '2025-06-29', '10:00:00', 'available'),
(55, 12, '2025-06-30', '09:00:00', 'booked');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `feedback_id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `review_text` text NOT NULL,
  `stars` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`feedback_id`, `p_id`, `name`, `review_text`, `stars`) VALUES
(1, 62, 'Rick Grimes ', 'The doctor was really attentive and king.Booking an appointment was really easy!', 4);

-- --------------------------------------------------------

--
-- Table structure for table `patient`
--

CREATE TABLE `patient` (
  `p_id` int(11) NOT NULL,
  `p_firstname` varchar(255) NOT NULL,
  `p_lastname` varchar(255) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `p_email` varchar(100) NOT NULL,
  `p_password` varchar(255) NOT NULL,
  `p_address` varchar(255) NOT NULL,
  `p_nic` varchar(255) NOT NULL,
  `p_dob` date NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `patient`
--

INSERT INTO `patient` (`p_id`, `p_firstname`, `p_lastname`, `gender`, `p_email`, `p_password`, `p_address`, `p_nic`, `p_dob`) VALUES
(2, 'Test', 'Patient', 'Male', 'testpatient@gmail.com', '$2y$10$D2qs9Ha7gyHj5pOU8CWXeulXqNmE3e6DnFZ/qLxTrPtM3DDwgv98O', 'UK', '124333333', '2004-07-24'),
(62, 'Rick', 'Grimes', 'Male', 'rickygrimes@gmail.com', '$2y$10$ReMwhbBZ9XouTb2DrskBX.rtcu01HiW4vW4qYt4L4vCk791Gd0NHe', 'Japan', '1234 5678 9012', '1998-11-24');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `pm_id` int(11) NOT NULL,
  `ap_id` int(11) NOT NULL,
  `p_id` int(11) NOT NULL,
  `pm_type_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `pm_date` datetime DEFAULT CURRENT_TIMESTAMP,
  `pm_status` enum('pending','completed','failed') DEFAULT 'pending',
  `screenshot` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `payment_type`
--

CREATE TABLE `payment_type` (
  `pm_type_id` int(11) NOT NULL,
  `type_name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `payment_type`
--

INSERT INTO `payment_type` (`pm_type_id`, `type_name`) VALUES
(1, 'Cash'),
(2, 'Credit Card'),
(3, 'Bank Transfer'),
(4, 'QR Payment');

-- --------------------------------------------------------

--
-- Table structure for table `specialities`
--

CREATE TABLE `specialities` (
  `s_id` int(11) NOT NULL,
  `speciality` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `specialities`
--

INSERT INTO `specialities` (`s_id`, `speciality`) VALUES
(1, 'Cardiology'),
(3, 'Pediatrics'),
(4, 'Neurology'),
(5, 'Orthopedics'),
(6, 'General Surgery'),
(7, 'Gynecology'),
(8, 'Psychiatry'),
(9, 'Oncology'),
(11, 'Radiology');

-- --------------------------------------------------------

--
-- Table structure for table `treatment`
--

CREATE TABLE `treatment` (
  `t_id` int(11) NOT NULL,
  `t_name` varchar(255) NOT NULL,
  `t_description` text,
  `t_photo` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `treatment`
--

INSERT INTO `treatment` (`t_id`, `t_name`, `t_description`, `t_photo`) VALUES
(4, 'Health Check-up', 'A comprehensive examination designed to assess your overall health status. This includes blood pressure monitoring, BMI calculation, basic blood tests, and lifestyle consultation.  ', 'treatment_photo6833662106372.jpg'),
(9, 'Skin & Acne Treatment', 'Treatment plans for acne, pigmentation, dryness, eczema, and other skin concerns. This includes prescription creams, medication, and optional cosmetic procedures.', 'treatment_photo68453a9d829a2.jpeg'),
(14, 'Dental Care', 'Comprehensive care for cavities, gum disease, tooth pain, and oral hygiene. Includes cleanings, fillings, extractions, and personalized dental advice.', 'treatment_photo68453ac2648df.jpeg');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `u_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usertype` enum('a','p','d') NOT NULL DEFAULT 'p'
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`u_id`, `email`, `password`, `created_at`, `usertype`) VALUES
(1, 'shumawa03@admin.com', '$2y$10$iK98SlEzGVRYEnG6pfVeSuvKepSzWm5ycmH9SvKKCBJmpDPp4Apvi', '2025-05-24 10:24:18', 'a'),
(2, 'testpatient@gmail.com', '$2y$10$tULcDwDX3UglF7GJns38wer67evwD/fE1Q1YMnm4zbl/.pEhKCsZ.', '2025-05-24 10:26:22', 'p'),
(3, 'zayn@doctor.com', '$2y$10$p8N/9QgT45pM9mZgfF2UJe0IduK1BfLbs6OoK0kCKPOtJzcDzwI/u', '2025-05-24 10:31:29', 'd'),
(20, 'qinqin@doctor.com', '$2y$10$hmYzFRk0b44UiprLO3LMqudeR/Xqq.pZo41rvOHdGiBqxbrpvK4Ce', '2025-05-25 11:22:42', 'd'),
(21, 'maya31@doctor.com', '$2y$10$IHmH.RQNPs3MfUMqeBXcSu9hVJWxxSeu4JLygcU57J4HIC1EZ5gbK', '2025-05-25 11:24:20', 'd'),
(22, 'fernandez@doctor.com', '$2y$10$0R6uEy0FM6RPyBmUxbJrsOAioJdWCNKY7/wdQK.I0hYIbSD1FkIJ6', '2025-05-25 11:25:25', 'd'),
(24, 'fernet@doctor.com', '$2y$10$edx0xQ39b3/exxS15rH8YunVWoLiRjJOkqsLlpaQxTZvzpcTnGaOG', '2025-05-25 11:26:05', 'd'),
(34, 'bloomy3@doctor.com', '$2y$10$KZvOQ3LJqBlbXzBkKtj8c.nJeseJalp9gNKz5D.2cTa51WP8YPGam', '2025-05-26 14:25:53', 'd'),
(38, 'greene32@doctor.com', '$2y$10$pxOI4MBA7QT51gogJOAi0OawLQed2Ql4ySDnN/rSh2b4YH/nxXKMm', '2025-06-01 23:20:52', 'd'),
(39, 'lisasa@doctor.com', '$2y$10$5BpA0XfmGAy5q0SXwC4Soump7knv0x9gUBoPWc7Y/6M3MCyqqRlwa', '2025-06-01 23:21:52', 'd'),
(40, 'michaelcarter@doctor.com', '$2y$10$VUbgS9OSCo/fg/7F/RWhmeasxfpWh3EO7iiiPXu1zIdYsB3dXkx26', '2025-06-01 23:22:44', 'd'),
(41, 'sofiawtd@doctor.com', '$2y$10$0VJsR2XJJigGD6.9bJefGePOHxLLmplBocnTcdgRT8c/Hxi2kTTiS', '2025-06-01 23:23:36', 'd'),
(44, 'michaelcarter@doctor.com', '$2y$10$uJBFhYz.AeCWNSEsX5O.1.TkfeZZRW.6eQBeY4BHJSGJqgBx10R5u', '2025-06-01 23:24:15', 'd'),
(45, 'kimmy@doctor.com', '$2y$10$csvokkO6eIjg7/aT9JeYf.T5cSqxpRTpqGNEpB8NQTCijG80NEjUC', '2025-06-01 23:25:21', 'd'),
(46, 'jasonwalsh@doctor.com', '$2y$10$fT/2V3mOUr0oh2QDI8Bg3uCJ.LbRnm1yOqN/HPVXyRDu7yIHG0mHS', '2025-06-01 23:27:53', 'd'),
(47, 'qinqin@doctor.com', '$2y$10$hmYzFRk0b44UiprLO3LMqudeR/Xqq.pZo41rvOHdGiBqxbrpvK4Ce', '2025-06-01 23:28:06', 'd'),
(62, 'rickygrimes@gmail.com', '$2y$10$ReMwhbBZ9XouTb2DrskBX.rtcu01HiW4vW4qYt4L4vCk791Gd0NHe', '2025-06-08 13:37:49', 'p'),
(67, 'maya@doctor.com', '$2y$10$bFYKrliG5lau6Z5iFXcr1.rzOysfxYFeeqJTz.Hf96smaUxc0F4i2', '2025-06-08 15:46:02', 'd'),
(68, 'bloomy@gmail.com', '$2y$10$UwrfGKMGhIPplVUGqRK9IeR.cICIFIrB6/qeYNi1dgoTtMq/um6ga', '2025-06-09 13:28:11', 'p'),
(69, 'wwwwa@gmail.com', '$2y$10$5pf2XqRlw9AhdPW78hiMGu8syj6GAMjUCufKjpHDVrtOjfYs1SIDW', '2025-06-09 13:39:24', 'p'),
(70, 'DDD', '$2y$10$7GxbV74/H41nApVhTio0L.D3lNwNIn0jQgHSPEhLO.RXgqUydDM.e', '2025-06-09 14:31:57', 'd'),
(71, 'shyshy@doctor.com', '$2y$10$DdLBkh0XqYIuEfpSB8pONObgtjglwbkp1hFzxZDS6cx9N7C1XfuLa', '2025-06-09 14:32:35', 'd'),
(72, 'bloomy@gmail.com', '$2y$10$Bi9J4tCE3l5Bb2e2vkftPO0DLfdprVfDQyEYuuaQzbdI/fSZ7htS6', '2025-06-09 15:27:15', 'd');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`ap_id`),
  ADD KEY `p_id` (`p_id`),
  ADD KEY `docid` (`docid`),
  ADD KEY `slot_id` (`slot_id`),
  ADD KEY `t_id` (`t_id`);

--
-- Indexes for table `contact_info`
--
ALTER TABLE `contact_info`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctor`
--
ALTER TABLE `doctor`
  ADD PRIMARY KEY (`docid`),
  ADD KEY `s_id` (`s_id`);

--
-- Indexes for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD PRIMARY KEY (`slot_id`),
  ADD KEY `docid` (`docid`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`feedback_id`),
  ADD KEY `p_id` (`p_id`);

--
-- Indexes for table `patient`
--
ALTER TABLE `patient`
  ADD PRIMARY KEY (`p_id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`pm_id`),
  ADD KEY `ap_id` (`ap_id`),
  ADD KEY `p_id` (`p_id`),
  ADD KEY `pm_type_id` (`pm_type_id`);

--
-- Indexes for table `payment_type`
--
ALTER TABLE `payment_type`
  ADD PRIMARY KEY (`pm_type_id`);

--
-- Indexes for table `specialities`
--
ALTER TABLE `specialities`
  ADD PRIMARY KEY (`s_id`);

--
-- Indexes for table `treatment`
--
ALTER TABLE `treatment`
  ADD PRIMARY KEY (`t_id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`u_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `ap_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `contact_info`
--
ALTER TABLE `contact_info`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `doctor`
--
ALTER TABLE `doctor`
  MODIFY `docid` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  MODIFY `slot_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `feedback_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `patient`
--
ALTER TABLE `patient`
  MODIFY `p_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `payment`
--
ALTER TABLE `payment`
  MODIFY `pm_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payment_type`
--
ALTER TABLE `payment_type`
  MODIFY `pm_type_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `specialities`
--
ALTER TABLE `specialities`
  MODIFY `s_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `treatment`
--
ALTER TABLE `treatment`
  MODIFY `t_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `u_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=73;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `appointment`
--
ALTER TABLE `appointment`
  ADD CONSTRAINT `appointment_ibfk_1` FOREIGN KEY (`p_id`) REFERENCES `patient` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_2` FOREIGN KEY (`docid`) REFERENCES `doctor` (`docid`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_3` FOREIGN KEY (`slot_id`) REFERENCES `doctor_availability` (`slot_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `appointment_ibfk_4` FOREIGN KEY (`t_id`) REFERENCES `treatment` (`t_id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `doctor`
--
ALTER TABLE `doctor`
  ADD CONSTRAINT `doctor_ibfk_1` FOREIGN KEY (`s_id`) REFERENCES `specialities` (`s_id`) ON DELETE CASCADE;

--
-- Constraints for table `doctor_availability`
--
ALTER TABLE `doctor_availability`
  ADD CONSTRAINT `doctor_availability_ibfk_1` FOREIGN KEY (`docid`) REFERENCES `doctor` (`docid`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`p_id`) REFERENCES `patient` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `payment`
--
ALTER TABLE `payment`
  ADD CONSTRAINT `payment_ibfk_1` FOREIGN KEY (`ap_id`) REFERENCES `appointment` (`ap_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `payment_ibfk_2` FOREIGN KEY (`p_id`) REFERENCES `patient` (`p_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `payment_ibfk_3` FOREIGN KEY (`pm_type_id`) REFERENCES `payment_type` (`pm_type_id`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
