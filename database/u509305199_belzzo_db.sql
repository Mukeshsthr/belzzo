-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Dec 24, 2025 at 06:35 AM
-- Server version: 11.8.3-MariaDB-log
-- PHP Version: 7.2.34

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `u509305199_belzzo_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(72, '2014_10_12_000000_create_users_table', 1),
(73, '2014_10_12_100000_create_password_resets_table', 1),
(74, '2019_08_19_000000_create_failed_jobs_table', 1),
(75, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(76, '2025_06_09_102049_create_tbl_role_permission_table', 1),
(77, '2025_06_10_083942_create_tbl_category_table', 1),
(78, '2025_06_10_093800_create_tbl_sub_category_table', 1),
(79, '2025_06_10_095842_create_tbl_size_table', 1),
(80, '2025_06_10_103205_create_tbl_color_table', 1),
(81, '2025_06_10_104849_create_tbl_market_place_table', 1),
(82, '2025_06_11_055445_create_tbl_vender_table', 1),
(83, '2025_06_11_092927_create_tbl_product_table', 1),
(84, '2025_06_12_043200_create_tbl_stock_table', 1),
(85, '2025_06_12_052625_create_tbl_stock_variant_table', 1),
(86, '2025_06_12_052710_create_tbl_product_sell_table', 1),
(87, '2025_06_12_072503_create_tbl_product_img_table', 1),
(88, '2025_06_18_034229_create_tbl_cart_table', 2),
(89, '2025_06_19_074106_create_tbl_product_review_table', 3),
(96, '2025_06_20_055059_create_tbl_order_details_table', 9),
(97, '2025_06_23_055452_create_tbl_order_activity_table', 10),
(98, '2025_06_23_070038_create_tbl_order_step_table', 11),
(99, '2025_06_30_040007_create_tbl_return_images_table', 12),
(103, '2025_06_30_062327_create_tbl_shipping_billing_address_table', 13),
(106, '2025_06_30_092939_create_tbl_coupon_code_table', 14),
(108, '2025_07_02_050904_create_tbl_coupon_code_history_table', 15),
(109, '2025_06_20_041331_create_tbl_order_table', 16),
(110, '2025_07_04_043030_create_tbl_market_place_order_table', 17),
(111, '2025_07_04_064256_create_tbl_page_seo_table', 18),
(112, '2025_07_04_073236_create_tbl_banner_table', 19),
(113, '2025_07_05_040745_create_tbl_setting_table', 20),
(114, '2025_07_05_073433_create_tbl_testimonial_table', 21),
(115, '2025_07_07_104949_create_tbl_purchase_return_table', 22),
(116, '2025_07_07_105151_create_tbl_purchase_return_detail_table', 23);

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_banner`
--

CREATE TABLE `tbl_banner` (
  `banner_id` bigint(20) UNSIGNED NOT NULL,
  `img_nm` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_banner`
--

INSERT INTO `tbl_banner` (`banner_id`, `img_nm`, `created_at`, `updated_at`) VALUES
(2, '218_20250704074527.png', '2025-07-04 02:15:27', '2025-07-04 02:15:27'),
(3, '771_20250704074542.png', '2025-07-04 02:15:42', '2025-07-04 02:15:42');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `usertemp_id` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_sell_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `usertemp_id`, `user_id`, `product_id`, `product_sell_id`, `qty`, `created_at`, `updated_at`) VALUES
(69, 'Mhyr12hBqfmJiEWF5KGnjZCmIFQwxy', 15, 1, 3, 1, '2025-12-23 08:48:07', '2025-12-23 08:48:07');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_category`
--

CREATE TABLE `tbl_category` (
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `category_nm` varchar(255) NOT NULL,
  `category_img` varchar(250) DEFAULT NULL,
  `seq_no` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_category`
--

INSERT INTO `tbl_category` (`category_id`, `category_nm`, `category_img`, `seq_no`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Boys Collection', '204_20250704074938.png', 1, NULL, '2025-07-04 02:19:38', NULL),
(2, 'Girls Collection', '503_20250704074953.png', 2, NULL, '2025-07-04 02:19:53', NULL),
(3, 'Unisex Collection', '572_20250704074959.png', 3, NULL, '2025-07-04 02:19:59', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_color`
--

CREATE TABLE `tbl_color` (
  `color_id` bigint(20) UNSIGNED NOT NULL,
  `color_nm` varchar(255) NOT NULL,
  `color_cd` varchar(255) NOT NULL,
  `seq_no` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_color`
--

INSERT INTO `tbl_color` (`color_id`, `color_nm`, `color_cd`, `seq_no`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Red', '#ff0000', 1, '2025-06-13 08:55:17', '2025-06-13 08:55:17', NULL),
(2, 'Pink', '#ff00dd', 2, '2025-06-13 08:55:30', '2025-06-13 08:55:30', NULL),
(3, 'Green', '#00fa3e', 3, '2025-06-13 08:55:39', '2025-06-13 08:55:39', NULL),
(4, 'Yellow', '#fff700', 4, '2025-06-13 08:55:50', '2025-06-13 08:55:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_coupon_code`
--

CREATE TABLE `tbl_coupon_code` (
  `code_id` bigint(20) UNSIGNED NOT NULL,
  `coupon_code` varchar(255) NOT NULL,
  `valid_from` date DEFAULT NULL,
  `valid_till` date DEFAULT NULL,
  `discount_type` varchar(250) NOT NULL DEFAULT '0',
  `discount` varchar(255) NOT NULL DEFAULT '0',
  `min_purchase_amount` varchar(255) NOT NULL DEFAULT '0',
  `applicable_for` int(11) NOT NULL DEFAULT 0 COMMENT '1:All Users 2:New Users Only 3:Second-Time Buyers 4:First 5 Orders',
  `total_usage_limit` int(11) NOT NULL DEFAULT 0,
  `use_time_limit` int(11) NOT NULL DEFAULT 1,
  `active_status` tinyint(1) NOT NULL DEFAULT 1,
  `coupon_desc` varchar(250) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_coupon_code`
--

INSERT INTO `tbl_coupon_code` (`code_id`, `coupon_code`, `valid_from`, `valid_till`, `discount_type`, `discount`, `min_purchase_amount`, `applicable_for`, `total_usage_limit`, `use_time_limit`, `active_status`, `coupon_desc`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'COUPON006756', '2025-07-01', '2025-12-31', 'Flat', '100', '200', 1, 100, 1, 1, NULL, '2025-07-02 23:18:00', '2025-07-02 23:18:00', NULL),
(2, 'COUPON000901', '2025-07-01', '2025-07-31', 'Percentage', '10', '200', 1, 20, 1, 1, NULL, '2025-07-03 03:49:40', '2025-07-03 03:49:40', NULL),
(3, 'COUPON0008978', '2025-07-01', '2025-07-31', 'Flat', '100', '500', 1, 100, 1, 1, NULL, '2025-07-06 23:52:36', '2025-07-06 23:52:36', NULL),
(4, 'Coupon0001212', '2025-07-01', '2025-07-30', 'Percentage', '20', '300', 1, 100, 1, 1, 'demo', '2025-07-12 00:57:49', '2025-07-12 00:58:07', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_coupon_code_history`
--

CREATE TABLE `tbl_coupon_code_history` (
  `history_id` bigint(20) UNSIGNED NOT NULL,
  `coupon_code_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `apply_date` datetime DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_coupon_code_history`
--

INSERT INTO `tbl_coupon_code_history` (`history_id`, `coupon_code_id`, `order_id`, `apply_date`, `user_id`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, '2025-07-03 04:50:30', 10, 1, '2025-07-02 23:20:30', '2025-07-02 23:20:30', NULL),
(2, 0, 2, '2025-07-03 04:59:25', 10, 1, '2025-07-02 23:29:25', '2025-07-02 23:29:25', NULL),
(3, 0, 3, '2025-07-03 05:03:24', 10, 1, '2025-07-02 23:33:24', '2025-07-02 23:33:24', NULL),
(4, 0, 4, '2025-07-03 05:24:46', 10, 1, '2025-07-02 23:54:46', '2025-07-02 23:54:46', NULL),
(5, 0, 5, '2025-07-03 05:49:33', 10, 1, '2025-07-03 00:19:33', '2025-07-03 00:19:33', NULL),
(6, 0, 6, '2025-07-03 05:57:58', 10, 1, '2025-07-03 00:27:58', '2025-07-03 00:27:58', NULL),
(7, 3, 7, '2025-07-07 05:32:07', 11, 1, '2025-07-07 00:02:07', '2025-07-07 00:02:07', NULL),
(8, 0, 8, '2025-07-07 06:06:52', 11, 1, '2025-07-07 00:36:52', '2025-07-07 00:36:52', NULL),
(9, 0, 9, '2025-07-12 06:21:13', 10, 1, '2025-07-12 00:51:13', '2025-07-12 00:51:13', NULL),
(10, 0, 10, '2025-09-23 04:24:25', 13, 1, '2025-09-23 04:24:25', '2025-09-23 04:24:25', NULL),
(11, 0, 11, '2025-10-30 04:41:27', 15, 1, '2025-10-30 04:41:27', '2025-10-30 04:41:27', NULL),
(12, 0, 12, '2025-11-01 10:22:20', 15, 1, '2025-11-01 10:22:20', '2025-11-01 10:22:20', NULL),
(13, 0, 13, '2025-11-01 10:25:17', 15, 1, '2025-11-01 10:25:17', '2025-11-01 10:25:17', NULL),
(14, 0, 14, '2025-11-01 10:30:41', 15, 1, '2025-11-01 10:30:41', '2025-11-01 10:30:41', NULL),
(15, 0, 15, '2025-11-01 10:32:52', 15, 1, '2025-11-01 10:32:52', '2025-11-01 10:32:52', NULL),
(16, 0, 16, '2025-11-01 10:35:44', 15, 1, '2025-11-01 10:35:44', '2025-11-01 10:35:44', NULL),
(17, 0, 17, '2025-11-01 10:39:16', 15, 1, '2025-11-01 10:39:16', '2025-11-01 10:39:16', NULL),
(18, 0, 18, '2025-11-01 10:44:34', 15, 1, '2025-11-01 10:44:34', '2025-11-01 10:44:34', NULL),
(19, 0, 19, '2025-11-01 10:47:14', 15, 1, '2025-11-01 10:47:14', '2025-11-01 10:47:14', NULL),
(20, 0, 20, '2025-11-01 10:56:53', 15, 1, '2025-11-01 10:56:53', '2025-11-01 10:56:53', NULL),
(21, 0, 21, '2025-11-01 11:00:11', 15, 1, '2025-11-01 11:00:11', '2025-11-01 11:00:11', NULL),
(22, 0, 22, '2025-11-01 11:01:44', 15, 1, '2025-11-01 11:01:44', '2025-11-01 11:01:44', NULL),
(23, 0, 23, '2025-11-01 11:04:11', 15, 1, '2025-11-01 11:04:11', '2025-11-01 11:04:11', NULL),
(24, 0, 24, '2025-11-01 11:10:28', 15, 1, '2025-11-01 11:10:28', '2025-11-01 11:10:28', NULL),
(25, 0, 25, '2025-11-01 11:11:30', 15, 1, '2025-11-01 11:11:30', '2025-11-01 11:11:30', NULL),
(26, 0, 26, '2025-11-01 11:12:10', 15, 1, '2025-11-01 11:12:10', '2025-11-01 11:12:10', NULL),
(27, 0, 27, '2025-11-01 11:15:57', 15, 1, '2025-11-01 11:15:57', '2025-11-01 11:15:57', NULL),
(28, 0, 28, '2025-11-03 06:00:24', 15, 1, '2025-11-03 06:00:24', '2025-11-03 06:00:24', NULL),
(29, 0, 29, '2025-11-03 06:09:03', 15, 1, '2025-11-03 06:09:03', '2025-11-03 06:09:03', NULL),
(30, 0, 30, '2025-11-03 06:13:04', 15, 1, '2025-11-03 06:13:04', '2025-11-03 06:13:04', NULL),
(31, 0, 31, '2025-11-03 07:29:30', 15, 1, '2025-11-03 07:29:30', '2025-11-03 07:29:30', NULL),
(32, 0, 32, '2025-11-03 08:43:16', 15, 1, '2025-11-03 08:43:16', '2025-11-03 08:43:16', NULL),
(33, 0, 43, '2025-11-04 07:34:37', 15, 1, '2025-11-04 07:34:37', '2025-11-04 07:34:37', NULL),
(34, 0, 44, '2025-12-11 07:01:12', 16, 1, '2025-12-11 07:01:12', '2025-12-11 07:01:12', NULL),
(35, 0, 45, '2025-12-11 07:04:27', 16, 1, '2025-12-11 07:04:27', '2025-12-11 07:04:27', NULL),
(36, 0, 46, '2025-12-11 07:09:23', 16, 1, '2025-12-11 07:09:23', '2025-12-11 07:09:23', NULL),
(37, 0, 47, '2025-12-11 07:25:56', 16, 1, '2025-12-11 07:25:56', '2025-12-11 07:25:56', NULL),
(38, 0, 48, '2025-12-11 07:34:27', 16, 1, '2025-12-11 07:34:27', '2025-12-11 07:34:27', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_market_place`
--

CREATE TABLE `tbl_market_place` (
  `market_place_id` bigint(20) UNSIGNED NOT NULL,
  `place_nm` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_market_place`
--

INSERT INTO `tbl_market_place` (`market_place_id`, `place_nm`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Amazon', '2025-07-03 10:29:57', '2025-07-03 10:29:57', NULL),
(2, 'Flipkart', '2025-07-03 10:30:05', '2025-07-03 10:30:05', NULL),
(3, 'Mintra', '2025-07-03 10:30:11', '2025-07-03 10:30:11', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_market_place_order`
--

CREATE TABLE `tbl_market_place_order` (
  `sell_id` bigint(20) UNSIGNED NOT NULL,
  `order_dt_id` bigint(20) UNSIGNED DEFAULT NULL,
  `place_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sell_qty` int(11) NOT NULL DEFAULT 0,
  `invoice_no` varchar(100) DEFAULT NULL,
  `total_amt` varchar(250) NOT NULL,
  `customer_nm` varchar(150) DEFAULT NULL,
  `contact_no` varchar(20) DEFAULT NULL,
  `email_id` varchar(150) DEFAULT NULL,
  `sell_date` date DEFAULT NULL,
  `order_status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0:Pending 1:Complete 2:Cancel',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_market_place_order`
--

INSERT INTO `tbl_market_place_order` (`sell_id`, `order_dt_id`, `place_id`, `sell_qty`, `invoice_no`, `total_amt`, `customer_nm`, `contact_no`, `email_id`, `sell_date`, `order_status`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 10, 1, 2, 'AMAZON09098', '998.00', 'THAKOR DHAVALKUMAR CHEHARAJI', '7867564534', 'dhaval@gmail.com', '2025-07-04', 1, NULL, '2025-07-03 23:29:29', '2025-07-04 00:13:42'),
(2, 11, 3, 1, 'MINTRA089767', '2999.00', 'Mukesh Suthar', '7867564534', 'mukesh@gmail.com', '2025-07-04', 1, NULL, '2025-07-04 00:49:41', '2025-07-09 01:04:03');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `order_no` varchar(250) NOT NULL,
  `return_id` varchar(250) DEFAULT NULL,
  `cancel_id` varchar(250) DEFAULT NULL,
  `order_dt_id` varchar(250) NOT NULL,
  `order_date` date DEFAULT NULL,
  `replace_date` date DEFAULT NULL,
  `return_date` date DEFAULT NULL,
  `cancel_date` date DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `coupon_code_id` bigint(20) UNSIGNED DEFAULT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `final_amount` decimal(10,2) NOT NULL,
  `payment_mode` varchar(250) NOT NULL,
  `payment_status` tinyint(4) NOT NULL DEFAULT 0,
  `order_status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '1: Order Placed 2:Order Cancle 3:Order Replacement 4: Order Return',
  `order_activity` tinyint(4) NOT NULL DEFAULT 0,
  `complete_status` tinyint(4) NOT NULL DEFAULT 0,
  `billing_id` int(11) DEFAULT 0,
  `shipping_first_nm` varchar(250) NOT NULL,
  `shipping_last_nm` varchar(250) NOT NULL,
  `shipping_address_1` varchar(250) NOT NULL,
  `shipping_address_2` varchar(250) DEFAULT NULL,
  `shipping_city` varchar(250) NOT NULL,
  `shipping_state` varchar(250) NOT NULL,
  `shipping_country` varchar(250) NOT NULL,
  `shipping_pincode` varchar(250) NOT NULL,
  `shipping_phone` varchar(250) NOT NULL,
  `shipping_email` varchar(250) NOT NULL,
  `order_notes` varchar(250) DEFAULT NULL,
  `cancel_reason` varchar(250) DEFAULT NULL,
  `replacement_reason` varchar(250) DEFAULT NULL,
  `return_reason` varchar(250) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `response_data` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`order_id`, `order_no`, `return_id`, `cancel_id`, `order_dt_id`, `order_date`, `replace_date`, `return_date`, `cancel_date`, `user_id`, `coupon_code_id`, `total_amount`, `discount_amount`, `final_amount`, `payment_mode`, `payment_status`, `order_status`, `order_activity`, `complete_status`, `billing_id`, `shipping_first_nm`, `shipping_last_nm`, `shipping_address_1`, `shipping_address_2`, `shipping_city`, `shipping_state`, `shipping_country`, `shipping_pincode`, `shipping_phone`, `shipping_email`, `order_notes`, `cancel_reason`, `replacement_reason`, `return_reason`, `created_at`, `updated_at`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `response_data`) VALUES
(1, 'ORD0001', NULL, 'CANCEL0001', '3', '2025-07-03', NULL, NULL, '2025-07-03', 10, 1, 399.00, 100.00, 299.00, 'Cash', 1, 2, 6, 0, NULL, 'Mukesh', 'Suthar', '1, Thakur ji Gali', 'Sutharo ka vaas', '2', '3', '3', '307001', '7296930519', 'mukeshsthr690@gmail.com', NULL, 'I have changed my mind', NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(2, 'ORD0002', NULL, 'CANCEL0001', '4', '2025-07-03', NULL, NULL, '2025-07-03', 10, 0, 399.00, 0.00, 399.00, 'Cash', 1, 2, 10, 1, NULL, 'Mukesh', 'Suthar', '1, Thakur ji Gali', 'Sutharo ka vaas', '3', '3', '3', '307001', '7296930519', 'mukeshsthr690@gmail.com', NULL, 'I want to convert my order to Prepaid', NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(3, 'ORD0003', 'RETURN0001', NULL, '5', '2025-07-03', NULL, '2025-07-03', NULL, 10, 0, 399.00, 0.00, 399.00, 'Cash', 1, 4, 25, 1, NULL, 'Mukesh', 'Suthar', '1, Thakur ji Gali', 'Sutharo ka vaas', '2', '2', '3', '307001', '7296930519', 'mukeshsthr690@gmail.com', NULL, NULL, NULL, 'This Product is not perfect please refund my money', NULL, NULL, NULL, NULL, NULL, ''),
(4, 'ORD0004', NULL, NULL, '6', '2025-07-03', NULL, NULL, NULL, 10, 0, 1299.00, 0.00, 1299.00, 'Cash', 1, 1, 5, 1, NULL, 'Mukesh', 'Suthar', '1, Thakur ji Gali', 'Sutharo ka vaas', '2', '3', '3', '307001', '7296930519', 'mukeshsthr690@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(5, 'ORD0005', NULL, NULL, '7', '2025-07-03', NULL, NULL, '2025-11-06', 10, 0, 1299.00, 0.00, 1299.00, 'Cash', 1, 2, 5, 1, NULL, 'Mukesh', 'Suthar', '1, Thakur ji Gali', 'Sutharo ka vaas', '2', '2', '3', '307001', '7296930519', 'mukeshsthr690@gmail.com', NULL, 'test', NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(6, 'ORD0006', NULL, NULL, '8', '2025-07-03', NULL, NULL, NULL, 10, 0, 399.00, 0.00, 399.00, 'Cash', 1, 1, 1, 0, 1, 'Mukesh', 'Suthar', '1, Thakur ji Gali', 'Sutharo ka vaas', '2', '2', '2', '307001', '7296930519', 'mukeshsthr690@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(7, 'ORD0007', NULL, NULL, '12', '2025-07-07', NULL, '2025-07-07', NULL, 11, 3, 798.00, 100.00, 698.00, 'Cash', 1, 3, 11, 1, 4, 'Anil', 'Patel', 'Sutharo ka vaas', 'thakurji gali krishnaganj', 'Kota', 'Gujarat', 'India', '307001', '7867564534', 'anil@gmail.com', NULL, NULL, NULL, 'Please Refund my money', NULL, NULL, NULL, NULL, NULL, ''),
(8, 'ORD0008', NULL, 'CANCEL0001', '13', '2025-07-07', NULL, NULL, '2025-07-07', 11, 0, 399.00, 0.00, 399.00, 'Cash', 1, 4, 5, 1, 4, 'Anil', 'Patel', 'Sutharo ka vaas', 'thakurji gali krishnaganj', 'Kota', 'Andhra Pradesh', 'India', '307001', '7867564534', 'anil@gmail.com', NULL, 'I want to change address for the order', NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(9, 'ORD0009', 'RETURN0002', NULL, '14', '2025-07-12', NULL, '2025-07-12', NULL, 10, 0, 399.00, 0.00, 399.00, 'Cash', 1, 4, 19, 0, 2, 'Mukesh', 'Suthar', '1, Thakur ji Gali', 'Sutharo ka vaas', 'Kota', 'Arunachal Pradesh', 'India', '307001', '7296930519', 'mukeshsthr690@gmail.com', NULL, NULL, NULL, 'Refund', NULL, NULL, NULL, NULL, NULL, ''),
(10, 'ORD0010', NULL, NULL, '15,16,17,18,19', '2025-09-23', NULL, NULL, NULL, 13, 0, 3493.00, 0.00, 3493.00, 'Cash', 1, 1, 1, 0, NULL, 'Jigar', 'Jansari', '22', 'kalapi nagar', 'mehsana', 'Gujarat', 'India', '384002', '1264567890', 'jigarjhansari@gmail.com', 'test notes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(11, 'ORD0011', NULL, NULL, '20', '2025-10-30', NULL, NULL, NULL, 15, 0, 1299.00, 0.00, 1299.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(12, 'ORD0012', NULL, NULL, '21,22', '2025-11-01', NULL, NULL, NULL, 15, 0, 798.00, 0.00, 798.00, 'Cash', 1, 1, 1, 0, NULL, 'Test', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '40000', '9099090909090', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(13, 'ORD0013', NULL, NULL, '23,24', '2025-11-01', NULL, NULL, NULL, 15, 0, 748.00, 0.00, 748.00, 'Cash', 1, 1, 1, 0, NULL, 'test', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '50000', '8980704575', 'hardiktest@gmail.com', 'Testing order', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(14, 'ORD0014', NULL, NULL, '25', '2025-11-01', NULL, NULL, NULL, 15, 0, 399.00, 0.00, 399.00, 'Cash', 1, 1, 1, 0, NULL, 'Test', 'Iv', 'Radhanpur roadTestTestTestTest', 'ApartmentTestTestTest', 'Test', 'Gujarat', 'India', '50000', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(15, 'ORD0015', NULL, NULL, '26', '2025-11-01', NULL, NULL, NULL, 15, 0, 499.00, 0.00, 499.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(16, 'ORD0016', NULL, NULL, '27', '2025-11-01', NULL, NULL, NULL, 15, 0, 998.00, 0.00, 998.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(17, 'ORD0017', NULL, NULL, '28', '2025-11-01', NULL, NULL, NULL, 15, 0, 998.00, 0.00, 998.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(18, 'ORD0018', NULL, NULL, '29', '2025-11-01', NULL, NULL, NULL, 15, 0, 549.00, 0.00, 549.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(19, 'ORD0019', NULL, NULL, '30', '2025-11-01', NULL, NULL, NULL, 15, 0, 349.00, 0.00, 349.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(20, 'ORD0020', NULL, NULL, '31', '2025-11-01', NULL, NULL, NULL, 15, 0, 1299.00, 0.00, 1299.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(21, 'ORD0021', NULL, NULL, '32', '2025-11-01', NULL, NULL, NULL, 15, 0, 399.00, 0.00, 399.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(22, 'ORD0022', NULL, NULL, '33', '2025-11-01', NULL, NULL, NULL, 15, 0, 349.00, 0.00, 349.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(23, 'ORD0023', NULL, NULL, '34', '2025-11-01', NULL, NULL, NULL, 15, 0, 499.00, 0.00, 499.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(24, 'ORD0024', NULL, NULL, '35', '2025-11-01', NULL, NULL, NULL, 15, 0, 499.00, 0.00, 499.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(25, 'ORD0025', NULL, NULL, '36', '2025-11-01', NULL, NULL, NULL, 15, 0, 699.00, 0.00, 699.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(26, 'ORD0026', NULL, NULL, '37', '2025-11-01', NULL, NULL, NULL, 15, 0, 349.00, 0.00, 349.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(27, 'ORD0027', NULL, NULL, '38,39', '2025-11-01', NULL, NULL, NULL, 15, 0, 2698.00, 0.00, 2698.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(28, 'ORD0028', NULL, NULL, '40', '2025-11-03', NULL, NULL, NULL, 15, 0, 499.00, 0.00, 499.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(29, 'ORD0029', NULL, NULL, '41', '2025-11-03', NULL, NULL, NULL, 15, 0, 698.00, 0.00, 698.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(30, 'ORD0030', NULL, NULL, '42,43', '2025-11-03', NULL, NULL, NULL, 15, 0, 1048.00, 0.00, 1048.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, ''),
(31, 'ORD0031', NULL, NULL, '44,45', '2025-11-03', NULL, NULL, NULL, 15, 0, 1648.00, 0.00, 1648.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', 'razorpay_payment_id', NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbBXPpsKZ04ezE', 'f1f0843627af27431a9c4039ddf916c650b25b34203e1e8cee10eeab9b017eb6', '{\n    \"id\": \"pay_RbBXPpsKZ04ezE\",\n    \"entity\": \"payment\",\n    \"amount\": 164800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbBXDDBWbIwByf\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 3890,\n    \"tax\": 594,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"957544960918\",\n        \"upi_transaction_id\": \"3483F51EAB4A7D69BE464BCEB1C8312D\"\n    },\n    \"created_at\": 1762154956,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(32, 'ORD0032', NULL, NULL, '46,47,48', '2025-11-03', NULL, NULL, NULL, 15, 0, 2147.00, 0.00, 2147.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbCnKnEPVT1sU2', 'b35bded6deede53b6139cba0a6e8d80231e784acec00dd37c4c57f6b9361d568', '{\n    \"id\": \"pay_RbCnKnEPVT1sU2\",\n    \"entity\": \"payment\",\n    \"amount\": 214700,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbCn3pgytQb5Ww\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"hardikv682@gmailcom\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 5066,\n    \"tax\": 772,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"538733912531\",\n        \"upi_transaction_id\": \"B0600A07FA96381C784AE011224E1ECE\"\n    },\n    \"created_at\": 1762159382,\n    \"upi\": {\n        \"vpa\": \"hardikv682@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(33, 'ORD0033', NULL, NULL, '51,52', '2025-11-03', NULL, NULL, NULL, NULL, 0, 848.00, 0.00, 848.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbFMqoAuSjsCLt', '6c7dd7b664b20747427b113dd3654b026e953a356660170b80f0390d0e2ef444', '{\n    \"id\": \"pay_RbFMqoAuSjsCLt\",\n    \"entity\": \"payment\",\n    \"amount\": 84800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbFMhMf4gOdsKw\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 2002,\n    \"tax\": 306,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"743166821005\",\n        \"upi_transaction_id\": \"708B181DEE2D7C60A5CE736E7A0820AF\"\n    },\n    \"created_at\": 1762168443,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(34, 'ORD0034', NULL, NULL, '53,54', '2025-11-03', NULL, NULL, NULL, NULL, 0, 848.00, 0.00, 848.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbFQOGFesMJbrX', '264e2d936f2945475939b83b70f4885dc2f171254dda0c0ea3cf3d9dc2aeac66', '{\n    \"id\": \"pay_RbFQOGFesMJbrX\",\n    \"entity\": \"payment\",\n    \"amount\": 84800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbFQEJGSw5YGU0\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 2002,\n    \"tax\": 306,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"564459791647\",\n        \"upi_transaction_id\": \"1B26F2440B824BD316AA290AA426BCC6\"\n    },\n    \"created_at\": 1762168644,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(35, 'ORD0035', NULL, NULL, '55,56', '2025-11-03', NULL, NULL, NULL, NULL, 0, 848.00, 0.00, 848.00, 'Cash', 1, 1, 1, 0, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbFSEcE3LZYCvF', '68f6ac7211041608781c222369d374d9d3f2bd0e92affa7d4d2b858ef389c345', '{\n    \"id\": \"pay_RbFSEcE3LZYCvF\",\n    \"entity\": \"payment\",\n    \"amount\": 84800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbFS5ZROl4NeIA\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 2002,\n    \"tax\": 306,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"342407418504\",\n        \"upi_transaction_id\": \"051AAF79F85A2CF7E30638D7958C62B2\"\n    },\n    \"created_at\": 1762168749,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(36, 'ORD0036', NULL, NULL, '63,64', '2025-11-03', NULL, NULL, NULL, 15, NULL, 1248.00, 10.00, 1298.00, 'Cash', 1, 1, 1, 0, 7, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbFvv4XY9XUr99', '71a2d350f46f087ec2ab4fff05883fc3b22fd879322aec933ee0565b6f4b8b9c', '{\n    \"id\": \"pay_RbFvv4XY9XUr99\",\n    \"entity\": \"payment\",\n    \"amount\": 129800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbFvmwoJI7pgt2\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"success@razorpay\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 3064,\n    \"tax\": 468,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"324858753739\",\n        \"upi_transaction_id\": \"0914A7E67170A5106156C10934352A39\"\n    },\n    \"created_at\": 1762170435,\n    \"upi\": {\n        \"vpa\": \"success@razorpay\",\n        \"flow\": \"intent\"\n    }\n}'),
(37, 'ORD0037', NULL, NULL, '65,66,67,68', '2025-11-03', NULL, NULL, NULL, 15, NULL, 2746.00, 10.00, 2796.00, 'Cash', 1, 1, 1, 0, 7, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbGNnZDZxyTUKQ', '81ff2c510b5d5bba0817b8d8a50cf3e9ccfde42729bf911845d4e9aa173c670f', '{\n    \"id\": \"pay_RbGNnZDZxyTUKQ\",\n    \"entity\": \"payment\",\n    \"amount\": 279600,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbGNdf6DeITNp8\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"success@razorpay\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 6598,\n    \"tax\": 1006,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"680107894453\",\n        \"upi_transaction_id\": \"27E27E18091FF31189C50DFCDDB390C0\"\n    },\n    \"created_at\": 1762172018,\n    \"upi\": {\n        \"vpa\": \"success@razorpay\",\n        \"flow\": \"intent\"\n    }\n}'),
(38, 'ORD0038', NULL, NULL, '69,70', '2025-11-04', NULL, NULL, NULL, 15, NULL, 1498.00, 10.00, 1548.00, 'Cash', 1, 1, 1, 0, 7, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbWEKbYRWYPY0f', 'f94466742a0741fc0ce6c535dfbd555714c3c8e3314337f8933338f8f4f8d0fe', '{\n    \"id\": \"pay_RbWEKbYRWYPY0f\",\n    \"entity\": \"payment\",\n    \"amount\": 154800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbWEAY33OPMzC4\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"success@razorpay\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 3654,\n    \"tax\": 558,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"505683914263\",\n        \"upi_transaction_id\": \"68DC9D9A6C2BA00180923944CA8D048A\"\n    },\n    \"created_at\": 1762227826,\n    \"upi\": {\n        \"vpa\": \"success@razorpay\",\n        \"flow\": \"intent\"\n    }\n}'),
(39, 'ORD0039', NULL, NULL, '71,72', '2025-11-04', NULL, NULL, NULL, 15, NULL, 2148.00, 10.00, 2198.00, 'Cash', 1, 1, 1, 0, 7, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RbWGFv5i5WGMid', '2b134588901b0def5320dba331607d6d43fab4c44847647441fc1f47b051a8da', '{\n    \"id\": \"pay_RbWGFv5i5WGMid\",\n    \"entity\": \"payment\",\n    \"amount\": 219800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbWG6x4uav1LLf\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"success@razorpay\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 5188,\n    \"tax\": 792,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"254918922580\",\n        \"upi_transaction_id\": \"84ACEBDFEB9369AD16DEC24AFCDC362D\"\n    },\n    \"created_at\": 1762227936,\n    \"upi\": {\n        \"vpa\": \"success@razorpay\",\n        \"flow\": \"intent\"\n    }\n}'),
(40, 'ORD0040', NULL, NULL, '73,74', '2025-11-04', NULL, NULL, '2025-11-06', 15, NULL, 2148.00, 10.00, 2198.00, 'Cash', 1, 2, 1, 0, 7, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, 'I have purchased the product elsewhere', NULL, NULL, NULL, NULL, NULL, 'pay_RbXTwE5rvp1bbi', '560164e004f561a786b9b0afb2032ae870d29cce304fb712c26a1d77834a17a3', '{\n    \"id\": \"pay_RbXTwE5rvp1bbi\",\n    \"entity\": \"payment\",\n    \"amount\": 219800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbXTmsejOBwavr\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"success@razorpay\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 5188,\n    \"tax\": 792,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"877222355085\",\n        \"upi_transaction_id\": \"118E9F382A15CC3D798F2059C4FB2A95\"\n    },\n    \"created_at\": 1762232234,\n    \"upi\": {\n        \"vpa\": \"success@razorpay\",\n        \"flow\": \"intent\"\n    }\n}'),
(41, 'ORD0041', NULL, NULL, '75,76', '2025-11-04', NULL, NULL, '2025-11-06', 15, NULL, 2148.00, 10.00, 2198.00, 'Cash', 1, 2, 1, 0, 7, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, 'I have changed my mind', NULL, NULL, NULL, NULL, NULL, 'pay_RbXZdyN5G5nQBc', '7ca3a3938906297c637c2de125f683f47b387583dc3e044bb1679ffaf732f76b', '{\n    \"id\": \"pay_RbXZdyN5G5nQBc\",\n    \"entity\": \"payment\",\n    \"amount\": 219800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbXZYpxrdxZ8Oh\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"success@razorpay\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 5188,\n    \"tax\": 792,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"660880731064\",\n        \"upi_transaction_id\": \"BFCE29436F23B610C16F6ED7F1EA14A1\"\n    },\n    \"created_at\": 1762232558,\n    \"upi\": {\n        \"vpa\": \"success@razorpay\",\n        \"flow\": \"intent\"\n    }\n}'),
(42, 'ORD0042', NULL, 'CANCEL0001', '77,78', '2025-11-04', NULL, NULL, '2025-11-06', 15, NULL, 1498.00, 10.00, 1548.00, 'Cash', 1, 2, 6, 0, 7, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, 'I have changed my mind', NULL, NULL, NULL, NULL, NULL, 'pay_RbXcRBYH6e44aD', '1df89ad21c7a40fd677f24c3328d7a749d00cc63f96be0b66cefe5b38569176f', '{\n    \"id\": \"pay_RbXcRBYH6e44aD\",\n    \"entity\": \"payment\",\n    \"amount\": 154800,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RbXcFA5gXpwFYH\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"success@razorpay\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 3654,\n    \"tax\": 558,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"740176687990\",\n        \"upi_transaction_id\": \"13E8AFCA005B34C7649F97A814AF0D59\"\n    },\n    \"created_at\": 1762232717,\n    \"upi\": {\n        \"vpa\": \"success@razorpay\",\n        \"flow\": \"intent\"\n    }\n}'),
(43, 'ORD0043', 'RETURN0003', NULL, '79', '2025-11-04', NULL, NULL, NULL, 15, 1, 349.00, 0.00, 349.00, 'Cash', 1, 1, 5, 1, NULL, 'Hardk', 'Iv', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', 'India', '384002', '8980704575', 'hardiktest@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_Rba9ujTJHVarbk', 'ea280cfab6297d4d2caca02f8481e03995d85974c1854691555786c848ca99c1', '{\n    \"id\": \"pay_Rba9ujTJHVarbk\",\n    \"entity\": \"payment\",\n    \"amount\": 34900,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_Rba9h8VpZWyIdz\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"rohit@gmailcom\",\n    \"email\": \"hardiktest@gmail.com\",\n    \"contact\": \"+918980704575\",\n    \"notes\": [],\n    \"fee\": 824,\n    \"tax\": 126,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"902603817271\",\n        \"upi_transaction_id\": \"FE089D41D1F72A8E9E0BED8E73E2FAD2\"\n    },\n    \"created_at\": 1762241662,\n    \"upi\": {\n        \"vpa\": \"rohit@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(44, 'ORD0044', NULL, NULL, '80', '2025-12-11', NULL, NULL, NULL, 16, 0, 999.00, 0.00, 999.00, 'Cash', 1, 1, 1, 0, NULL, 'Test', 'test', 'test', 'test', 'test', 'Gujarat', 'India', '385002', '9988776655', 'test@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RqDM4xDA3lEm56', '556d1c58e17926cd6d6f923489c67cc723c9ec202b71a29ba8a2b2dc62613a9f', '{\n    \"id\": \"pay_RqDM4xDA3lEm56\",\n    \"entity\": \"payment\",\n    \"amount\": 99900,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RqDLjf0liSGgVx\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"test@gmail.com\",\n    \"contact\": \"+919988776655\",\n    \"notes\": [],\n    \"fee\": 2358,\n    \"tax\": 360,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"578719906726\",\n        \"upi_transaction_id\": \"3A6A983D3CD786B6C1FBBD1305BBDB24\"\n    },\n    \"created_at\": 1765436457,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(45, 'ORD0045', NULL, NULL, '81', '2025-12-11', NULL, NULL, NULL, 16, 0, 699.00, 0.00, 699.00, 'Cash', 1, 1, 1, 0, NULL, 'test', 'test', 'tes', 'test', 'test', 'Gujarat', 'India', 'test', '9988776655', 'tesst@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RqDPWj7HgGcq60', '1b43f82ee8fbed39b1caa41e96d8a779f7252ba79b68c7c0f2613ab1969496b0', '{\n    \"id\": \"pay_RqDPWj7HgGcq60\",\n    \"entity\": \"payment\",\n    \"amount\": 69900,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RqDPE63WtFAFFG\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"tesst@gmail.com\",\n    \"contact\": \"+919988776655\",\n    \"notes\": [],\n    \"fee\": 1650,\n    \"tax\": 252,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"535665424798\",\n        \"upi_transaction_id\": \"9479CCB2E388214BF7AFF92AD8AFEFA0\"\n    },\n    \"created_at\": 1765436653,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(46, 'ORD0046', NULL, NULL, '82', '2025-12-11', NULL, NULL, NULL, 16, 0, 699.00, 0.00, 699.00, 'Cash', 1, 1, 1, 0, NULL, 'test', 'test', 'test', 'test', 'test', 'Sikkim', 'India', 'test', 'tetst', 'test@gmail.om', 'test', NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RqDUipPvQpj5Dl', '7cbf619a62ba94146db94863cc0e80815cb64143dc93fe7e3439d5b591850184', '{\n    \"id\": \"pay_RqDUipPvQpj5Dl\",\n    \"entity\": \"payment\",\n    \"amount\": 69900,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RqDUV68ST4WFb4\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"test@gmail.om\",\n    \"contact\": \"+919988776655\",\n    \"notes\": [],\n    \"fee\": 1650,\n    \"tax\": 252,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"949260175444\",\n        \"upi_transaction_id\": \"5BA7DBAF330BC3AD391B2A90B4EBE1D4\"\n    },\n    \"created_at\": 1765436948,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(47, 'ORD0047', NULL, NULL, '83', '2025-12-11', NULL, NULL, NULL, 16, 0, 699.00, 0.00, 699.00, 'Cash', 1, 1, 1, 0, NULL, 'test', 'test', 'test', 'test', 'test', 'Gujarat', 'India', 'test', '9988776655', 'test@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RqDmDReV9LEUZ9', '571b92998eff2d70d277c49489b9ac1e47416392675c40ab24ce00ce3067faa9', '{\n    \"id\": \"pay_RqDmDReV9LEUZ9\",\n    \"entity\": \"payment\",\n    \"amount\": 69900,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RqDm36hjBNVQA4\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"test@gmail.com\",\n    \"contact\": \"+919988776655\",\n    \"notes\": [],\n    \"fee\": 1650,\n    \"tax\": 252,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"379381428217\",\n        \"upi_transaction_id\": \"8D93C449F14CDE7B3C2BD5C9A170D3BE\"\n    },\n    \"created_at\": 1765437942,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}'),
(48, 'ORD0048', NULL, NULL, '84', '2025-12-11', NULL, NULL, NULL, 16, 0, 699.00, 0.00, 699.00, 'Cash', 1, 1, 1, 0, NULL, 'test', 'test', 'test', 'test', 'test', 'Gujarat', 'India', 'test', 'test', 'test@gmail.com', 'test', NULL, NULL, NULL, NULL, NULL, NULL, 'pay_RqDvCYf8LRxVpM', '32753d9c9901f4f256fdbc043124b6bfb61db7940bbfc5d6450ad0840d451b3f', '{\n    \"id\": \"pay_RqDvCYf8LRxVpM\",\n    \"entity\": \"payment\",\n    \"amount\": 69900,\n    \"currency\": \"INR\",\n    \"status\": \"captured\",\n    \"order_id\": \"order_RqDv2Dvb1EF6Rk\",\n    \"invoice_id\": null,\n    \"international\": false,\n    \"method\": \"upi\",\n    \"amount_refunded\": 0,\n    \"refund_status\": null,\n    \"captured\": true,\n    \"description\": \"Order Payment\",\n    \"card_id\": null,\n    \"bank\": null,\n    \"wallet\": null,\n    \"vpa\": \"test@gmailcom\",\n    \"email\": \"test@gmail.com\",\n    \"contact\": \"+919988776655\",\n    \"notes\": [],\n    \"fee\": 1650,\n    \"tax\": 252,\n    \"error_code\": null,\n    \"error_description\": null,\n    \"error_source\": null,\n    \"error_step\": null,\n    \"error_reason\": null,\n    \"acquirer_data\": {\n        \"rrn\": \"426810502977\",\n        \"upi_transaction_id\": \"67EF30EAEBC72F7DEAAD8C4AEA1E95F3\"\n    },\n    \"created_at\": 1765438452,\n    \"upi\": {\n        \"vpa\": \"test@gmailcom\",\n        \"flow\": \"collect\"\n    }\n}');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_activity`
--

CREATE TABLE `tbl_order_activity` (
  `activity_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL,
  `order_type` int(11) NOT NULL COMMENT '1:Order 2:Cancle 3:Replacement 4:Return',
  `order_status` tinyint(4) NOT NULL COMMENT 'Order -: 0: Ready to Dispatch, 1: Dispatched , 3: In Transit, 4: Out for Delivery, 5: Delivered cancel -: 0: Requested, 1: Approved, 2: Initiated, 3: Refund Credited, 4: Cancelled replacement -: 0: Requested, 1: Approved, 2: Pickup Scheduled, 3: Item Picked Up, 4: Dispatched, 5: In Transit, 6: Out for Delivery, 7: Delivered return -: 0: Requested, 1: Request Under Review, 2: Return Approved, 3: Pickup Scheduled, 4: Item Picked Up, 5: Refund Initiated, 6: Refund Credited',
  `datetime` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_order_activity`
--

INSERT INTO `tbl_order_activity` (`activity_id`, `order_id`, `order_type`, `order_status`, `datetime`, `deleted_at`) VALUES
(1, 2, 2, 6, '2025-07-02 23:31:01', NULL),
(2, 2, 2, 7, '2025-07-02 23:31:04', NULL),
(3, 2, 2, 8, '2025-07-02 23:31:08', NULL),
(4, 2, 2, 9, '2025-07-02 23:31:15', NULL),
(5, 2, 2, 10, '2025-07-02 23:31:23', NULL),
(6, 3, 1, 1, '2025-07-02 23:33:42', NULL),
(7, 3, 1, 2, '2025-07-02 23:33:46', NULL),
(8, 3, 1, 3, '2025-07-02 23:34:06', NULL),
(9, 3, 1, 4, '2025-07-02 23:34:11', NULL),
(10, 3, 1, 5, '2025-07-02 23:34:15', NULL),
(11, 3, 4, 19, '2025-07-02 23:37:22', NULL),
(12, 3, 4, 20, '2025-07-02 23:37:31', NULL),
(13, 3, 4, 21, '2025-07-02 23:37:35', NULL),
(14, 3, 4, 22, '2025-07-02 23:37:39', NULL),
(15, 3, 4, 23, '2025-07-02 23:37:42', NULL),
(16, 3, 4, 24, '2025-07-02 23:37:46', NULL),
(18, 3, 4, 25, '2025-07-02 23:39:41', NULL),
(19, 4, 1, 1, '2025-07-02 23:55:01', NULL),
(20, 4, 1, 2, '2025-07-02 23:55:05', NULL),
(21, 4, 1, 3, '2025-07-02 23:55:09', NULL),
(22, 4, 1, 4, '2025-07-02 23:55:13', NULL),
(23, 4, 1, 5, '2025-07-02 23:55:17', NULL),
(24, 5, 1, 1, '2025-07-03 00:19:45', NULL),
(25, 5, 1, 2, '2025-07-03 00:19:49', NULL),
(26, 5, 1, 3, '2025-07-03 00:19:53', NULL),
(27, 5, 1, 4, '2025-07-03 00:19:56', NULL),
(28, 5, 1, 5, '2025-07-03 00:20:00', NULL),
(29, 7, 1, 1, '2025-07-07 00:09:14', NULL),
(30, 7, 1, 2, '2025-07-07 00:12:25', NULL),
(31, 7, 1, 3, '2025-07-07 00:20:48', NULL),
(32, 7, 1, 4, '2025-07-07 00:20:53', NULL),
(33, 7, 1, 5, '2025-07-07 00:21:36', NULL),
(41, 8, 2, 6, '2025-07-07 00:38:10', NULL),
(42, 8, 2, 7, '2025-07-07 00:38:14', NULL),
(43, 8, 2, 8, '2025-07-07 00:38:24', NULL),
(44, 8, 2, 9, '2025-07-07 00:38:28', NULL),
(45, 8, 2, 10, '2025-07-07 00:38:31', NULL),
(46, 9, 1, 1, '2025-07-12 00:52:06', NULL),
(47, 9, 1, 2, '2025-07-12 00:52:19', NULL),
(48, 9, 1, 3, '2025-07-12 00:52:30', NULL),
(49, 9, 1, 4, '2025-07-12 00:52:34', NULL),
(50, 9, 1, 5, '2025-07-12 00:52:50', NULL),
(51, 9, 4, 19, '2025-07-12 00:56:24', NULL),
(52, 6, 1, 1, '2025-11-04 07:07:08', NULL),
(53, 43, 1, 1, '2025-11-04 09:20:14', NULL),
(54, 43, 1, 2, '2025-11-04 10:18:09', NULL),
(55, 43, 1, 3, '2025-11-04 10:18:26', NULL),
(56, 43, 1, 4, '2025-11-04 10:18:37', NULL),
(57, 43, 1, 5, '2025-11-04 10:18:49', NULL),
(58, 42, 1, 1, '2025-11-04 10:30:35', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_details`
--

CREATE TABLE `tbl_order_details` (
  `order_detail_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_sell_id` bigint(20) UNSIGNED NOT NULL,
  `qty` int(11) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_order_details`
--

INSERT INTO `tbl_order_details` (`order_detail_id`, `product_id`, `product_sell_id`, `qty`, `product_price`, `created_at`, `updated_at`) VALUES
(3, 1, 1, 1, 399.00, '2025-07-02 23:20:30', '2025-07-02 23:20:30'),
(4, 1, 1, 1, 399.00, '2025-07-02 23:29:25', '2025-07-02 23:29:25'),
(5, 1, 1, 1, 399.00, '2025-07-02 23:33:24', '2025-07-02 23:33:24'),
(6, 3, 9, 1, 1299.00, '2025-07-02 23:54:46', '2025-07-02 23:54:46'),
(7, 3, 9, 1, 1299.00, '2025-07-03 00:19:33', '2025-07-03 00:19:33'),
(8, 5, 12, 1, 399.00, '2025-07-03 00:27:58', '2025-07-03 00:27:58'),
(9, 1, 1, 2, 499.00, '2025-07-03 23:28:51', '2025-07-03 23:28:51'),
(10, 1, 1, 2, 499.00, '2025-07-03 23:29:29', '2025-07-03 23:29:29'),
(11, 4, 11, 1, 2999.00, '2025-07-04 00:49:41', '2025-07-04 00:49:41'),
(12, 16, 25, 2, 399.00, '2025-07-07 00:02:07', '2025-07-07 00:02:07'),
(13, 1, 1, 1, 399.00, '2025-07-07 00:36:52', '2025-07-07 00:36:52'),
(14, 1, 1, 1, 399.00, '2025-07-12 00:51:13', '2025-07-12 00:51:13'),
(15, 1, 1, 2, 399.00, '2025-09-23 04:24:25', '2025-09-23 04:24:25'),
(16, 2, 7, 1, 499.00, '2025-09-23 04:24:25', '2025-09-23 04:24:25'),
(17, 1, 4, 1, 899.00, '2025-09-23 04:24:25', '2025-09-23 04:24:25'),
(18, 4, 11, 1, 499.00, '2025-09-23 04:24:25', '2025-09-23 04:24:25'),
(19, 5, 12, 2, 399.00, '2025-09-23 04:24:25', '2025-09-23 04:24:25'),
(20, 3, 9, 1, 1299.00, '2025-10-30 04:41:27', '2025-10-30 04:41:27'),
(21, 1, 1, 1, 399.00, '2025-11-01 10:22:20', '2025-11-01 10:22:20'),
(22, 5, 12, 1, 399.00, '2025-11-01 10:22:20', '2025-11-01 10:22:20'),
(23, 1, 1, 1, 399.00, '2025-11-01 10:25:17', '2025-11-01 10:25:17'),
(24, 2, 6, 1, 349.00, '2025-11-01 10:25:17', '2025-11-01 10:25:17'),
(25, 1, 1, 1, 399.00, '2025-11-01 10:30:41', '2025-11-01 10:30:41'),
(26, 1, 2, 1, 499.00, '2025-11-01 10:32:52', '2025-11-01 10:32:52'),
(27, 4, 11, 2, 499.00, '2025-11-01 10:35:44', '2025-11-01 10:35:44'),
(28, 1, 2, 2, 499.00, '2025-11-01 10:39:16', '2025-11-01 10:39:16'),
(29, 8, 17, 1, 549.00, '2025-11-01 10:44:34', '2025-11-01 10:44:34'),
(30, 2, 6, 1, 349.00, '2025-11-01 10:47:14', '2025-11-01 10:47:14'),
(31, 3, 9, 1, 1299.00, '2025-11-01 10:56:53', '2025-11-01 10:56:53'),
(32, 5, 12, 1, 399.00, '2025-11-01 11:00:11', '2025-11-01 11:00:11'),
(33, 2, 6, 1, 349.00, '2025-11-01 11:01:44', '2025-11-01 11:01:44'),
(34, 1, 2, 1, 499.00, '2025-11-01 11:04:11', '2025-11-01 11:04:11'),
(35, 1, 2, 1, 499.00, '2025-11-01 11:10:28', '2025-11-01 11:10:28'),
(36, 5, 13, 1, 699.00, '2025-11-01 11:11:30', '2025-11-01 11:11:30'),
(37, 2, 6, 1, 349.00, '2025-11-01 11:12:10', '2025-11-01 11:12:10'),
(38, 3, 9, 1, 1299.00, '2025-11-01 11:15:57', '2025-11-01 11:15:57'),
(39, 6, 14, 1, 1399.00, '2025-11-01 11:15:57', '2025-11-01 11:15:57'),
(40, 4, 11, 1, 499.00, '2025-11-03 06:00:24', '2025-11-03 06:00:24'),
(41, 2, 6, 2, 349.00, '2025-11-03 06:09:03', '2025-11-03 06:09:03'),
(42, 4, 11, 1, 499.00, '2025-11-03 06:13:04', '2025-11-03 06:13:04'),
(43, 8, 17, 1, 549.00, '2025-11-03 06:13:04', '2025-11-03 06:13:04'),
(44, 2, 6, 1, 349.00, '2025-11-03 07:29:30', '2025-11-03 07:29:30'),
(45, 3, 9, 1, 1299.00, '2025-11-03 07:29:30', '2025-11-03 07:29:30'),
(46, 2, 6, 1, 349.00, '2025-11-03 08:43:16', '2025-11-03 08:43:16'),
(47, 3, 9, 1, 1299.00, '2025-11-03 08:43:16', '2025-11-03 08:43:16'),
(48, 1, 2, 1, 499.00, '2025-11-03 08:43:16', '2025-11-03 08:43:16'),
(49, 2, 6, 1, 349.00, '2025-11-03 10:23:28', '2025-11-03 10:23:28'),
(50, 3, 9, 1, 1299.00, '2025-11-03 10:23:28', '2025-11-03 10:23:28'),
(51, 2, 6, 1, 349.00, '2025-11-03 11:14:17', '2025-11-03 11:14:17'),
(52, 1, 2, 1, 499.00, '2025-11-03 11:14:17', '2025-11-03 11:14:17'),
(53, 2, 6, 1, 349.00, '2025-11-03 11:17:38', '2025-11-03 11:17:38'),
(54, 1, 2, 1, 499.00, '2025-11-03 11:17:38', '2025-11-03 11:17:38'),
(55, 2, 6, 1, 349.00, '2025-11-03 11:19:22', '2025-11-03 11:19:22'),
(56, 1, 2, 1, 499.00, '2025-11-03 11:19:22', '2025-11-03 11:19:22'),
(57, 2, 6, 1, 349.00, '2025-11-03 11:40:50', '2025-11-03 11:40:50'),
(58, 1, 2, 1, 499.00, '2025-11-03 11:40:50', '2025-11-03 11:40:50'),
(59, 2, 6, 1, 349.00, '2025-11-03 11:43:13', '2025-11-03 11:43:13'),
(60, 1, 2, 1, 499.00, '2025-11-03 11:43:13', '2025-11-03 11:43:13'),
(61, 2, 6, 1, 349.00, '2025-11-03 11:44:53', '2025-11-03 11:44:53'),
(62, 1, 2, 1, 499.00, '2025-11-03 11:44:53', '2025-11-03 11:44:53'),
(63, 2, 6, 1, 349.00, '2025-11-03 11:47:36', '2025-11-03 11:47:36'),
(64, 1, 2, 1, 499.00, '2025-11-03 11:47:36', '2025-11-03 11:47:36'),
(65, 4, 11, 1, 499.00, '2025-11-03 12:13:57', '2025-11-03 12:13:57'),
(66, 5, 13, 1, 699.00, '2025-11-03 12:13:57', '2025-11-03 12:13:57'),
(67, 1, 2, 1, 499.00, '2025-11-03 12:13:57', '2025-11-03 12:13:57'),
(68, 2, 6, 1, 349.00, '2025-11-03 12:13:57', '2025-11-03 12:13:57'),
(69, 4, 11, 1, 499.00, '2025-11-04 03:44:05', '2025-11-04 03:44:05'),
(70, 5, 13, 1, 699.00, '2025-11-04 03:44:05', '2025-11-04 03:44:05'),
(71, 2, 6, 1, 349.00, '2025-11-04 03:45:50', '2025-11-04 03:45:50'),
(72, 3, 9, 1, 1299.00, '2025-11-04 03:45:50', '2025-11-04 03:45:50'),
(73, 2, 6, 1, 349.00, '2025-11-04 04:57:31', '2025-11-04 04:57:31'),
(74, 3, 9, 1, 1299.00, '2025-11-04 04:57:31', '2025-11-04 04:57:31'),
(75, 2, 6, 1, 349.00, '2025-11-04 05:02:55', '2025-11-04 05:02:55'),
(76, 3, 9, 1, 1299.00, '2025-11-04 05:02:55', '2025-11-04 05:02:55'),
(77, 4, 11, 1, 499.00, '2025-11-04 05:05:32', '2025-11-04 05:05:32'),
(78, 5, 13, 1, 699.00, '2025-11-04 05:05:32', '2025-11-04 05:05:32'),
(79, 2, 6, 1, 349.00, '2025-11-04 07:34:37', '2025-11-04 07:34:37'),
(80, 3, 10, 1, 999.00, '2025-12-11 07:01:12', '2025-12-11 07:01:12'),
(81, 1, 3, 1, 699.00, '2025-12-11 07:04:27', '2025-12-11 07:04:27'),
(82, 1, 3, 1, 699.00, '2025-12-11 07:09:23', '2025-12-11 07:09:23'),
(83, 1, 3, 1, 699.00, '2025-12-11 07:25:56', '2025-12-11 07:25:56'),
(84, 1, 3, 1, 699.00, '2025-12-11 07:34:27', '2025-12-11 07:34:27');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_step`
--

CREATE TABLE `tbl_order_step` (
  `step_id` bigint(20) UNSIGNED NOT NULL,
  `step_name` varchar(255) NOT NULL,
  `step_desc` varchar(250) DEFAULT NULL,
  `order_type` int(10) NOT NULL,
  `seq_no` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_order_step`
--

INSERT INTO `tbl_order_step` (`step_id`, `step_name`, `step_desc`, `order_type`, `seq_no`, `created_at`, `updated_at`) VALUES
(1, 'Ready to Dispatch', 'Your order is ready to dispatch and will be shipped shortly.\n\n', 1, 1, '2025-06-23 07:02:44', '2025-06-12 07:09:01'),
(2, 'Dispatched', ' Your order has been dispatched and is on its way to the courier.', 1, 2, '2025-06-23 07:02:44', '2025-06-23 07:02:44'),
(3, 'In Transit', 'Your order is in transit. Sit tight—it’ll arrive soon!\n\n', 1, 3, '2025-06-23 07:02:44', '2025-06-23 07:02:44'),
(4, 'Out for Delivery', 'Your order is out for delivery. Please keep your phone nearby—we may contact you if needed.', 1, 4, '2025-06-23 07:02:44', '2025-06-23 07:02:44'),
(5, 'Delivered', 'Your order has been delivered. We hope you enjoy your purchase!', 1, 5, '2025-06-23 07:02:55', '2025-06-23 07:02:55'),
(6, 'Requested', 'We’ve received your request! Our team will get back to you shortly.', 2, 1, '2025-06-23 07:03:58', '2025-06-23 07:03:58'),
(7, 'Approved', 'Your request has been approved and is being processed.\n\n', 2, 2, '2025-06-23 07:03:58', '2025-06-23 07:03:58'),
(8, 'Initiated', ' Refund process initiated. You’ll receive updates shortly.', 2, 3, '2025-06-23 07:04:24', '2025-06-23 07:04:24'),
(9, 'Refund Credited', 'Your refund has been successfully credited to your original payment method.\n\n', 2, 4, '2025-06-23 07:04:24', '2025-06-23 07:04:24'),
(10, 'Cancelled', 'Your order has been cancelled as per your request.\n\n', 2, 5, '2025-06-23 07:04:35', '2025-06-23 07:04:35'),
(11, 'Requested', 'Your request has been submitted and is awaiting review.\n\n', 3, 1, '2025-06-23 07:05:15', '2025-06-23 07:05:15'),
(12, 'Approved', 'Your request has been approved and is being processed.\n\n', 3, 2, '2025-06-23 07:05:15', '2025-06-23 07:05:15'),
(13, 'Pickup Scheduled', 'Your pickup has been scheduled. Our delivery partner will collect the item soon.\n\n', 3, 3, '2025-06-23 07:06:45', '2025-06-23 07:06:45'),
(14, 'Item Picked Up', 'We’ve picked up your item! It\'s on its way back to our warehouse.', 3, 4, '2025-06-23 07:06:45', '2025-06-23 07:06:45'),
(15, 'Dispatched', ' Your order has been dispatched and is on its way to the courier.', 3, 5, '2025-06-23 07:06:45', '2025-06-23 07:06:45'),
(16, 'In Transit', 'Your order is in transit. Sit tight—it’ll arrive soon!\n\n', 3, 6, '2025-06-23 07:06:45', '2025-06-23 07:06:45'),
(17, 'Out for Delivery', 'Your order is out for delivery. Please keep your phone nearby—we may contact you if needed.', 3, 7, '2025-06-23 07:06:45', '2025-06-23 07:06:45'),
(18, 'Delivered', 'Your order has been delivered. We hope you enjoy your purchase!', 3, 8, '2025-06-23 07:06:45', '2025-06-23 07:06:45'),
(19, 'Requested', 'We’ve received your request! Our team will get back to you shortly.', 4, 1, '2025-06-23 07:07:27', '2025-06-23 07:07:27'),
(20, 'Request Under Review', 'Your request is currently under review. We’ll notify you once a decision is made.', 4, 2, '2025-06-23 07:07:27', '2025-06-23 07:07:27'),
(21, 'Return Approved', 'Your return request has been approved. We will initiate the pickup shortly.\n\n', 4, 3, '2025-06-23 07:08:46', '2025-06-23 07:08:46'),
(22, 'Pickup Scheduled', 'Pickup has been scheduled. Our delivery partner will collect the item soon.\n\n', 4, 4, '2025-06-23 07:08:46', '2025-06-23 07:08:46'),
(23, 'Item Picked Up', 'We’ve picked up your item! It\'s on its way back to our warehouse.', 4, 5, '2025-06-23 07:08:46', '2025-06-23 07:08:46'),
(24, 'Refund Initiated', ' Refund process initiated. You’ll receive updates shortly.', 4, 6, '2025-06-23 07:08:46', '2025-06-23 07:08:46'),
(25, 'Refund Credited', 'Your refund has been successfully credited to your original payment method.\n\n', 4, 7, '2025-06-23 07:08:46', '2025-06-23 07:08:46');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_page_seo`
--

CREATE TABLE `tbl_page_seo` (
  `seo_id` bigint(20) UNSIGNED NOT NULL,
  `page_nm` varchar(255) NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` text DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_page_seo`
--

INSERT INTO `tbl_page_seo` (`seo_id`, `page_nm`, `meta_title`, `meta_keyword`, `meta_description`, `created_at`, `updated_at`) VALUES
(1, 'Home-Page', 'Home Page', 'Home', 'Home', '2025-07-04 01:40:40', '2025-07-04 01:40:46'),
(2, 'About-Page', 'About Us', 'About Us', 'About Us', '2025-07-04 01:41:26', '2025-07-04 01:41:26'),
(3, 'Shop-Page', 'Shop', 'Shop', 'Shop', '2025-07-04 01:41:31', '2025-07-04 01:41:31'),
(4, 'Contact-Page', 'Contact Us', 'Contact Us', 'Contact Us', '2025-07-04 01:41:50', '2025-07-04 01:41:50'),
(5, 'Blog-Page', 'blog', 'blog', 'blog', '2025-07-04 01:41:56', '2025-07-04 01:41:56'),
(6, 'Cart-Page', 'Cart', 'Cart', 'Cart', '2025-07-04 01:42:02', '2025-07-04 01:42:02'),
(7, 'WishList-Page', 'Wishlist', 'Wishlist', 'Wishlist', '2025-07-04 01:42:10', '2025-07-04 01:42:10'),
(8, 'Check-Out-Page', 'Checkout', 'Checkout', 'Checkout', '2025-07-04 01:42:17', '2025-07-04 01:42:17'),
(9, 'Login-Page', 'Logib', 'Logib', 'Logib', '2025-07-04 01:48:04', '2025-07-04 01:48:04'),
(10, 'Register-Page', 'rwgister', NULL, NULL, '2025-07-04 01:48:09', '2025-07-04 01:48:09');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product`
--

CREATE TABLE `tbl_product` (
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `product_cd` varchar(250) DEFAULT NULL,
  `product_nm` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `product_thumbnail_img` varchar(255) NOT NULL DEFAULT 'image-upload.png',
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `sub_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `low_stock_qty` int(11) NOT NULL DEFAULT 0,
  `product_live_area` varchar(255) DEFAULT NULL,
  `discount` int(11) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `product_tag` text DEFAULT NULL,
  `product_description` text DEFAULT NULL,
  `total_qty` int(11) NOT NULL DEFAULT 0,
  `remaining_qty` int(11) NOT NULL DEFAULT 0,
  `reserve_qty` int(11) NOT NULL DEFAULT 0,
  `sell_qty` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_product`
--

INSERT INTO `tbl_product` (`product_id`, `product_cd`, `product_nm`, `slug`, `product_thumbnail_img`, `category_id`, `sub_category_id`, `low_stock_qty`, `product_live_area`, `discount`, `meta_title`, `meta_keyword`, `meta_description`, `product_tag`, `product_description`, `total_qty`, `remaining_qty`, `reserve_qty`, `sell_qty`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'PROD0001', 'Loafers', 'loafers', '276_20250703041636.png', 1, 1, 5, '2,3,4', 10, 'Loafers', 'Loafers', 'Loafers', 'Loafers', 'Loafers', 60, 33, 10, 27, 1, NULL, '2025-12-11 07:34:27', NULL),
(2, 'PROD0002', 'Oxfords', 'oxfords', '388_20250703041919.png', 2, 2, 5, '1,2,3,4', NULL, 'Oxfords', 'Oxfords', 'Oxfords', 'Oxfords', 'Oxfords', 20, -2, 6, 22, 1, NULL, '2025-11-04 07:34:37', NULL),
(3, 'PROD0003', 'Derby Shoes', 'derby-shoes', '896_20250703041938.png', 3, 3, 5, '1,2,3,4', 15, 'Derby Shoes', 'Derby Shoes', 'Derby Shoes', 'Derby Shoes', 'Derby Shoes', 30, 18, 4, 12, 1, NULL, '2025-12-11 07:01:12', NULL),
(4, 'PROD0004', 'Brogues', 'brogues', '976_20250703041959.png', 1, 1, 5, '1,2,3,4', NULL, 'Brogues', 'Brogues', 'Brogues', 'Brogues', 'Brogues', 10, 1, 3, 9, 1, NULL, '2025-11-04 05:05:32', NULL),
(5, 'PROD0005', 'Chelsea Boots', 'chelsea-boots', '320_20250703042018.png', 2, 2, 5, '1,3', NULL, 'Chelsea Boots', 'Chelsea Boots', 'Chelsea Boots', 'Chelsea Boots', 'Chelsea Boots', 15, 6, 4, 9, 1, NULL, '2025-11-04 05:05:32', NULL),
(6, 'PROD0006', 'Sneakers', 'sneakers', '504_20250703042818.png', 3, 3, 5, '1,3', 24, 'Sneakers', 'Sneakers', 'Sneakers', 'Sneakers', 'Sneakers', 20, 19, 5, 1, 1, NULL, '2025-11-01 11:15:57', NULL),
(7, 'PROD0007', 'Slip-ons', 'slip-ons', '797_20250703042845.png', 3, 3, 5, '1,3', NULL, 'Slip-ons', 'Slip-ons', 'Slip-ons', 'Slip-ons', 'Slip-ons', 10, 10, 2, 0, 1, NULL, '2025-07-04 04:59:23', NULL),
(8, 'PROD0008', 'Monk Straps', 'monk-straps', '967_20250703042856.png', 2, 2, 5, '1,2,3', NULL, 'Monk Straps', 'Monk Straps', 'Monk Straps', 'Monk Straps', 'Monk Straps', 12, 10, 5, 2, 1, NULL, '2025-11-03 06:13:04', NULL),
(9, 'PROD0009', 'Chukka Boots', 'chukka-boots', '53_20250703042906.png', 1, 1, 5, '1,2,3,4', 9, 'Chukka Boots', 'Chukka Boots', 'Chukka Boots', 'Chukka Boots', 'Chukka Boots', 10, 10, 2, 0, 1, NULL, '2025-07-04 05:31:14', NULL),
(10, 'PROD0010', 'High Tops', 'high-tops', '538_20250703042920.png', 2, 2, 10, '1,2,3,4', 4, 'High Tops', 'High Tops', 'High Tops', 'High Tops', 'High Tops', 30, 30, 10, 0, 1, NULL, '2025-07-04 05:28:39', NULL),
(11, 'PROD0011', 'Running Shoes', 'running-shoes', 'image-upload.png', 3, 3, 5, NULL, 10, 'Running Shoes', 'Running Shoes', 'Running Shoes', NULL, NULL, 0, 0, 0, 0, 0, NULL, '2025-07-02 22:56:37', '2025-07-02 22:56:37'),
(12, 'PROD0012', 'Walking Shoes', 'walking-shoes', 'image-upload.png', 2, 2, 5, NULL, 5, 'Walking Shoes', 'Walking Shoes', 'Walking Shoes', NULL, NULL, 0, 0, 0, 0, 0, NULL, '2025-07-02 22:56:57', '2025-07-02 22:56:57'),
(13, 'PROD0013', 'Moccasins', 'moccasins', 'image-upload.png', 1, 1, 5, NULL, 15, 'Moccasins', 'Moccasins', 'Moccasins', NULL, NULL, 0, 0, 0, 0, 0, NULL, '2025-07-02 22:56:53', '2025-07-02 22:56:53'),
(14, 'PROD0014', 'Boat Shoes', 'boat-shoes', 'image-upload.png', 2, 2, 5, NULL, 5, 'Boat Shoes', 'Boat Shoes', 'Boat Shoes', NULL, NULL, 0, 0, 0, 0, 0, NULL, '2025-07-02 22:56:48', '2025-07-02 22:56:48'),
(15, 'PROD0015', 'Espadrilles', 'espadrilles', 'image-upload.png', 3, 3, 5, '2', 15, 'Espadrilles', 'Espadrilles', 'Espadrilles', NULL, NULL, 0, 0, 0, 0, 0, NULL, '2025-07-02 22:56:43', '2025-07-02 22:56:43'),
(16, 'PROD0011', 'Test Shoes', 'test-shoes', '416_20250707050146.png', 1, 1, 10, ',1', 10, 'Test Shoes', 'Test Shoes', 'Test Shoes', 'Test Shoes', 'Test Shoes', 15, 15, 3, 0, 1, NULL, '2025-07-07 00:33:16', NULL),
(17, 'PROD0012', 'New Product', 'new-product', 'image-upload.png', 2, 2, 10, NULL, 10, 'New Product', 'New Product', 'New Product', NULL, NULL, 28, 28, 0, 0, 0, NULL, '2025-07-07 05:35:24', NULL),
(18, 'PROD0013', 'The New Fast Shoes', 'the-new-fast-shoes', '536_20251223052848.png', 1, 1, 10, ',2', 10, 'The New Fast Shoes', 'The New Fast Shoes', 'The New Fast Shoes', 'test', 'test', 50, 50, 0, 0, 0, NULL, '2025-12-23 05:28:48', NULL),
(19, 'PROD0014', 'Addiadas', 'addiadas', 'image-upload.png', 1, 1, 5, ',4', 10, 'Addidas', 'addidas', 'addidas', NULL, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(20, 'PROD0015', 'skido', 'skido', 'image-upload.png', 3, 3, 5, ',2', NULL, NULL, NULL, NULL, NULL, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(21, 'PROD0016', 'picolo', 'picolo', 'image-upload.png', 2, 2, 5, ',3', NULL, 'picolo', 'picolo', 'picolo', NULL, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(22, 'PROD0017', 'nifty-scarf', 'nifty-scarf', 'image-upload.png', 3, 3, 4, ',1', 10, 'nifty-scarf', 'nifty-scarf', 'nifty-scarf', NULL, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL),
(23, 'PROD0018', 'berlindia', 'berlindia', 'image-upload.png', 1, 1, 5, ',4', NULL, 'Berlindia', 'berlindia', 'berlindia', NULL, NULL, 0, 0, 0, 0, 0, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_img`
--

CREATE TABLE `tbl_product_img` (
  `img_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `color_id` bigint(20) UNSIGNED NOT NULL,
  `image_nm` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_product_img`
--

INSERT INTO `tbl_product_img` (`img_id`, `product_id`, `color_id`, `image_nm`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, '977_20250703042945.png', 1, '2025-07-02 22:59:45', '2025-07-02 23:00:01', NULL),
(2, 1, 3, '195_20250703042957.png', 1, '2025-07-02 22:59:57', '2025-07-02 23:00:01', NULL),
(3, 2, 1, '152_20250703043011.png', 1, '2025-07-02 23:00:11', '2025-07-02 23:00:17', NULL),
(4, 2, 4, '382_20250703043016.png', 1, '2025-07-02 23:00:16', '2025-07-02 23:00:17', NULL),
(5, 3, 1, '331_20250703043027.png', 1, '2025-07-02 23:00:27', '2025-07-02 23:00:33', NULL),
(6, 3, 2, '434_20250703043032.png', 1, '2025-07-02 23:00:32', '2025-07-02 23:00:33', NULL),
(7, 4, 3, '407_20250703043047.png', 1, '2025-07-02 23:00:47', '2025-07-02 23:00:48', NULL),
(8, 5, 4, '831_20250703043102.png', 1, '2025-07-02 23:01:03', '2025-07-02 23:01:03', NULL),
(9, 6, 1, '162_20250703043112.png', 0, '2025-07-02 23:01:12', '2025-07-02 23:01:13', '2025-07-02 23:01:13'),
(10, 6, 1, '568_20250703043119.png', 1, '2025-07-02 23:01:19', '2025-07-02 23:01:20', NULL),
(11, 7, 2, '88_20250703043132.png', 1, '2025-07-02 23:01:32', '2025-07-02 23:01:39', NULL),
(12, 7, 3, '936_20250703043138.png', 1, '2025-07-02 23:01:38', '2025-07-02 23:01:39', NULL),
(13, 8, 3, '279_20250703043149.png', 1, '2025-07-02 23:01:49', '2025-07-02 23:01:50', NULL),
(14, 9, 2, '447_20250703043200.png', 1, '2025-07-02 23:02:00', '2025-07-02 23:02:01', NULL),
(15, 10, 1, '192_20250703043209.png', 1, '2025-07-02 23:02:09', '2025-07-02 23:02:22', NULL),
(16, 10, 3, '997_20250703043216.png', 1, '2025-07-02 23:02:16', '2025-07-02 23:02:22', NULL),
(17, 10, 4, '423_20250703043221.png', 1, '2025-07-02 23:02:21', '2025-07-02 23:02:22', NULL),
(18, 16, 1, '256_20250707050113.png', 1, '2025-07-06 23:31:13', '2025-07-06 23:31:46', NULL),
(19, 16, 3, '112_20250707050121.png', 1, '2025-07-06 23:31:21', '2025-07-06 23:31:46', NULL),
(20, 16, 1, '566_20250707050130.png', 1, '2025-07-06 23:31:30', '2025-07-06 23:31:46', NULL),
(21, 16, 3, '437_20250707050144.png', 1, '2025-07-06 23:31:44', '2025-07-06 23:31:46', NULL),
(22, 18, 1, '534_20251223052727.png', 1, '2025-12-23 05:27:27', '2025-12-23 05:28:48', NULL),
(23, 18, 2, '616_20251223052742.png', 1, '2025-12-23 05:27:42', '2025-12-23 05:28:48', NULL),
(24, 18, 3, '77_20251223052801.png', 1, '2025-12-23 05:28:01', '2025-12-23 05:28:48', NULL),
(25, 18, 4, '592_20251223052819.png', 1, '2025-12-23 05:28:19', '2025-12-23 05:28:48', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_review`
--

CREATE TABLE `tbl_product_review` (
  `review_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `star` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_product_review`
--

INSERT INTO `tbl_product_review` (`review_id`, `product_id`, `order_id`, `name`, `email`, `star`, `description`, `created_at`, `updated_at`) VALUES
(1, 3, 4, 'Mukesh Suthar', 'mukesh@gmail.com', '5', 'Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry\'s standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with', NULL, NULL),
(2, 3, 5, 'Dhaval Thakor', 'dhaval@gmail.com', '3', 't is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using \'Content here, content here\', making it look like readable English. Many desktop publishing packages and web page editors now use Lorem Ipsum as their default model text, and a search for \'lorem ipsum\' will uncover many web sites still in their infancy. Various versions have evolved over the years, someti', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_sell`
--

CREATE TABLE `tbl_product_sell` (
  `product_sell_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `stock_id` int(11) NOT NULL,
  `vender_id` bigint(20) UNSIGNED NOT NULL,
  `color_id` bigint(20) UNSIGNED NOT NULL,
  `size_id` bigint(20) UNSIGNED NOT NULL,
  `total_qty` int(11) NOT NULL,
  `purchase_price` decimal(10,2) NOT NULL,
  `reserve_qty` int(11) NOT NULL DEFAULT 0,
  `sell_price` decimal(10,2) DEFAULT NULL,
  `offer_price` decimal(10,2) DEFAULT NULL,
  `remain_qty` int(11) NOT NULL DEFAULT 0,
  `sell_qty` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_product_sell`
--

INSERT INTO `tbl_product_sell` (`product_sell_id`, `product_id`, `stock_id`, `vender_id`, `color_id`, `size_id`, `total_qty`, `purchase_price`, `reserve_qty`, `sell_price`, `offer_price`, `remain_qty`, `sell_qty`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 0, 1, 1, 1, 10, 199.00, 2, 399.00, 499.00, 2, 8, 1, '2025-07-02 22:52:02', '2025-11-01 10:30:41', NULL),
(2, 1, 0, 1, 1, 2, 10, 299.00, 2, 499.00, 699.00, -4, 14, 1, '2025-07-02 22:52:02', '2025-11-03 12:13:57', NULL),
(3, 1, 0, 1, 1, 4, 10, 499.00, 2, 699.00, 899.00, 6, 4, 1, '2025-07-02 22:52:02', '2025-12-11 07:34:27', NULL),
(4, 1, 0, 1, 3, 2, 10, 699.00, 2, 899.00, 999.00, 9, 1, 1, '2025-07-02 22:52:02', '2025-09-23 04:24:25', NULL),
(5, 1, 0, 1, 3, 4, 10, 299.00, 2, 399.00, 699.00, 10, 0, 1, '2025-07-02 22:52:02', '2025-07-02 22:52:02', NULL),
(6, 2, 0, 1, 1, 1, 10, 249.00, 2, 349.00, 549.00, -11, 21, 1, '2025-07-02 22:52:42', '2025-11-04 07:34:37', NULL),
(7, 2, 0, 1, 4, 3, 5, 299.00, 2, 499.00, 899.00, 4, 1, 1, '2025-07-02 22:52:42', '2025-09-23 04:24:25', NULL),
(8, 2, 0, 1, 4, 2, 5, 899.00, 2, 999.00, 1299.00, 5, 0, 1, '2025-07-02 22:52:42', '2025-07-02 22:52:42', NULL),
(9, 3, 0, 1, 1, 1, 10, 899.00, 2, 1299.00, 1599.00, -1, 11, 1, '2025-07-02 22:53:12', '2025-11-04 05:02:55', NULL),
(10, 3, 0, 1, 2, 3, 20, 799.00, 2, 999.00, 1199.00, 19, 1, 1, '2025-07-02 22:53:12', '2025-12-11 07:01:12', NULL),
(11, 4, 0, 1, 3, 4, 10, 299.00, 3, 499.00, 699.00, 1, 9, 1, '2025-07-02 22:53:36', '2025-11-04 05:05:32', NULL),
(12, 5, 0, 1, 4, 3, 7, 199.00, 2, 399.00, 499.00, 2, 5, 1, '2025-07-02 22:54:03', '2025-11-01 11:00:11', NULL),
(13, 5, 0, 1, 4, 2, 8, 499.00, 2, 699.00, 799.00, 4, 4, 1, '2025-07-02 22:54:03', '2025-11-04 05:05:32', NULL),
(14, 6, 0, 1, 1, 3, 20, 999.00, 5, 1399.00, 1499.00, 19, 1, 1, '2025-07-02 22:54:47', '2025-11-01 11:15:57', NULL),
(15, 7, 0, 1, 2, 2, 4, 299.00, 1, 349.00, 499.00, 4, 0, 1, '2025-07-02 22:55:14', '2025-07-02 22:55:14', NULL),
(16, 7, 0, 1, 3, 4, 6, 499.00, 1, 699.00, 799.00, 6, 0, 1, '2025-07-02 22:55:14', '2025-07-02 22:55:14', NULL),
(17, 8, 0, 1, 3, 1, 6, 299.00, 3, 549.00, 899.00, 4, 2, 1, '2025-07-02 22:56:13', '2025-11-03 06:13:04', NULL),
(18, 8, 0, 1, 3, 4, 6, 899.00, 2, 1199.00, 1399.00, 6, 0, 1, '2025-07-02 22:56:13', '2025-07-02 22:56:13', NULL),
(19, 9, 0, 1, 2, 2, 10, 199.00, 2, 499.00, 599.00, 10, 0, 1, '2025-07-02 22:56:30', '2025-07-02 22:56:30', NULL),
(20, 10, 0, 1, 1, 1, 5, 199.00, 2, 399.00, 499.00, 5, 0, 1, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(21, 10, 0, 1, 1, 2, 5, 449.00, 2, 699.00, 899.00, 5, 0, 1, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(22, 10, 0, 1, 3, 3, 10, 299.00, 2, 549.00, 699.00, 10, 0, 1, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(23, 10, 0, 1, 4, 4, 5, 699.00, 2, 849.00, 999.00, 5, 0, 1, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(24, 10, 0, 1, 4, 1, 5, 789.00, 2, 999.00, 1599.00, 5, 0, 1, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(25, 16, 0, 1, 1, 1, 3, 199.00, 1, 399.00, 499.00, 3, 0, 1, '2025-07-06 23:30:26', '2025-07-07 00:33:16', NULL),
(26, 16, 0, 1, 3, 2, 3, 299.00, 1, 599.00, 799.00, 3, 0, 1, '2025-07-06 23:30:26', '2025-07-06 23:30:26', NULL),
(27, 16, 0, 1, 3, 3, 4, 499.00, 1, 799.00, 999.00, 4, 0, 1, '2025-07-06 23:30:26', '2025-07-06 23:30:26', NULL),
(28, 16, 0, 1, 1, 1, 5, 999.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-06 23:51:35', '2025-07-06 23:51:35', NULL),
(29, 17, 16, 1, 1, 1, 10, 199.00, 0, 0.00, 0.00, 8, 0, 0, '2025-07-07 03:40:06', '2025-07-07 05:35:24', NULL),
(30, 17, 17, 1, 1, 1, 5, 300.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-07 03:59:42', '2025-07-07 03:59:42', NULL),
(31, 17, 17, 1, 3, 3, 5, 800.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-07 03:59:42', '2025-07-07 03:59:42', NULL),
(32, 17, 17, 1, 4, 4, 10, 900.00, 0, 0.00, 0.00, 10, 0, 0, '2025-07-07 03:59:42', '2025-07-07 03:59:42', NULL),
(33, 1, 18, 1, 2, 2, 10, 199.00, 0, 0.00, 0.00, 10, 0, 0, '2025-07-07 04:33:49', '2025-07-07 04:33:49', NULL),
(34, 18, 19, 1, 1, 1, 10, 199.00, 0, 0.00, 0.00, 10, 0, 0, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(35, 18, 19, 1, 1, 2, 10, 299.00, 0, 0.00, 0.00, 10, 0, 0, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(36, 18, 19, 1, 2, 3, 5, 399.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(37, 18, 19, 1, 2, 4, 5, 499.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(38, 18, 19, 1, 3, 1, 5, 599.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(39, 18, 19, 1, 3, 3, 5, 699.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(40, 18, 19, 1, 4, 2, 5, 799.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(41, 18, 19, 1, 4, 4, 5, 899.00, 0, 0.00, 0.00, 5, 0, 0, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_return`
--

CREATE TABLE `tbl_purchase_return` (
  `return_id` bigint(20) UNSIGNED NOT NULL,
  `invoice_no` varchar(255) NOT NULL,
  `vender_id` bigint(20) UNSIGNED NOT NULL,
  `return_date` date NOT NULL,
  `qty_return` int(11) NOT NULL DEFAULT 0,
  `return_reason` varchar(255) DEFAULT NULL,
  `remarks` varchar(250) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_purchase_return`
--

INSERT INTO `tbl_purchase_return` (`return_id`, `invoice_no`, `vender_id`, `return_date`, `qty_return`, `return_reason`, `remarks`, `status`, `created_at`, `updated_at`) VALUES
(1, 'INVOICE9090', 1, '2025-07-07', 2, 'Wrong Product', NULL, '0', '2025-07-07 05:35:24', '2025-07-09 00:25:19');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_purchase_return_detail`
--

CREATE TABLE `tbl_purchase_return_detail` (
  `return_detail_id` bigint(20) UNSIGNED NOT NULL,
  `return_id` bigint(20) UNSIGNED NOT NULL,
  `product_sell_id` bigint(20) UNSIGNED NOT NULL,
  `return_qty` int(11) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_purchase_return_detail`
--

INSERT INTO `tbl_purchase_return_detail` (`return_detail_id`, `return_id`, `product_sell_id`, `return_qty`, `created_at`, `updated_at`) VALUES
(1, 1, 29, 2, '2025-07-07 05:35:24', '2025-07-07 05:35:24');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_return_images`
--

CREATE TABLE `tbl_return_images` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) NOT NULL,
  `status` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_return_images`
--

INSERT INTO `tbl_return_images` (`id`, `order_id`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 3, '790_20250703050608.png', 1, NULL, NULL),
(2, 3, '690_20250703050621.png', 1, NULL, NULL),
(3, 7, '271_20250707055316.png', 1, NULL, NULL),
(4, 7, '35_20250707055329.png', 1, NULL, NULL),
(5, 9, '145_20250712062330.png', 1, NULL, NULL),
(6, 9, '543_20250712062348.png', 1, NULL, NULL),
(7, 43, '395_20251104111647.png', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_role_permission`
--

CREATE TABLE `tbl_role_permission` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `role_nm` varchar(255) NOT NULL,
  `permission_nm` longtext NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_role_permission`
--

INSERT INTO `tbl_role_permission` (`id`, `role_nm`, `permission_nm`, `user_id`, `created_at`, `updated_at`) VALUES
(1, 'Stock Manager', 'Manage-Stock-Published,Manage-Stock-Draft,Manage-Stock-Market-Place', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_setting`
--

CREATE TABLE `tbl_setting` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `website_title` varchar(255) DEFAULT NULL,
  `about` text DEFAULT NULL,
  `contact_1` varchar(255) DEFAULT NULL,
  `contact_2` varchar(255) DEFAULT NULL,
  `email_1` varchar(255) DEFAULT NULL,
  `email_2` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `header_logo` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_setting`
--

INSERT INTO `tbl_setting` (`id`, `website_title`, `about`, `contact_1`, `contact_2`, `email_1`, `email_2`, `address`, `header_logo`, `footer_logo`, `created_at`, `updated_at`) VALUES
(1, 'de', '<p>ce the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the</p>', '4354', '435', 'ds', 'sdf', 'fsddsf sd', '866_20250705045636.png', '290_20250705045500.png', NULL, '2025-07-04 23:37:19');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shipping_billing_address`
--

CREATE TABLE `tbl_shipping_billing_address` (
  `address_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `address_type` varchar(255) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `phone_no` varchar(255) NOT NULL,
  `country` varchar(255) NOT NULL,
  `street_address_1` varchar(255) NOT NULL,
  `street_address_2` varchar(255) DEFAULT NULL,
  `city` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `pincode` varchar(255) NOT NULL,
  `email_address` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_shipping_billing_address`
--

INSERT INTO `tbl_shipping_billing_address` (`address_id`, `user_id`, `address_type`, `first_name`, `last_name`, `company_name`, `phone_no`, `country`, `street_address_1`, `street_address_2`, `city`, `state`, `pincode`, `email_address`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 10, 'SA', 'Mukesh', 'Suthar', NULL, '7296930519', 'India', '1, Thakur ji Gali', 'Sutharo ka vaas', 'Kota', 'Punjab', '307001', 'mukeshsthr690@gmail.com', '2025-07-02 23:19:15', '2025-07-03 04:03:37', NULL),
(2, 10, 'BA', 'Dhawal', 'Thakor', 'demo', '7867564534', 'India', 'Sutharo ka vaas', 'thakurji gali krishnaganj', 'Kota', 'Manipur', '307001', 'superadmin@gmail.com', '2025-07-03 03:51:41', '2025-07-03 04:03:47', NULL),
(3, 11, 'SA', 'Anil', 'Patel', NULL, '7867564534', 'India', 'Sutharo ka vaas', 'thakurji gali krishnaganj', 'Kota', 'Nagaland', '307001', 'anil@gmail.com', '2025-07-06 23:56:56', '2025-07-06 23:56:56', NULL),
(4, 11, 'BA', 'Anil', 'Patel', NULL, '7296930519', 'India', 'Anadra Choraha', 'thakurji gali krishnaganj', 'krishnaganj', 'Madhya Pradesh', '307001', 'anil123@gmail.com', '2025-07-06 23:57:29', '2025-07-06 23:57:29', NULL),
(5, 13, 'SA', 'Jiglo', 'Jansari j', 'zetko', '1234432144', 'IND', '22 sankalp falts', 'highway road, palanpur', 'palanpur', 'gujarat', '1212', 'jigo@gmail.com', '2025-09-24 05:19:02', '2025-09-24 06:41:03', NULL),
(6, 13, 'BA', 'jj', 'jansari', 'z tech', '1234432166', 'India', '10', 'abc buliding, palanpur', 'mehsana', 'gujarat', '1214', 'jj@gmail com', '2025-09-24 05:37:41', '2025-09-24 06:42:54', NULL),
(7, 15, 'SA', 'Hardk', 'Iv', NULL, '8980704575', 'India', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', '384002', 'hardiktest@gmail.com', '2025-10-30 04:35:22', '2025-10-30 04:35:22', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_size`
--

CREATE TABLE `tbl_size` (
  `size_id` bigint(20) UNSIGNED NOT NULL,
  `size` varchar(255) NOT NULL,
  `seq_no` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_size`
--

INSERT INTO `tbl_size` (`size_id`, `size`, `seq_no`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '1-2Y', 1, '2025-06-13 08:54:44', '2025-06-13 08:54:44', NULL),
(2, '2-4Y', 2, '2025-06-13 08:54:51', '2025-06-13 08:54:51', NULL),
(3, '4-8Y', 3, '2025-06-13 08:54:59', '2025-06-13 08:54:59', NULL),
(4, '8-12Y', 4, '2025-06-13 08:55:08', '2025-06-13 08:55:08', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock`
--

CREATE TABLE `tbl_stock` (
  `stock_id` bigint(20) UNSIGNED NOT NULL,
  `prodct_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_total_qty` int(11) NOT NULL DEFAULT 0,
  `invoice_no` varchar(255) DEFAULT NULL,
  `vender_id` bigint(20) UNSIGNED NOT NULL,
  `purchase_date` date NOT NULL,
  `total_amt` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_stock`
--

INSERT INTO `tbl_stock` (`stock_id`, `prodct_id`, `purchase_total_qty`, `invoice_no`, `vender_id`, `purchase_date`, `total_amt`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 50, 'INVOICE0001', 1, '2025-07-03', 19950.00, NULL, NULL, NULL),
(2, 2, 20, 'INVOICE0002', 1, '2025-07-03', 8480.00, NULL, NULL, NULL),
(3, 3, 30, 'INVOICE0001', 1, '2025-07-03', 24970.00, NULL, NULL, NULL),
(4, 4, 10, 'INVOICE0003', 1, '2025-07-03', 2990.00, NULL, NULL, NULL),
(5, 5, 15, 'INVOICE0001', 1, '2025-07-03', 5385.00, NULL, NULL, NULL),
(6, 6, 20, 'INVOICE0004', 1, '2025-07-03', 19980.00, NULL, NULL, NULL),
(7, 7, 10, 'INVOICE0005', 1, '2025-07-03', 4190.00, NULL, NULL, NULL),
(8, 8, 12, 'INVOICE0005', 1, '2025-07-03', 7188.00, NULL, NULL, NULL),
(9, 9, 10, 'INVOICE0001', 1, '2025-07-03', 1990.00, NULL, NULL, NULL),
(10, 10, 30, 'INVOICE0005', 1, '2025-07-03', 13670.00, NULL, NULL, NULL),
(11, 16, 10, 'INVOICE000015', 1, '2025-07-07', 3490.00, NULL, NULL, NULL),
(12, 16, 5, 'INVOICE0005', 1, '2025-07-07', 4995.00, NULL, NULL, NULL),
(16, 17, 10, 'INVOICE9090', 1, '2025-07-07', 1990.00, NULL, NULL, NULL),
(17, 17, 20, 'INVOICE9090', 1, '2025-07-07', 14500.00, NULL, NULL, NULL),
(18, 1, 10, 'INVOICE9090', 1, '2025-07-07', 1990.00, NULL, NULL, NULL),
(19, 18, 50, 'INVOICE7878', 1, '2025-07-08', 24450.00, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_stock_variant`
--

CREATE TABLE `tbl_stock_variant` (
  `stock_variant_id` bigint(20) UNSIGNED NOT NULL,
  `stock_id` bigint(20) UNSIGNED NOT NULL,
  `color_id` bigint(20) UNSIGNED NOT NULL,
  `size_id` bigint(20) UNSIGNED NOT NULL,
  `qty_purchase` int(11) NOT NULL,
  `price_per_unit` decimal(10,2) NOT NULL,
  `total_amt` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_stock_variant`
--

INSERT INTO `tbl_stock_variant` (`stock_variant_id`, `stock_id`, `color_id`, `size_id`, `qty_purchase`, `price_per_unit`, `total_amt`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, 10, 199.00, 1990.00, '2025-07-02 22:52:02', '2025-07-02 22:52:02', NULL),
(2, 1, 1, 2, 10, 299.00, 2990.00, '2025-07-02 22:52:02', '2025-07-02 22:52:02', NULL),
(3, 1, 1, 4, 10, 499.00, 4990.00, '2025-07-02 22:52:02', '2025-07-02 22:52:02', NULL),
(4, 1, 3, 2, 10, 699.00, 6990.00, '2025-07-02 22:52:02', '2025-07-02 22:52:02', NULL),
(5, 1, 3, 4, 10, 299.00, 2990.00, '2025-07-02 22:52:02', '2025-07-02 22:52:02', NULL),
(6, 2, 1, 1, 10, 249.00, 2490.00, '2025-07-02 22:52:42', '2025-07-02 22:52:42', NULL),
(7, 2, 4, 3, 5, 299.00, 1495.00, '2025-07-02 22:52:42', '2025-07-02 22:52:42', NULL),
(8, 2, 4, 2, 5, 899.00, 4495.00, '2025-07-02 22:52:42', '2025-07-02 22:52:42', NULL),
(9, 3, 1, 1, 10, 899.00, 8990.00, '2025-07-02 22:53:12', '2025-07-02 22:53:12', NULL),
(10, 3, 2, 3, 20, 799.00, 15980.00, '2025-07-02 22:53:12', '2025-07-02 22:53:12', NULL),
(11, 4, 3, 4, 10, 299.00, 2990.00, '2025-07-02 22:53:36', '2025-07-02 22:53:36', NULL),
(12, 5, 4, 3, 7, 199.00, 1393.00, '2025-07-02 22:54:03', '2025-07-02 22:54:03', NULL),
(13, 5, 4, 2, 8, 499.00, 3992.00, '2025-07-02 22:54:03', '2025-07-02 22:54:03', NULL),
(14, 6, 1, 3, 20, 999.00, 19980.00, '2025-07-02 22:54:47', '2025-07-02 22:54:47', NULL),
(15, 7, 2, 2, 4, 299.00, 1196.00, '2025-07-02 22:55:14', '2025-07-02 22:55:14', NULL),
(16, 7, 3, 4, 6, 499.00, 2994.00, '2025-07-02 22:55:14', '2025-07-02 22:55:14', NULL),
(17, 8, 3, 1, 6, 299.00, 1794.00, '2025-07-02 22:56:13', '2025-07-02 22:56:13', NULL),
(18, 8, 3, 4, 6, 899.00, 5394.00, '2025-07-02 22:56:13', '2025-07-02 22:56:13', NULL),
(19, 9, 2, 2, 10, 199.00, 1990.00, '2025-07-02 22:56:30', '2025-07-02 22:56:30', NULL),
(20, 10, 1, 1, 5, 199.00, 995.00, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(21, 10, 1, 2, 5, 449.00, 2245.00, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(22, 10, 3, 3, 10, 299.00, 2990.00, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(23, 10, 4, 4, 5, 699.00, 3495.00, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(24, 10, 4, 1, 5, 789.00, 3945.00, '2025-07-02 22:57:55', '2025-07-02 22:57:55', NULL),
(25, 11, 1, 1, 3, 199.00, 597.00, '2025-07-06 23:30:26', '2025-07-06 23:30:26', NULL),
(26, 11, 3, 2, 3, 299.00, 897.00, '2025-07-06 23:30:26', '2025-07-06 23:30:26', NULL),
(27, 11, 3, 3, 4, 499.00, 1996.00, '2025-07-06 23:30:26', '2025-07-06 23:30:26', NULL),
(28, 12, 1, 1, 5, 999.00, 4995.00, '2025-07-06 23:51:35', '2025-07-06 23:51:35', NULL),
(29, 13, 1, 1, 10, 199.00, 1990.00, '2025-07-07 03:36:38', '2025-07-07 03:36:38', NULL),
(30, 14, 1, 1, 10, 199.00, 1990.00, '2025-07-07 03:37:00', '2025-07-07 03:37:00', NULL),
(31, 15, 1, 1, 10, 199.00, 1990.00, '2025-07-07 03:38:06', '2025-07-07 03:38:06', NULL),
(32, 16, 1, 1, 10, 199.00, 1990.00, '2025-07-07 03:40:06', '2025-07-07 03:40:06', NULL),
(33, 17, 1, 1, 5, 300.00, 1500.00, '2025-07-07 03:59:42', '2025-07-07 03:59:42', NULL),
(34, 17, 3, 3, 5, 800.00, 4000.00, '2025-07-07 03:59:42', '2025-07-07 03:59:42', NULL),
(35, 17, 4, 4, 10, 900.00, 9000.00, '2025-07-07 03:59:42', '2025-07-07 03:59:42', NULL),
(36, 18, 2, 2, 10, 199.00, 1990.00, '2025-07-07 04:33:49', '2025-07-07 04:33:49', NULL),
(37, 19, 1, 1, 10, 199.00, 1990.00, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(38, 19, 1, 2, 10, 299.00, 2990.00, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(39, 19, 2, 3, 5, 399.00, 1995.00, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(40, 19, 2, 4, 5, 499.00, 2495.00, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(41, 19, 3, 1, 5, 599.00, 2995.00, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(42, 19, 3, 3, 5, 699.00, 3495.00, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(43, 19, 4, 2, 5, 799.00, 3995.00, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL),
(44, 19, 4, 4, 5, 899.00, 4495.00, '2025-07-07 22:31:13', '2025-07-07 22:31:13', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_sub_category`
--

CREATE TABLE `tbl_sub_category` (
  `sub_category_id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `sub_category_nm` varchar(255) NOT NULL,
  `seq_no` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_sub_category`
--

INSERT INTO `tbl_sub_category` (`sub_category_id`, `category_id`, `sub_category_nm`, `seq_no`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 'Sneakers', 1, NULL, NULL, NULL),
(2, 2, 'Boots', 2, NULL, NULL, NULL),
(3, 3, 'Ballet Flats', 3, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_testimonial`
--

CREATE TABLE `tbl_testimonial` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `user_img` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `user_common_id` varchar(250) DEFAULT NULL,
  `email` varchar(255) NOT NULL,
  `contact_no` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `area` varchar(255) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `current_login` varchar(255) DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `role_nm` varchar(255) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL COMMENT 'User, Super-Admin, Other',
  `otp` int(11) DEFAULT NULL,
  `active_sts` tinyint(1) NOT NULL DEFAULT 1,
  `delete_sts` tinyint(1) NOT NULL DEFAULT 0,
  `create_by` int(11) NOT NULL DEFAULT 0,
  `register_date` date DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`user_id`, `name`, `user_common_id`, `email`, `contact_no`, `state`, `city`, `area`, `pincode`, `address`, `password`, `current_login`, `last_login`, `role_nm`, `role_id`, `otp`, `active_sts`, `delete_sts`, `create_by`, `register_date`, `deleted_at`, `created_at`, `updated_at`) VALUES
(1, 'Super Admin', NULL, 'superadmin@gmail.com', '7867564534', 'Rajasthan', 'ahmedabad', 'demo', '307001', NULL, '$2y$10$kkOXTBBijlSsof4W1dP1/ez5KTQA1nFXlOUhqStudH8eWu6qg9xA6', '7iqdn64ICQP2PxpqgN5VArdd4suG5Q', NULL, 'Super-Admin', 0, 4632, 1, 0, 0, NULL, NULL, NULL, '2025-12-23 05:24:23'),
(10, 'Mukesh Suthar', 'USR0001', 'mukeshsthr690@gmail.com', '7296930519', 'Rajasthan', 'Sirohi', 'Krishnaganj', '307001', NULL, '$2y$10$kkOXTBBijlSsof4W1dP1/ez5KTQA1nFXlOUhqStudH8eWu6qg9xA6', 'ZACgKUaGAIFFtpJgZFl9l5uQUTcWEP', NULL, 'User', 0, 4773, 1, 0, 0, '2025-07-03', NULL, NULL, '2025-07-12 00:50:41'),
(11, 'Anil Patel', 'USR0002', 'anil@gmail.com', '7867564531', 'Rajasthan', 'Ahmedabad', 'Demo', '307001', NULL, '$2y$10$bmSzBnzsU.rxfh721hx5Ze52yXSS9tqqeLDOU8vtJx6FNNIELjjWq', 'whs0MaP1AdrQrcqo4zEutGU8f16ezc', NULL, 'User', 0, 9342, 1, 0, 0, '2025-07-07', NULL, NULL, '2025-07-06 23:52:55'),
(12, 'Rakesh', 'BLZ-STF0001', 'rakesh@gmail.com', '7878676756', 'Rajsthan', 'Palanpur', NULL, '786756', 'Demo', '$2y$10$rNS4r83gC6X.zZXvataEY.uQaFqxuU9lfNHWMZ5ChEZM3.fTdWnzi', NULL, NULL, 'Admin', 1, NULL, 1, 0, 1, NULL, NULL, NULL, NULL),
(13, 'Jigar Jj', 'USR0001', 'jigarjhansari@gmail.com', '1264567890', 'Gujarat Jj', 'Palanpur Jj', 'D-Mart Road', '123446', 'tuknbkldbjikndnbkkbhfhohbnkhbkhhijffbjijjhhggvgg', '$2y$10$.0elsyx/rFLdNTHsdGhVWuNHJFuruc9GpC0d4VfYxb8cupFf2CcFW', 'hNHxb6ZWe010XXoOIFBvz1DTSUWQBN', NULL, 'User', 0, 7977, 1, 0, 0, '2025-09-19', NULL, '2025-09-19 07:15:00', '2025-09-26 03:34:02'),
(14, '1111', 'USR0002', 'test', '9876', '10', '10', '10', '10', NULL, '$2y$10$ELnR9hS652DRVpGEDhJOw.GaLfAYhpI3nhXlxJhHSAHIITuUCSW/a', 'qkSoud5bQTmC9Xq1cQbpD0JJJQLxeT', NULL, 'User', 0, 9972, 1, 0, 0, '2025-10-29', NULL, NULL, NULL),
(15, 'Hardik', 'USR0003', 'jenebaf100@haotuwu.com', '8976546789', 'Gujarat', 'Ahemdabad', 'Scube', '567897', NULL, '$2y$10$.98Pbz/ruTa7B8DweKy8Sec7rLGdBZZKNLpQvBTHomEIjYPf1dGtC', 'RcEHmaOhS2YfLHd7dshOYZlPQ6ffZA', '2025-11-03 05:48:01', 'User', 0, 1727, 1, 0, 0, '2025-10-29', NULL, NULL, '2025-12-24 04:03:56'),
(16, 'hardik', 'USR0004', 'hardik@gmail.com', '9510254405', 'gujrat', 'mehsana', 'visnagar', '384315', NULL, '$2y$10$mYr9xhafsvSTeBs7g7oQCO7fkWu8fJAbnPxp5rNUoKXP8REjHkyZ2', 'wow6Yoa8R5B1YKqVpHotcxxZylnXYX', NULL, 'User', 0, 5265, 1, 0, 0, '2025-12-03', NULL, NULL, '2025-12-11 06:59:15');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_vender`
--

CREATE TABLE `tbl_vender` (
  `vender_id` bigint(20) UNSIGNED NOT NULL,
  `vender_nm` varchar(255) NOT NULL,
  `contact_person_name` varchar(255) DEFAULT NULL,
  `mobile_number` varchar(15) DEFAULT NULL,
  `alternate_phone` varchar(15) DEFAULT NULL,
  `email_address` varchar(255) DEFAULT NULL,
  `gst_number` varchar(20) DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `country` varchar(255) DEFAULT NULL,
  `state` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `address` text DEFAULT NULL,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Deactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_vender`
--

INSERT INTO `tbl_vender` (`vender_id`, `vender_nm`, `contact_person_name`, `mobile_number`, `alternate_phone`, `email_address`, `gst_number`, `pan_number`, `country`, `state`, `city`, `address`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Dhawal Thakor', 'Dilip', '7878676756', '8978675645', 'dhawalthakor@gmail.com', 'DFDGDSIW676', 'DOJKU7867D', 'India', 'Rajasthan', 'krishnaganj', 'Demo', 1, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_wishlist`
--

CREATE TABLE `tbl_wishlist` (
  `wishlist_id` bigint(20) UNSIGNED NOT NULL,
  `usertemp_id` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_wishlist`
--

INSERT INTO `tbl_wishlist` (`wishlist_id`, `usertemp_id`, `user_id`, `product_id`, `created_at`, `updated_at`) VALUES
(1, 'bpL7vS2ANl9kdKaqJSm7YFQw72UjYE', 10, 1, NULL, NULL),
(3, 'hQ1jUpGqBTxgTdza2qfzmHgX7pIaXL', 11, 8, NULL, NULL),
(4, 'HhUfaYRBarv4epbJv7uYOzZ1ctBA0m', 13, 1, NULL, NULL),
(18, NULL, 13, 3, '2025-09-24 05:07:15', '2025-09-24 05:07:15'),
(23, 'XKiexMlbFjZGGVKBjp3cGJylvVzqb4', NULL, 2, NULL, NULL),
(34, '7c5glbUZMVSzNsaxBdC3Yz2uwO1THc', NULL, 7, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `tbl_banner`
--
ALTER TABLE `tbl_banner`
  ADD PRIMARY KEY (`banner_id`);

--
-- Indexes for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  ADD PRIMARY KEY (`cart_id`);

--
-- Indexes for table `tbl_category`
--
ALTER TABLE `tbl_category`
  ADD PRIMARY KEY (`category_id`);

--
-- Indexes for table `tbl_color`
--
ALTER TABLE `tbl_color`
  ADD PRIMARY KEY (`color_id`);

--
-- Indexes for table `tbl_coupon_code`
--
ALTER TABLE `tbl_coupon_code`
  ADD PRIMARY KEY (`code_id`),
  ADD UNIQUE KEY `tbl_coupon_code_coupon_code_unique` (`coupon_code`);

--
-- Indexes for table `tbl_coupon_code_history`
--
ALTER TABLE `tbl_coupon_code_history`
  ADD PRIMARY KEY (`history_id`);

--
-- Indexes for table `tbl_market_place`
--
ALTER TABLE `tbl_market_place`
  ADD PRIMARY KEY (`market_place_id`);

--
-- Indexes for table `tbl_market_place_order`
--
ALTER TABLE `tbl_market_place_order`
  ADD PRIMARY KEY (`sell_id`);

--
-- Indexes for table `tbl_order`
--
ALTER TABLE `tbl_order`
  ADD PRIMARY KEY (`order_id`);

--
-- Indexes for table `tbl_order_activity`
--
ALTER TABLE `tbl_order_activity`
  ADD PRIMARY KEY (`activity_id`);

--
-- Indexes for table `tbl_order_details`
--
ALTER TABLE `tbl_order_details`
  ADD PRIMARY KEY (`order_detail_id`);

--
-- Indexes for table `tbl_order_step`
--
ALTER TABLE `tbl_order_step`
  ADD PRIMARY KEY (`step_id`);

--
-- Indexes for table `tbl_page_seo`
--
ALTER TABLE `tbl_page_seo`
  ADD PRIMARY KEY (`seo_id`),
  ADD UNIQUE KEY `tbl_page_seo_page_nm_unique` (`page_nm`);

--
-- Indexes for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD PRIMARY KEY (`product_id`),
  ADD UNIQUE KEY `tbl_product_slug_unique` (`slug`),
  ADD KEY `tbl_product_category_id_foreign` (`category_id`),
  ADD KEY `tbl_product_sub_category_id_foreign` (`sub_category_id`);

--
-- Indexes for table `tbl_product_img`
--
ALTER TABLE `tbl_product_img`
  ADD PRIMARY KEY (`img_id`);

--
-- Indexes for table `tbl_product_review`
--
ALTER TABLE `tbl_product_review`
  ADD PRIMARY KEY (`review_id`);

--
-- Indexes for table `tbl_product_sell`
--
ALTER TABLE `tbl_product_sell`
  ADD PRIMARY KEY (`product_sell_id`);

--
-- Indexes for table `tbl_purchase_return`
--
ALTER TABLE `tbl_purchase_return`
  ADD PRIMARY KEY (`return_id`),
  ADD KEY `tbl_purchase_return_invoice_no_index` (`invoice_no`);

--
-- Indexes for table `tbl_purchase_return_detail`
--
ALTER TABLE `tbl_purchase_return_detail`
  ADD PRIMARY KEY (`return_detail_id`);

--
-- Indexes for table `tbl_return_images`
--
ALTER TABLE `tbl_return_images`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_role_permission`
--
ALTER TABLE `tbl_role_permission`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `tbl_role_permission_role_nm_unique` (`role_nm`),
  ADD KEY `tbl_role_permission_user_id_foreign` (`user_id`);

--
-- Indexes for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_shipping_billing_address`
--
ALTER TABLE `tbl_shipping_billing_address`
  ADD PRIMARY KEY (`address_id`);

--
-- Indexes for table `tbl_size`
--
ALTER TABLE `tbl_size`
  ADD PRIMARY KEY (`size_id`);

--
-- Indexes for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  ADD PRIMARY KEY (`stock_id`);

--
-- Indexes for table `tbl_stock_variant`
--
ALTER TABLE `tbl_stock_variant`
  ADD PRIMARY KEY (`stock_variant_id`);

--
-- Indexes for table `tbl_sub_category`
--
ALTER TABLE `tbl_sub_category`
  ADD PRIMARY KEY (`sub_category_id`),
  ADD KEY `tbl_sub_category_category_id_foreign` (`category_id`);

--
-- Indexes for table `tbl_testimonial`
--
ALTER TABLE `tbl_testimonial`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `tbl_user_email_unique` (`email`);

--
-- Indexes for table `tbl_vender`
--
ALTER TABLE `tbl_vender`
  ADD PRIMARY KEY (`vender_id`);

--
-- Indexes for table `tbl_wishlist`
--
ALTER TABLE `tbl_wishlist`
  ADD PRIMARY KEY (`wishlist_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=117;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_banner`
--
ALTER TABLE `tbl_banner`
  MODIFY `banner_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=70;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_color`
--
ALTER TABLE `tbl_color`
  MODIFY `color_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_coupon_code`
--
ALTER TABLE `tbl_coupon_code`
  MODIFY `code_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_coupon_code_history`
--
ALTER TABLE `tbl_coupon_code_history`
  MODIFY `history_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `tbl_market_place`
--
ALTER TABLE `tbl_market_place`
  MODIFY `market_place_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_market_place_order`
--
ALTER TABLE `tbl_market_place_order`
  MODIFY `sell_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `order_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `tbl_order_activity`
--
ALTER TABLE `tbl_order_activity`
  MODIFY `activity_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=59;

--
-- AUTO_INCREMENT for table `tbl_order_details`
--
ALTER TABLE `tbl_order_details`
  MODIFY `order_detail_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=85;

--
-- AUTO_INCREMENT for table `tbl_order_step`
--
ALTER TABLE `tbl_order_step`
  MODIFY `step_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_page_seo`
--
ALTER TABLE `tbl_page_seo`
  MODIFY `seo_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `tbl_product`
--
ALTER TABLE `tbl_product`
  MODIFY `product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_product_img`
--
ALTER TABLE `tbl_product_img`
  MODIFY `img_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `tbl_product_review`
--
ALTER TABLE `tbl_product_review`
  MODIFY `review_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_product_sell`
--
ALTER TABLE `tbl_product_sell`
  MODIFY `product_sell_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `tbl_purchase_return`
--
ALTER TABLE `tbl_purchase_return`
  MODIFY `return_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_purchase_return_detail`
--
ALTER TABLE `tbl_purchase_return_detail`
  MODIFY `return_detail_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_return_images`
--
ALTER TABLE `tbl_return_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_role_permission`
--
ALTER TABLE `tbl_role_permission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_shipping_billing_address`
--
ALTER TABLE `tbl_shipping_billing_address`
  MODIFY `address_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_size`
--
ALTER TABLE `tbl_size`
  MODIFY `size_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  MODIFY `stock_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_stock_variant`
--
ALTER TABLE `tbl_stock_variant`
  MODIFY `stock_variant_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `tbl_sub_category`
--
ALTER TABLE `tbl_sub_category`
  MODIFY `sub_category_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_testimonial`
--
ALTER TABLE `tbl_testimonial`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_vender`
--
ALTER TABLE `tbl_vender`
  MODIFY `vender_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_wishlist`
--
ALTER TABLE `tbl_wishlist`
  MODIFY `wishlist_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `tbl_product`
--
ALTER TABLE `tbl_product`
  ADD CONSTRAINT `tbl_product_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `tbl_category` (`category_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `tbl_product_sub_category_id_foreign` FOREIGN KEY (`sub_category_id`) REFERENCES `tbl_sub_category` (`sub_category_id`) ON DELETE SET NULL;

--
-- Constraints for table `tbl_role_permission`
--
ALTER TABLE `tbl_role_permission`
  ADD CONSTRAINT `tbl_role_permission_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `tbl_user` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_sub_category`
--
ALTER TABLE `tbl_sub_category`
  ADD CONSTRAINT `tbl_sub_category_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `tbl_category` (`category_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
