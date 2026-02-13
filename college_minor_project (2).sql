-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 17, 2024 at 07:31 AM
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
-- Table structure for table `all_bookings`
--

CREATE TABLE `all_bookings` (
  `Order_id` int(100) NOT NULL,
  `Full_Name` text NOT NULL,
  `Phone_No` bigint(100) NOT NULL,
  `Address` varchar(100) NOT NULL,
  `Event_Date` varchar(100) NOT NULL,
  `Pay_Mode` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `all_bookings`
--

INSERT INTO `all_bookings` (`Order_id`, `Full_Name`, `Phone_No`, `Address`, `Event_Date`, `Pay_Mode`) VALUES
(1, 'Satyam Singh', 6387092485, 'Dumraila, Khajani, Gorakhpur', '2023-06-08', 'COD'),
(2, 'Nitish Mishra', 6387092485, 'Dumraila, Khajani, Gorakhpur', '2023-06-29', 'COD'),
(7, 'Nitesh Chaudhary', 7052644002, 'Basti', '2023-08-21', 'COD'),
(9, 'Ankleshwar Singh', 6387092485, 'Dumraila, Khajani, Gorakhpur', '2023-09-28', 'COD');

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
  `service_discount` int(50) NOT NULL,
  `service_image1` varchar(255) NOT NULL,
  `service_image2` varchar(255) NOT NULL,
  `service_image3` varchar(255) NOT NULL,
  `date` timestamp(6) NOT NULL DEFAULT current_timestamp(6) ON UPDATE current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `book_services`
--

INSERT INTO `book_services` (`id`, `service_title`, `description`, `small_description`, `service_keywords`, `service_type`, `service_price`, `service_discount`, `service_image1`, `service_image2`, `service_image3`, `date`) VALUES
(18, 'Dj And Music System', 'Party Sound Setup with 4 top and 2 dual spearker bass with stage and light', 'Party Sound Setup with 4 top and 2 dual spearker bass with stage and light', 'DJ, Sound, Music', '6', '2000', 12, 'sound setup.jpg', 'sound setup2.jpg', 'sound setup 3.jpg', '2023-08-01 22:17:21.317638'),
(19, 'Pre Wedding Photography', 'In This Plan we can provide photography and video shoot only for pre wedding', 'In This Plan we can provide photography and video shoot only for pre wedding', 'pre-wedding, wedding, photography, videography', '25', '15000', 15, 'pre-wedding1.jpg', 'pre-wedding2.jpeg', 'pre-wedding3.jpg', '2023-08-01 23:18:47.785903'),
(21, 'Guest Invitation Cards', 'Make your guests feel that extra special using these stunning invitation card', 'Make your guests feel that extra special using these stunning invitation card designs for any event', 'Weeding Cards, ivitation cards', '4', '18', 20, 'invetation card image.jpg', 'invetation card image 2.jpg', 'invetation card image.jpg', '2023-08-01 22:51:54.181968'),
(22, 'Groom\'s Car Fortuner', 'All our vehicles are regularly cleaned and sanitised for your safer and hygienic ride', 'All our vehicles are regularly cleaned and sanitised for your safer and hygienic ride', 'Groom car, doolha car, wedding car', '8', '10000', 10, 'wedding cars 1.jpg', 'wedding cars 2.jpg', 'wedding car 3.jpg', '2023-08-01 23:59:26.795530'),
(23, 'Wedding Decoration', 'All the decoration in the wedding done by us.', 'All the decoration in the wedding done by us.', 'wedding decoration, decoration', '3', '60000', 8, 'wedding stage.jpg', 'ground.jpg', 'wedding gate.jpg', '2023-08-01 23:10:46.698275'),
(24, 'Wedding Cake', 'Multi-tiered masterpiece, delectable taste, unforgettable centerpiece.', 'Exquisite, multi-tiered masterpiece, delectable taste, unforgettable centerpiece.', 'Bride and Groom Wedding Cakes, cake, wedding cake', '12', '1500', 10, 'wedding cake.jpg', 'wedding cake 2.jpg', 'wedding cake 3.jpg', '2023-08-02 00:36:41.623628'),
(25, 'Wedding Photography', 'All the decoration in the wedding done by us.', 'All the decoration in the wedding done by us.', 'wedding photography', '1', '25000', 18, 'wphotography.jpg', 'wphotography2.jpg', 'wphotography3.png', '2023-08-01 23:53:13.866037'),
(26, 'Birthday Theme Decoration', 'Vibrant balloons, joyous ambiance; a perfect celebration to cherish forever.', 'Vibrant balloons, glittering banners, cake centerpiece, joyous festivities, unforgettable celebration.', 'birthday decoration', '17', '12000', 10, 'btheme.jpg', 'btheme2.jpg', 'btheme 3.jpg', '2023-08-02 00:08:19.444131');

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
(9, 'Bridal Makeup & Hair'),
(10, 'cakes'),
(11, 'Music And DJ'),
(12, 'Transport'),
(13, 'Gate'),
(14, 'Decoration'),
(15, 'Birthday'),
(16, '');

-- --------------------------------------------------------

--
-- Table structure for table `client_data`
--
-- Error reading structure for table college minor project.client_data: #1932 - Table &#039;college minor project.client_data&#039; doesn&#039;t exist in engine
-- Error reading data for table college minor project.client_data: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `college minor project`.`client_data`&#039; at line 1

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
-- Table structure for table `client_query`
--
-- Error reading structure for table college minor project.client_query: #1932 - Table &#039;college minor project.client_query&#039; doesn&#039;t exist in engine
-- Error reading data for table college minor project.client_query: #1064 - You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near &#039;FROM `college minor project`.`client_query`&#039; at line 1

-- --------------------------------------------------------

--
-- Table structure for table `insert_image`
--

CREATE TABLE `insert_image` (
  `id` int(50) NOT NULL,
  `image_cat` varchar(50) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `insert_image`
--

INSERT INTO `insert_image` (`id`, `image_cat`, `image`) VALUES
(59, 'Groom Wear', 'ansh kirti.jpeg'),
(60, 'Groom Wear', 'ashwani shalu.jpeg'),
(61, 'Groom Wear', 'abhay pinkey.jpeg'),
(62, 'Groom Wear', 'harsh shreya.jpeg'),
(65, 'Wedding Photography', 'wphotography3.png'),
(66, 'Wedding Photography', 'wphotography2.jpg'),
(67, 'Wedding Photography', 'wphotography.jpg'),
(68, 'cakes', 'wedding cake 3.jpg'),
(71, 'Decoration', 'wedding stage.jpg'),
(72, 'Decoration', 'ground.jpg'),
(73, 'Decoration', 'wedding gate.jpg'),
(74, 'Transport', 'wedding car 3.jpg'),
(75, 'Transport', 'wedding cars 2.jpg'),
(76, 'Transport', 'wedding cars 1.jpg'),
(77, 'Wedding Card Design', 'invetation card image 2.jpg'),
(79, 'Photography', 'pre-wedding3.jpg'),
(80, 'Wedding Photography', 'pre-wedding1.jpg'),
(83, 'Music And DJ', 'sound setup2.jpg'),
(84, 'Music And DJ', 'sound setup.jpg'),
(85, 'Transport', 'pexels-pixabay-358189.jpg');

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
  `cpassword` varchar(255) NOT NULL,
  `image` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `registration`
--

INSERT INTO `registration` (`id`, `username`, `email`, `mobile`, `password`, `cpassword`, `image`) VALUES
(1, 'Ankleshwar Singh', 'ankleshwarsingh485@gmail.com', '6387092485', '$2y$10$sKT.0JqV2gYifKHEjaHrU./KM5p4.fEFyBtixSIHRvAeHgCDqUC0.', '$2y$10$astNMD2AviVicW6F/Z88zOIFcFqdoP.VXU/cFRmazn43fb/tFTDgK', NULL),
(2, 'Singh Event Planner', 'eventplannersingh@gmail.com', '8506820025', '$2y$10$pQrfPx4x5TU1vWpHRGhWNeYG3RySUuowJSvBUbiowMKy2wMpStsey', '$2y$10$jKDpwwRIxIIDieU9LdptBepZ8N9KV1c52gj6OVoOaPUxvgx8Czb3G', NULL),
(3, 'Deepak Kumar', 'dk88536312@gmail.com', '8853631282', '$2y$10$.UdOj9JXth0X.UKdjuvizOsNk/SvrphxbBew8N5dat.rTJKPA6TWy', '$2y$10$Xxvudb4tAKR3DDDVj0R52.DbSL797JLsnAe0CSXiVUeiIBnc2V6cC', NULL),
(4, 'Ankleshwar Singh', 'singhtenthouse001@gmail.com', '8506820025', '$2y$10$em7eJRdCucYSJFJTagbRd.FaJJWTLIc6Voc.4VZQPbmbTn37pOSpi', '$2y$10$VsjiYMogGSWSWVezsi5a2O0LSFvmBUrvoa1Hz3NG3kGCjM01UWP0y', NULL);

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
(24, 'Planning And Decor');

-- --------------------------------------------------------

--
-- Table structure for table `testomonial`
--

CREATE TABLE `testomonial` (
  `id` int(50) NOT NULL,
  `groom_name` varchar(50) NOT NULL,
  `bride_name` varchar(50) NOT NULL,
  `image` varchar(255) NOT NULL,
  `detail` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `testomonial`
--

INSERT INTO `testomonial` (`id`, `groom_name`, `bride_name`, `image`, `detail`) VALUES
(10, 'Shivam', 'shweta', 'ansh kirti.jpeg', 'Our wedding was an absolute dream come true, thanks to our incredible wedding planner. They brought our vision to life flawlessly, from the breathtaking décor to the seamless coordination. Their attention to detail and professionalism made our special day'),
(11, 'Harsh', 'Anshika', 'harsh shreya.jpeg', 'The wedding planner made our dream day come true! From start to finish, their expertise, attention to detail, and seamless coordination made our wedding a perfect, stress-free celebration. Highly recommended!\"'),
(12, 'Abhay', 'Deepika', 'abhay pinkey.jpeg', 'The wedding planner was exceptional! They meticulously organized every detail, from stunning décor to flawless coordination. Our special day was magical and stress-free, all thanks to their expertise. Grateful!'),
(13, 'Ansh', 'Jyoti', 'ashwani shalu.jpeg', 'The wedding planner exceeded our expectations! From elegant décor to flawless coordination, they made our dream wedding a reality. Highly recommend their expertise and professionalism. Perfect day, thanks to them!');

-- --------------------------------------------------------

--
-- Table structure for table `user_orders`
--

CREATE TABLE `user_orders` (
  `Order_id` int(100) NOT NULL,
  `Service_Name` varchar(100) NOT NULL,
  `Price` int(100) NOT NULL,
  `Quantity` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `user_orders`
--

INSERT INTO `user_orders` (`Order_id`, `Service_Name`, `Price`, `Quantity`) VALUES
(41, 'Photography', 10000, 2),
(41, 'Catering', 30000, 7),
(1, 'Photography', 10000, 1),
(1, 'Catering', 30000, 2),
(2, 'Event Management', 20000, 1),
(3, 'Catering', 30000, 2),
(4, 'Event Management', 20000, 4),
(5, 'Tent House', 20000, 1),
(6, 'Groom\'s Car Fortuner', 10000, 1),
(7, 'Birthday Theme Decoration', 12000, 1),
(8, 'Wedding Cake', 1500, 3),
(9, 'Wedding Cake', 1500, 1),
(10, 'Wedding Cake', 1500, 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_registration`
--
ALTER TABLE `admin_registration`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `all_bookings`
--
ALTER TABLE `all_bookings`
  ADD PRIMARY KEY (`Order_id`);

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
-- Indexes for table `insert_image`
--
ALTER TABLE `insert_image`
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
-- Indexes for table `testomonial`
--
ALTER TABLE `testomonial`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_registration`
--
ALTER TABLE `admin_registration`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `all_bookings`
--
ALTER TABLE `all_bookings`
  MODIFY `Order_id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `book_services`
--
ALTER TABLE `book_services`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cat_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `client_detail`
--
ALTER TABLE `client_detail`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `insert_image`
--
ALTER TABLE `insert_image`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=86;

--
-- AUTO_INCREMENT for table `registration`
--
ALTER TABLE `registration`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `services`
--
ALTER TABLE `services`
  MODIFY `service_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `testomonial`
--
ALTER TABLE `testomonial`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
