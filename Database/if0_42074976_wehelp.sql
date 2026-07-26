-- phpMyAdmin SQL Dump
-- version 4.9.0.1
-- https://www.phpmyadmin.net/
--
-- Host: sql308.infinityfree.com
-- Generation Time: Jul 26, 2026 at 02:02 PM
-- Server version: 11.4.12-MariaDB
-- PHP Version: 7.2.22

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `if0_42074976_wehelp`
--

-- --------------------------------------------------------

--
-- Table structure for table `biogas_centers`
--

CREATE TABLE `biogas_centers` (
  `id` int(11) NOT NULL,
  `center_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `location` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `biogas_centers`
--

INSERT INTO `biogas_centers` (`id`, `center_name`, `phone`, `email`, `password`, `location`, `created_at`) VALUES
(1, 'bio center', '1234567893', 'saitejaswikarri9@gmail.com', '12345', 'vizag', '2026-06-02 09:38:25'),
(2, 'Family-Size Rural Units', '8143793379', 'size@gmail.com', 'size', 'vij', '2026-06-04 09:03:03'),
(3, 'jyo', '9063593494', 'jyothilalam12@gmail.com', '12345', 'vizag', '2026-06-05 07:17:13'),
(4, 'biogreen', '1234567890', 'bio@gmailcom', '1234', 'vsp', '2026-06-16 12:13:40'),
(5, 'jyo', '9063593494', 'jyothilalam12@gmail.com', '12345', 'vizag', '2026-06-16 13:23:40'),
(6, 'bbb', '9063593494', 'jyothilalam12@gmail.com', '12345', 'vizag', '2026-06-19 05:20:17'),
(7, 'bbb', '9063593494', 'jyothilalam12@gmail.com', '12345', 'vizag', '2026-06-19 10:43:20'),
(8, 'aaaa', '9063593494', 'jyothilalam12@gmail.com', '12345', 'vizag', '2026-06-20 04:01:51');

-- --------------------------------------------------------

--
-- Table structure for table `community_service`
--

CREATE TABLE `community_service` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `service_needed` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `qualification` varchar(200) DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `community_service_users`
--

CREATE TABLE `community_service_users` (
  `id` int(11) NOT NULL,
  `organization_name` varchar(100) DEFAULT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `available_timings` varchar(100) DEFAULT NULL,
  `available_days` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `duration` int(11) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `service_needed` varchar(100) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `community_service_users`
--

INSERT INTO `community_service_users` (`id`, `organization_name`, `contact_person`, `email`, `password`, `phone`, `location`, `service_type`, `available_timings`, `available_days`, `description`, `created_at`, `duration`, `age`, `gender`, `contact`, `service_needed`, `timing`, `qualification`, `certificate`, `experience`) VALUES
(1, 'Jyothi Lalam', NULL, 'jyothilalam12@gmail.com', '12345', NULL, 'vizag', NULL, NULL, NULL, NULL, '2026-06-18 16:18:26', 30, 30, 'Male', '9063593494', 'Care Taker', 'Morning', 'B.ED', '1781799506_Screenshot 2026-05-26 150408.png', '3'),
(2, 'jyothi', NULL, 'srikoppara@gmail.com', '12345', NULL, 'vizag', NULL, NULL, NULL, NULL, '2026-06-19 05:43:42', 30, 30, 'Female', '9063593494', 'Care Taker', 'Morning', 'B.ED', '1781847821_Screenshot 2026-05-26 150408.png', '3'),
(3, 'text notification', NULL, 'jyo12@gmail.com', '12345', NULL, 'vizag', NULL, NULL, NULL, NULL, '2026-06-19 06:18:39', 30, 34, 'Female', '9063593494', 'Nursing', 'Morning', 'B.ED', '1781849918_Screenshot 2026-05-26 150408.png', '3'),
(4, 'jyo', NULL, 'jyothilalam12@gmail.com', '12345', NULL, 'vizag', NULL, NULL, NULL, NULL, '2026-06-19 07:48:25', 30, 30, 'Female', '9063593494', 'Care Taker', 'Morning', 'B.ED', '1781855304_Screenshot 2026-05-26 150408.png', '3');

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
  `id` int(11) NOT NULL,
  `donor_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `address` varchar(200) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `onesignal_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donors`
--

INSERT INTO `donors` (`id`, `donor_name`, `phone`, `email`, `password`, `address`, `created_at`, `onesignal_id`) VALUES
(1, '$name', '$phone', '$email', '$password', '$address', '2026-06-04 08:55:10', '$onesignal_id');

-- --------------------------------------------------------

--
-- Table structure for table `email_otp`
--

CREATE TABLE `email_otp` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `otp` varchar(6) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `email_otp`
--

INSERT INTO `email_otp` (`id`, `email`, `otp`, `created_at`) VALUES
(28, 'guttivineethadevi9@gmail.com', '204155', '2026-06-27 13:36:11');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `rating` varchar(50) DEFAULT NULL,
  `feedback` text DEFAULT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `name`, `email`, `rating`, `feedback`, `submitted_at`) VALUES
(1, 'Bhavani G', 'gontinabhavani@gmail.com', '⭐⭐⭐⭐⭐ Excellent', 'tq', '2026-06-02 04:46:31'),
(2, 'Bhavani Gontina', 'gontinabhavani@gmail.com', 'â­â­â­â­â­ Excellent', 'All good, the developers did a great work!', '2026-07-17 08:33:50');

-- --------------------------------------------------------

--
-- Table structure for table `food_donations`
--

CREATE TABLE `food_donations` (
  `id` int(11) NOT NULL,
  `donor_name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `food_name` varchar(100) NOT NULL,
  `quantity` varchar(50) NOT NULL,
  `food_condition` varchar(50) NOT NULL,
  `location` varchar(100) NOT NULL,
  `food_image` varchar(255) DEFAULT NULL,
  `status` varchar(100) DEFAULT 'Pending',
  `accepted_ngo` varchar(100) DEFAULT NULL,
  `assigned_volunteer` varchar(100) DEFAULT NULL,
  `delivery_status` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `accepted_biogas` varchar(100) DEFAULT NULL,
  `pickup_date` date DEFAULT NULL,
  `available_from` time DEFAULT NULL,
  `available_to` time DEFAULT NULL,
  `donation_type` varchar(50) DEFAULT NULL,
  `clothes_type` varchar(100) DEFAULT NULL,
  `size_category` varchar(50) DEFAULT NULL,
  `onesignal_id` varchar(255) DEFAULT NULL,
  `clothes_item` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `food_donations`
--

INSERT INTO `food_donations` (`id`, `donor_name`, `phone`, `food_name`, `quantity`, `food_condition`, `location`, `food_image`, `status`, `accepted_ngo`, `assigned_volunteer`, `delivery_status`, `created_at`, `accepted_biogas`, `pickup_date`, `available_from`, `available_to`, `donation_type`, `clothes_type`, `size_category`, `onesignal_id`, `clothes_item`) VALUES
(1, 'jyothi', '9063593494', 'biryani', '20 packet', 'Fresh', 'vizag', 'Screenshot 2026-05-26 150408.png', 'Accepted', 'aaa', 'deepu', 'Delivered Successfully', '2026-06-19 05:10:36', NULL, '0000-00-00', '01:00:00', '02:00:00', 'Food', '', '', '2408ade1-4a8b-4027-a221-6e6f2587cb40', NULL),
(2, 'jyothi', '9063593494', 'biryani', '20 packet', 'Expired', 'vizag', 'Screenshot 2026-05-29 103110.png', 'Biogas Collection Accepted', NULL, NULL, NULL, '2026-06-19 10:44:12', 'jyo', '0000-00-00', '01:00:00', '01:00:00', 'Food', '', '', 'e8c9b013-5899-41e9-8bd5-12c02c8f4095', NULL),
(3, 'jyothi', '9063593494', 'biryani', '20 packet', 'Expired', 'vizag', 'Screenshot 2026-05-29 103110.png', 'Biogas Collection Accepted', NULL, NULL, NULL, '2026-06-19 10:52:05', 'jyo', '0000-00-00', '01:00:00', '01:00:00', 'Food', '', '', '', NULL),
(4, 'vinni', '8143793379', 'biryani', '20 packets', 'Expired', 'vij', 'Screenshot 2024-10-23 185058.png', 'Biogas Collection Accepted', NULL, NULL, NULL, '2026-06-19 13:58:09', 'jyo', '0000-00-00', '01:00:00', '01:00:00', 'Food', '', '', '', NULL),
(5, '', '', '', '', '', '', '', 'Pending NGO Review', NULL, NULL, NULL, '2026-06-19 14:31:47', NULL, '0000-00-00', '00:00:00', '00:00:00', '', '', '', '', NULL),
(6, 'sai', '9390648234', 'biryani', '', 'Fresh', 'pvp', 'Screenshot 2026-06-19 093805.png', 'Accepted', 'ken foundation', 'deepu', 'Assigned To Volunteer', '2026-06-19 14:36:26', NULL, '0000-00-00', '01:00:00', '04:00:00', 'Food', '', '', '', NULL),
(7, '', '', '', '', '', '', '', 'Pending NGO Review', NULL, NULL, NULL, '2026-06-19 14:37:51', NULL, '0000-00-00', '00:00:00', '00:00:00', '', '', '', '', NULL),
(8, 'madhu', '8143793379', 'biryani', '10 packets', 'Fresh', 'pvp', 'Screenshot 2024-10-23 185058.png', 'Pending NGO Review', NULL, NULL, NULL, '2026-06-19 14:38:50', NULL, '0000-00-00', '01:00:00', '05:00:00', 'Food', '', '', '', NULL),
(9, 'hari', '9390648234', 'biryani', '20 packets', 'Fresh', 'pvp', 'Screenshot 2026-06-19 093805.png', 'Pending NGO Review', NULL, NULL, NULL, '2026-06-19 14:43:44', NULL, '0000-00-00', '01:00:00', '03:00:00', 'Food', '', '', '', NULL),
(10, 'hari', '9390648234', 'biryani', '20 packets', 'Fresh', 'pvp', 'Screenshot 2026-06-19 093805.png', 'Accepted', 'ken foundation', NULL, 'Waiting For Volunteer', '2026-06-19 14:49:04', NULL, '0000-00-00', '01:00:00', '03:00:00', 'Food', '', '', '', NULL),
(11, 'vinni', '93906482', 'biryani', '20 packets', 'Expired', 'vzm', '', 'Biogas Collection Accepted', NULL, NULL, NULL, '2026-06-19 16:25:07', 'jyo', '0000-00-00', '01:00:00', '01:00:00', 'Food', 'Men Wear', '', '', ''),
(12, '', '', '', '', '', '', '', 'Pending', NULL, NULL, NULL, '2026-06-20 04:01:16', NULL, '0000-00-00', '00:00:00', '00:00:00', '', '', '', '', ''),
(13, '', '', '', '', '', '', '', 'Pending', NULL, NULL, NULL, '2026-06-20 04:01:17', NULL, '0000-00-00', '00:00:00', '00:00:00', '', '', '', '', ''),
(14, 'jyo', '9063593494', 'biryani', '20 packet', 'Expired', 'vizag', '', 'Biogas Collection Accepted', NULL, NULL, NULL, '2026-06-20 04:02:44', 'jyo', '0000-00-00', '01:00:00', '01:00:00', 'Food', '', '', '', ''),
(15, 'divya', '9063593494', 'biryani', '20 packet', 'Expired', 'vizag', '', 'Biogas Review', NULL, NULL, NULL, '2026-06-20 04:41:08', NULL, '0000-00-00', '01:00:00', '01:00:00', 'Food', '', '', '87600116-1c5f-47d9-97af-7e663791b0f8', ''),
(16, 'ramya', '9063593494', 'biryani', '20 packet', 'Expired', 'vizag', '', 'Biogas Collection Accepted', NULL, NULL, NULL, '2026-06-20 04:47:06', 'jyo', '0000-00-00', '01:00:00', '01:00:00', 'Food', '', '', 'a0a6aae4-d0f0-423f-9e4f-7935e79bf1ef', ''),
(17, 'deepu', '9063593494', 'biryani', '20 packet', 'Expired', 'vizag', '', 'Biogas Collection Accepted', NULL, NULL, NULL, '2026-06-20 04:59:47', 'jyo', '0000-00-00', '01:00:00', '01:00:00', 'Food', '', '', '7a499a98-e4a6-4cfd-b6b2-97e84ebe0f89', ''),
(18, 'deepu', '9063593494', 'biryani', '20 packet', 'Expired', 'vizag', '', 'Biogas Collection Accepted', NULL, NULL, NULL, '2026-06-20 05:21:59', 'jyo', '0000-00-00', '01:00:00', '01:00:00', 'Food', '', '', '', ''),
(19, '', '', '', '', '', '', '', 'Pending', NULL, NULL, NULL, '2026-06-25 04:32:42', NULL, '0000-00-00', '00:00:00', '00:00:00', '', '', '', '', ''),
(20, 'jyothi', '9063593494', 'biryani', '20 packet', 'Fresh', 'vizag', '', 'Matched With NGO', NULL, NULL, NULL, '2026-06-25 04:36:48', NULL, '0000-00-00', '01:00:00', '02:00:00', 'Food', '', '', '', ''),
(21, 'jyothi', '9063593494', 'biryani', '20 packet', 'Fresh', 'vizag', '', 'Matched With NGO', NULL, NULL, NULL, '2026-06-25 05:17:52', NULL, '0000-00-00', '01:00:00', '02:00:00', 'Food', '', '', 'f7591156-3922-4e8b-a9d3-93225c3e865d', ''),
(22, 'ramya', '9063593494', 'rice', '20 packet', 'Fresh', 'vizag', '', 'Matched With NGO', NULL, NULL, NULL, '2026-06-25 05:18:29', NULL, '0000-00-00', '01:00:00', '03:00:00', 'Food', '', '', 'f7591156-3922-4e8b-a9d3-93225c3e865d', ''),
(23, 'ramu', '9063593494', 'rice', '20 packet', 'Fresh', 'vizag', '', 'Matched With NGO', NULL, NULL, NULL, '2026-06-25 05:26:51', NULL, '0000-00-00', '01:00:00', '03:00:00', 'Food', '', '', 'f7591156-3922-4e8b-a9d3-93225c3e865d', '');

-- --------------------------------------------------------

--
-- Table structure for table `homecare_matches`
--

CREATE TABLE `homecare_matches` (
  `id` int(11) NOT NULL,
  `request_id` int(11) NOT NULL,
  `service_id` int(11) NOT NULL,
  `status` varchar(30) DEFAULT 'pending'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `homecare_requests`
--

CREATE TABLE `homecare_requests` (
  `id` int(11) NOT NULL,
  `request_user_id` int(11) DEFAULT NULL,
  `provider_id` int(11) DEFAULT NULL,
  `patient_name` varchar(100) DEFAULT NULL,
  `patient_age` int(11) DEFAULT NULL,
  `patient_gender` varchar(20) DEFAULT NULL,
  `health_condition` varchar(100) DEFAULT NULL,
  `service_required` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `min_budget` int(11) DEFAULT NULL,
  `max_budget` int(11) DEFAULT NULL,
  `need_level` varchar(50) DEFAULT NULL,
  `members_needed` int(11) DEFAULT NULL,
  `status` varchar(30) DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `homecare_requests`
--

INSERT INTO `homecare_requests` (`id`, `request_user_id`, `provider_id`, `patient_name`, `patient_age`, `patient_gender`, `health_condition`, `service_required`, `location`, `duration`, `timing`, `min_budget`, `max_budget`, `need_level`, `members_needed`, `status`, `created_at`) VALUES
(1, 1, 1, 'abc', 30, 'Male', 'Bedridden', 'Care Taker', 'vizag', 30, 'Morning', 500, 1000, 'Non Emergency', 1, 'accepted', '2026-06-19 09:03:13');

-- --------------------------------------------------------

--
-- Table structure for table `homecare_request_users`
--

CREATE TABLE `homecare_request_users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `homecare_request_users`
--

INSERT INTO `homecare_request_users` (`id`, `name`, `location`, `email`, `password`, `contact`, `created_at`) VALUES
(1, 'Jyothi Lalam', 'vizag', 'jyothilalam12@gmail.com', '12345', '9063593494', '2026-06-19 09:02:27'),
(2, 'Bhavani Gontina', 'hyderabad', 'bhavani@gmail.com', '12345', '7013259202', '2026-06-23 05:40:24');

-- --------------------------------------------------------

--
-- Table structure for table `homecare_service`
--

CREATE TABLE `homecare_service` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `min_salary` int(11) DEFAULT NULL,
  `max_salary` int(11) DEFAULT NULL,
  `qualification` varchar(200) DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `homecare_service`
--

INSERT INTO `homecare_service` (`id`, `name`, `age`, `gender`, `location`, `email`, `password`, `contact`, `service_type`, `duration`, `timing`, `min_salary`, `max_salary`, `qualification`, `certificate`, `experience`) VALUES
(1, 'ramu', 30, 'Male', 'vizag', 'jyothilalam12@gmail.com', '12345', '9063593494', 'Care Taker', 30, 'Morning', 500, 1000, 'B.ED', '1781859690_Screenshot 2026-05-26 151823.png', '2');

-- --------------------------------------------------------

--
-- Table structure for table `homecare_service_users`
--

CREATE TABLE `homecare_service_users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `registered_service` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `min_budget` int(11) DEFAULT NULL,
  `max_budget` int(11) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `experience` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `homecare_users`
--

CREATE TABLE `homecare_users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(200) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hospitals`
--

CREATE TABLE `hospitals` (
  `id` int(11) NOT NULL,
  `hospital_name` varchar(100) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `latitude` double DEFAULT NULL,
  `longitude` double DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `ngos`
--

CREATE TABLE `ngos` (
  `id` int(11) NOT NULL,
  `ngo_name` varchar(100) NOT NULL,
  `contact_person` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `address` varchar(200) NOT NULL,
  `ngo_document` varchar(255) DEFAULT NULL,
  `verification_status` varchar(50) DEFAULT 'Pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ngos`
--

INSERT INTO `ngos` (`id`, `ngo_name`, `contact_person`, `phone`, `email`, `password`, `address`, `ngo_document`, `verification_status`, `created_at`) VALUES
(1, 'aaa', 'jyothi', '9063593494', 'jyothilalam12@gmail.com', '12345', 'vizag', '1781845882_Screenshot 2026-05-26 150408.png', 'Pending', '2026-06-19 05:11:22'),
(2, 'ken foundation', 'ramesh', '8143793379', 'ramesh@gmail.com', 'ramesh', 'pvp', '1781879513_Screenshot 2024-10-23 192309.png', 'Pending', '2026-06-19 14:31:53'),
(3, 'kenn', 'harshi', '1234567892', 'raju@gmail', '1234', 'hyd', '1781886389_Screenshot 2026-05-27 111015.png', 'Pending', '2026-06-19 16:26:29'),
(4, 'deepu', 'jyo', '9063593494', 'jyo@gmal.com', '12345', 'vizag', '1782362067_Screenshot 2026-05-26 132255.png', 'Pending', '2026-06-25 04:34:27'),
(5, 'deepu', 'jyo', '9063593494', 'deep@gmail.com', '12345', 'vizag', '1782362158_Screenshot 2026-05-26 150408.png', 'Pending', '2026-06-25 04:35:58'),
(6, 'ken foundation', 'vasu', '9390330321', 'guttivineethadevi9@gmail.com', 'vasu', 'vij', '1782566913_Screenshot 2024-10-23 192309.png', 'Pending', '2026-06-27 13:28:33');

-- --------------------------------------------------------

--
-- Table structure for table `organizations`
--

CREATE TABLE `organizations` (
  `id` int(11) NOT NULL,
  `foundation_name` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `contact1` varchar(20) DEFAULT NULL,
  `contact2` varchar(20) DEFAULT NULL,
  `established_year` year(4) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `organizations`
--

INSERT INTO `organizations` (`id`, `foundation_name`, `location`, `email`, `password`, `contact1`, `contact2`, `established_year`) VALUES
(1, 'deepu', 'vizag', 'jyothilalam12@gmail.com', '12345', '9063593494', '1234567898', 0000),
(2, 'laxmi', 'vizag', 'jyothilalam12@gmail.com', '12345', '9063593494', '1234567898', 2000),
(3, 'bbb', 'vizag', 'ramyapamu1@gmail.com', '12345', '9063593494', '1234567898', 0000),
(4, 'cde', 'vizag', 'jyo12@gmail.com', '12345', '9063593494', '1234567898', 0000),
(5, 'aaaa', 'vizag', 'deepu12@gmail.com', '12345', '9063593494', '1234567898', 2132),
(6, 'Arundhati Foundation', 'hyderabad', 'adf@gmail.com', '12345', '7013259202', '6305363386', 1996);

-- --------------------------------------------------------

--
-- Table structure for table `requests`
--

CREATE TABLE `requests` (
  `id` int(11) NOT NULL,
  `trainer_id` int(11) DEFAULT NULL,
  `school_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `trainers_needed` int(11) DEFAULT 1,
  `request_group_id` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `requests`
--

INSERT INTO `requests` (`id`, `trainer_id`, `school_id`, `status`, `trainers_needed`, `request_group_id`) VALUES
(1, 1, 1, 'accepted', 1, 'TRN6a4787bf49150'),
(2, 2, 1, 'pending', 1, 'TRN6a4787bf49150'),
(3, 3, 2, 'pending', 1, 'TRN6a55e49b38cc3'),
(4, 4, 2, 'accepted', 2, 'TRN6a55e69a7f384');

-- --------------------------------------------------------

--
-- Table structure for table `schools`
--

CREATE TABLE `schools` (
  `id` int(11) NOT NULL,
  `school_name` varchar(150) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `subject` varchar(100) DEFAULT NULL,
  `category` varchar(100) DEFAULT NULL,
  `mode` varchar(50) DEFAULT NULL,
  `duration` varchar(50) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `skills` text DEFAULT NULL,
  `start_time` varchar(20) DEFAULT NULL,
  `end_time` varchar(20) DEFAULT NULL,
  `timing` varchar(100) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `schools`
--

INSERT INTO `schools` (`id`, `school_name`, `address`, `email`, `contact`, `subject`, `category`, `mode`, `duration`, `password`, `skills`, `start_time`, `end_time`, `timing`) VALUES
(1, 'prema school', 'vizag', 'prema@gmail.com', '6303214992', 'Physics', 'Elementary', 'Offline', '12', '12345', 'Teaching', '04:20', '06:24', '04:20 AM to 06:24 AM'),
(2, 'Pushpa high school', 'Vizag', 'gontinabhavani@gmail.com', '7013259202', 'Hockey', 'High School', 'Offline', '50', '12345', 'Sports', '19:29', '16:55', '19:29 AM to 16:55 PM');

-- --------------------------------------------------------

--
-- Table structure for table `servicesupport`
--

CREATE TABLE `servicesupport` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `service_type` varchar(100) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `certificate` varchar(200) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL,
  `age` int(11) DEFAULT NULL,
  `gender` varchar(20) DEFAULT NULL,
  `work_preference` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `min_salary` int(11) DEFAULT NULL,
  `max_salary` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

CREATE TABLE `service_requests` (
  `id` int(11) NOT NULL,
  `organization_id` int(11) NOT NULL,
  `provider_id` int(11) NOT NULL,
  `provider_type` varchar(50) DEFAULT NULL,
  `service_needed` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `duration` int(11) DEFAULT NULL,
  `timings` varchar(50) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `members_needed` int(11) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `service_requests`
--

INSERT INTO `service_requests` (`id`, `organization_id`, `provider_id`, `provider_type`, `service_needed`, `location`, `duration`, `timings`, `status`, `created_at`, `members_needed`) VALUES
(1, 1, 1, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'accepted', '2026-06-19 07:50:10', 1),
(2, 1, 2, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 07:50:10', 1),
(3, 1, 4, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 07:50:10', 1),
(4, 3, 1, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'accepted', '2026-06-19 08:07:09', 1),
(5, 3, 2, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:07:09', 1),
(6, 3, 4, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:07:09', 1),
(7, 4, 1, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:28:36', 1),
(8, 4, 2, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:28:36', 1),
(9, 4, 4, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:28:36', 1),
(10, 5, 1, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:39:14', 1),
(11, 5, 2, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:39:14', 1),
(12, 5, 4, 'community_service', 'Care Taker', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:39:14', 1),
(13, 4, 3, 'community_service', 'Nursing', 'vizag', 30, 'Morning', 'pending', '2026-06-19 08:59:18', 1);

-- --------------------------------------------------------

--
-- Table structure for table `technical_users`
--

CREATE TABLE `technical_users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` text DEFAULT NULL,
  `service_type` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `required_date` date DEFAULT NULL,
  `min_budget` int(11) DEFAULT NULL,
  `max_budget` int(11) DEFAULT NULL,
  `need_level` varchar(30) DEFAULT NULL,
  `experience_required` int(11) DEFAULT NULL,
  `problem_description` text DEFAULT NULL,
  `assigned_technician` varchar(100) DEFAULT NULL,
  `request_status` varchar(50) DEFAULT 'Pending',
  `required_from` varchar(20) DEFAULT NULL,
  `required_to` varchar(20) DEFAULT NULL
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `technical_users`
--

INSERT INTO `technical_users` (`id`, `name`, `location`, `service_type`, `email`, `password`, `phone`, `required_date`, `min_budget`, `max_budget`, `need_level`, `experience_required`, `problem_description`, `assigned_technician`, `request_status`, `required_from`, `required_to`) VALUES
(1, 'Jyothi Lalam', 'vizag', 'Plumber', 'jyothilalam12@gmail.com', '12345', '9063593494', '2026-06-19', 500, 600, 'Emergency', NULL, 'water', NULL, 'Pending', '01:00 AM', '02:00 AM'),
(2, '', '', '', '', '', '', '0000-00-00', 0, 0, '', NULL, '', NULL, 'Pending', ': ', ': '),
(3, '', '', '', '', '', '', '0000-00-00', 0, 0, '', NULL, '', NULL, 'Pending', ': ', ': '),
(4, '', '', '', '', '', '', '0000-00-00', 0, 0, '', NULL, '', NULL, 'Pending', ': ', ': '),
(5, 'lalli', 'vzm', 'Plumber', 'lalli@gmailcom', '1234', '9390648234', '2026-06-18', 200, 1000, 'Emergency', NULL, 'tap', NULL, 'Pending', '11:00 AM', '03:00 PM'),
(6, 'Jyothi Lalam', 'vizag', 'Plumber', 'landakrupa027@gmail.com', '12345', '9063593494', '2026-06-20', 300, 500, 'Emergency', NULL, 'water', NULL, 'Pending', '01:00 AM', '02:00 AM'),
(7, 'Jyothi Lalam', 'vizag', 'Plumber', 'landakrupa027@gmail.com', '12345', '9063593494', '2026-06-20', 300, 500, 'Emergency', NULL, 'water', NULL, 'Pending', '01:00 AM', '02:00 AM'),
(8, 'Jyothi Lalam', 'vizag', 'Electrician', 'jyo12@gmail.com', '12345', '9063593494', '2026-06-20', 500, 600, 'Emergency', NULL, 'water', NULL, 'Pending', '01:00 AM', '02:00 AM'),
(9, 'vinni', 'vij', 'Plumber', 'vinni@gamil', 'vinni', '12345678', '2026-06-19', 200, 500, 'Emergency', NULL, 'taop', NULL, 'Pending', '01:00 AM', '01:00 AM'),
(10, '', '', '', '', '', '', '0000-00-00', 0, 0, '', NULL, '', NULL, 'Pending', ': ', ': '),
(11, 'madhuri', 'rjy', 'Plumber', 'madhuri@gmail.com', 'madhuri', '8688212797', '2026-06-24', 200, 1000, 'Emergency', NULL, 'tap reapir', NULL, 'Pending', '01:00 PM', '08:00 PM'),
(12, 'harsh', 'cpp', 'Carpenter', 'harsh@gmail.com', '1234', '7382477078', '2026-06-29', 200, 1000, 'Emergency', NULL, 'door', NULL, 'Pending', '11:00 AM', '05:00 PM');

-- --------------------------------------------------------

--
-- Table structure for table `technicians`
--

CREATE TABLE `technicians` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `location` text DEFAULT NULL,
  `service_type` varchar(50) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `experience` int(11) DEFAULT NULL,
  `available_date` date DEFAULT NULL,
  `available_from` varchar(20) DEFAULT NULL,
  `available_to` varchar(20) DEFAULT NULL,
  `min_budget` int(11) DEFAULT NULL,
  `max_budget` int(11) DEFAULT NULL,
  `availability_status` varchar(50) DEFAULT 'available'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `technicians`
--

INSERT INTO `technicians` (`id`, `name`, `location`, `service_type`, `email`, `password`, `phone`, `experience`, `available_date`, `available_from`, `available_to`, `min_budget`, `max_budget`, `availability_status`) VALUES
(1, 'Jyothi Lalam', 'vizag', 'Plumber', 'jyothilalam12@gmail.com', '12345', '9063593494', 3, '2026-06-19', '01:00 AM', '02:00 AM', 500, 600, 'available'),
(2, 'ram', 'vzm', 'Plumber', 'ram@gmail.com', 'ram', '8143793379', 2, '2026-06-18', '09:00 AM', '09:00 PM', 200, 1000, 'available'),
(3, 'Jyothi Lalam', 'vizag', 'Plumber', 'ramyapamu1@gmail.com', '12345', '9063593494', 2, '2026-06-20', '01:00 AM', '02:00 AM', 300, 400, 'available'),
(4, 'Jyothi Lalam', 'vizag', 'Electrician', 'jyo12@gmail.com', '12345', '9063593494', 2, '2026-06-20', '01:00 AM', '02:00 AM', 500, 1000, 'available'),
(5, 'ramesh', 'rjy', 'Plumber', 'ramesh@gmail.com', 'ramesh', '9059740074', 4, '2026-06-24', '01:00 PM', '06:00 PM', 200, 1000, 'available'),
(6, 'vinni', 'vij', 'Plumber', 'vinni@gmail.com', 'vinni', '9390330321', 2, '2026-06-26', '01:00 AM', '01:00 AM', 200, 1000, 'available'),
(7, 'vinni', 'vij', 'Plumber', '123@gmail.com', 'vinni', '9390330322', 2, '2026-06-26', '01:00 AM', '01:00 AM', 200, 1000, 'available'),
(8, 'vinni', 'vij', 'Plumber', '1@gmail.com', 'vinni', '9390330323', 2, '2026-06-26', '01:00 AM', '01:00 AM', 200, 1000, 'available'),
(9, 'vish', 'cpp', 'Carpenter', 'vish@gmail.com', '1234', '6303214992', 5, '2026-06-29', '08:00 AM', '09:00 PM', 100, 1000, 'available');

-- --------------------------------------------------------

--
-- Table structure for table `technician_requests`
--

CREATE TABLE `technician_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `technician_id` int(11) DEFAULT NULL,
  `status` varchar(50) DEFAULT 'pending'
) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `technician_requests`
--

INSERT INTO `technician_requests` (`id`, `user_id`, `technician_id`, `status`) VALUES
(1, 1, 1, 'accepted'),
(2, 5, 2, 'completed'),
(3, 6, 3, 'accepted'),
(4, 8, 4, 'pending'),
(5, 11, 5, 'completed'),
(6, 12, 9, 'completed');

-- --------------------------------------------------------

--
-- Table structure for table `trainers`
--

CREATE TABLE `trainers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) DEFAULT NULL,
  `skills` varchar(100) DEFAULT NULL,
  `subject` varchar(50) DEFAULT NULL,
  `qualification` varchar(100) DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `timing` varchar(50) DEFAULT NULL,
  `mode` varchar(50) DEFAULT NULL,
  `experience` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `contact` varchar(20) DEFAULT NULL,
  `password` varchar(100) DEFAULT NULL,
  `duration` varchar(20) DEFAULT NULL,
  `start_time` varchar(20) DEFAULT NULL,
  `end_time` varchar(20) DEFAULT NULL,
  `certificate` varchar(255) DEFAULT NULL,
  `certificate_status` varchar(30) DEFAULT 'Pending',
  `verification_score` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `trainers`
--

INSERT INTO `trainers` (`id`, `name`, `skills`, `subject`, `qualification`, `location`, `timing`, `mode`, `experience`, `email`, `contact`, `password`, `duration`, `start_time`, `end_time`, `certificate`, `certificate_status`, `verification_score`) VALUES
(1, 'teju', 'Teaching', 'Physics', 'bed', 'vizag', '04:20 AM to 06:22 AM', 'Offline', '3', 'teju@gmail.com', '6303214992', '12345', '12', '04:20', '06:22', '1783072401_Screenshot 2025-06-25 170807.png', 'Pending', 0),
(2, 'harshi', 'Teaching', 'Physics', 'bed', 'vizag', '04:24 AM to 06:25 AM', 'Offline', '3', 'harshi@gmail.com', '6303214992', '12345', '12', '04:24', '06:25', '1783072552_Screenshot 2024-11-01 152705.png', 'Pending', 0),
(3, 'Rishita ', 'Sports', 'Hockey', 'B.Ed', 'Vizag', '07:36 PM to 17:25 PM', 'Offline', '2 years', '323103210064.lakshmi@gmail.com', '7070705656', '12345', '60', '07:36', '17:25', '1784013003_42337.jpg', 'Pending', 0),
(4, 'Sirisha', 'Sports', 'Hockey', 'B.tech', 'Vizag', '19:59 AM to 16:59 PM', 'Offline', '3 years', 'ganalahimabindu@gmail.com', '8179542919', '12345', '60', '19:59', '16:59', '1784014381_2e95db44-8a6a-454c-bdf5-d213290d2b88-1_all_15519.jpg', 'Pending', 0);

-- --------------------------------------------------------

--
-- Table structure for table `volunteers`
--

CREATE TABLE `volunteers` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `location` varchar(100) NOT NULL,
  `vehicle_type` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `available_from` varchar(20) DEFAULT NULL,
  `available_to` varchar(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `volunteers`
--

INSERT INTO `volunteers` (`id`, `name`, `phone`, `email`, `location`, `vehicle_type`, `password`, `created_at`, `available_from`, `available_to`) VALUES
(1, 'deepu', '9063593494', 'jyothilalam12@gmail.com', 'vizag', 'bike', '12345', '2026-06-19 05:12:13', '01:00 AM', '02:00 AM');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `biogas_centers`
--
ALTER TABLE `biogas_centers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `community_service`
--
ALTER TABLE `community_service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `community_service_users`
--
ALTER TABLE `community_service_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `email_otp`
--
ALTER TABLE `email_otp`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `food_donations`
--
ALTER TABLE `food_donations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homecare_matches`
--
ALTER TABLE `homecare_matches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homecare_requests`
--
ALTER TABLE `homecare_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homecare_request_users`
--
ALTER TABLE `homecare_request_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homecare_service`
--
ALTER TABLE `homecare_service`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homecare_service_users`
--
ALTER TABLE `homecare_service_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `homecare_users`
--
ALTER TABLE `homecare_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hospitals`
--
ALTER TABLE `hospitals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `ngos`
--
ALTER TABLE `ngos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `organizations`
--
ALTER TABLE `organizations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `requests`
--
ALTER TABLE `requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `schools`
--
ALTER TABLE `schools`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `servicesupport`
--
ALTER TABLE `servicesupport`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `service_requests`
--
ALTER TABLE `service_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `technical_users`
--
ALTER TABLE `technical_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `technicians`
--
ALTER TABLE `technicians`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `technician_requests`
--
ALTER TABLE `technician_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `trainers`
--
ALTER TABLE `trainers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `volunteers`
--
ALTER TABLE `volunteers`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `biogas_centers`
--
ALTER TABLE `biogas_centers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `community_service`
--
ALTER TABLE `community_service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `community_service_users`
--
ALTER TABLE `community_service_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `donors`
--
ALTER TABLE `donors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `email_otp`
--
ALTER TABLE `email_otp`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `food_donations`
--
ALTER TABLE `food_donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `homecare_matches`
--
ALTER TABLE `homecare_matches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `homecare_requests`
--
ALTER TABLE `homecare_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `homecare_request_users`
--
ALTER TABLE `homecare_request_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `homecare_service`
--
ALTER TABLE `homecare_service`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `homecare_service_users`
--
ALTER TABLE `homecare_service_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `homecare_users`
--
ALTER TABLE `homecare_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hospitals`
--
ALTER TABLE `hospitals`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `ngos`
--
ALTER TABLE `ngos`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `organizations`
--
ALTER TABLE `organizations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `requests`
--
ALTER TABLE `requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `schools`
--
ALTER TABLE `schools`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `servicesupport`
--
ALTER TABLE `servicesupport`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `service_requests`
--
ALTER TABLE `service_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `technical_users`
--
ALTER TABLE `technical_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `technicians`
--
ALTER TABLE `technicians`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `technician_requests`
--
ALTER TABLE `technician_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `trainers`
--
ALTER TABLE `trainers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `volunteers`
--
ALTER TABLE `volunteers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
