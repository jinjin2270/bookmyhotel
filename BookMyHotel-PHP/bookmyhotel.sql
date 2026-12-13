-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 23, 2026 at 05:37 PM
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
-- Database: `bookmyhotel`
--

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(200) DEFAULT NULL,
  `message` text NOT NULL,
  `status` enum('unread','read','replied') DEFAULT 'unread',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `subject`, `message`, `status`, `created_at`, `updated_at`, `user_id`) VALUES
(1, 'Contact Test', 'CTest@gmail.com', 'Testing ', 'Can you see the message?', 'read', '2026-08-10 02:02:41', '2026-08-10 02:31:33', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `hotels`
--

CREATE TABLE `hotels` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `city` varchar(50) DEFAULT NULL,
  `country` varchar(50) DEFAULT NULL,
  `star_rating` tinyint(4) DEFAULT 5,
  `facilities` text DEFAULT NULL,
  `check_in_time` varchar(20) DEFAULT '3:00 PM',
  `check_out_time` varchar(20) DEFAULT '12:00 PM',
  `phone_number` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `website` varchar(100) DEFAULT NULL,
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image` varchar(255) DEFAULT NULL,
  `cancellation_policy` text DEFAULT NULL,
  `refund_policy` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `hotels`
--

INSERT INTO `hotels` (`id`, `name`, `description`, `address`, `city`, `country`, `star_rating`, `facilities`, `check_in_time`, `check_out_time`, `phone_number`, `email`, `website`, `latitude`, `longitude`, `status`, `created_at`, `updated_at`, `image`, `cancellation_policy`, `refund_policy`) VALUES
(1, 'The Marriott Dubai', 'Experience luxury and comfort at The Marriott Dubai. Our hotel offers stunning views of the city skyline, world-class dining, and exceptional service. Perfect for both business and leisure travelers.', 'Sheikh Zayed Road', 'Dubai', 'UAE', 5, '[\"Free WiFi\",\"Swimming Pool\",\"Spa\",\"Restaurant\",\"Bar\",\"Fitness Center\",\"Pet Friendly\"]', '3:00 PM', '12:00 PM', '+971-4-123-4567', 'info@marriott-dubai.com', NULL, 25.2048000, 55.2708000, 'active', '2026-08-08 15:14:51', '2026-08-10 00:23:37', 'marriott.jpg', 'Free cancellation up to 48 hours before check-in. Cancellations within 48 hours will be charged 50% of the total amount.', 'Refunds will be processed within 5-7 business days after cancellation confirmation.'),
(2, 'Hilton Singapore', 'Located in the heart of Singapore, Hilton offers luxurious accommodations with panoramic city views. Enjoy our rooftop pool, award-winning restaurants, and exceptional service.', '333 Orchard Road', 'Singapore', 'Singapore', 5, '[\"Free WiFi\",\"Rooftop Pool\",\"Spa\",\"Restaurant\",\"Bar\",\"Fitness Center\",\"Business Center\"]', '3:00 PM', '12:00 PM', '+65-6737-4411', 'info@hilton-singapore.com', NULL, 1.3048000, 103.8318000, 'active', '2026-08-08 15:14:51', '2026-08-10 00:23:37', 'hilton.jpg', 'Free cancellation up to 48 hours before check-in. Cancellations within 48 hours will be charged 50% of the total amount.', 'Refunds will be processed within 5-7 business days after cancellation confirmation.'),
(3, 'Hyatt Tokyo', 'Discover the perfect blend of traditional Japanese hospitality and modern luxury at Hyatt Tokyo. Located in the vibrant Shinjuku district with easy access to all attractions.', '2-7-2 Nishi-Shinjuku', 'Tokyo', 'Japan', 5, '[\"Free WiFi\",\"Swimming Pool\",\"Hot Springs\",\"Restaurant\",\"Bar\",\"Fitness Center\"]', '3:00 PM', '11:00 AM', '+81-3-5322-1234', 'info@hyatt-tokyo.com', NULL, 35.6895000, 139.6917000, 'active', '2026-08-08 15:14:51', '2026-08-10 00:23:37', 'hyatt.jpg', 'Free cancellation up to 48 hours before check-in. Cancellations within 48 hours will be charged 50% of the total amount.', 'Refunds will be processed within 5-7 business days after cancellation confirmation.'),
(4, 'Four Seasons London', 'Experience timeless elegance at Four Seasons London. Located in the prestigious Mayfair district, offering exceptional service and world-class amenities.', 'Hamilton Place, Park Lane', 'London', 'United Kingdom', 5, '[\"Free WiFi\",\"  Indoor Pool\",\"  Spa\",\"  Michelin Restaurant\",\"  Bar\",\"  Fitness Center\",\"  Concierge\"]', '3:00 PM', '12:00 PM', '+44-20-7499-0888', 'info@fourseasons-london.com', '', NULL, NULL, 'active', '2026-08-08 15:14:51', '2026-08-10 01:44:41', 'four-seasons.jpg', 'Free cancellation up to 48 hours before check-in. Cancellations within 48 hours will be charged 50% of the total amount.', 'Refunds will be processed within 5-7 business days after cancellation confirmation.'),
(6, 'The Ritz-Carlton Paris', 'Experience unparalleled luxury at The Ritz-Carlton Paris. Located in the heart of Paris, our hotel offers stunning views of the Eiffel Tower, world-class dining, and exceptional service.', '15 Place Vendôme', 'Paris', 'France', 5, '[\"Free WiFi\",\"Swimming Pool\",\"Spa\",\"Michelin Restaurant\",\"Bar\",\"Fitness Center\",\"Concierge\",\"Rooftop Terrace\"]', '3:00 PM', '12:00 PM', '+33-1-43-16-30-30', 'info@ritz-paris.com', NULL, NULL, NULL, 'active', '2026-08-23 21:21:15', '2026-08-23 21:21:15', 'ritz-paris.jpg', 'Free cancellation up to 72 hours before check-in. Cancellations within 72 hours will be charged 100% of the total amount.', 'Refunds will be processed within 7-10 business days after cancellation confirmation.'),
(7, 'Mandarin Oriental Bangkok', 'The Mandarin Oriental Bangkok is a legendary hotel on the banks of the Chao Phraya River. Offering timeless elegance, exceptional Thai hospitality, and world-class amenities.', '48 Oriental Avenue', 'Bangkok', 'Thailand', 5, '[\"Free WiFi\",\"River View Pool\",\"Spa\",\"Fine Dining\",\"Bar\",\"Fitness Center\",\"Private Boat Service\",\"Tennis Court\"]', '2:00 PM', '12:00 PM', '+66-2-659-9000', 'info@mandarin-bangkok.com', NULL, NULL, NULL, 'active', '2026-08-23 21:21:15', '2026-08-23 21:21:15', 'mandarin-bangkok.jpg', 'Free cancellation up to 48 hours before check-in. Cancellations within 48 hours will be charged 50% of the total amount.', 'Refunds will be processed within 5-7 business days after cancellation confirmation.'),
(8, 'The Peninsula Hong Kong', 'The Peninsula Hong Kong is a luxurious hotel that has been an icon of elegance and sophistication since 1928. Located in Tsim Sha Tsui with breathtaking views of Victoria Harbour.', 'Salisbury Road, Tsim Sha Tsui', 'Hong Kong', 'Hong Kong', 5, '[\"Free WiFi\",\"Indoor Pool\",\"Spa\",\"Michelin Restaurant\",\"Bar\",\"Fitness Center\",\"Helipad\",\"Rooftop Garden\"]', '3:00 PM', '12:00 PM', '+852-2920-2888', 'info@peninsula-hk.com', NULL, NULL, NULL, 'active', '2026-08-23 21:21:15', '2026-08-23 21:21:15', 'peninsula-hk.jpg', 'Free cancellation up to 48 hours before check-in. Cancellations within 48 hours will be charged 50% of the total amount.', 'Refunds will be processed within 5-7 business days after cancellation confirmation.'),
(9, 'The Savoy London', 'The Savoy is one of London\'s most iconic hotels, located in the heart of the city overlooking the River Thames. Combining Edwardian elegance with Art Deco style.', 'Strand', 'London', 'United Kingdom', 5, '[\"Free WiFi\",\"Indoor Pool\",\"Spa\",\"Michelin Restaurant\",\"Bar\",\"Fitness Center\",\"Afternoon Tea Service\"]', '3:00 PM', '12:00 PM', '+44-20-7836-4343', 'info@savoy-london.com', NULL, NULL, NULL, 'active', '2026-08-23 21:21:15', '2026-08-23 21:21:15', 'savoy-london.jpg', 'Free cancellation up to 72 hours before check-in. Cancellations within 72 hours will be charged 100% of the total amount.', 'Refunds will be processed within 7-10 business days after cancellation confirmation.'),
(10, 'The Langham Sydney', 'The Langham Sydney is a luxury hotel located in the heart of The Rocks, offering stunning views of the Sydney Opera House and Harbour Bridge. Combining classic elegance with modern amenities.', '89-113 Kent Street', 'Sydney', 'Australia', 5, '[\"Free WiFi\",\"Indoor Pool\",\"Spa\",\"Restaurant\",\"Bar\",\"Fitness Center\",\"Concierge\"]', '3:00 PM', '12:00 PM', '+61-2-8256-8888', 'info@langham-sydney.com', NULL, NULL, NULL, 'active', '2026-08-23 21:57:29', '2026-08-23 21:57:29', 'langham-sydney.jpg', 'Free cancellation up to 48 hours before check-in. Cancellations within 48 hours will be charged 50% of the total amount.', 'Refunds will be processed within 5-7 business days after cancellation confirmation.'),
(11, 'The Ritz-Carlton Bali', 'Nestled on the cliffs of Nusa Dua, The Ritz-Carlton Bali offers breathtaking ocean views, luxurious villas, and world-class hospitality. Experience the perfect blend of Balinese culture and modern luxury.', 'Jalan Raya Nusa Dua Selatan', 'Bali', 'Indonesia', 5, '[\"Free WiFi\",\"Ocean View Pool\",\"Spa\",\"Fine Dining\",\"Bar\",\"Fitness Center\",\"Private Beach\",\"Kids Club\"]', '3:00 PM', '12:00 PM', '+62-361-849-8988', 'info@ritz-bali.com', NULL, NULL, NULL, 'active', '2026-08-23 21:57:29', '2026-08-23 21:57:29', 'ritz-bali.jpg', 'Free cancellation up to 72 hours before check-in. Cancellations within 72 hours will be charged 100% of the total amount.', 'Refunds will be processed within 7-10 business days after cancellation confirmation.');

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `reservation_id` int(11) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(50) NOT NULL,
  `transaction_id` varchar(100) DEFAULT NULL,
  `status` enum('pending','completed','failed','refunded') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `reservation_id`, `amount`, `payment_method`, `transaction_id`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 900.00, 'credit_card', 'TXN17861993326791', 'completed', '2026-08-08 20:58:52', '2026-08-08 20:58:52'),
(2, 1, 0.00, 'credit_card', 'TXN17862006309351', 'completed', '2026-08-08 21:20:30', '2026-08-08 21:20:30'),
(3, 1, 1350.00, 'credit_card', 'TXN17862019562161', 'completed', '2026-08-08 21:42:36', '2026-08-08 21:42:36'),
(4, 1, 0.00, 'credit_card', 'TXN17862847436835', 'completed', '2026-08-09 20:42:23', '2026-08-09 20:42:23'),
(5, 2, 0.00, 'credit_card', 'TXN17862969793187', 'completed', '2026-08-10 00:06:19', '2026-08-10 00:06:19'),
(6, 1, 800.00, 'credit_card', 'TXN17862990486721', 'completed', '2026-08-10 00:40:48', '2026-08-10 00:40:48'),
(7, 1, 1750.00, 'credit_card', 'TXN17866369277533', 'completed', '2026-08-13 22:32:07', '2026-08-13 22:32:07'),
(8, 6, 1750.00, 'credit_card', 'TXN17866384574650', 'completed', '2026-08-13 22:57:37', '2026-08-13 22:57:37'),
(9, 1, 1080.00, 'credit_card', 'TXN17866387412639', 'completed', '2026-08-13 23:02:21', '2026-08-13 23:02:21'),
(10, 7, 1080.00, 'credit_card', 'TXN17866393297481', 'completed', '2026-08-13 23:12:09', '2026-08-13 23:12:09'),
(11, 1, 2040.00, 'credit_card', 'TXN17873950274767', 'completed', '2026-08-22 17:07:07', '2026-08-22 17:07:07'),
(12, 1, 2652.00, 'paypal', 'TXN17873952591079', 'completed', '2026-08-22 17:10:59', '2026-08-22 17:10:59'),
(13, 9, 2652.00, 'credit_card', 'TXN17873952733373', 'completed', '2026-08-22 17:11:13', '2026-08-22 17:11:13'),
(14, 3, 1350.00, 'credit_card', 'TXN17873953195792', 'completed', '2026-08-22 17:11:59', '2026-08-22 17:11:59'),
(15, 5, 800.00, 'credit_card', 'TXN17873953585684', 'completed', '2026-08-22 17:12:38', '2026-08-22 17:12:38'),
(16, 1, 2720.00, 'paypal', 'TXN17874741134203', 'completed', '2026-08-23 15:05:13', '2026-08-23 15:05:13'),
(17, 10, 2720.00, 'credit_card', 'TXN17874876595723', 'completed', '2026-08-23 18:50:59', '2026-08-23 18:50:59'),
(18, 8, 2040.00, 'credit_card', 'TXN17874876641852', 'completed', '2026-08-23 18:51:04', '2026-08-23 18:51:04'),
(19, 1, 4600.00, 'credit_card', 'TXN17874932887116', 'completed', '2026-08-23 20:24:48', '2026-08-23 20:24:48'),
(20, 1, 884.00, 'credit_card', 'TXN17874946289375', 'completed', '2026-08-23 20:47:08', '2026-08-23 20:47:08');

-- --------------------------------------------------------

--
-- Table structure for table `promotions`
--

CREATE TABLE `promotions` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `discount_type` enum('percentage','fixed') DEFAULT 'percentage',
  `discount_value` decimal(10,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('active','inactive','expired') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promotions`
--

INSERT INTO `promotions` (`id`, `hotel_id`, `name`, `description`, `discount_type`, `discount_value`, `start_date`, `end_date`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Summer Staycation', 'Book 3 nights and get 20% off', 'percentage', 20.00, '2026-06-01', '2026-08-31', 'active', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(2, 2, 'Weekend Getaway', '15% off on weekend stays', 'percentage', 15.00, '2026-07-01', '2026-09-30', 'active', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(3, 3, 'Early Bird Special', 'Book 30 days in advance for 25% off', 'percentage', 25.00, '2026-06-15', '2026-10-15', 'active', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(4, 4, 'Luxury Escape', '$150 off on stays of 3 nights or more', 'fixed', 150.00, '2026-07-01', '2026-12-31', 'active', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(5, 6, 'Paris Romance Package', 'Includes champagne and dinner at our Michelin-star restaurant', 'percentage', 15.00, '2026-08-23', '2026-10-22', 'active', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(6, 7, 'Bangkok Escape', 'Book 3 nights and get 1 free', 'percentage', 25.00, '2026-08-23', '2026-10-07', 'active', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(7, 8, 'Hong Kong Special', 'Complimentary airport transfer and breakfast', 'fixed', 100.00, '2026-08-23', '2026-09-22', 'active', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(8, 9, 'London Luxury Break', 'Afternoon tea included with every stay of 3 nights or more', 'percentage', 20.00, '2026-08-23', '2026-11-21', 'active', '2026-08-23 21:21:15', '2026-08-23 21:21:15');

-- --------------------------------------------------------

--
-- Table structure for table `reservations`
--

CREATE TABLE `reservations` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `room_id` int(11) NOT NULL,
  `check_in_date` date NOT NULL,
  `check_out_date` date NOT NULL,
  `guest_count` tinyint(4) DEFAULT 1,
  `total_price` decimal(10,2) NOT NULL,
  `special_requests` text DEFAULT NULL,
  `status` enum('pending','confirmed','cancelled','completed') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reservations`
--

INSERT INTO `reservations` (`id`, `user_id`, `room_id`, `check_in_date`, `check_out_date`, `guest_count`, `total_price`, `special_requests`, `status`, `created_at`, `updated_at`) VALUES
(1, 5, 1, '2026-08-08', '2026-08-10', 2, 900.00, '', 'confirmed', '2026-08-08 20:58:52', '2026-08-09 20:42:23'),
(2, 5, 1, '0000-00-00', '0000-00-00', 1, 0.00, '', 'cancelled', '2026-08-08 21:20:30', '2026-08-10 00:25:31'),
(3, 5, 1, '2026-08-09', '2026-08-12', 1, 1350.00, '', 'confirmed', '2026-08-08 21:42:36', '2026-08-22 17:11:59'),
(4, 5, 1, '2026-08-20', '2026-08-14', 1, 0.00, '', 'cancelled', '2026-08-09 20:42:23', '2026-08-10 00:06:40'),
(5, 5, 7, '2026-08-11', '2026-08-12', 2, 800.00, '', 'confirmed', '2026-08-10 00:40:48', '2026-08-22 17:12:38'),
(6, 8, 7, '2026-08-13', '2026-08-15', 1, 1750.00, '', 'cancelled', '2026-08-13 22:32:07', '2026-08-13 23:08:02'),
(7, 8, 1, '2026-08-13', '2026-08-16', 1, 1080.00, '', 'confirmed', '2026-08-13 23:02:21', '2026-08-13 23:12:09'),
(8, 5, 5, '2026-08-22', '2026-08-26', 1, 2040.00, '', 'confirmed', '2026-08-22 17:07:07', '2026-08-23 18:51:04'),
(9, 5, 4, '2026-08-22', '2026-08-26', 1, 2652.00, '', 'confirmed', '2026-08-22 17:10:59', '2026-08-22 17:11:13'),
(10, 5, 2, '2026-08-23', '2026-08-27', 3, 2720.00, '', 'confirmed', '2026-08-23 15:05:13', '2026-08-23 18:50:59'),
(11, 5, 7, '2026-08-23', '2026-08-28', 2, 4600.00, '', 'confirmed', '2026-08-23 20:24:48', '2026-08-23 20:45:16'),
(12, 5, 3, '2026-08-27', '2026-08-29', 1, 884.00, '', 'confirmed', '2026-08-23 20:47:08', '2026-08-23 20:47:08');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `rating` tinyint(4) DEFAULT 5 CHECK (`rating` between 1 and 5),
  `title` varchar(100) DEFAULT NULL,
  `comment` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `user_id`, `hotel_id`, `rating`, `title`, `comment`, `status`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 5, 'Amazing Experience!', 'The Marriott Dubai exceeded all my expectations. The staff were incredibly helpful and the views were breathtaking. Highly recommend!', 'approved', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(2, 3, 2, 4, 'Great Location', 'The hotel is perfectly located on Orchard Road. The room was spacious and clean. Only minor issue was the check-in wait time.', 'approved', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(3, 4, 3, 5, 'Authentic Japanese Experience', 'The Japanese Suite was incredible! The hot spring bath and tatami mats made our stay unforgettable. The staff were so welcoming.', 'approved', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(4, 2, 4, 5, 'Pure Luxury', 'Four Seasons London is the definition of luxury. The Park View Suite with balcony overlooking Hyde Park was worth every penny.', 'approved', '2026-08-08 15:14:51', '2026-08-08 15:14:51');

-- --------------------------------------------------------

--
-- Table structure for table `rooms`
--

CREATE TABLE `rooms` (
  `id` int(11) NOT NULL,
  `hotel_id` int(11) NOT NULL,
  `room_type` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `capacity` tinyint(4) DEFAULT 2,
  `bed_count` tinyint(4) DEFAULT 1,
  `bed_type` varchar(20) DEFAULT NULL,
  `price_per_night` decimal(10,2) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `size_sqft` varchar(20) DEFAULT NULL,
  `amenities` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`amenities`)),
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `status` enum('available','maintenance','booked') DEFAULT 'available',
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `rooms`
--

INSERT INTO `rooms` (`id`, `hotel_id`, `room_type`, `description`, `capacity`, `bed_count`, `bed_type`, `price_per_night`, `quantity`, `size_sqft`, `amenities`, `images`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Standard King', 'Enjoy our spacious Standard King room with a comfortable king-size bed, work desk, and stunning city views. Perfect for solo travelers or couples.', 2, 1, 'King', 450.00, 10, '350 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Mini Bar\",\"Safe\"]', NULL, 'available', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(2, 1, 'Family Suite', 'Our Family Suite offers two bedrooms, a living area, and kitchenette. Perfect for families or groups with plenty of space for everyone.', 4, 2, 'King + Queen', 850.00, 5, '700 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Kitchenette\",\"Living Area\",\"Safe\"]', NULL, 'available', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(3, 2, 'Deluxe King', 'Experience ultimate comfort in our Deluxe King room featuring a luxurious king-size bed, marble bathroom, and stunning city views.', 2, 1, 'King', 520.00, 8, '400 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Mini Bar\",\"Marble Bathroom\"]', NULL, 'available', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(4, 2, 'Executive Suite', 'Our Executive Suite offers a spacious living area, separate bedroom, and panoramic city views. Perfect for business travelers.', 2, 1, 'King', 780.00, 4, '550 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Living Area\",\"Work Desk\"]', NULL, 'available', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(5, 3, 'Japanese Suite', 'Experience authentic Japanese living in our Japanese Suite featuring traditional tatami mats, sliding doors, and a private hot spring bath.', 3, 2, 'Twin + Futon', 680.00, 4, '550 sq ft', '[\"WiFi\",\"TV\",\"Hot Spring Bath\",\"Tatami Floor\",\"Japanese Tea Set\"]', NULL, 'available', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(6, 3, 'Deluxe Twin', 'Our Deluxe Twin room features two comfortable beds, modern amenities, and stunning city views. Ideal for friends or colleagues traveling together.', 2, 2, 'Twin', 380.00, 6, '320 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Mini Bar\"]', NULL, 'available', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(7, 4, 'Park View Suite', 'Our Park View Suite offers breathtaking views of Hyde Park with a spacious living area, marble bathroom, and a private balcony to enjoy the scenery.', 2, 1, 'King', 950.00, 3, '650 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Balcony\",\"Marble Bathroom\",\"Living Area\"]', NULL, 'available', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(8, 4, 'Deluxe King', 'Enjoy the elegance of our Deluxe King room with premium furnishings, marble bathroom, and classic London views.', 2, 1, 'King', 580.00, 6, '380 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Mini Bar\",\"Marble Bathroom\"]', NULL, 'available', '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(9, 6, 'Eiffel Tower Suite', 'Stunning suite with panoramic views of the Eiffel Tower. Features a separate living room, marble bathroom, and balcony.', 2, 1, 'King', 1200.00, 3, '750 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Balcony\",\"Marble Bathroom\",\"Living Area\",\"Minibar\"]', NULL, 'available', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(10, 6, 'Deluxe Garden View', 'Elegant room overlooking the beautiful gardens. Features a king-size bed and luxurious marble bathroom.', 2, 1, 'King', 650.00, 8, '450 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Garden View\",\"Marble Bathroom\"]', NULL, 'available', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(11, 7, 'River View Suite', 'Luxurious suite with breathtaking views of the Chao Phraya River. Features a private balcony and separate living area.', 2, 1, 'King', 850.00, 4, '650 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Balcony\",\"River View\",\"Living Area\"]', NULL, 'available', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(12, 7, 'Oriental Twin', 'Spacious twin room with two comfortable beds and river views. Perfect for friends or colleagues traveling together.', 2, 2, 'Twin', 480.00, 10, '380 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"River View\"]', NULL, 'available', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(13, 8, 'Victoria Harbour Suite', 'Spectacular suite with floor-to-ceiling windows overlooking Victoria Harbour. Features a separate living room and marble bathroom.', 2, 1, 'King', 1100.00, 3, '800 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Harbour View\",\"Living Area\",\"Marble Bathroom\"]', NULL, 'available', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(14, 8, 'Deluxe Harbour View', 'Elegant room with stunning harbour views. Features a comfortable king-size bed and modern amenities.', 2, 1, 'King', 750.00, 12, '420 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Harbour View\"]', NULL, 'available', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(15, 9, 'Thames Suite', 'Beautiful suite with views of the River Thames. Features Edwardian-style decor, a separate living room, and marble bathroom.', 2, 1, 'King', 950.00, 3, '700 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"River View\",\"Living Area\",\"Marble Bathroom\"]', NULL, 'available', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(16, 9, 'Classic King', 'Elegant room with classic English decor. Features a comfortable king-size bed and beautiful views of the city.', 2, 1, 'King', 520.00, 15, '350 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"City View\"]', NULL, 'available', '2026-08-23 21:21:15', '2026-08-23 21:21:15'),
(17, 10, 'Harbour View Suite', 'Stunning suite with panoramic views of Sydney Harbour and the Opera House. Features a separate living room and marble bathroom.', 2, 1, 'King', 890.00, 4, '700 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Harbour View\",\"Living Area\",\"Marble Bathroom\"]', NULL, 'available', '2026-08-23 21:57:29', '2026-08-23 21:57:29'),
(18, 10, 'Classic King', 'Elegant room with contemporary decor and luxurious amenities. Perfect for business and leisure travelers.', 2, 1, 'King', 480.00, 12, '380 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"City View\"]', NULL, 'available', '2026-08-23 21:57:29', '2026-08-23 21:57:29'),
(19, 11, 'Ocean View Villa', 'Luxurious villa with private pool and breathtaking ocean views. Features a separate living area, outdoor terrace, and butler service.', 2, 1, 'King', 1050.00, 3, '850 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Private Pool\",\"Ocean View\",\"Living Area\",\"Terrace\"]', NULL, 'available', '2026-08-23 21:57:29', '2026-08-23 21:57:29'),
(20, 11, 'Deluxe Garden Room', 'Spacious room surrounded by lush tropical gardens. Features a comfortable king-size bed and modern amenities.', 2, 1, 'King', 550.00, 10, '450 sq ft', '[\"WiFi\",\"TV\",\"Air Conditioning\",\"Garden View\"]', NULL, 'available', '2026-08-23 21:57:29', '2026-08-23 21:57:29');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `role` enum('customer','admin') DEFAULT 'customer',
  `email_verified_at` datetime DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `phone`, `role`, `email_verified_at`, `remember_token`, `created_at`, `updated_at`) VALUES
(2, 'John Smith', 'john@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'customer', NULL, NULL, '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(3, 'Sarah Lee', 'sarah@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'customer', NULL, NULL, '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(4, 'Michael Chen', 'michael@example.com', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', NULL, 'customer', NULL, NULL, '2026-08-08 15:14:51', '2026-08-08 15:14:51'),
(5, 'Test', 'Test1@gmail.com', '$2y$10$ZH22REVOVg/0cko6F2N6DucSXjhN.8HaA4oCYWWIdlv6qg/SplYTO', '', 'customer', NULL, NULL, '2026-08-08 19:42:00', '2026-08-08 20:12:41'),
(7, 'Admin User', 'admin@bookmyhotel.com', '$2y$10$XwHmOZRm/xBJ.5zyqiPVWOhV6zs9Cpymn0Ka95MOFUkyGfgQglN1u', NULL, 'admin', NULL, NULL, '2026-08-08 22:44:13', '2026-08-08 22:44:13'),
(8, 'John', 'john@test.com', '$2y$10$WnSbLOJEE3dimcJiVacqeeRNOcPkyfhdhgsP7klHAeCEJfYcRSc66', NULL, 'customer', NULL, NULL, '2026-08-13 22:20:06', '2026-08-13 22:20:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_status` (`status`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `hotels`
--
ALTER TABLE `hotels`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_city` (`city`),
  ADD KEY `idx_country` (`country`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `transaction_id` (`transaction_id`),
  ADD KEY `idx_reservation` (`reservation_id`),
  ADD KEY `idx_transaction` (`transaction_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `promotions`
--
ALTER TABLE `promotions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hotel` (`hotel_id`),
  ADD KEY `idx_dates` (`start_date`,`end_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `reservations`
--
ALTER TABLE `reservations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_room` (`room_id`),
  ADD KEY `idx_dates` (`check_in_date`,`check_out_date`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_hotel` (`hotel_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `rooms`
--
ALTER TABLE `rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_hotel` (`hotel_id`),
  ADD KEY `idx_status` (`status`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `hotels`
--
ALTER TABLE `hotels`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `promotions`
--
ALTER TABLE `promotions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reservations`
--
ALTER TABLE `reservations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `rooms`
--
ALTER TABLE `rooms`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD CONSTRAINT `contact_messages_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `promotions`
--
ALTER TABLE `promotions`
  ADD CONSTRAINT `promotions_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reservations`
--
ALTER TABLE `reservations`
  ADD CONSTRAINT `reservations_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reservations_ibfk_2` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_ibfk_2` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `rooms`
--
ALTER TABLE `rooms`
  ADD CONSTRAINT `rooms_ibfk_1` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
