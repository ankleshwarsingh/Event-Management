-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 30, 2023 at 05:44 PM
-- Server version: 10.4.25-MariaDB
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `college minor project`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_registration`
--

CREATE TABLE `admin_registration` (
  `id` int(255) NOT NULL,
  `admin_username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin_registration`
--

INSERT INTO `admin_registration` (`id`, `admin_username`, `email`, `mobile`, `password`, `cpassword`) VALUES
(1, 'Singh Event Planner', 'eventplannersingh@gmail.com', '6387092485', '$2y$10$6xfOKSGCwgPMcKT/aQNGrOHM0nVz25kNpOsq6BA3HBHt9Ke.WoIXa', '$2y$10$b9.a7tZsb/PMm5rYNfjRuen4nfszK2QPg7VobhM9b33tilMwKST8S');

-- --------------------------------------------------------

--
-- Table structure for table `book_services`
--

CREATE TABLE `book_services` (
  `id` int(255) NOT NULL,
  `service_title` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `small_description` varchar(255) NOT NULL,
  `service_keywords` varchar(255) NOT NULL,
  `service_type` varchar(255) NOT NULL,
  `service_price` varchar(255) NOT NULL,
  `service_image1` varchar(255) NOT NULL,
  `service_image2` varchar(255) NOT NULL,
  `service_image3` varchar(255) NOT NULL,
  `date` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `book_services`
--

INSERT INTO `book_services` (`id`, `service_title`, `description`, `small_description`, `service_keywords`, `service_type`, `service_price`, `service_image1`, `service_image2`, `service_image3`, `date`) VALUES
(1, 'Photography', '100 Images with 2 album', '100 images with 2 images', 'photography, image, photo, video', '1', '10000', 'Part -1 .jpg', 'Part - 2.jpg', 'headdphone3.jpg', '2023-05-27 15:11:06.420302');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cat_id` int(255) NOT NULL,
  `cat_title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`cat_id`, `cat_title`) VALUES
(1, 'Photography'),
(2, 'Outfit'),
(3, 'Jewellery & Accessories'),
(4, 'Mehandi'),
(5, 'Wedding Card Design'),
(6, 'Wedding Photography'),
(7, 'Decor & Ideas'),
(8, 'Groom Wear'),
(9, 'Bridal Makeup & Hair');

-- --------------------------------------------------------

--
-- Table structure for table `client_detail`
--

CREATE TABLE `client_detail` (
  `id` int(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `number` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `zip` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `client_detail`
--

INSERT INTO `client_detail` (`id`, `name`, `email`, `number`, `address`, `city`, `zip`) VALUES
(1, 'Ankleshwar Singh', 'singhtenthouse001@gmail.com', '06387092485', 'Dumraila', 'Gorakhpur', '273212');

-- --------------------------------------------------------

--
-- Table structure for table `registration`
--

CREATE TABLE `registration` (
  `id` int(255) NOT NULL,
  `username` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `cpassword` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `username`, `email`, `mobile`, `password`, `cpassword`) VALUES
(1, 'Ankleshwar Singh', 'ankleshwarsingh485@gmail.com', '6387092485', '$2y$10$sKT.0JqV2gYifKHEjaHrU./KM5p4.fEFyBtixSIHRvAeHgCDqUC0.', '$2y$10$astNMD2AviVicW6F/Z88zOIFcFqdoP.VXU/cFRmazn43fb/tFTDgK'),
(2, 'Singh Event Planner', 'eventplannersingh@gmail.com', '8506820025', '$2y$10$pQrfPx4x5TU1vWpHRGhWNeYG3RySUuowJSvBUbiowMKy2wMpStsey', '$2y$10$jKDpwwRIxIIDieU9LdptBepZ8N9KV1c52gj6OVoOaPUxvgx8Czb3G'),
(3, 'Deepak Kumar', 'dk88536312@gmail.com', '8853631282', '$2y$10$.UdOj9JXth0X.UKdjuvizOsNk/SvrphxbBew8N5dat.rTJKPA6TWy', '$2y$10$Xxvudb4tAKR3DDDVj0R52.DbSL797JLsnAe0CSXiVUeiIBnc2V6cC');

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_id` int(255) NOT NULL,
  `service_title` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_id`, `service_title`) VALUES
(1, 'Wedding Photography'),
(2, 'Catering'),
(3, 'Decoration'),
(4, 'Invitation Card'),
(5, 'Venues'),
(6, 'Music, Band & Dj'),
(7, 'Pandit ji'),
(8, 'Transport'),
(9, 'Tour Packages'),
(10, 'Dancers'),
(11, 'Tent House'),
(12, 'Wedding Cake'),
(13, 'Event Anchor'),
(14, 'Jaimala Theme Decoration'),
(15, 'Led Screen On Rent'),
(16, 'Theme Party'),
(17, 'Birthday Party'),
(18, 'Corporate Event'),
(19, 'Makeup Artist'),
(20, 'Bridal Jewellery On Rent'),
(21, 'Food'),
(22, 'Groom Wear'),
(23, 'Mehandi'),
(24, 'Planning And Decor'),
(25, 'Pre Wedding Shoot');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_registration`
--
ALTER TABLE `admin_registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `book_services`
--
ALTER TABLE `book_services`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cat_id`);

--
-- Indexes for table `client_detail`
--
ALTER TABLE `client_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `registration`
--
ALTER TABLE `registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `services`
--
ALTER TABLE `services`
  ADD PRIMARY KEY (`service_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_registration`
--
ALTER TABLE `admin_registration`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `book_services`
--
ALTER TABLE `book_services`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `client_detail`
--
ALTER TABLE `client_detail`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
