-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Dec 01, 2026 at 07:13 AM
-- Server version: 10.4.28-MariaDB
-- PHP Version: 8.2.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `myblog`
--

-- --------------------------------------------------------

--
-- Table structure for table `entries`
--

CREATE TABLE `entries` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(100) NOT NULL,
  `entry` text NOT NULL,
  `date_entered` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `entries`
--

INSERT INTO `entries` (`id`, `title`, `entry`, `date_entered`) VALUES
(1, 'Octopuses Have Three Hearts', 'An octopus has three hearts that keep blood flowing through its body. Two hearts pump blood to the gills, while the third heart pumps it to the rest of the body. When an octopus swims, the heart that delivers blood to the body actually stops beating.', '2026-12-01 06:13:09'),
(2, 'Honey Never Spoils', 'Natural honey can last for thousands of years without going bad. Archaeologists have found pots of honey in ancient Egyptian tombs that are over 3,000 years old and still completely safe to eat.', '2026-12-01 06:13:09'),
(3, 'Bananas Are Technically Berries', 'In botanical terms, a banana is classified as a berry because it develops from a single flower with one ovary. Surprisingly, strawberries and raspberries do not meet this botanical definition and are considered aggregate accessory fruits instead.', '2026-12-01 06:13:09'),
(4, 'A Day on Venus Is Longer Than Its Year', 'Venus rotates on its axis very slowly compared to how fast it orbits the Sun. It takes Venus about 243 Earth days to complete one full rotation, while it takes only 225 Earth days to travel all the way around the Sun.', '2026-12-01 06:13:09'),
(5, 'Wombats Produce Cube-Shaped Poop', 'Wombats are the only known animals in the world that produce cube-shaped droppings. The flat sides prevent the droppings from rolling away, which helps wombats mark their territory effectively.', '2026-12-01 06:13:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `entries`
--
ALTER TABLE `entries`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `entries`
--
ALTER TABLE `entries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
