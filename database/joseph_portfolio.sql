-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 02, 2026 at 01:22 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `joseph_portfolio`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`id`, `username`, `password`) VALUES
(1, 'admin', '$2y$10$B6J/g4Shi8a7pKIOAhvvdeDElkDPfANqZPsJsi2V9USf/vOs5pqc2');

-- --------------------------------------------------------

--
-- Table structure for table `awards`
--

CREATE TABLE `awards` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `awards`
--

INSERT INTO `awards` (`id`, `title`) VALUES
(1, 'National SCUAA Qualifier for Tennis'),
(2, 'Regional SCUAA Gold Medalist'),
(3, 'Masts Qualifiers for Tennis'),
(4, 'Byte Fest 2.0 Tennis Doubles Champion');

-- --------------------------------------------------------

--
-- Table structure for table `certificates`
--

CREATE TABLE `certificates` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `issuer` varchar(255) DEFAULT NULL,
  `icon` varchar(100) DEFAULT NULL,
  `month` varchar(50) DEFAULT NULL,
  `year` varchar(50) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `keywords` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `certificates`
--

INSERT INTO `certificates` (`id`, `title`, `issuer`, `icon`, `month`, `year`, `image`, `keywords`, `description`, `display_order`) VALUES
(1, 'Participant Seminar-Workshop: Exploring Statistical Techniques', 'Statistical Analysis Using Jamovi', 'fa-chart-line', NULL, NULL, NULL, NULL, NULL, 2),
(2, 'NSTP-CWTS Training Completion', 'Included community service activities such as gym equipment (speaker) donation.', 'fa-hands-holding-circle', NULL, NULL, NULL, NULL, NULL, 1),
(3, 'Mental Health Awareness', '', 'fa-brain', NULL, NULL, NULL, NULL, NULL, 3),
(4, 'Research Presentation Certificate – Perceived Learning Outcomes Study', 'Davao del Norte State College – Institute of Computing', NULL, 'May', '2026', 'assets/images/certificates/1779678620_54414d50-e9de-420f-9e0e-5b274252ffbb.jpg', 'Research Presentation, Academic Research, Online Learning, Learning Outcomes, BSIT, Public Presentation, Communication Skills, Research Skills', 'Awarded a Certificate of Recognition for successfully presenting a research study during the Public Research Colloquium 2026, demonstrating skills in research analysis, communication, and presentation.', 0);

-- --------------------------------------------------------

--
-- Table structure for table `education`
--

CREATE TABLE `education` (
  `id` int(11) NOT NULL,
  `degree` varchar(255) NOT NULL,
  `institution` varchar(255) NOT NULL,
  `year` varchar(100) NOT NULL,
  `badge` varchar(100) DEFAULT NULL,
  `honors` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `education`
--

INSERT INTO `education` (`id`, `degree`, `institution`, `year`, `badge`, `honors`) VALUES
(1, 'Bachelor of Science in Information System', 'Davao Del Norte State College', '', 'Currently Enrolled', NULL),
(2, 'Humanities and Social Sciences', 'Sto. Tomas National High School', '2022 - 2023', NULL, 'With Honors');

-- --------------------------------------------------------

--
-- Table structure for table `experience`
--

CREATE TABLE `experience` (
  `id` int(11) NOT NULL,
  `role` varchar(255) NOT NULL,
  `duration` varchar(100) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `messages`
--

CREATE TABLE `messages` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read') DEFAULT 'unread',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `profile`
--

CREATE TABLE `profile` (
  `id` int(11) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `course` varchar(255) DEFAULT NULL,
  `year` varchar(50) DEFAULT NULL,
  `hero_title` varchar(255) NOT NULL,
  `hero_tagline` varchar(255) NOT NULL,
  `about_text` text NOT NULL,
  `career_objective` text NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `linkedin` varchar(255) NOT NULL,
  `github` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `profile`
--

INSERT INTO `profile` (`id`, `image`, `course`, `year`, `hero_title`, `hero_tagline`, `about_text`, `career_objective`, `email`, `phone`, `linkedin`, `github`) VALUES
(1, 'assets/images/1779681272_joseph.jpg', 'Bachelor of Science in Information Systems', '2nd Year', 'Joseph Renz Binondo', 'Developer., UI/UX Designer., Leader., IS Student.', 'Dedicated to enhancing technical, communication, and leadership skills while building clean, intuitive, and highly professional digital experiences.', 'Dedicated and motivated Information Systems student seeking opportunities to enhance technical, communication, and leadership skills while gaining professional experience in the IT industry.', 'josephrenz.binondo@yahoo.com', '09945866259', 'https://www.linkedin.com/in/josephrenz-binondo-388a75408/', 'https://github.com/josephrenzb-design');

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `url` varchar(255) DEFAULT NULL,
  `client` varchar(255) DEFAULT NULL,
  `project_date` varchar(100) DEFAULT NULL,
  `tech_stack` varchar(255) DEFAULT NULL,
  `image` text DEFAULT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`id`, `title`, `url`, `client`, `project_date`, `tech_stack`, `image`, `description`) VALUES
(1, 'Tricycle Rental System', '', '', '2026', '', '', 'Assisted in designing the prototype using Figma. Participated in extensive Project Planning and Presentation. Helped to organize system flow and interface architecture design.');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(255) NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`id`, `name`, `icon`, `description`) VALUES
(1, 'UI/UX Design', 'https://img.icons8.com/fluency/96/web-design.png', 'Creating intuitive interfaces and interactive prototypes using industry standard tools like Figma. Focused on delivering seamless user experiences.'),
(2, 'System Architecture', 'https://img.icons8.com/fluency/96/data-configuration.png', 'Participating in comprehensive project planning, logical documentation, and system flow organization to ensure scalable operations.'),
(3, 'Team Leadership', 'https://img.icons8.com/fluency/96/conference-call.png', 'Fostering effective communication, collaborative workflows, and leadership to guarantee project milestones are achieved efficiently.');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `level` int(11) DEFAULT 100,
  `icon` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`id`, `name`, `level`, `icon`) VALUES
(1, 'Teamwork and Collaboration', 100, 'https://img.icons8.com/fluency/96/group-task.png'),
(2, 'Leadership Skills', 100, 'https://img.icons8.com/fluency/96/manager.png'),
(3, 'Communication Skills', 90, 'https://img.icons8.com/fluency/96/communication.png'),
(4, 'Research and Documentation', 95, 'https://img.icons8.com/fluency/96/document.png'),
(5, 'Basic UI/UX Design', 90, 'https://img.icons8.com/fluency/96/web-design.png'),
(6, 'System Planning', 90, 'https://img.icons8.com/fluency/96/flow-chart.png'),
(7, 'Figma Prototyping', 95, 'https://img.icons8.com/color/96/figma--v1.png');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certificates`
--
ALTER TABLE `certificates`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `education`
--
ALTER TABLE `education`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `experience`
--
ALTER TABLE `experience`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `messages`
--
ALTER TABLE `messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `profile`
--
ALTER TABLE `profile`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `awards`
--
ALTER TABLE `awards`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `certificates`
--
ALTER TABLE `certificates`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `education`
--
ALTER TABLE `education`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `experience`
--
ALTER TABLE `experience`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `messages`
--
ALTER TABLE `messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profile`
--
ALTER TABLE `profile`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `skills`
--
ALTER TABLE `skills`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
