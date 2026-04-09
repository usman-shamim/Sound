-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 08, 2025 at 04:49 PM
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
-- Database: `entertainment_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `category_id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `category_type` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`category_id`, `category_name`, `category_type`, `description`, `created_at`) VALUES
(1, 'year', 'year', NULL, '2025-12-08 15:42:57');

-- --------------------------------------------------------

--
-- Table structure for table `music`
--

CREATE TABLE `music` (
  `music_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `artist` varchar(100) DEFAULT NULL,
  `album` varchar(100) DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `language` varchar(50) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `music`
--

INSERT INTO `music` (`music_id`, `title`, `description`, `artist`, `album`, `year`, `genre`, `language`, `file_path`, `image_path`, `created_at`) VALUES
(1, 'water on ealk', 'Song: NCT, Southby, Emily J - Walk On Water\r\nMusic provided by NoCopyrightSounds\r\nFree Download/Stream: http://ncs.io/walkonwater\r\nWatch: http://ncs.lnk.to/walkonwaterAT/youtube', 'NCT, Southby, Emily J', 'NCT, Southby, Emily J', '0000', 'Hip-Hop', 'English', 'music_1764772433_NCT, Southby, Emily J - Walk On Water [NCS Release].mp3', 'cover_1764772433_cover_1764574279_cover1.png', '2025-12-03 14:33:53'),
(2, 'stuckinmyhead!', 'Song: Youth - Stuck in my head\r\nMusic provided by NoCopyrightSounds\r\nFree Download/Stream: http://ncs.io/stuckinmyhead\r\nWatch: http://ncs.lnk.to/stuckinmyheadAT/youtube', 'youth®', 'stuckinmyhead! youth®', '2025', 'Hip-Hop', 'English', 'music_1765203966_youth® - stuckinmyhead! [NCS Release].mp3', 'cover_1765203966_stuck-in-my-head-1749772860-1dIbu6YpK5.jpg', '2025-12-08 14:26:06'),
(3, 'harinezumi ', 'Song: waera - harinezumi\r\nMusic provided by NoCopyrightSounds\r\nFree Download/Stream: http://ncs.io/harinezumi\r\nWatch: http://ncs.lnk.to/harinezumiAT/youtube', 'waera', 'harinezumi waera', '2024', 'Classical', 'French', 'music_1765204164_waera - harinezumi [NCS Release].mp3', 'cover_1765204164_harinezumi-1739530852-Mddq9ATw1T.jpg', '2025-12-08 14:29:24'),
(4, 'FAVELA', 'Song: MXZI, Deno - FAVELA\r\nMusic provided by NoCopyrightSounds\r\nFree Download/Stream: http://ncs.io/FAVELA\r\nWatch: http://ncs.lnk.to/FAVELAAT/youtube', 'MXZI, Deno', 'FAVELA MXZI, Deno', '2025', 'Rock', 'Spanish', 'music_1765204360_MXZI, Deno - FAVELA [NCS Release].mp3', 'cover_1765204360_FAVELA.jfif', '2025-12-08 14:32:40'),
(5, 'HIGH GRADE', 'Song: FUZION & NICCHE - HIGH GRADE\r\nMusic provided by NoCopyrightSounds\r\nFree Download/Stream: http://ncs.io/highgrade\r\nWatch: http://ncs.lnk.to/highgradeAT/youtube', 'FUZION, NICCHE', 'HIGH GRADE FUZION, NICCHE', '0000', 'Hip-Hop', 'Spanish', 'music_1765204515_FUZION, NICCHE - HIGH GRADE [NCS Release].mp3', 'cover_1765204515_high-grade-1762390865-v8QgaUs9Nv.png', '2025-12-08 14:35:15'),
(7, 'HEARTBREAK', 'GOOD SONG FOR THIS TIME', 'talha anjum', 'HEARTBREAK', '2025', 'Rock', 'Urdu', 'music_1765208527_Ailow - Godless [NCS Release].mp3', 'cover_1765208527_artwork-440x440.jpg', '2025-12-08 15:42:07');

-- --------------------------------------------------------

--
-- Table structure for table `music_reviews`
--

CREATE TABLE `music_reviews` (
  `id` int(11) NOT NULL,
  `music_id` int(11) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `music_reviews`
--

INSERT INTO `music_reviews` (`id`, `music_id`, `user_email`, `rating`, `review`, `created_at`) VALUES
(1, 1, 'admin@gmail.com', 4, 'good song', '2025-12-03 14:36:48'),
(2, 1, 'talal@gmail.com', 5, 'very good song', '2025-12-03 14:37:56'),
(3, 2, 'admin@gmail.com', 5, 'good\r\n', '2025-12-08 14:26:38'),
(4, 5, 'talal@gmail.com', 4, 'GOOD SONG', '2025-12-08 15:39:17');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `address` varchar(255) DEFAULT NULL,
  `phone` varchar(15) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `fullname`, `address`, `phone`, `email`, `password`, `role`, `created_at`) VALUES
(1, 'Admin User', 'Admin Address', '03001234567', 'admin@gmail.com', '12345', 'admin', '2025-12-03 14:31:13');

-- --------------------------------------------------------

--
-- Table structure for table `videos`
--

CREATE TABLE `videos` (
  `video_id` int(11) NOT NULL,
  `title` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `artist` varchar(100) DEFAULT NULL,
  `album` varchar(100) DEFAULT NULL,
  `year` year(4) DEFAULT NULL,
  `genre` varchar(50) DEFAULT NULL,
  `language` varchar(50) DEFAULT NULL,
  `file_path` varchar(255) DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `videos`
--

INSERT INTO `videos` (`video_id`, `title`, `description`, `artist`, `album`, `year`, `genre`, `language`, `file_path`, `image_path`, `created_at`) VALUES
(2, 'motu patlu', 'Meet the whiz kid Shiva, who lives in a city named Vedas. Watch him fight the villains who are out to damage the city on his super bike that can fly as well as float on water. Together with his three friends and pet dog they are indomitable.', 'motu patlu', ' Motu Patlu TV Show 2025 Hindi', '2024', 'Other', 'Hindi', 'https://youtu.be/bU3FVj26OEA?si=P0zg5nct9hVnSsMV', 'thumb_1764944069_1733998017300-i.webp', '2025-12-05 14:14:29'),
(3, ' JUNGLE KI DUNIYA | Special Mega Episode | Jungle Book', 'Power Kids is the destination for world-class shows, games, contests, merchandise, and a whole lot of fun stuff! Watch some of the most exciting shows like Charlie Chaplin, Jungle Book, Robin Hood, Peter Pan, and many many more! Power Kids is undoubtedly the most exciting destination online!.', ' Jungle Book', ' PowerKids TV', '2023', 'Other', 'Hindi', 'https://youtu.be/yxtaBIp5CLA?si=2SL8YUha91R7lcw1', 'thumb_1765204879_jungle book.jpg', '2025-12-08 14:41:19'),
(4, ' हिंदी Oggy and the Cockroachesfor Kids', 'Christmas Eve at the North Pole, where the toy factory is busier than ever. The penguins are working round the clock. Disguised as a penguin, the roaches kidnap Santa Claus! \r\n', 'ogyy CARTOON', 'Oggy urdu', '2023', 'Other', 'Urdu', 'https://youtu.be/Lupc_Oddhko?si=uME9eiBhystJ2wW_', 'thumb_1765205050_oggyy.png', '2025-12-08 14:44:10'),
(5, ' Web Developer Roadmap (2025) -', 'Latest Udemy Web dev Course With Certificate', ' CodeWithHarry', ' CodeWithHarry', '2023', 'Other', 'Hindi', 'https://youtu.be/X8BYu3dMKf0?si=d0yI4-8a2Yr2VwL5', 'thumb_1765205235_code with harry.jpg', '2025-12-08 14:47:15'),
(6, ' Exams Ki Tayyari', 'Thank you so much for waiting. Here is a comedy sketch on Exams Ki Tayyari and I\'m hopeful all the Sharum Ki Sketchbook family will relate to the different exams ki tayari k lafray discussed in this video. ', ' Sharum Ki Sketchbook', ' Sharum Ki Sketchbook', '2022', 'Classical', 'Urdu', 'https://youtu.be/0M77qteu3L0?si=HgNqJlIFV2mdY4Xz', 'thumb_1765205353_hq720.jpg', '2025-12-08 14:49:13');

-- --------------------------------------------------------

--
-- Table structure for table `video_reviews`
--

CREATE TABLE `video_reviews` (
  `id` int(11) NOT NULL,
  `video_id` int(11) NOT NULL,
  `user_email` varchar(255) NOT NULL,
  `rating` int(11) NOT NULL,
  `review` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `video_reviews`
--

INSERT INTO `video_reviews` (`id`, `video_id`, `user_email`, `rating`, `review`, `created_at`) VALUES
(3, 2, 'admin@gmail.com', 5, 'good', '2025-12-05 14:14:48'),
(4, 6, 'talal@gmail.com', 5, 'good', '2025-12-08 15:13:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `music`
--
ALTER TABLE `music`
  ADD PRIMARY KEY (`music_id`);

--
-- Indexes for table `music_reviews`
--
ALTER TABLE `music_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `music_id` (`music_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `email_unique` (`email`);

--
-- Indexes for table `videos`
--
ALTER TABLE `videos`
  ADD PRIMARY KEY (`video_id`);

--
-- Indexes for table `video_reviews`
--
ALTER TABLE `video_reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `video_id` (`video_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `category_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `music`
--
ALTER TABLE `music`
  MODIFY `music_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `music_reviews`
--
ALTER TABLE `music_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `videos`
--
ALTER TABLE `videos`
  MODIFY `video_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `video_reviews`
--
ALTER TABLE `video_reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `music_reviews`
--
ALTER TABLE `music_reviews`
  ADD CONSTRAINT `music_reviews_ibfk_1` FOREIGN KEY (`music_id`) REFERENCES `music` (`music_id`) ON DELETE CASCADE;

--
-- Constraints for table `video_reviews`
--
ALTER TABLE `video_reviews`
  ADD CONSTRAINT `video_reviews_ibfk_1` FOREIGN KEY (`video_id`) REFERENCES `videos` (`video_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
