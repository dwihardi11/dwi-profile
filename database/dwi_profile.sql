-- Database: dwi_profile
-- PHP Native MVC Personal Profile Website

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+07:00";

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`username`, `password`, `email`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin@dwi-hardiansyah.com');
-- Default password: password

-- --------------------------------------------------------

--
-- Table structure for table `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `description` text NOT NULL,
  `category` varchar(100) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `technologies` varchar(255) DEFAULT NULL,
  `project_url` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `projects`
--

INSERT INTO `projects` (`title`, `description`, `category`, `technologies`, `project_url`, `status`) VALUES
('E-Commerce Platform', 'Platform e-commerce modern dengan fitur shopping cart, payment gateway, dan manajemen inventory.', 'Web Application', 'PHP, MySQL, Bootstrap 5, jQuery', 'https://example.com', 'active'),
('Sistem Informasi Manajemen', 'Sistem informasi untuk manajemen data perusahaan dengan dashboard analitik.', 'Web Application', 'PHP Native, MySQL, Chart.js', 'https://example.com', 'active'),
('Aplikasi Mobile Android', 'Aplikasi mobile untuk monitoring dan tracking kegiatan sehari-hari.', 'Mobile Application', 'Java, Android Studio, Firebase', 'https://play.google.com', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `skills`
--

CREATE TABLE `skills` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` enum('backend','frontend','database','tools','soft_skill') NOT NULL,
  `proficiency` int(11) NOT NULL DEFAULT 0 COMMENT 'Percentage 0-100',
  `icon` varchar(50) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `skills`
--

INSERT INTO `skills` (`name`, `category`, `proficiency`, `icon`, `status`) VALUES
('PHP', 'backend', 90, 'bi bi-file-code', 'active'),
('MySQL', 'database', 85, 'bi bi-database', 'active'),
('JavaScript', 'frontend', 80, 'bi bi-filetype-js', 'active'),
('Bootstrap 5', 'frontend', 90, 'bi bi-bootstrap', 'active'),
('HTML5 & CSS3', 'frontend', 95, 'bi bi-filetype-html', 'active'),
('Git & GitHub', 'tools', 85, 'bi bi-git', 'active'),
('Problem Solving', 'soft_skill', 90, 'bi bi-lightbulb', 'active'),
('Teamwork', 'soft_skill', 88, 'bi bi-people', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` enum('new','read','replied') DEFAULT 'new',
  `created_at` timestamp DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Indexes for dumped tables
--

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `skills`
--
ALTER TABLE `skills`
  ADD KEY `idx_category` (`category`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD KEY `idx_status` (`status`),
  ADD KEY `idx_created_at` (`created_at`);
