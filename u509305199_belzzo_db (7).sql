-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Jun 15, 2026 at 05:20 AM
-- Server version: 11.8.6-MariaDB-log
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
-- Table structure for table `contact_inquiries`
--

CREATE TABLE `contact_inquiries` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `contact_inquiries`
--

INSERT INTO `contact_inquiries` (`id`, `name`, `email`, `phone`, `message`, `created_at`, `updated_at`) VALUES
(1, 'Mukesh Suthar', 'mukeshsthr690@gmail.com', '7296930519', 'Selected seat does not guarantee for the same seat allocation.\nIf the selected seat will not be available,\nany other seat will be allocated automatically without any further notice.', '2026-05-20 04:02:14', '2026-05-20 04:02:14'),
(2, 'Mukesh Suthar', 'mukeshsthr690@gmail.com', '7296930519', 'Selected seat does not guarantee for the same seat allocation. If the selected seat will not be available, any other seat will be allocated automatically without any further notice.', '2026-05-20 04:04:35', '2026-05-20 04:04:35');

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
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `icon_image` varchar(255) DEFAULT NULL,
  `seq_no` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `hero_section`
--

CREATE TABLE `hero_section` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title_line_1` varchar(255) DEFAULT NULL,
  `title_line_2` varchar(255) DEFAULT NULL,
  `color_line_1` varchar(255) DEFAULT NULL,
  `color_line_2` varchar(255) DEFAULT NULL,
  `background_image` varchar(255) DEFAULT NULL,
  `use_gradient` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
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
(116, '2025_07_07_105151_create_tbl_purchase_return_detail_table', 23),
(117, '2026_02_19_120000_add_refund_response_data_to_tbl_order', 24),
(118, '2026_02_19_122500_add_refund_status_to_tbl_order', 25),
(119, '2026_02_23_000001_add_one_delevery_res_to_tbl_order', 26),
(120, '2026_04_01_000001_add_theme_colors_to_tbl_setting', 27),
(121, '2026_04_04_000001_create_hero_section_table', 28),
(122, '2026_04_04_000002_create_features_table', 29),
(123, '2026_04_04_071329_create_tbl_hero_banner_table', 30),
(124, '2026_04_04_071429_create_tbl_features_table', 31),
(125, '2026_04_04_130000_add_rating_to_tbl_testimonial_table', 32),
(126, '2026_04_04_140000_create_tbl_shop_videos_table', 33),
(127, '2026_04_04_160000_update_tbl_product_review_table', 34),
(128, '2026_04_04_160100_create_tbl_review_images_table', 35),
(129, '2026_04_06_051501_fix_star_column_type_in_tbl_product_review', 36),
(130, '2026_04_04_120000_modify_tbl_features_table', 37),
(131, '2026_04_13_000001_add_product_content_fields_to_tbl_product', 38),
(132, '2026_04_13_000002_create_tbl_product_accordion_table', 39),
(133, '2026_04_13_000003_drop_material_columns_from_tbl_product', 40),
(134, '2026_04_14_000001_add_aeroflex_fields_to_tbl_hero_banner', 41),
(135, '2026_04_14_045522_create_tbl_accessory_table', 42),
(136, '2026_04_14_050905_add_accessory_id_to_cart_and_wishlist', 43),
(137, '2026_04_14_061122_create_tbl_accessory_accordion_table', 44),
(138, '2026_04_14_061153_add_return_policy_to_tbl_accessory_table', 45),
(139, '2026_04_14_071137_add_accessory_id_to_tbl_order_details', 46),
(140, '2026_04_14_084047_create_tbl_accessory_img_table', 47),
(141, '2026_04_20_000001_create_tbl_about_us_table', 48),
(142, '2026_04_20_000001_add_animated_fields_to_tbl_hero_banner', 49),
(143, '2026_04_29_000001_add_replacement_new_order_id_to_tbl_order', 50),
(144, '2026_04_29_000002_create_refund_details_table', 51),
(145, '2025_01_15_000000_create_shipments_table', 52),
(146, '2026_05_12_000001_add_replacement_variant_columns_to_tbl_order', 53),
(147, '2026_05_12_000002_create_refund_transactions_table', 54),
(148, '2026_05_15_000001_add_replacement_forward_awb_to_tbl_order', 55),
(149, '2026_05_20_000001_create_contact_inquiries_table', 56),
(150, '2026_06_02_092717_create_jobs_table', 57);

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
-- Table structure for table `refund_details`
--

CREATE TABLE `refund_details` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `refund_type` enum('bank','upi') NOT NULL,
  `account_holder_name` varchar(255) DEFAULT NULL,
  `bank_name` varchar(255) DEFAULT NULL,
  `account_number` varchar(255) DEFAULT NULL,
  `ifsc_code` varchar(255) DEFAULT NULL,
  `upi_id` varchar(255) DEFAULT NULL,
  `transaction_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `refund_transactions`
--

CREATE TABLE `refund_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `refund_mode` enum('razorpay','bank','upi') NOT NULL DEFAULT 'razorpay',
  `refund_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `razorpay_refund_id` varchar(120) DEFAULT NULL,
  `razorpay_payment_id` varchar(120) DEFAULT NULL,
  `refund_status` enum('pending','processing','refunded','failed') NOT NULL DEFAULT 'pending',
  `refund_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL COMMENT 'Full Razorpay/bank refund API response' CHECK (json_valid(`refund_response`)),
  `admin_note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_about_us`
--

CREATE TABLE `tbl_about_us` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `user_name` varchar(255) DEFAULT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `user_img` varchar(255) DEFAULT NULL,
  `about_img` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_about_us`
--

INSERT INTO `tbl_about_us` (`id`, `title`, `description`, `user_name`, `designation`, `user_img`, `about_img`, `created_at`, `updated_at`) VALUES
(1, 'At Belzzo, We Don\'t Just Make Shoes — We Create Companions For Childhood Adventures.', 'Founded with love and purpose, Belzzo is a children\'s footwear brand dedicated to delivering comfort, style, and reliability for growing feet. We understand that childhood is full of discovery, play, and imagination — and every step counts. That’s why we design shoes that support not only healthy foot development but also a child’s sense of confidence and joy.\r\n\r\nIn addition to our extensive collection, we\'re equally devoted to ensuring your shopping experience is seamless and enjoyable. Our website is designed with your convenience in mind, offering secure transactions and a responsive customer support team to assist you every step of the way.', 'Krupa Patel', 'Ceo and founder', '485_20260531072515_user.jpg', '997_20260531065342.jpg', '2026-04-19 23:35:56', '2026-05-31 07:25:15');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_accessory`
--

CREATE TABLE `tbl_accessory` (
  `accessory_id` bigint(20) UNSIGNED NOT NULL,
  `accessory_nm` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sub_category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accessory_img` varchar(255) DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `offer_price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total_qty` int(11) NOT NULL DEFAULT 0,
  `sell_qty` int(11) NOT NULL DEFAULT 0,
  `reserve_qty` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `return_policy` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `tbl_accessory_accordion`
--

CREATE TABLE `tbl_accessory_accordion` (
  `accordion_id` bigint(20) UNSIGNED NOT NULL,
  `accessory_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_accessory_accordion`
--

INSERT INTO `tbl_accessory_accordion` (`accordion_id`, `accessory_id`, `title`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(4, 2, 'Good Metial', 'specimen book. It has survived not only five centuries, but also the leap into electronic', 0, '2026-04-14 01:35:54', '2026-04-14 01:35:54'),
(5, 2, 'Best Shoes', 'specimen book. It has survived not only five centuries, but also the leap into electronic', 1, '2026-04-14 01:35:54', '2026-04-14 01:35:54'),
(6, 1, 'demo', 'demo', 0, '2026-04-14 03:19:40', '2026-04-14 03:19:40'),
(7, 3, 'demo', 'demo', 0, '2026-04-29 23:02:37', '2026-04-29 23:02:37');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_accessory_img`
--

CREATE TABLE `tbl_accessory_img` (
  `img_id` bigint(20) UNSIGNED NOT NULL,
  `accessory_id` bigint(20) UNSIGNED NOT NULL,
  `image_nm` varchar(255) NOT NULL,
  `sort_order` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `status` tinyint(3) UNSIGNED NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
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
(28, '482_20260604102536.png', '2026-06-04 10:25:36', '2026-06-04 10:25:36'),
(33, '217_20260604105558.png', '2026-06-04 10:55:58', '2026-06-04 10:55:58'),
(34, '395_20260604110046.png', '2026-06-04 11:00:46', '2026-06-04 11:00:46');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_blog`
--

CREATE TABLE `tbl_blog` (
  `id` int(10) NOT NULL,
  `title` varchar(250) NOT NULL,
  `description` text NOT NULL,
  `img` varchar(250) NOT NULL,
  `status` int(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_blog`
--

INSERT INTO `tbl_blog` (`id`, `title`, `description`, `img`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Kids Footwear Care Tips Every Parent Should Know', '<p>Taking care of kids footwear is just as important as choosing the right pair. Good kids footwear supports growing feet, keeps children comfortable, and helps them stay active throughout the day. Since children use their kids footwear for school, playtime, sports, and daily activities, shoes often go through heavy wear and tear. Without proper kids footwear care, even high-quality shoes can lose their comfort, shape, and durability quickly. That is why parents should understand the importance of maintaining kids footwear properly to ensure hygiene, comfort, and long-lasting performance for their children.</p><p>Children are naturally active, which means their shoes are constantly exposed to dirt, dust, moisture, and rough surfaces. One of the most important kids footwear care habits is regular cleaning. Shoes that are left dirty for long periods can develop unpleasant odors and wear out faster. A simple cleaning routine can make a big difference in maintaining the quality of kids footwear. Parents should wipe shoes regularly using a soft cloth to remove dirt and dust. For deeper cleaning, mild soap and lukewarm water are usually enough to clean most materials safely without causing damage.</p><p>Drying shoes properly is another essential part of maintaining kids footwear. Children’s feet sweat more than adults, especially when they spend long hours running and playing. This moisture often gets trapped inside the shoes, leading to odor and bacteria buildup. Allowing kids footwear to air dry naturally after use is one of the easiest ways to keep shoes fresh and hygienic. Parents should avoid placing shoes under direct sunlight for long periods because excessive heat can damage materials and weaken the shoe structure.</p><p>Rotating between different pairs of kids footwear is also a smart habit. Many children wear the same shoes every day, which prevents the footwear from drying properly and causes faster wear. Keeping two or three pairs in rotation allows each pair to recover its shape and remain fresh for longer. This simple practice can significantly improve the lifespan of kids footwear while also helping maintain comfort.</p><p>Another important aspect of kids footwear care is checking the fit regularly. Children’s feet grow quickly, and shoes that fit perfectly a few months ago may suddenly become tight. Wearing tight footwear can lead to discomfort, blisters, and restricted movement. On the other hand, oversized shoes may affect balance and walking posture. Parents should monitor their child’s foot growth regularly and ensure the kids footwear always fits correctly. Proper fit plays a major role in maintaining comfort and preventing unnecessary pressure on growing feet.</p><p>Odor control is a common concern for parents, especially when children wear shoes for long hours. Good hygiene practices can help prevent unpleasant smells in kids footwear. Baking soda is a popular natural solution that absorbs moisture and odor effectively. Shoe fresheners or odor-absorbing inserts can also help keep footwear smelling clean. More importantly, encouraging children to wear clean socks daily helps reduce sweat buildup and maintain freshness inside the shoes.</p><p>Storage is another factor that many parents overlook when it comes to kids footwear care. Shoes should always be stored in a dry and ventilated area rather than closed or damp spaces. Poor storage conditions can lead to mold growth, bad odor, and material damage. Keeping footwear organized properly also helps maintain its shape and appearance. Parents should avoid stacking heavy items on top of shoes, as this can deform the structure and reduce comfort.</p><p>The material of the footwear also affects maintenance. Breathable fabrics are easier to maintain because they allow airflow and reduce sweat buildup. Leather shoes may require special cleaning products to maintain their appearance, while mesh or fabric shoes are usually easier to wash. Understanding the material helps parents follow the right cleaning routine and extend the life of their child’s kids footwear.</p><p>Replacing shoes at the right time is equally important. Even with the best kids footwear care, every pair eventually wears out. Worn-out soles, damaged cushioning, and loss of support are clear signs that it’s time for a new pair. Continuing to use damaged footwear can affect posture and comfort, especially during important growth years. Parents should inspect their child’s shoes regularly and replace them when necessary to ensure proper support and safety.</p><p>Modern kids footwear is designed to combine style, comfort, and durability. Many brands now focus on creating lightweight and flexible designs that support active lifestyles while still looking fashionable. Investing in quality kids footwear often makes maintenance easier because durable materials tend to last longer and perform better over time.</p><p>In conclusion, proper kids footwear care is essential for maintaining comfort, hygiene, and durability. Simple habits like regular cleaning, proper drying, correct storage, and checking shoe fit can make a significant difference in how long shoes last and how comfortable they feel. Since children rely heavily on their footwear during their growing years, parents should always prioritize quality and maintenance. By following these practical kids footwear care tips, parents can ensure their child’s shoes remain supportive, fresh, and comfortable every day.</p>', '95_20260529063947.png', 1, '2026-05-29 06:39:47', '2026-05-29 06:39:47');
INSERT INTO `tbl_blog` (`id`, `title`, `description`, `img`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Kids Foot Size Chart: How Parents Can Measure Foot Size in CM for the Perfect Kids Footwear', '<p><br>Choosing the right kids footwear starts with knowing the correct foot size. Many parents buy kids footwear based only on age or estimated sizing, but every child’s feet grow differently. Wearing the wrong kids footwear can lead to discomfort, poor posture, blisters, and even long-term foot problems. Properly fitted kids footwear helps children stay comfortable, active, and confident during everyday activities. That is why understanding how to measure foot size correctly is one of the most important steps before buying any kids footwear. Using a proper kids foot size chart and measuring feet in centimeters can help parents choose the perfect fit and improve overall comfort.</p><p><br>Children’s feet grow very quickly, especially during the early years. A pair of shoes that fits perfectly today may become tight within a few months. Many parents unknowingly buy footwear that is either too large or too small, thinking children will eventually “grow into it.” However, poorly fitted kids footwear can affect walking posture, balance, and natural foot development. Measuring foot size regularly ensures children always wear supportive and comfortable shoes.</p><p>&nbsp;</p><figure class=\"image\"><img src=\"data:image/webp;base64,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\"></figure><p><br>One of the easiest ways to measure your child’s foot size at home is by using a simple sheet of paper, a pencil, and a ruler. Start by placing the paper on a flat surface against a wall. Ask your child to stand straight on the paper while wearing the socks they would normally use with their kids footwear. The heel should lightly touch the wall. Using a pencil, carefully mark the tip of the longest toe. Repeat the process for the other foot because one foot is often slightly larger than the other.</p><p><br>Once both measurements are taken, use a ruler to measure the distance between the heel and the toe mark in centimeters. This measurement represents the child’s foot length. Parents should always choose the larger measurement when selecting kids footwear because it ensures enough room for movement and comfort. Generally, adding about 0.5 to 1 centimeter of extra space is recommended for growing feet.</p><p><br>A kids foot size chart helps convert foot measurements into the correct shoe size. Different brands may have slightly different sizing systems, which is why measuring in centimeters is more accurate than relying only on age-based sizing. When shopping for kids footwear, checking the brand’s foot size chart can help parents choose the most comfortable fit for their child.</p><p><br>Another important factor to consider while measuring feet is timing. Feet naturally expand slightly throughout the day due to walking and activity. Measuring foot size in the evening often provides the most accurate result because the feet are at their largest size during that time. This helps prevent buying tight-fitting kids footwear that may become uncomfortable later.</p><p><br>Parents should also pay attention to the width of the feet, not just the length. Some children naturally have wider feet, and narrow shoes may feel uncomfortable even if the length is correct. Comfortable kids footwear should allow the toes to move freely without squeezing the foot. Shoes that are too tight can lead to irritation and affect natural movement, while overly loose footwear may reduce stability.</p><p><br>Checking shoe fit regularly is equally important. Children may not always realize their shoes have become tight because foot growth happens gradually. Parents should look for signs such as red marks, difficulty wearing shoes, or complaints of discomfort. If the toes touch the front of the shoe while standing, it is usually time for a larger size. Properly fitted kids footwear should feel supportive without restricting movement.</p><p><br>Good-quality kids footwear not only improves comfort but also supports healthy foot development. Shoes with soft cushioning, flexible soles, and breathable materials provide better support during daily activities. Lightweight footwear is often preferred because it reduces pressure on growing feet and allows children to move naturally.</p><p><br>Many modern parents now prefer online shopping for kids footwear, which makes accurate foot measurement even more important. Since children cannot physically try on shoes online, measuring foot size in centimeters becomes the best way to ensure the right fit. Comparing measurements with the size chart before purchasing can reduce returns and improve satisfaction.</p><p><br>In conclusion, understanding how to measure foot size correctly is essential for choosing the right kids footwear. Measuring feet in centimeters, using a reliable kids foot size chart, and checking fit regularly helps ensure children stay comfortable and supported as they grow. Since growing feet require proper care and attention, parents should never rely only on age-based shoe sizing. By following simple measuring techniques and selecting high-quality kids footwear, parents can ensure better comfort, healthier movement, and long-lasting support for their children every day.</p>', '939_20260530050833.png', 1, '2026-05-30 05:08:33', '2026-05-30 05:08:33');
INSERT INTO `tbl_blog` (`id`, `title`, `description`, `img`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Kids Playing Outdoors Wearing Shoes – Why the Right Footwear Matters for Every Adventure', '<p>Outdoor play is an essential part of every child’s growth. Whether it’s running in the park, jumping around the playground, cycling with friends, or enjoying evening games, children need the right footwear to stay active, comfortable, and protected. At <a href=\"https://belzzo.com?utm_source=chatgpt.com\">Belzzo</a>, we believe every step should combine style, comfort, and durability for growing feet.</p><p><strong>Why Outdoor Play is Important for Kids</strong></p><ul><li>Kids naturally love movement and exploration. Outdoor activities help improve:</li><li>Physical strength and balance</li><li>Coordination and flexibility</li><li>Confidence and social interaction</li><li>Mental wellness and creativity</li></ul><p>But without proper shoes, outdoor fun can quickly become uncomfortable. Poor footwear may lead to foot pain, slipping, sweating, or discomfort during active play.</p><p><strong>The Importance of Good Kids’ Shoes for Outdoor Activities</strong></p><p>When children spend hours running and playing, their shoes should support every movement. High-quality kids’ footwear provides:</p><ul><li>Better grip and stability</li><li>Soft cushioning for comfort</li><li>Breathable materials for airflow</li><li>Flexible soles for natural movement</li><li>Protection from rough outdoor surfaces</li></ul><p>At <a href=\"https://belzzo.com/BetaVersion1/\">Belzzo</a>, our designs focus on active lifestyles while maintaining a trendy and modern look kids love.</p><p><strong>Features Parents Should Look for in Kids’ Outdoor Shoes</strong></p><p><strong>1. Comfortable Cushioning</strong></p><p>Soft midsoles help absorb impact during running and jumping, reducing pressure on growing feet.</p><p><strong>2. Durable Outsoles</strong></p><p>Outdoor shoes should have strong grip patterns to prevent slipping on playgrounds, parks, and sidewalks.</p><p><strong>3. Breathable Materials</strong></p><p>Kids stay active for long hours, so breathable fabrics help keep feet cool and dry.</p><p><strong>4. Lightweight Design</strong></p><p>Heavy shoes can slow children down. Lightweight footwear improves comfort and movement.</p><p><strong>5. Stylish Appearance</strong></p><p>Kids love fashionable shoes that match their outfits while giving them confidence during playtime.</p><p><strong>How Belzzo Makes Outdoor Play More Comfortable</strong></p><p>At <a href=\"https://belzzo.com/BetaVersion1/\">Belzzo</a>, we create footwear designed for modern kids who are always on the move. Our collections combine:</p><ul><li>Premium comfort</li><li>Durable construction</li><li>Trendy modern styling</li><li>Kid-friendly lightweight materials</li><li>Flexible soles for active play</li></ul><p>From casual sneakers to stylish sandals, Belzzo footwear is made to support everyday adventures.</p><p><strong>Tips for Choosing the Right Outdoor Shoes for Kids</strong></p><ul><li>Choose the correct size with room for toe movement</li><li>Look for anti-slip soles</li><li>Prefer lightweight and breathable materials</li><li>Avoid overly tight footwear</li><li>Pick shoes suitable for the activity type</li></ul><p><strong>Final Thoughts</strong></p><p>Children deserve footwear that keeps up with their energy and excitement. The right pair of shoes can improve comfort, confidence, and safety during every outdoor adventure. Whether it’s playground fun, family outings, or casual walks, stylish and supportive footwear makes all the difference.</p><p>Explore the latest collection at <a href=\"https://belzzo.com/BetaVersion1/shop\">Belzzo\'s Footwear Collection</a> and give your little ones the perfect combination of comfort, durability, and style for every step outdoors.</p><p>&nbsp;</p>', '393_20260529122800.png', 1, '2026-05-30 04:54:50', '2026-05-30 04:54:50');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_cart`
--

CREATE TABLE `tbl_cart` (
  `cart_id` bigint(20) UNSIGNED NOT NULL,
  `usertemp_id` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_sell_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accessory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `qty` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_cart`
--

INSERT INTO `tbl_cart` (`cart_id`, `usertemp_id`, `user_id`, `product_id`, `product_sell_id`, `accessory_id`, `qty`, `created_at`, `updated_at`) VALUES
(11, '7cu8t2YRdAXaLwxJU51snBKfMfipI0', 26, 15, 154, NULL, 1, '2026-06-01 11:42:30', '2026-06-01 11:42:30'),
(37, '6sMVfPlOoPDEHm96MVwmWhZ4tSkt1O', 21, 16, 155, NULL, 1, '2026-06-06 10:43:03', '2026-06-06 10:43:03'),
(49, 'e0OPGxEyVikeJt5kX0dDbufPYdL4hq', 10, 3, 21, NULL, 1, '2026-06-12 11:45:33', '2026-06-12 11:45:33'),
(50, 'g7c5HzZsztIPztiytPWxp2HCNql7l6', 25, 12, 141, NULL, 1, '2026-06-13 10:37:16', '2026-06-13 10:37:42');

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
(3, 'Unisex Collection', '572_20250704074959.png', 3, NULL, '2025-07-04 02:19:59', NULL),
(5, 'Accessories', '640_20260413053028.png', 4, NULL, '2026-04-13 00:09:45', '2026-04-13 00:09:45'),
(6, 'dd', '8412_1777465198.png', 1, NULL, '2026-04-29 06:50:06', '2026-04-29 06:50:06');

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
(1, 'Red', '#ff0000', 1, '2025-06-13 08:55:17', '2026-05-28 09:16:54', '2026-05-28 09:16:54'),
(2, 'Pink', '#ff00dd', 2, '2025-06-13 08:55:30', '2026-05-28 09:16:59', '2026-05-28 09:16:59'),
(3, 'Green', '#00fa3e', 3, '2025-06-13 08:55:39', '2026-05-28 09:17:04', '2026-05-28 09:17:04'),
(4, 'Yellow', '#fff700', 4, '2025-06-13 08:55:50', '2026-05-28 09:17:09', '2026-05-28 09:17:09'),
(5, '67thrtty', '#9E3D3D', 45, '2026-04-29 12:21:05', '2026-04-29 06:51:14', '2026-04-29 06:51:14'),
(6, 'Olive Green', '#CCE5DB', 1, '2026-05-28 09:20:08', '2026-05-29 05:06:08', NULL),
(7, 'Yellow', '#FED670', 2, '2026-05-28 09:21:35', '2026-05-28 09:21:35', NULL),
(8, 'Baby Pink', '#F1C8BE', 3, '2026-05-28 09:22:45', '2026-05-28 09:32:02', NULL),
(9, 'Teal', '#6DBBAF', 4, '2026-05-28 09:25:12', '2026-05-28 09:25:12', NULL),
(10, 'Red', '#FC3250', 5, '2026-05-28 09:26:14', '2026-05-28 09:26:14', NULL),
(11, 'White', '#FFFFFF', 6, '2026-05-28 09:28:22', '2026-05-28 09:28:22', NULL),
(12, 'Tan', '#D3AD8F', 7, '2026-05-28 09:29:17', '2026-05-28 09:29:17', NULL),
(13, 'Brown', '#A36747', 8, '2026-05-28 09:30:06', '2026-05-28 09:30:06', NULL),
(14, 'Dark Brown', '#88583F', 9, '2026-05-28 09:30:57', '2026-05-28 09:30:57', NULL),
(15, 'Pink', '#FF709B', 10, '2026-05-28 09:31:40', '2026-06-10 09:13:25', NULL),
(16, 'Beige', '#E3CAB5', 11, '2026-05-28 09:32:22', '2026-05-28 09:35:41', NULL),
(17, 'Parrot Green', '#ADA660', 12, '2026-05-28 09:33:09', '2026-05-28 09:33:09', NULL),
(18, 'Cream', '#F8ECDE', 13, '2026-05-28 09:34:47', '2026-05-28 09:35:29', NULL),
(19, 'Lavender/Yellow', '#CFC8DA', 14, '2026-05-28 09:37:39', '2026-05-28 09:37:39', NULL);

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
(1, 'BELZZO10', '2026-05-31', '2026-06-07', 'percentage', '10', '1500', 1, 20, 1, 1, 'FLAT 10% OFF', '2026-06-01 10:19:05', '2026-06-11 10:57:14', '2026-06-11 10:57:14'),
(2, 'FREEDELIVERY', '2026-01-01', '2027-12-31', 'Free Shipping', '0', '0', 1, 9999, 1, 1, 'Free delivery on all orders', '2026-06-02 00:16:26', '2026-06-02 00:16:26', NULL),
(3, 'FUNBLAST', '2026-06-01', '2027-06-09', 'fixed', '100', '0', 1, 9999, 1, 1, 'INSTANT FLAT 100₹ OFF', '2026-06-11 11:00:08', '2026-06-11 11:08:33', NULL);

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
(1, 1, 3, '2026-06-01 12:18:50', 25, 1, '2026-06-01 12:18:50', '2026-06-01 12:18:50', NULL),
(2, 2, 5, '2026-06-02 09:20:30', 10, 1, '2026-06-02 03:50:30', '2026-06-02 03:50:30', NULL),
(3, 2, 7, '2026-06-02 09:24:33', 10, 1, '2026-06-02 03:54:33', '2026-06-02 03:54:33', NULL),
(4, 2, 10, '2026-06-02 09:37:38', 10, 1, '2026-06-02 04:07:38', '2026-06-02 04:07:38', NULL),
(5, 2, 6, '2026-06-02 10:11:19', 10, 1, '2026-06-02 10:11:19', '2026-06-02 10:11:19', NULL),
(6, 2, 7, '2026-06-02 10:12:46', 10, 1, '2026-06-02 10:12:46', '2026-06-02 10:12:46', NULL),
(7, 2, 10, '2026-06-03 15:05:16', 29, 1, '2026-06-03 15:05:16', '2026-06-03 15:05:16', NULL),
(8, 2, 12, '2026-06-04 04:59:22', 25, 1, '2026-06-04 04:59:22', '2026-06-04 04:59:22', NULL),
(9, 2, 19, '2026-06-07 17:03:52', 32, 1, '2026-06-07 17:03:52', '2026-06-07 17:03:52', NULL),
(10, 2, 21, '2026-06-09 18:55:12', 33, 1, '2026-06-09 18:55:12', '2026-06-09 18:55:12', NULL),
(11, 2, 22, '2026-06-10 05:44:28', 36, 1, '2026-06-10 05:44:28', '2026-06-10 05:44:28', NULL),
(12, 2, 23, '2026-06-11 07:07:41', 38, 1, '2026-06-11 07:07:41', '2026-06-11 07:07:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_features`
--

CREATE TABLE `tbl_features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description_line_1` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_features`
--

INSERT INTO `tbl_features` (`id`, `title`, `description_line_1`, `image`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Free Delivery', 'Across India with cash on delivery', '1775289962_1_69d0c66a984a2.png', 1, 1, '2026-04-04 07:40:04', '2026-04-04 02:36:02'),
(2, 'Returns & Exchange', 'Up to 7 days from delivery', '1775290321_2_69d0c7d1552e4.png', 2, 1, '2026-04-04 07:40:04', '2026-04-04 02:42:01'),
(4, 'Customer Service', 'Monday-Saturday 10AM-6PM', '1775290321_4_69d0c7d167563.png', 4, 1, '2026-04-04 07:40:04', '2026-06-06 09:07:29');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_hero_banner`
--

CREATE TABLE `tbl_hero_banner` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` text NOT NULL,
  `title_highlight` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `point1_title` varchar(255) DEFAULT NULL,
  `point1_desc` text DEFAULT NULL,
  `point2_title` varchar(255) DEFAULT NULL,
  `point2_desc` text DEFAULT NULL,
  `point3_title` varchar(255) DEFAULT NULL,
  `point3_desc` text DEFAULT NULL,
  `point4_title` varchar(255) DEFAULT NULL,
  `point4_desc` text DEFAULT NULL,
  `button_text` varchar(255) DEFAULT NULL,
  `button_link` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `subtitle` text NOT NULL,
  `animated_title` varchar(255) DEFAULT 'BELZZO',
  `animated_subtitle` varchar(255) DEFAULT 'LITTLE DREAMERS',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_hero_banner`
--

INSERT INTO `tbl_hero_banner` (`id`, `title`, `title_highlight`, `description`, `point1_title`, `point1_desc`, `point2_title`, `point2_desc`, `point3_title`, `point3_desc`, `point4_title`, `point4_desc`, `button_text`, `button_link`, `image`, `subtitle`, `animated_title`, `animated_subtitle`, `created_at`, `updated_at`) VALUES
(1, 'The', '\'DUNE\'', 'Designed for energetic little feet with flexible comfort and lightweight support for everyday movement.', 'Feather Light', 'Feels easy and light for all-day wear.', 'Shock Absorb', 'Soft cushioning to support every landing.', 'Breathable', 'Airy upper keeps feet fresh and cool.', 'Grip Sole', 'Stable traction for active kids.', 'Shop Now', NULL, '571_20260601124117.png', 'Little Dreamers', 'BIG STEPS FOR', 'LITTLE DREAMERS', '2026-04-04 01:55:45', '2026-06-01 12:41:17');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_impact`
--

CREATE TABLE `tbl_impact` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `img` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_impact`
--

INSERT INTO `tbl_impact` (`id`, `title`, `description`, `img`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Sustainability Starts with Every Step', '<p>At Belzzo, we believe that great footwear should not only feel good but also do good. That\'s why we thoughtfully incorporate natural cork soles into selected styles, combining comfort, durability, and a more conscious approach to design.</p><p>Cork is a renewable and sustainable material harvested from the bark of cork oak trees without harming the tree itself. Its lightweight structure, natural cushioning, and breathable properties make it an ideal choice for everyday footwear, especially for growing feet that need comfort throughout the day.</p><p>Our cork-soled sandals are designed to offer a comfortable walking experience while reducing reliance on synthetic materials. By choosing natural alternatives wherever possible, we aim to create products that are kinder to the environment without compromising on style or functionality.</p><p>The playful colors, thoughtful craftsmanship, and nature-inspired materials in our collections reflect Belzzo\'s commitment to creating footwear that supports both little adventures and a greener future. Every pair is a step towards mindful design, proving that sustainability and style can go hand in hand.</p><p>Because at Belzzo, every step matters.</p>', '880_20260611072144.png', 1, '2026-06-09 04:21:33', '2026-06-11 07:21:44');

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

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order`
--

CREATE TABLE `tbl_order` (
  `order_id` bigint(20) UNSIGNED NOT NULL,
  `awb_no` varchar(250) DEFAULT NULL,
  `child_awb_nos` varchar(250) DEFAULT NULL,
  `order_no` varchar(250) NOT NULL,
  `invoice_no` varchar(50) DEFAULT NULL,
  `invoice_date` date DEFAULT NULL,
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
  `customer_gst_number` varchar(20) DEFAULT NULL,
  `order_notes` varchar(250) DEFAULT NULL,
  `cancel_reason` varchar(250) DEFAULT NULL,
  `replacement_reason` varchar(250) DEFAULT NULL,
  `return_reason` varchar(250) DEFAULT NULL,
  `replacement_new_order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `razorpay_order_id` varchar(255) DEFAULT NULL,
  `razorpay_payment_id` varchar(255) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `response_data` text DEFAULT NULL,
  `refund_response_data` text DEFAULT NULL,
  `one_delevery_res` longtext DEFAULT NULL,
  `refund_status` tinyint(4) NOT NULL DEFAULT 0,
  `delivery_charges` double DEFAULT NULL,
  `shipping_type` varchar(255) DEFAULT NULL,
  `new_product_sell_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'New variant selected for replacement',
  `payment_difference` decimal(10,2) NOT NULL DEFAULT 0.00 COMMENT 'Price difference for replacement',
  `replacement_payment_id` varchar(100) DEFAULT NULL COMMENT 'Razorpay payment ID for replacement price difference',
  `pickup_awb_no` varchar(100) DEFAULT NULL COMMENT 'Delhivery reverse pickup AWB number',
  `replacement_forward_awb` varchar(100) DEFAULT NULL COMMENT 'Delhivery forward shipment AWB for replacement new order delivery',
  `replacement_fwd_response` longtext DEFAULT NULL COMMENT 'Delhivery forward shipment full API response JSON',
  `reverse_delivery_response` longtext DEFAULT NULL COMMENT 'Delhivery reverse pickup API response JSON',
  `return_approved_at` timestamp NULL DEFAULT NULL,
  `return_rejected_at` timestamp NULL DEFAULT NULL,
  `admin_note` text DEFAULT NULL COMMENT 'Admin note for approve/reject',
  `cod_charges` decimal(10,2) NOT NULL DEFAULT 0.00,
  `taxable_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `cgst_percentage` decimal(5,2) NOT NULL DEFAULT 0.00,
  `cgst_amount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `sgst_percentage` decimal(10,2) NOT NULL DEFAULT 0.00,
  `sgst_amount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `igst_percentage` decimal(10,2) NOT NULL DEFAULT 0.00,
  `igst_amount` decimal(5,2) NOT NULL DEFAULT 0.00,
  `gst_percentage` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gst_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `final_amount_with_gst` decimal(10,2) NOT NULL DEFAULT 0.00,
  `amount_in_words` varchar(500) DEFAULT NULL,
  `invoice_pdf_path` varchar(500) DEFAULT NULL,
  `gst_supply_type` varchar(500) DEFAULT NULL,
  `gst_rate_percent` decimal(5,2) NOT NULL DEFAULT 0.00,
  `gst_taxable_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gst_cgst_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gst_sgst_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gst_igst_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gst_total_tax` decimal(10,2) NOT NULL DEFAULT 0.00
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_order`
--

INSERT INTO `tbl_order` (`order_id`, `awb_no`, `child_awb_nos`, `order_no`, `invoice_no`, `invoice_date`, `return_id`, `cancel_id`, `order_dt_id`, `order_date`, `replace_date`, `return_date`, `cancel_date`, `user_id`, `coupon_code_id`, `total_amount`, `discount_amount`, `final_amount`, `payment_mode`, `payment_status`, `order_status`, `order_activity`, `complete_status`, `billing_id`, `shipping_first_nm`, `shipping_last_nm`, `shipping_address_1`, `shipping_address_2`, `shipping_city`, `shipping_state`, `shipping_country`, `shipping_pincode`, `shipping_phone`, `shipping_email`, `customer_gst_number`, `order_notes`, `cancel_reason`, `replacement_reason`, `return_reason`, `replacement_new_order_id`, `created_at`, `updated_at`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `response_data`, `refund_response_data`, `one_delevery_res`, `refund_status`, `delivery_charges`, `shipping_type`, `new_product_sell_id`, `payment_difference`, `replacement_payment_id`, `pickup_awb_no`, `replacement_forward_awb`, `replacement_fwd_response`, `reverse_delivery_response`, `return_approved_at`, `return_rejected_at`, `admin_note`, `cod_charges`, `taxable_amount`, `cgst_percentage`, `cgst_amount`, `sgst_percentage`, `sgst_amount`, `igst_percentage`, `igst_amount`, `gst_percentage`, `gst_amount`, `final_amount_with_gst`, `amount_in_words`, `invoice_pdf_path`, `gst_supply_type`, `gst_rate_percent`, `gst_taxable_amount`, `gst_cgst_amount`, `gst_sgst_amount`, `gst_igst_amount`, `gst_total_tax`) VALUES
(2, '55761910000022', NULL, 'ORD0002', NULL, NULL, NULL, NULL, '2', '2026-05-30', '2026-06-02', NULL, NULL, 25, 0, 15.00, 0.00, 95.00, 'COD', 0, 3, 18, 1, NULL, 'Ravi', 'Chavda', 'P/401 , Adani Pratham , Malabara Country road , Tragad , Ahmedabad', 'Adani Pratham', 'Ahmedabad', 'Gujarat', 'India', '382470', '8849296321', 'business.ravirajput@gmail.com', NULL, NULL, NULL, 'NA', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\n    \"created_at\": \"2026-05-30 05:52:08\",\n    \"source\": \"delhivery_create_forward\",\n    \"awb\": \"55761910000022\",\n    \"pkg_info\": {\n        \"waybill\": \"55761910000022\",\n        \"accepted\": true,\n        \"status\": \"success\",\n        \"is_duplicate\": false,\n        \"remarks\": \"\"\n    },\n    \"response\": {\n        \"cash_pickups_count\": 0,\n        \"package_count\": 1,\n        \"prepaid_count\": 0,\n        \"pickups_count\": 0,\n        \"replacement_count\": 0,\n        \"cash_pickups\": 0,\n        \"cod_amount\": 95,\n        \"cod_count\": 1,\n        \"upload_wbn\": \"UPL6652794759708558415\",\n        \"packages\": [\n            {\n                \"waybill\": \"55761910000022\",\n                \"refnum\": \"ORD0002\",\n                \"client\": \"6efe9e-AURIXSGLOBALLLP-do\",\n                \"payment\": \"COD\",\n                \"cod_amount\": 95,\n                \"status\": \"Success\",\n                \"sort_code\": \"AHM\\/CHN\",\n                \"serviceable\": true,\n                \"remarks\": [\n                    \"\"\n                ]\n            }\n        ],\n        \"success\": true\n    }\n}', 0, 80, 'express', NULL, 0.00, NULL, '55761910000125', '55761910000136', '{\"cash_pickups_count\":0,\"package_count\":1,\"prepaid_count\":1,\"pickups_count\":0,\"replacement_count\":0,\"cash_pickups\":0,\"cod_amount\":0,\"cod_count\":0,\"upload_wbn\":\"UPL15901427974238717217\",\"packages\":[{\"waybill\":\"55761910000136\",\"refnum\":\"ORD0002-REPL-FWD-260602114152\",\"client\":\"6efe9e-AURIXSGLOBALLLP-do\",\"payment\":\"Pre-paid\",\"cod_amount\":0,\"status\":\"Success\",\"sort_code\":\"AHM\\/CHN\",\"serviceable\":true,\"remarks\":[\"\"]}],\"success\":true}', '{\"cash_pickups_count\":0,\"package_count\":1,\"prepaid_count\":0,\"pickups_count\":1,\"replacement_count\":0,\"cash_pickups\":0,\"cod_amount\":0,\"cod_count\":0,\"upload_wbn\":\"UPL11219424652242731297\",\"packages\":[{\"waybill\":\"55761910000125\",\"refnum\":\"ORD0002-REPL-RVP-260602114150\",\"client\":\"6efe9e-AURIXSGLOBALLLP-do\",\"payment\":\"Pickup\",\"cod_amount\":0,\"status\":\"Success\",\"sort_code\":\"AHM\\/CHN\",\"serviceable\":true,\"remarks\":[\"\"]}],\"success\":true}', NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(3, '55761910000033', NULL, 'ORD0003', NULL, NULL, NULL, 'CANCEL0001', '3', '2026-06-01', NULL, NULL, '2026-06-01', 25, 1, 1599.00, 159.90, 1489.10, 'COD', 0, 2, 4, 0, NULL, 'SMIT', 'PATEL', '----', '-----', 'AHMEDABAD', 'Gujarat', 'India', '382345', '8490911603', 'smitsolanki327@gmail.com', NULL, NULL, 'I have changed my mind', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\n    \"created_at\": \"2026-06-01 12:18:50\",\n    \"source\": \"delhivery_create_forward\",\n    \"awb\": \"55761910000033\",\n    \"pkg_info\": {\n        \"waybill\": \"55761910000033\",\n        \"accepted\": true,\n        \"status\": \"success\",\n        \"is_duplicate\": false,\n        \"remarks\": \"\"\n    },\n    \"response\": {\n        \"cash_pickups_count\": 0,\n        \"package_count\": 1,\n        \"prepaid_count\": 0,\n        \"pickups_count\": 0,\n        \"replacement_count\": 0,\n        \"cash_pickups\": 0,\n        \"cod_amount\": 1489.1,\n        \"cod_count\": 1,\n        \"upload_wbn\": \"UPL6694255797335967825\",\n        \"packages\": [\n            {\n                \"waybill\": \"55761910000033\",\n                \"refnum\": \"ORD0003\",\n                \"client\": \"6efe9e-AURIXSGLOBALLLP-do\",\n                \"payment\": \"COD\",\n                \"cod_amount\": 1489.1,\n                \"status\": \"Success\",\n                \"sort_code\": \"AHM\\/CHN\",\n                \"serviceable\": true,\n                \"remarks\": [\n                    \"\"\n                ]\n            }\n        ],\n        \"success\": true\n    }\n}', 0, 50, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(5, '55761910000055', NULL, 'ORD0004', NULL, NULL, NULL, 'CANCEL0002', '5', '2026-06-02', NULL, NULL, '2026-06-02', 25, 0, 1499.00, 0.00, 1549.00, 'COD', 0, 2, 4, 0, NULL, 'SMIT', 'SOLANKI', '---', '----', 'AHMEDABAD', 'Gujarat', 'India', '382345', '8490911603', 'smitsolanki327@gmail.com', NULL, NULL, 'I have purchased the product elsewhere', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\n    \"created_at\": \"2026-06-02 06:34:42\",\n    \"source\": \"delhivery_create_forward\",\n    \"awb\": \"55761910000055\",\n    \"pkg_info\": {\n        \"waybill\": \"55761910000055\",\n        \"accepted\": true,\n        \"status\": \"success\",\n        \"is_duplicate\": false,\n        \"remarks\": \"\"\n    },\n    \"response\": {\n        \"cash_pickups_count\": 0,\n        \"package_count\": 1,\n        \"prepaid_count\": 0,\n        \"pickups_count\": 0,\n        \"replacement_count\": 0,\n        \"cash_pickups\": 0,\n        \"cod_amount\": 1549,\n        \"cod_count\": 1,\n        \"upload_wbn\": \"UPL13485603420371240545\",\n        \"packages\": [\n            {\n                \"waybill\": \"55761910000055\",\n                \"refnum\": \"ORD0004\",\n                \"client\": \"6efe9e-AURIXSGLOBALLLP-do\",\n                \"payment\": \"COD\",\n                \"cod_amount\": 1549,\n                \"status\": \"Success\",\n                \"sort_code\": \"AHM\\/CHN\",\n                \"serviceable\": true,\n                \"remarks\": [\n                    \"\"\n                ]\n            }\n        ],\n        \"success\": true\n    }\n}', 0, 50, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(10, '55761910000151', NULL, 'ORD0007', NULL, NULL, NULL, NULL, '10', '2026-06-03', NULL, NULL, NULL, 29, 2, 1599.00, 0.00, 1599.00, 'COD', 0, 1, 5, 0, NULL, 'pushpa', 'sahni', '#11, 6th cross dinne palya opp to hinglaj packaging industries', 'ck palta road', 'bangalore', 'Karnataka', 'India', '560083', '7676421764', 'sahnipushpa04@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\"AWB\":\"55761910000151\",\"CODAmount\":1599,\"ChargedWeight\":null,\"Consignee\":{\"Address1\":[],\"Address2\":[],\"Address3\":\"\",\"City\":\"bangalore\",\"Country\":\"India\",\"Name\":\"pushpa sahni\",\"PinCode\":560083,\"State\":\"Karnataka\",\"Telephone1\":\"\",\"Telephone2\":\"\"},\"DeliveryDate\":null,\"DestRecieveDate\":\"2026-06-08T09:42:24.639\",\"Destination\":\"bangalore\",\"DispatchCount\":3,\"Ewaybill\":[],\"ExpectedReturnDate\":\"2026-06-18T23:59:59\",\"Extras\":\"\",\"FirstAttemptDate\":\"2026-06-08T10:15:44.899\",\"InvoiceAmount\":1599,\"OrderType\":\"COD\",\"Origin\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"OriginRecieveDate\":\"2026-06-04T16:37:07.792\",\"OutDestinationDate\":\"2026-06-04T16:37:07.954\",\"PickUpDate\":\"2026-06-04T12:54:08\",\"PickedupDate\":\"2026-06-04T12:54:08\",\"PickupLocation\":\"AURIXS GLOBAL LLP\",\"PromisedDeliveryDate\":\"2026-06-09T23:59:59\",\"Quantity\":\"1\",\"RTOStartedDate\":\"2026-06-12T01:27:31.997\",\"ReferenceNo\":\"ORD0007\",\"ReturnPromisedDeliveryDate\":\"2026-06-18T23:59:59\",\"ReturnedDate\":null,\"ReverseInTransit\":true,\"Scans\":[{\"ScanDetail\":{\"Instructions\":\"Manifest uploaded\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-03T20:35:16.173\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-UCI\",\"StatusDateTime\":\"2026-06-03T20:35:16.173\"}},{\"ScanDetail\":{\"Instructions\":\"Pickup scheduled\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-04T10:57:36\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"FMPUR-101\",\"StatusDateTime\":\"2026-06-04T10:57:36\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment picked up\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T12:54:08\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PPOM\",\"StatusDateTime\":\"2026-06-04T12:54:08\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Recieved at Origin Center\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T16:37:07.792\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PIOM\",\"StatusDateTime\":\"2026-06-04T16:37:07.792\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T16:39:46.562\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-04T16:39:46.562\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T19:28:22.637\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-04T19:28:22.637\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T19:41:21.624\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-04T19:41:21.624\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T21:52:40.367\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-04T21:52:40.367\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T22:18:41.764\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-04T22:18:41.764\"}},{\"ScanDetail\":{\"Instructions\":\"weight captured\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T03:26:27\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DWS\",\"StatusDateTime\":\"2026-06-05T03:26:27\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T03:26:27\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-05T03:26:27\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T03:54:17.949\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-05T03:54:17.949\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T05:04:00.413\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-05T05:04:00.413\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T08:44:55.795\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-05T08:44:55.795\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T02:18:09.593\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-07T02:18:09.593\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T08:35:34.897\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-07T08:35:34.897\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T16:26:12.134\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-07T16:26:12.134\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T17:07:33.741\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-07T17:07:33.741\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T19:26:11.607\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-07T19:26:11.607\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T21:50:41.902\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-07T21:50:41.902\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T22:45:17.806\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-07T22:45:17.806\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T22:50:32.543\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-07T22:50:32.543\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T04:37:04.485\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-08T04:37:04.485\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T05:12:44.601\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-08T05:12:44.601\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T08:17:48.091\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-08T08:17:48.091\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T08:26:39.494\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-08T08:26:39.494\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-08T09:42:24.65\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-08T09:42:24.65\"}},{\"ScanDetail\":{\"Instructions\":\"Out for delivery\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-08T10:15:44.899\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-DDD3FD\",\"StatusDateTime\":\"2026-06-08T10:15:44.899\"}},{\"ScanDetail\":{\"Instructions\":\"Call placed to consignee\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-08T18:52:35.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"ST-114\",\"StatusDateTime\":\"2026-06-08T18:52:35.002\",\"call_duration\":21,\"geo_location\":{\"lat\":12.8439556,\"long\":77.5980015}}},{\"ScanDetail\":{\"Instructions\":\"Consignee Unavailable\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-08T18:52:39.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"EOD-11\",\"StatusDateTime\":\"2026-06-08T18:52:39.002\",\"call_duration\":21,\"geo_location\":{\"lat\":12.84423,\"long\":77.598045}}},{\"ScanDetail\":{\"Instructions\":\"Out for delivery\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-09T10:34:23.113\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-DDD3FD\",\"StatusDateTime\":\"2026-06-09T10:34:23.113\"}},{\"ScanDetail\":{\"Instructions\":\"Consignee Unavailable\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-09T19:05:39.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"EOD-11\",\"StatusDateTime\":\"2026-06-09T19:05:39.002\",\"call_duration\":20,\"geo_location\":{\"lat\":12.8309198,\"long\":77.6098076}}},{\"ScanDetail\":{\"Instructions\":\"Out for delivery\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-10T10:59:43.726\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-DDD3FD\",\"StatusDateTime\":\"2026-06-10T10:59:43.726\"}},{\"ScanDetail\":{\"Instructions\":\"Consignee Unavailable\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-10T15:26:43.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"EOD-11\",\"StatusDateTime\":\"2026-06-10T15:26:43.002\",\"call_duration\":20,\"geo_location\":{\"lat\":12.8602566,\"long\":77.5996636}}},{\"ScanDetail\":{\"Instructions\":\"Maximum attempts reached\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-10T20:50:18.438\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"ST-108\",\"StatusDateTime\":\"2026-06-10T20:50:18.438\"}},{\"ScanDetail\":{\"Instructions\":\"No client instructions to Reattempt\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T01:27:31.996\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"RT-108\",\"StatusDateTime\":\"2026-06-12T01:27:31.996\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T14:59:29.784\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-12T14:59:29.784\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T14:59:29.802\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-12T14:59:29.802\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T15:00:37.973\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Homadevanhali_D (Karnataka)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-12T15:00:37.973\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T15:47:09.609\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-12T15:47:09.609\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T15:52:54.36\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-12T15:52:54.36\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T01:51:12.232\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-13T01:51:12.232\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T02:16:16.627\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Hosapalaya_I (Karnataka)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-13T02:16:16.627\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T04:09:54.258\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-13T04:09:54.258\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T06:57:54.481\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-13T06:57:54.481\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T15:02:57.937\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-13T15:02:57.937\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T20:48:33.532\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-13T20:48:33.532\"}}],\"SenderName\":\"6efe9e-AURIXSGLOBALLLP-do\",\"Status\":{\"Instructions\":\"Vehicle Departed\",\"RecievedBy\":\"\",\"Status\":\"In Transit\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-13T20:48:33.532\",\"StatusLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusType\":\"RT\"}}', 0, 0, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(11, '55761910000162', NULL, 'ORD0008', NULL, NULL, NULL, NULL, '11', '2026-06-03', NULL, NULL, NULL, 30, 0, 1399.00, 0.00, 1449.00, 'COD', 0, 1, 4, 0, NULL, 'Pankaj', 'Khatri', 'Ozran beach', '213/9. Unnamed road bardez', 'Anjuna north goa', 'Goa', 'India', '403509', '9810247753', 'khatripankaj1012@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\"AWB\":\"55761910000162\",\"CODAmount\":1449,\"ChargedWeight\":null,\"Consignee\":{\"Address1\":[],\"Address2\":[],\"Address3\":\"\",\"City\":\"Anjuna north goa\",\"Country\":\"India\",\"Name\":\"Pankaj Khatri\",\"PinCode\":403509,\"State\":\"Goa\",\"Telephone1\":\"\",\"Telephone2\":\"\"},\"DeliveryDate\":null,\"DestRecieveDate\":null,\"Destination\":\"Anjuna north goa\",\"DispatchCount\":0,\"Ewaybill\":[],\"ExpectedDeliveryDate\":\"2026-06-13T23:59:59\",\"Extras\":\"\",\"FirstAttemptDate\":null,\"InvoiceAmount\":1399,\"OrderType\":\"COD\",\"Origin\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"OriginRecieveDate\":\"2026-06-04T16:37:13.878\",\"OutDestinationDate\":\"2026-06-04T16:37:13.967\",\"PickUpDate\":\"2026-06-04T12:54:05\",\"PickedupDate\":\"2026-06-04T12:54:05\",\"PickupLocation\":\"AURIXS GLOBAL LLP\",\"PromisedDeliveryDate\":\"2026-06-09T23:59:59\",\"Quantity\":\"1\",\"RTOStartedDate\":null,\"ReferenceNo\":\"ORD0008\",\"ReturnPromisedDeliveryDate\":null,\"ReturnedDate\":null,\"ReverseInTransit\":false,\"Scans\":[{\"ScanDetail\":{\"Instructions\":\"Manifest uploaded\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-03T22:00:11.917\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-UCI\",\"StatusDateTime\":\"2026-06-03T22:00:11.917\"}},{\"ScanDetail\":{\"Instructions\":\"Pickup scheduled\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-04T10:56:40\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"FMPUR-101\",\"StatusDateTime\":\"2026-06-04T10:56:40\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment picked up\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T12:54:05\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PPOM\",\"StatusDateTime\":\"2026-06-04T12:54:05\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Recieved at Origin Center\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T16:37:13.878\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PIOM\",\"StatusDateTime\":\"2026-06-04T16:37:13.878\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T16:39:46.562\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-04T16:39:46.562\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T19:28:22.637\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-04T19:28:22.637\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T19:41:21.624\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-04T19:41:21.624\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T21:52:40.367\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-04T21:52:40.367\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-04T22:18:41.764\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-04T22:18:41.764\"}},{\"ScanDetail\":{\"Instructions\":\"Short Shipment\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-06T11:44:38.551\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"DLYRG-135\",\"StatusDateTime\":\"2026-06-06T11:44:38.551\"}}],\"SenderName\":\"6efe9e-AURIXSGLOBALLLP-do\",\"Status\":{\"Instructions\":\"Short Shipment\",\"RecievedBy\":\"\",\"Status\":\"In Transit\",\"StatusCode\":\"DLYRG-135\",\"StatusDateTime\":\"2026-06-06T11:44:38.551\",\"StatusLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusType\":\"UD\"}}', 0, 50, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(12, '55761910000173', NULL, 'ORD0009', NULL, NULL, NULL, 'CANCEL0004', '12', '2026-06-04', NULL, NULL, '2026-06-04', 25, 2, 1499.00, 0.00, 1499.00, 'COD', 0, 2, 4, 0, NULL, 'Smit', 'solanki', '----', '-----', 'AHMEDABAD', 'Gujarat', 'India', '382345', '8490911603', 'smitsolanki327@gmail.com', NULL, NULL, 'I have changed my mind', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\n    \"created_at\": \"2026-06-04 04:59:22\",\n    \"source\": \"delhivery_create_forward\",\n    \"awb\": \"55761910000173\",\n    \"pkg_info\": {\n        \"waybill\": \"55761910000173\",\n        \"accepted\": true,\n        \"status\": \"success\",\n        \"is_duplicate\": false,\n        \"remarks\": \"\"\n    },\n    \"response\": {\n        \"cash_pickups_count\": 0,\n        \"package_count\": 2,\n        \"prepaid_count\": 0,\n        \"pickups_count\": 0,\n        \"replacement_count\": 0,\n        \"cash_pickups\": 0,\n        \"cod_amount\": 2898,\n        \"cod_count\": 2,\n        \"upload_wbn\": \"UPL17226123012926884281\",\n        \"packages\": [\n            {\n                \"waybill\": \"55761910000173\",\n                \"refnum\": \"ORD0009\",\n                \"client\": \"6efe9e-AURIXSGLOBALLLP-do\",\n                \"payment\": \"COD\",\n                \"cod_amount\": 1499,\n                \"status\": \"Success\",\n                \"sort_code\": \"AHM\\/CHN\",\n                \"serviceable\": true,\n                \"remarks\": [\n                    \"\"\n                ]\n            },\n            {\n                \"waybill\": \"55761910000184\",\n                \"refnum\": \"ORD0010\",\n                \"client\": \"6efe9e-AURIXSGLOBALLLP-do\",\n                \"payment\": \"COD\",\n                \"cod_amount\": 1399,\n                \"status\": \"Success\",\n                \"sort_code\": \"AHM\\/CHN\",\n                \"serviceable\": true,\n                \"remarks\": [\n                    \"\"\n                ]\n            }\n        ],\n        \"success\": true\n    }\n}', 0, 0, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(13, '55761910000184', NULL, 'ORD0010', NULL, NULL, NULL, 'CANCEL0003', '13', '2026-06-04', NULL, NULL, '2026-06-04', 25, 2, 1399.00, 0.00, 1399.00, 'COD', 0, 2, 4, 0, NULL, 'Smit', 'solanki', '----', '-----', 'AHMEDABAD', 'Gujarat', 'India', '382345', '8490911603', 'smitsolanki327@gmail.com', NULL, NULL, 'I have changed my mind', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\n    \"created_at\": \"2026-06-04 04:59:22\",\n    \"source\": \"delhivery_create_forward\",\n    \"awb\": \"55761910000184\",\n    \"pkg_info\": {\n        \"waybill\": \"55761910000184\",\n        \"accepted\": true,\n        \"status\": \"success\",\n        \"is_duplicate\": false,\n        \"remarks\": \"\"\n    },\n    \"response\": {\n        \"cash_pickups_count\": 0,\n        \"package_count\": 2,\n        \"prepaid_count\": 0,\n        \"pickups_count\": 0,\n        \"replacement_count\": 0,\n        \"cash_pickups\": 0,\n        \"cod_amount\": 2898,\n        \"cod_count\": 2,\n        \"upload_wbn\": \"UPL17226123012926884281\",\n        \"packages\": [\n            {\n                \"waybill\": \"55761910000173\",\n                \"refnum\": \"ORD0009\",\n                \"client\": \"6efe9e-AURIXSGLOBALLLP-do\",\n                \"payment\": \"COD\",\n                \"cod_amount\": 1499,\n                \"status\": \"Success\",\n                \"sort_code\": \"AHM\\/CHN\",\n                \"serviceable\": true,\n                \"remarks\": [\n                    \"\"\n                ]\n            },\n            {\n                \"waybill\": \"55761910000184\",\n                \"refnum\": \"ORD0010\",\n                \"client\": \"6efe9e-AURIXSGLOBALLLP-do\",\n                \"payment\": \"COD\",\n                \"cod_amount\": 1399,\n                \"status\": \"Success\",\n                \"sort_code\": \"AHM\\/CHN\",\n                \"serviceable\": true,\n                \"remarks\": [\n                    \"\"\n                ]\n            }\n        ],\n        \"success\": true\n    }\n}', 0, 0, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00);
INSERT INTO `tbl_order` (`order_id`, `awb_no`, `child_awb_nos`, `order_no`, `invoice_no`, `invoice_date`, `return_id`, `cancel_id`, `order_dt_id`, `order_date`, `replace_date`, `return_date`, `cancel_date`, `user_id`, `coupon_code_id`, `total_amount`, `discount_amount`, `final_amount`, `payment_mode`, `payment_status`, `order_status`, `order_activity`, `complete_status`, `billing_id`, `shipping_first_nm`, `shipping_last_nm`, `shipping_address_1`, `shipping_address_2`, `shipping_city`, `shipping_state`, `shipping_country`, `shipping_pincode`, `shipping_phone`, `shipping_email`, `customer_gst_number`, `order_notes`, `cancel_reason`, `replacement_reason`, `return_reason`, `replacement_new_order_id`, `created_at`, `updated_at`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `response_data`, `refund_response_data`, `one_delevery_res`, `refund_status`, `delivery_charges`, `shipping_type`, `new_product_sell_id`, `payment_difference`, `replacement_payment_id`, `pickup_awb_no`, `replacement_forward_awb`, `replacement_fwd_response`, `reverse_delivery_response`, `return_approved_at`, `return_rejected_at`, `admin_note`, `cod_charges`, `taxable_amount`, `cgst_percentage`, `cgst_amount`, `sgst_percentage`, `sgst_amount`, `igst_percentage`, `igst_amount`, `gst_percentage`, `gst_amount`, `final_amount_with_gst`, `amount_in_words`, `invoice_pdf_path`, `gst_supply_type`, `gst_rate_percent`, `gst_taxable_amount`, `gst_cgst_amount`, `gst_sgst_amount`, `gst_igst_amount`, `gst_total_tax`) VALUES
(14, '55761910000195', NULL, 'ORD0011', NULL, NULL, NULL, NULL, '14', '2026-06-04', NULL, NULL, NULL, 31, 0, 1399.00, 0.00, 1449.00, 'COD', 0, 1, 5, 0, NULL, 'Shivani', 'Bisht', 'Gujronwali chowk', 'Pushp vihar', 'Raipur', 'Uttarakhand', 'India', '248001', '8394900296', 'bishtshivi51@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\"AWB\":\"55761910000195\",\"CODAmount\":1449,\"ChargedWeight\":null,\"Consignee\":{\"Address1\":[],\"Address2\":[],\"Address3\":\"\",\"City\":\"Raipur\",\"Country\":\"India\",\"Name\":\"Shivani Bisht\",\"PinCode\":248001,\"State\":\"Uttarakhand\",\"Telephone1\":\"\",\"Telephone2\":\"\"},\"DeliveryDate\":null,\"DestRecieveDate\":\"2026-06-09T08:54:29.044\",\"Destination\":\"Raipur\",\"DispatchCount\":1,\"Ewaybill\":[],\"ExpectedReturnDate\":\"2026-06-16T23:59:59\",\"Extras\":\"\",\"FirstAttemptDate\":\"2026-06-09T09:48:17.401\",\"InvoiceAmount\":1399,\"OrderType\":\"COD\",\"Origin\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"OriginRecieveDate\":\"2026-06-05T16:54:59.92\",\"OutDestinationDate\":\"2026-06-05T16:55:00.025\",\"PickUpDate\":\"2026-06-05T12:51:37\",\"PickedupDate\":\"2026-06-05T12:51:37\",\"PickupLocation\":\"AURIXS GLOBAL LLP\",\"PromisedDeliveryDate\":\"2026-06-10T23:59:59\",\"Quantity\":\"1\",\"RTOStartedDate\":\"2026-06-10T07:01:53.536\",\"ReferenceNo\":\"ORD0011\",\"ReturnPromisedDeliveryDate\":\"2026-06-16T23:59:59\",\"ReturnedDate\":null,\"ReverseInTransit\":true,\"Scans\":[{\"ScanDetail\":{\"Instructions\":\"Manifest uploaded\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-04T22:09:48.413\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-UCI\",\"StatusDateTime\":\"2026-06-04T22:09:48.413\"}},{\"ScanDetail\":{\"Instructions\":\"Pickup scheduled\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-05T10:32:55\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"FMPUR-101\",\"StatusDateTime\":\"2026-06-05T10:32:55\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment picked up\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T12:51:37\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PPOM\",\"StatusDateTime\":\"2026-06-05T12:51:37\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Recieved at Origin Center\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T16:54:59.92\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PIOM\",\"StatusDateTime\":\"2026-06-05T16:54:59.92\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T16:57:50.196\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-05T16:57:50.196\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T19:09:42.799\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-05T19:09:42.799\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T19:12:55.829\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-05T19:12:55.829\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T21:34:03.839\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-05T21:34:03.839\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-05T22:20:30.47\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-05T22:20:30.47\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-06T11:17:33\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-06T11:17:33\"}},{\"ScanDetail\":{\"Instructions\":\"weight captured\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-06T11:17:33\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DWS\",\"StatusDateTime\":\"2026-06-06T11:17:33\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-06T12:39:21.601\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-06T12:39:21.601\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-06T15:04:35.728\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-06T15:04:35.728\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-06T19:20:27.162\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-06T19:20:27.162\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T16:07:13.357\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-07T16:07:13.357\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-07T19:18:35.645\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-07T19:18:35.645\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T00:24:33\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-08T00:24:33\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T03:10:41.978\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-08T03:10:41.978\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T08:10:13.729\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-08T08:10:13.729\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T10:28:30.426\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-08T10:28:30.426\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T17:40:08.49\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-08T17:40:08.49\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T01:35:08.177\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-09T01:35:08.177\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T05:15:18.741\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-09T05:15:18.741\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T06:45:16.194\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-09T06:45:16.194\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T08:08:51.219\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-09T08:08:51.219\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T08:29:43.017\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-09T08:29:43.017\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-09T08:54:29.055\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-09T08:54:29.055\"}},{\"ScanDetail\":{\"Instructions\":\"Out for delivery\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-09T09:48:17.401\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"X-DDD3FD\",\"StatusDateTime\":\"2026-06-09T09:48:17.401\"}},{\"ScanDetail\":{\"Instructions\":\"Call placed to consignee\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-09T13:57:00.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"ST-114\",\"StatusDateTime\":\"2026-06-09T13:57:00.002\",\"call_duration\":51,\"geo_location\":{\"lat\":30.2910317,\"long\":78.1042883}}},{\"ScanDetail\":{\"Instructions\":\"Code verified cancellation\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-09T14:01:54.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"EOD-6O\",\"StatusDateTime\":\"2026-06-09T14:01:54.002\",\"call_duration\":51,\"geo_location\":{\"lat\":30.2904433333,\"long\":78.104235}}},{\"ScanDetail\":{\"Instructions\":\"No client instructions to Reattempt\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T07:01:53.536\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"RT-108\",\"StatusDateTime\":\"2026-06-10T07:01:53.536\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T07:48:47.641\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-10T07:48:47.641\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T08:13:05.208\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-10T08:13:05.208\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T08:23:44.981\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Balawala_D (Uttarakhand)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-10T08:23:44.981\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T09:10:40.452\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-10T09:10:40.452\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T09:57:43.573\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-10T09:57:43.573\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T12:23:15.474\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-10T12:23:15.474\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T12:24:22.667\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-10T12:24:22.667\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T21:17:34.143\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-10T21:17:34.143\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T22:25:28.467\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Dehradun_Badowala_H (Uttarakhand)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-10T22:25:28.467\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T05:29:27.828\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Gurgaon_Tauru_GW (Haryana)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-11T05:29:27.828\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T06:10:16.422\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Gurgaon_Tauru_GW (Haryana)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-11T06:10:16.422\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T12:03:29.259\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Gurgaon_Tauru_GW (Haryana)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-11T12:03:29.259\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle delayed - Controllable\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T07:59:14.828\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Gurgaon_Tauru_GW (Haryana)\",\"StatusCode\":\"DLYLH-105\",\"StatusDateTime\":\"2026-06-12T07:59:14.828\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T09:09:57.813\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Gurgaon_Tauru_GW (Haryana)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-12T09:09:57.813\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle delayed - Controllable\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T10:19:36.111\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Gurgaon_Tauru_GW (Haryana)\",\"StatusCode\":\"DLYLH-105\",\"StatusDateTime\":\"2026-06-12T10:19:36.111\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T06:02:13.597\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-13T06:02:13.597\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T11:45:22.401\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-13T11:45:22.401\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T06:24:13\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-14T06:24:13\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T07:21:34.254\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-14T07:21:34.254\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T12:18:06.942\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-14T12:18:06.942\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T12:24:48.627\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-14T12:24:48.627\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T14:00:04.195\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-14T14:00:04.195\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T14:23:48.31\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-14T14:23:48.31\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-15T10:46:12.945\",\"ScanType\":\"RT\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-15T10:46:12.945\"}}],\"SenderName\":\"6efe9e-AURIXSGLOBALLLP-do\",\"Status\":{\"Instructions\":\"Shipment Received at Facility\",\"RecievedBy\":\"\",\"Status\":\"Pending\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-15T10:46:12.945\",\"StatusLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusType\":\"RT\"}}', 0, 50, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00, NULL, NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(19, '55761910000243', NULL, 'ORD0012', 'BEL-2026-000001', '2026-06-07', NULL, NULL, '19', '2026-06-07', NULL, NULL, NULL, 32, 2, 2499.00, 0.00, 2722.95, 'COD', 0, 1, 6, 1, NULL, 'Hima', 'Reddy', '401 - Srinivasa Nilya , 2 cross Vinakaya Layout , SGR Dental College Road', 'Munnekolala, near miami supermarket, Marthahalli Multiplex', 'Bangalore', 'Andhra Pradesh', 'India', '560037', '6356384536', 'reddyhima2001@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\"AWB\":\"55761910000243\",\"CODAmount\":2722,\"ChargedWeight\":null,\"Consignee\":{\"Address1\":[],\"Address2\":[],\"Address3\":\"\",\"City\":\"Bangalore\",\"Country\":\"India\",\"Name\":\"Hima Reddy\",\"PinCode\":560037,\"State\":\"Karnataka\",\"Telephone1\":\"\",\"Telephone2\":\"\"},\"DeliveryDate\":null,\"DestRecieveDate\":\"2026-06-12T07:46:04.583\",\"Destination\":\"Bangalore\",\"DispatchCount\":2,\"Ewaybill\":[],\"ExpectedDeliveryDate\":\"2026-06-13T23:59:59\",\"Extras\":\"\",\"FirstAttemptDate\":\"2026-06-12T08:32:58.32\",\"InvoiceAmount\":2499,\"OrderType\":\"COD\",\"Origin\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"OriginRecieveDate\":\"2026-06-08T21:49:11.451\",\"OutDestinationDate\":\"2026-06-08T21:49:11.535\",\"PickUpDate\":\"2026-06-08T13:11:22\",\"PickedupDate\":\"2026-06-08T13:11:22\",\"PickupLocation\":\"AURIXS GLOBAL LLP\",\"PromisedDeliveryDate\":\"2026-06-13T23:59:59\",\"Quantity\":\"1\",\"RTOStartedDate\":null,\"ReferenceNo\":\"ORD0012\",\"ReturnPromisedDeliveryDate\":null,\"ReturnedDate\":null,\"ReverseInTransit\":false,\"Scans\":[{\"ScanDetail\":{\"Instructions\":\"Manifest uploaded\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-07T22:33:51.965\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-UCI\",\"StatusDateTime\":\"2026-06-07T22:33:51.965\"}},{\"ScanDetail\":{\"Instructions\":\"Pickup scheduled\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-08T11:42:22\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"FMPUR-101\",\"StatusDateTime\":\"2026-06-08T11:42:22\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment picked up\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T13:11:22\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PPOM\",\"StatusDateTime\":\"2026-06-08T13:11:22\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Recieved at Origin Center\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T21:49:11.451\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PIOM\",\"StatusDateTime\":\"2026-06-08T21:49:11.451\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T21:50:14.275\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-08T21:50:14.275\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T00:04:46.196\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-09T00:04:46.196\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T00:16:55.459\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-09T00:16:55.459\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T01:15:28.967\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-09T01:15:28.967\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T01:45:28.225\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-09T01:45:28.225\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T03:01:09\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-09T03:01:09\"}},{\"ScanDetail\":{\"Instructions\":\"weight captured\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T03:01:09\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DWS\",\"StatusDateTime\":\"2026-06-09T03:01:09\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T03:16:21.131\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-09T03:16:21.131\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T06:02:46.433\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-09T06:02:46.433\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T08:58:53.684\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-09T08:58:53.684\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T01:24:09.188\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-11T01:24:09.188\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T02:54:53.562\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-11T02:54:53.562\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T14:23:23\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-11T14:23:23\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T15:10:38.216\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-11T15:10:38.216\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T04:35:05.591\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-12T04:35:05.591\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T04:46:38.941\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-12T04:46:38.941\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T05:37:17.274\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-12T05:37:17.274\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T06:08:38.828\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-12T06:08:38.828\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-12T07:46:04.593\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-12T07:46:04.593\"}},{\"ScanDetail\":{\"Instructions\":\"Out for delivery\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-12T08:32:58.32\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-DDD3FD\",\"StatusDateTime\":\"2026-06-12T08:32:58.32\"}},{\"ScanDetail\":{\"Instructions\":\"Call placed to consignee\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-12T08:40:25.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"ST-114\",\"StatusDateTime\":\"2026-06-12T08:40:25.002\",\"call_duration\":26,\"geo_location\":{\"lat\":12.9543487,\"long\":77.6981891}}},{\"ScanDetail\":{\"Instructions\":\"Consignee Unavailable\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-12T16:51:17.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"EOD-11\",\"StatusDateTime\":\"2026-06-12T16:51:17.002\",\"geo_location\":{\"lat\":12.9543092,\"long\":77.6982099}}},{\"ScanDetail\":{\"Instructions\":\"Reattempt as per Client\'s instruction\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-12T17:09:39.392\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"ST-107\",\"StatusDateTime\":\"2026-06-12T17:09:39.392\"}},{\"ScanDetail\":{\"Instructions\":\"Out for delivery\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-13T08:52:18.887\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-DDD3FD\",\"StatusDateTime\":\"2026-06-13T08:52:18.887\"}},{\"ScanDetail\":{\"Instructions\":\"Call placed to consignee\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-13T08:56:49.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"ST-114\",\"StatusDateTime\":\"2026-06-13T08:56:49.002\",\"call_duration\":34,\"geo_location\":{\"lat\":12.9543641,\"long\":77.698203}}},{\"ScanDetail\":{\"Instructions\":\"Paid through link\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-13T14:11:37.688\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"PL-105\",\"StatusDateTime\":\"2026-06-13T14:11:37.688\"}}],\"SenderName\":\"6efe9e-AURIXSGLOBALLLP-do\",\"Status\":{\"Instructions\":\"Paid through link\",\"RecievedBy\":\"\",\"Status\":\"Dispatched\",\"StatusCode\":\"PL-105\",\"StatusDateTime\":\"2026-06-13T14:11:37.688\",\"StatusLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusType\":\"UD\"}}', 0, 0, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 99.00, 2499.00, 0.00, 0.00, 0.00, 0.00, 5.00, 124.95, 5.00, 124.95, 2623.95, 'Two Thousand Seven Hundred Twenty Two and Ninety Five Paise Rupees Only', NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(20, '55761910000254', NULL, 'ORD0013', 'BEL-2026-000002', '2026-06-07', NULL, NULL, '20', '2026-06-07', NULL, NULL, NULL, 32, 2, 1699.00, 0.00, 1783.95, 'COD', 0, 1, 6, 1, NULL, 'Hima', 'Reddy', '401 - Srinivasa Nilya , 2 cross Vinakaya Layout , SGR Dental College Road', 'Munnekolala, near miami supermarket, Marthahalli Multiplex', 'Bangalore', 'Andhra Pradesh', 'India', '560037', '6356384536', 'reddyhima2001@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\"AWB\":\"55761910000254\",\"CODAmount\":1783,\"ChargedWeight\":null,\"Consignee\":{\"Address1\":[],\"Address2\":[],\"Address3\":\"\",\"City\":\"Bangalore\",\"Country\":\"India\",\"Name\":\"Hima Reddy\",\"PinCode\":560037,\"State\":\"Karnataka\",\"Telephone1\":\"\",\"Telephone2\":\"\"},\"DeliveryDate\":\"2026-06-13T14:11:21.002\",\"DestRecieveDate\":\"2026-06-13T07:32:48.358\",\"Destination\":\"Bangalore\",\"DispatchCount\":1,\"Ewaybill\":[],\"ExpectedDeliveryDate\":\"2026-06-13T23:59:59\",\"Extras\":\"\",\"FirstAttemptDate\":\"2026-06-13T08:52:18.887\",\"InvoiceAmount\":1699,\"OrderType\":\"COD\",\"Origin\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"OriginRecieveDate\":\"2026-06-08T21:49:00.708\",\"OutDestinationDate\":\"2026-06-08T21:49:00.782\",\"PickUpDate\":\"2026-06-08T13:11:20\",\"PickedupDate\":\"2026-06-08T13:11:20\",\"PickupLocation\":\"AURIXS GLOBAL LLP\",\"PromisedDeliveryDate\":\"2026-06-13T23:59:59\",\"Quantity\":\"1\",\"RTOStartedDate\":null,\"ReferenceNo\":\"ORD0013\",\"ReturnPromisedDeliveryDate\":null,\"ReturnedDate\":null,\"ReverseInTransit\":false,\"Scans\":[{\"ScanDetail\":{\"Instructions\":\"Manifest uploaded\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-07T22:33:52.323\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-UCI\",\"StatusDateTime\":\"2026-06-07T22:33:52.323\"}},{\"ScanDetail\":{\"Instructions\":\"Pickup scheduled\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-08T11:42:22\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"FMPUR-101\",\"StatusDateTime\":\"2026-06-08T11:42:22\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment picked up\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T13:11:20\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PPOM\",\"StatusDateTime\":\"2026-06-08T13:11:20\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Recieved at Origin Center\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T21:49:00.708\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PIOM\",\"StatusDateTime\":\"2026-06-08T21:49:00.708\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-08T21:50:14.275\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-08T21:50:14.275\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T00:04:46.196\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-09T00:04:46.196\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T00:16:55.459\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-09T00:16:55.459\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T01:15:28.967\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-09T01:15:28.967\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T01:45:28.225\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-09T01:45:28.225\"}},{\"ScanDetail\":{\"Instructions\":\"weight captured\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T02:50:38\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DWS\",\"StatusDateTime\":\"2026-06-09T02:50:38\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T02:50:38\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-09T02:50:38\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T03:07:30.731\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-09T03:07:30.731\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T09:58:53.931\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-09T09:58:53.931\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T12:15:15.389\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-09T12:15:15.389\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle delayed - Controllable\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-09T19:46:24.007\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"DLYLH-105\",\"StatusDateTime\":\"2026-06-09T19:46:24.007\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle delayed - Controllable\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T04:19:43.446\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"DLYLH-105\",\"StatusDateTime\":\"2026-06-11T04:19:43.446\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle delayed - Controllable\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T08:32:13.201\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"DLYLH-105\",\"StatusDateTime\":\"2026-06-11T08:32:13.201\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle delayed - Controllable\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T12:40:25.647\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"DLYLH-105\",\"StatusDateTime\":\"2026-06-11T12:40:25.647\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T17:03:54.84\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-11T17:03:54.84\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T22:31:04.691\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-11T22:31:04.691\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T08:31:02\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-12T08:31:02\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T09:01:05.778\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-12T09:01:05.778\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T14:04:10.45\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-12T14:04:10.45\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T14:31:03.751\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Hoskote_GW (Karnataka)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-12T14:31:03.751\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T16:30:28.979\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-12T16:30:28.979\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T16:41:34.172\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-12T16:41:34.172\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"Pending\",\"ScanDateTime\":\"2026-06-13T07:32:48.368\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-13T07:32:48.368\"}},{\"ScanDetail\":{\"Instructions\":\"Out for delivery\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-13T08:52:18.887\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"X-DDD3FD\",\"StatusDateTime\":\"2026-06-13T08:52:18.887\"}},{\"ScanDetail\":{\"Instructions\":\"Call placed to consignee\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-13T08:56:49.002\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"ST-114\",\"StatusDateTime\":\"2026-06-13T08:56:49.002\",\"call_duration\":34,\"geo_location\":{\"lat\":12.9543641,\"long\":77.698203}}},{\"ScanDetail\":{\"Instructions\":\"Paid through link\",\"Scan\":\"Dispatched\",\"ScanDateTime\":\"2026-06-13T14:11:19.624\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"PL-105\",\"StatusDateTime\":\"2026-06-13T14:11:19.624\"}},{\"ScanDetail\":{\"Instructions\":\"Delivered to consignee\",\"Scan\":\"Delivered\",\"ScanDateTime\":\"2026-06-13T14:11:21.002\",\"ScanType\":\"DL\",\"ScannedLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusCode\":\"EOD-38\",\"StatusDateTime\":\"2026-06-13T14:11:21.002\",\"call_duration\":24,\"geo_location\":{\"lat\":12.94848,\"long\":77.702055}}}],\"SenderName\":\"6efe9e-AURIXSGLOBALLLP-do\",\"Status\":{\"Instructions\":\"Delivered to consignee\",\"RecievedBy\":\"\",\"Status\":\"Delivered\",\"StatusCode\":\"EOD-38\",\"StatusDateTime\":\"2026-06-13T14:11:21.002\",\"StatusLocation\":\"Bangalore_Munekollal_D (Karnataka)\",\"StatusType\":\"DL\"}}', 0, 0, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 1699.00, 0.00, 0.00, 0.00, 0.00, 5.00, 84.95, 5.00, 84.95, 1783.95, 'One Thousand Seven Hundred Eighty Three and Ninety Five Paise Rupees Only', NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(21, '55761910000265', NULL, 'ORD0014', 'BEL-2026-000003', '2026-06-09', NULL, NULL, '21', '2026-06-09', NULL, NULL, NULL, 33, 2, 2599.00, 0.00, 3165.82, 'COD', 0, 1, 1, 0, NULL, 'harsh', 'dave', 'Timesqure 2', 'near shilaj , bhagban circle', 'thaltej', 'Gujarat', 'India', '382481', '7874674238', 'daveh6400@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\"AWB\":\"55761910000265\",\"CODAmount\":3165,\"ChargedWeight\":null,\"Consignee\":{\"Address1\":[],\"Address2\":[],\"Address3\":\"\",\"City\":\"thaltej\",\"Country\":\"India\",\"Name\":\"harsh dave\",\"PinCode\":382481,\"State\":\"Gujarat\",\"Telephone1\":\"\",\"Telephone2\":\"\"},\"DeliveryDate\":null,\"DestRecieveDate\":null,\"Destination\":\"thaltej\",\"DispatchCount\":0,\"Ewaybill\":[],\"ExpectedDeliveryDate\":null,\"Extras\":\"\",\"FirstAttemptDate\":null,\"InvoiceAmount\":2599,\"OrderType\":\"COD\",\"Origin\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"OriginRecieveDate\":null,\"OutDestinationDate\":null,\"PickUpDate\":\"2026-06-10T00:25:12.406\",\"PickedupDate\":null,\"PickupLocation\":\"AURIXS GLOBAL LLP\",\"PromisedDeliveryDate\":null,\"Quantity\":\"1\",\"RTOStartedDate\":null,\"ReferenceNo\":\"ORD0014\",\"ReturnPromisedDeliveryDate\":null,\"ReturnedDate\":null,\"ReverseInTransit\":false,\"Scans\":[{\"ScanDetail\":{\"Instructions\":\"Manifest uploaded\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-10T00:25:12.439\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-UCI\",\"StatusDateTime\":\"2026-06-10T00:25:12.439\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment not received from client\",\"Scan\":\"Not Picked\",\"ScanDateTime\":\"2026-06-12T11:53:20.953\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PNP\",\"StatusDateTime\":\"2026-06-12T11:53:20.953\"}}],\"SenderName\":\"6efe9e-AURIXSGLOBALLLP-do\",\"Status\":{\"Instructions\":\"Shipment not received from client\",\"RecievedBy\":\"\",\"Status\":\"Not Picked\",\"StatusCode\":\"X-PNP\",\"StatusDateTime\":\"2026-06-12T11:53:20.953\",\"StatusLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusType\":\"UD\"}}', 0, 0, 'express', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 99.00, 2599.00, 9.00, 233.91, 9.00, 233.91, 0.00, 0.00, 18.00, 467.82, 3066.82, 'Three Thousand One Hundred Sixty Five and Eighty Two Paise Rupees Only', NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00),
(22, '55761910000276', NULL, 'ORD0015', 'BEL-2026-000004', '2026-06-10', NULL, NULL, '22', '2026-06-10', NULL, NULL, NULL, 36, 2, 1399.00, 0.00, 1567.95, 'COD', 0, 1, 4, 0, NULL, 'Prateek', 'Rawat', '104, first floor', 'Light House Enclave, Rajarajeshwara Nagar', 'Kondapur', 'Telangana', 'India', '500084', '7060299172', 'prateekrawathere@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '\"\"', NULL, '{\"AWB\":\"55761910000276\",\"CODAmount\":1567,\"ChargedWeight\":null,\"Consignee\":{\"Address1\":[],\"Address2\":[],\"Address3\":\"\",\"City\":\"Kondapur\",\"Country\":\"India\",\"Name\":\"Prateek Rawat\",\"PinCode\":500084,\"State\":\"Telangana\",\"Telephone1\":\"\",\"Telephone2\":\"\"},\"DeliveryDate\":null,\"DestRecieveDate\":null,\"Destination\":\"Kondapur\",\"DispatchCount\":0,\"Ewaybill\":[],\"ExpectedDeliveryDate\":\"2026-06-15T23:59:59\",\"Extras\":\"\",\"FirstAttemptDate\":null,\"InvoiceAmount\":1399,\"OrderType\":\"COD\",\"Origin\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"OriginRecieveDate\":\"2026-06-10T18:12:17.142\",\"OutDestinationDate\":\"2026-06-10T18:12:17.231\",\"PickUpDate\":\"2026-06-10T12:55:38\",\"PickedupDate\":\"2026-06-10T12:55:38\",\"PickupLocation\":\"AURIXS GLOBAL LLP\",\"PromisedDeliveryDate\":\"2026-06-15T23:59:59\",\"Quantity\":\"1\",\"RTOStartedDate\":null,\"ReferenceNo\":\"ORD0015\",\"ReturnPromisedDeliveryDate\":null,\"ReturnedDate\":null,\"ReverseInTransit\":false,\"Scans\":[{\"ScanDetail\":{\"Instructions\":\"Manifest uploaded\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-10T11:14:28.482\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-UCI\",\"StatusDateTime\":\"2026-06-10T11:14:28.482\"}},{\"ScanDetail\":{\"Instructions\":\"Pickup scheduled\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-10T12:36:27\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"FMPUR-101\",\"StatusDateTime\":\"2026-06-10T12:36:27\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment picked up\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T12:55:38\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PPOM\",\"StatusDateTime\":\"2026-06-10T12:55:38\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Recieved at Origin Center\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T18:12:17.142\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PIOM\",\"StatusDateTime\":\"2026-06-10T18:12:17.142\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T18:13:37.834\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-10T18:13:37.834\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T19:22:55.101\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-10T19:22:55.101\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T19:37:13.053\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-10T19:37:13.053\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T21:35:55.131\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-10T21:35:55.131\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-10T22:33:23.988\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-10T22:33:23.988\"}},{\"ScanDetail\":{\"Instructions\":\"weight captured\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T15:40:18\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DWS\",\"StatusDateTime\":\"2026-06-11T15:40:18\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T15:40:18\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-11T15:40:18\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-11T15:53:29.163\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-11T15:53:29.163\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T00:47:06.193\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-12T00:47:06.193\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle delayed - Controllable\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T08:57:33.938\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"DLYLH-105\",\"StatusDateTime\":\"2026-06-12T08:57:33.938\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T15:14:43.729\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-12T15:14:43.729\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T22:13:09.312\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Hyderabad_Medchal_GW (Telangana)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-13T22:13:09.312\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T02:18:40.626\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Hyderabad_Medchal_GW (Telangana)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-14T02:18:40.626\"}}],\"SenderName\":\"6efe9e-AURIXSGLOBALLLP-do\",\"Status\":{\"Instructions\":\"Bag Received at Facility\",\"RecievedBy\":\"\",\"Status\":\"In Transit\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-14T02:18:40.626\",\"StatusLocation\":\"Hyderabad_Medchal_GW (Telangana)\",\"StatusType\":\"UD\"}}', 0, 0, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 99.00, 1399.00, 0.00, 0.00, 0.00, 0.00, 5.00, 69.95, 5.00, 69.95, 1468.95, 'One Thousand Five Hundred Sixty Seven and Ninety Five Paise Rupees Only', NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00);
INSERT INTO `tbl_order` (`order_id`, `awb_no`, `child_awb_nos`, `order_no`, `invoice_no`, `invoice_date`, `return_id`, `cancel_id`, `order_dt_id`, `order_date`, `replace_date`, `return_date`, `cancel_date`, `user_id`, `coupon_code_id`, `total_amount`, `discount_amount`, `final_amount`, `payment_mode`, `payment_status`, `order_status`, `order_activity`, `complete_status`, `billing_id`, `shipping_first_nm`, `shipping_last_nm`, `shipping_address_1`, `shipping_address_2`, `shipping_city`, `shipping_state`, `shipping_country`, `shipping_pincode`, `shipping_phone`, `shipping_email`, `customer_gst_number`, `order_notes`, `cancel_reason`, `replacement_reason`, `return_reason`, `replacement_new_order_id`, `created_at`, `updated_at`, `razorpay_order_id`, `razorpay_payment_id`, `razorpay_signature`, `response_data`, `refund_response_data`, `one_delevery_res`, `refund_status`, `delivery_charges`, `shipping_type`, `new_product_sell_id`, `payment_difference`, `replacement_payment_id`, `pickup_awb_no`, `replacement_forward_awb`, `replacement_fwd_response`, `reverse_delivery_response`, `return_approved_at`, `return_rejected_at`, `admin_note`, `cod_charges`, `taxable_amount`, `cgst_percentage`, `cgst_amount`, `sgst_percentage`, `sgst_amount`, `igst_percentage`, `igst_amount`, `gst_percentage`, `gst_amount`, `final_amount_with_gst`, `amount_in_words`, `invoice_pdf_path`, `gst_supply_type`, `gst_rate_percent`, `gst_taxable_amount`, `gst_cgst_amount`, `gst_sgst_amount`, `gst_igst_amount`, `gst_total_tax`) VALUES
(23, '55761910000280', NULL, 'ORD0016', 'BEL-2026-000005', '2026-06-11', NULL, NULL, '23', '2026-06-11', NULL, NULL, NULL, 38, 2, 1399.00, 0.00, 1468.95, 'Pre-paid', 1, 1, 4, 0, NULL, 'Shivani', 'Singh', 'A3-39 Girls Hostel, Century Pulp and Paper', 'Staff Colony Lalkuan', 'Lalkuan Haldwani', 'Uttarakhand', 'India', '262402', '9485136471', 'shivani3007.s@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'pay_T0EgbhHYydaoDU', '68b4d6ea757e2b6186d8d61453dead84ba29f658730ee8aa392bc8a207226403', '\"{\\n    \\\"acquirer_data\\\": {\\n        \\\"rrn\\\": \\\"616215954147\\\"\\n    },\\n    \\\"amount\\\": 146895,\\n    \\\"amount_captured\\\": null,\\n    \\\"amount_refunded\\\": 0,\\n    \\\"bank\\\": null,\\n    \\\"captured\\\": true,\\n    \\\"card_id\\\": null,\\n    \\\"contact\\\": \\\"+919485136471\\\",\\n    \\\"created_at\\\": 1781161632,\\n    \\\"currency\\\": \\\"INR\\\",\\n    \\\"description\\\": \\\"Order Payment\\\",\\n    \\\"email\\\": \\\"shivani3007.s@gmail.com\\\",\\n    \\\"entity\\\": \\\"payment\\\",\\n    \\\"error_code\\\": null,\\n    \\\"error_description\\\": null,\\n    \\\"error_reason\\\": null,\\n    \\\"error_source\\\": null,\\n    \\\"error_step\\\": null,\\n    \\\"fee\\\": 3466,\\n    \\\"id\\\": \\\"pay_T0EgbhHYydaoDU\\\",\\n    \\\"international\\\": false,\\n    \\\"invoice_id\\\": null,\\n    \\\"method\\\": \\\"upi\\\",\\n    \\\"notes\\\": [],\\n    \\\"order_id\\\": \\\"order_T0EgUSJcMHJ54Y\\\",\\n    \\\"provider\\\": null,\\n    \\\"refund_status\\\": null,\\n    \\\"reward\\\": null,\\n    \\\"status\\\": \\\"captured\\\",\\n    \\\"tax\\\": 528,\\n    \\\"upi\\\": {\\n        \\\"flow\\\": \\\"intent\\\",\\n        \\\"payer_account_type\\\": \\\"bank_account\\\",\\n        \\\"vpa\\\": \\\"9485136471@ptsbi\\\"\\n    },\\n    \\\"vpa\\\": \\\"9485136471@ptsbi\\\",\\n    \\\"wallet\\\": null\\n}\"', NULL, '{\"AWB\":\"55761910000280\",\"CODAmount\":0,\"ChargedWeight\":null,\"Consignee\":{\"Address1\":[],\"Address2\":[],\"Address3\":\"\",\"City\":\"Lalkuan Haldwani\",\"Country\":\"India\",\"Name\":\"Shivani Singh\",\"PinCode\":262402,\"State\":\"Uttarakhand\",\"Telephone1\":\"\",\"Telephone2\":\"\"},\"DeliveryDate\":null,\"DestRecieveDate\":null,\"Destination\":\"Lalkuan Haldwani\",\"DispatchCount\":0,\"Ewaybill\":[],\"ExpectedDeliveryDate\":\"2026-06-17T23:59:59\",\"Extras\":\"\",\"FirstAttemptDate\":null,\"InvoiceAmount\":1399,\"OrderType\":\"Pre-paid\",\"Origin\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"OriginRecieveDate\":\"2026-06-12T18:14:08.547\",\"OutDestinationDate\":\"2026-06-12T18:14:08.629\",\"PickUpDate\":\"2026-06-12T12:41:48\",\"PickedupDate\":\"2026-06-12T12:41:48\",\"PickupLocation\":\"AURIXS GLOBAL LLP\",\"PromisedDeliveryDate\":\"2026-06-17T23:59:59\",\"Quantity\":\"1\",\"RTOStartedDate\":null,\"ReferenceNo\":\"ORD0016\",\"ReturnPromisedDeliveryDate\":null,\"ReturnedDate\":null,\"ReverseInTransit\":false,\"Scans\":[{\"ScanDetail\":{\"Instructions\":\"Manifest uploaded\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-11T12:37:40.615\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-UCI\",\"StatusDateTime\":\"2026-06-11T12:37:40.615\"}},{\"ScanDetail\":{\"Instructions\":\"Pickup scheduled\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-11T13:09:16\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"FMPUR-101\",\"StatusDateTime\":\"2026-06-11T13:09:16\"}},{\"ScanDetail\":{\"Instructions\":\"Pickup not attempted\",\"Scan\":\"Manifested\",\"ScanDateTime\":\"2026-06-11T19:15:12\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"FMEOD-106\",\"StatusDateTime\":\"2026-06-11T19:15:12\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment picked up\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T12:41:48\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PPOM\",\"StatusDateTime\":\"2026-06-12T12:41:48\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Recieved at Origin Center\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T18:14:08.547\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-PIOM\",\"StatusDateTime\":\"2026-06-12T18:14:08.547\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T18:16:22.634\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-12T18:16:22.634\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T18:54:30.579\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-12T18:54:30.579\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T19:02:14.641\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Chandkheda_H (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-12T19:02:14.641\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T21:12:25.905\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-12T21:12:25.905\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T22:05:35.817\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-12T22:05:35.817\"}},{\"ScanDetail\":{\"Instructions\":\"weight captured\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T22:44:50\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DWS\",\"StatusDateTime\":\"2026-06-12T22:44:50\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T22:44:50\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-12T22:44:50\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-12T22:46:31.088\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-12T22:46:31.088\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Added To Trip\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T02:58:38.088\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-DLL2F\",\"StatusDateTime\":\"2026-06-13T02:58:38.088\"}},{\"ScanDetail\":{\"Instructions\":\"Vehicle Departed\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-13T06:38:47.951\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Ahmedabad_Kanera_GW (Gujarat)\",\"StatusCode\":\"X-OLL4F\",\"StatusDateTime\":\"2026-06-13T06:38:47.951\"}},{\"ScanDetail\":{\"Instructions\":\"Trip Arrived\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T05:18:11.342\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-ILL2F\",\"StatusDateTime\":\"2026-06-14T05:18:11.342\"}},{\"ScanDetail\":{\"Instructions\":\"Bag Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T09:16:54.949\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-ILL1F\",\"StatusDateTime\":\"2026-06-14T09:16:54.949\"}},{\"ScanDetail\":{\"Instructions\":\"Shipment Received at Facility\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T11:41:02\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-IBD3F\",\"StatusDateTime\":\"2026-06-14T11:41:02\"}},{\"ScanDetail\":{\"Instructions\":\"Added to Bag\",\"Scan\":\"In Transit\",\"ScanDateTime\":\"2026-06-14T13:23:05.747\",\"ScanType\":\"UD\",\"ScannedLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-14T13:23:05.747\"}}],\"SenderName\":\"6efe9e-AURIXSGLOBALLLP-do\",\"Status\":{\"Instructions\":\"Added to Bag\",\"RecievedBy\":\"\",\"Status\":\"In Transit\",\"StatusCode\":\"X-DBL1F\",\"StatusDateTime\":\"2026-06-14T13:23:05.747\",\"StatusLocation\":\"Gurgaon_Pathradi_H (Haryana)\",\"StatusType\":\"UD\"}}', 0, 0, 'standard', NULL, 0.00, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0.00, 1399.00, 0.00, 0.00, 0.00, 0.00, 5.00, 69.95, 5.00, 69.95, 1468.95, 'One Thousand Four Hundred Sixty Eight and Ninety Five Paise Rupees Only', NULL, NULL, 0.00, 0.00, 0.00, 0.00, 0.00, 0.00);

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
(1, 2, 3, 12, '2026-06-02 11:41:50', NULL),
(2, 2, 3, 13, '2026-06-02 11:41:52', NULL),
(3, 2, 3, 17, '2026-06-02 11:41:53', NULL),
(4, 2, 3, 18, '2026-06-07 12:41:11', NULL),
(5, 10, 1, 2, '2026-06-09 15:04:16', NULL),
(6, 10, 1, 3, '2026-06-09 15:04:16', NULL),
(7, 10, 1, 4, '2026-06-09 15:04:16', NULL),
(8, 10, 1, 5, '2026-06-09 15:04:16', NULL),
(9, 14, 1, 2, '2026-06-09 15:04:18', NULL),
(10, 14, 1, 3, '2026-06-09 15:04:18', NULL),
(11, 14, 1, 4, '2026-06-09 15:04:18', NULL),
(12, 14, 1, 5, '2026-06-09 15:04:18', NULL),
(13, 20, 1, 5, '2026-06-13 08:52:27', NULL),
(14, 19, 1, 6, '2026-06-13 14:12:26', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_order_details`
--

CREATE TABLE `tbl_order_details` (
  `order_detail_id` bigint(20) UNSIGNED NOT NULL,
  `awb_no` varchar(250) DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_sell_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accessory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `qty` int(11) NOT NULL,
  `product_price` decimal(10,2) NOT NULL,
  `delivery_charge` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_order_details`
--

INSERT INTO `tbl_order_details` (`order_detail_id`, `awb_no`, `product_id`, `product_sell_id`, `accessory_id`, `qty`, `product_price`, `delivery_charge`, `created_at`, `updated_at`) VALUES
(1, '55761910000011', 12, 141, NULL, 1, 2599.00, 50.00, '2026-05-29 12:08:34', '2026-05-29 12:08:35'),
(2, '55761910000022', 15, 154, NULL, 1, 15.00, 80.00, '2026-05-30 05:52:07', '2026-05-30 05:52:08'),
(3, '55761910000033', 16, 164, NULL, 1, 1599.00, 50.00, '2026-06-01 12:18:49', '2026-06-01 12:18:50'),
(5, '55761910000055', 4, 31, NULL, 1, 1499.00, 50.00, '2026-06-02 06:34:40', '2026-06-02 06:34:42'),
(8, '55761910000066', 3, 21, NULL, 1, 1399.00, 50.00, '2026-06-03 06:10:59', '2026-06-03 06:11:00'),
(9, '55761910000140', 4, 31, NULL, 1, 1499.00, 50.00, '2026-06-03 06:18:20', '2026-06-03 06:18:22'),
(10, '55761910000151', 16, 164, NULL, 1, 1599.00, 0.00, '2026-06-03 15:05:15', '2026-06-03 15:05:16'),
(11, '55761910000162', 3, 21, NULL, 1, 1399.00, 50.00, '2026-06-03 16:30:10', '2026-06-03 16:30:12'),
(12, '55761910000173', 4, 31, NULL, 1, 1499.00, 0.00, '2026-06-04 04:59:20', '2026-06-04 04:59:22'),
(13, '55761910000184', 3, 21, NULL, 1, 1399.00, 0.00, '2026-06-04 04:59:20', '2026-06-04 04:59:22'),
(14, '55761910000195', 3, 28, NULL, 1, 1399.00, 50.00, '2026-06-04 16:39:47', '2026-06-04 16:39:48'),
(15, '55761910000206', 3, 21, NULL, 1, 1399.00, 50.00, '2026-06-06 06:44:05', '2026-06-06 06:44:07'),
(16, '55761910000210', 3, 21, NULL, 1, 1399.00, 50.00, '2026-06-06 06:47:30', '2026-06-06 06:47:31'),
(17, '55761910000221', 3, 21, NULL, 1, 1399.00, 50.00, '2026-06-06 06:48:19', '2026-06-06 06:48:21'),
(18, '55761910000232', 3, 21, NULL, 1, 1399.00, 50.00, '2026-06-06 06:50:08', '2026-06-06 06:50:09'),
(19, '55761910000243', 8, 101, NULL, 1, 2499.00, 0.00, '2026-06-07 17:03:50', '2026-06-07 17:03:52'),
(20, '55761910000254', 6, 80, NULL, 1, 1699.00, 0.00, '2026-06-07 17:03:50', '2026-06-07 17:03:52'),
(21, '55761910000265', 12, 151, NULL, 1, 2599.00, 0.00, '2026-06-09 18:55:11', '2026-06-09 18:55:12'),
(22, '55761910000276', 3, 27, NULL, 1, 1399.00, 0.00, '2026-06-10 05:44:27', '2026-06-10 05:44:28'),
(23, '55761910000280', 5, 65, NULL, 1, 1399.00, 0.00, '2026-06-11 07:07:39', '2026-06-11 07:07:41');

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
(2, 'About-Page', 'About Belzzo | Premium Kids Footwear Brand by Aurixs Global LLP', 'About Belzzo, Belzzo brand story, Belzzo kids footwear, premium kids shoe brand India, kids footwear company, children footwear brand, comfortable kids shoes, stylish kids footwear, Aurixs Global LLP, boys and girls shoes India, lightweight kids shoes, durable children footwear, premium footwear for kids, kids fashion shoes, Belzzo India, trusted kids footwear brand, footwear for growing kids, modern kids shoes, online kids footwear India, quality kids shoes', 'Learn about Belzzo®, a premium kids footwear brand focused on comfort, quality, durability, and modern style. Discover our mission to create stylish and comfortable shoes for kids across India.', '2025-07-04 01:41:26', '2026-05-27 10:30:12'),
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
  `hsn_code` varchar(20) DEFAULT NULL,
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
  `return_policy` text DEFAULT NULL,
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

INSERT INTO `tbl_product` (`product_id`, `product_cd`, `hsn_code`, `product_nm`, `slug`, `product_thumbnail_img`, `category_id`, `sub_category_id`, `low_stock_qty`, `product_live_area`, `discount`, `meta_title`, `meta_keyword`, `meta_description`, `return_policy`, `product_tag`, `product_description`, `total_qty`, `remaining_qty`, `reserve_qty`, `sell_qty`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 'GBL-S02BE', '64041990', 'BELLA', 'bella', '182_20260528110328.webp', 2, 12, 40, ',5', NULL, 'Bella Kids Sandals for Girls | Raffia & Leather Stylish Sandals by Belzzo', 'Bella sandals, girls kids sandals, Belzzo footwear, raffia leather sandals, bow sandals girls, PU insole sandals, TPR sole sandals, stylish kids footwear, casual girls sandals, comfortable kids sandals, trendy girls sandals, premium kids footwear', 'Step into everyday comfort with this stylish footwear crafted for both durability and premium appeal. The upper is made from high-quality raffia-textured material with a leather-like finish, giving the pair a sophisticated look while remaining lightweight and breathable. Designed for all-day wear, the soft PU insole provides superior cushioning and enhanced comfort with every step.\nThe sturdy TPR sole and outsole offer excellent flexibility, anti-slip grip, and long-lasting durability, making the footwear perfect for daily use. The combination of premium textures, lightweight construction, and comfortable support creates a versatile design that blends fashion with functionality effortlessly.', 'This product is eligible for a 7-day return and exchange policy.', 'Bella Sandals,Belzzo Kids Footwear,Girls Sandals,Raffia Sandals,Leather Sandals,Kids Fashion Sandals,Bow Sandals,Comfortable Kids Footwear,Premium Girls Sandals,Casual Kids Sandals,Trendy Sandals for Girls,Lightweight Kids Sandals', 'Bella by Belzzo is a stylish and comfortable sandal designed especially for little fashion lovers. Crafted with a premium raffia and leather upper featuring an elegant bow detail, these sandals offer a classy and trendy look for every occasion. The soft PU insole provides superior cushioning for all-day comfort, while the durable TPR sole ensures flexibility, grip, and long-lasting wear. Lightweight and easy to wear, Bella sandals are perfect for casual outings, festive events, vacations, and everyday styling.\r\n\r\nPRODUCT FEATURES\r\nElegant raffia and leather upper\r\nStylish bow design for premium look\r\nSoft cushioned PU insole for comfort\r\nDurable and flexible TPR outsole\r\nLightweight and easy-to-wear design\r\nComfortable fit for all-day use\r\nIdeal for casual, festive, and vacation wear\r\nSkin-friendly inner finish\r\nTrendy and modern kids footwear style', 200, 200, 40, 0, 1, '2026-05-28 10:43:25', '2026-06-08 06:32:04', NULL),
(3, 'GBL-CS03B', '64041990', 'ROSELLA', 'rosella', '97_20260528113953.webp', 2, 12, 30, ',5,6', NULL, 'Rosella Girls Sandals for Kids | Stylish Raffia Sandals by Belzzo', 'Rosella sandals, girls sandals, kids sandals, raffia sandals, stylish girls footwear, casual kids sandals, PU insole, TPR sole, premium girls sandals, lightweight sandals, trendy girls footwear, comfortable kids sandals, cross strap sandals', 'Step into everyday comfort with this stylish footwear crafted for both durability and premium appeal. The upper is made from high-quality raffia-textured material with a leather-like finish, giving the pair a sophisticated look while remaining lightweight and breathable. Designed for all-day wear, the soft PU insole provides superior cushioning and enhanced comfort with every step.\nThe sturdy TPR sole and outsole offer excellent flexibility, anti-slip grip, and long-lasting durability, making the footwear perfect for daily use. The combination of premium textures, lightweight construction, and comfortable support creates a versatile design that blends fashion with functionality effortlessly.', 'This product is eligible for a 7-day return and Replacement policy.', 'Rosella Sandals,Belzzo Kids Footwear,Girls Sandals,Raffia Sandals,Cross Strap Sandals,Stylish Kids Footwear,Comfortable Kids Sandals,Premium Girls Sandals,Lightweight Sandals for Girls,Casual Kids Sandals,Trendy Girls Footwear,Vacation Sandals for Kids,Fashion Sandals for Girls', 'Step into everyday comfort with this stylish footwear crafted for both durability and premium appeal. The upper is made from high-quality raffia-textured material with a leather-like finish, giving the pair a sophisticated look while remaining lightweight and breathable. Designed for all-day wear, the soft PU insole provides superior cushioning and enhanced comfort with every step.\r\nThe sturdy TPR sole and outsole offer excellent flexibility, anti-slip grip, and long-lasting durability, making the footwear perfect for daily use. The combination of premium textures, lightweight construction, and comfortable support creates a versatile design that blends fashion with functionality effortlessly.', 180, 170, 28, 10, 1, '2026-05-28 11:24:36', '2026-06-10 05:44:27', NULL),
(4, 'GBL-SLOO1ML', '64029990', 'PRISMA', 'prisma', '140_20260528123632.webp', 2, 12, 30, ',5,6', NULL, 'Prisma Kids Sandals for Girls – Pastel Multi-Strap EVA Sole Sandals | Belzzo', 'Prisma sandals, kids pastel sandals, girls sandals, synthetic upper sandals, lightweight kids sandals, comfortable girls sandals, Belzzo sandals, multi strap sandals, trendy kids footwear, casual sandals for girls, soft footbed sandals', 'Add a playful touch to every step with Prisma Kids Sandals by Belzzo. Designed with a lightweight EVA sole, comfortable cork footbed, and soft synthetic upper, these pastel multi-strap sandals offer style, comfort, and durability for everyday wear.', 'This product is eligible for a 7-day return and Replacement policy.', 'Prisma Sandals,Kids Sandals,Girls Footwear,Pastel Sandals,EVA Sole Sandals,Cork Footbed Sandals,Synthetic Sandals,Casual Kids Sandals,Comfortable Sandals,Trendy Girls Sandals,Lightweight Sandals,Belzzo Footwear', 'Discover the perfect blend of style, comfort, and durability with Prisma Sandals by Belzzo. Designed for active little feet, these trendy girls’ sandals feature a lightweight EVA sole and a soft cork footbed that provide superior cushioning and all-day comfort. The pastel multi-strap synthetic upper adds a fashionable touch, while the smooth synthetic insole ensures a comfortable feel with every step. An adjustable slingback strap offers a secure and supportive fit, making these sandals ideal for casual outings, playdates, vacations, and everyday wear. Prisma sandals are the perfect choice for parents looking for comfortable, lightweight, and stylish kids’ footwear.', 300, 297, 60, 3, 1, '2026-05-28 12:10:55', '2026-06-08 06:32:37', NULL),
(5, 'GBL-S001OL', '64029990', 'MINIMATCHA', 'minimatcha', '285_20260529053538.webp', 2, 12, 90, ',5,6', NULL, 'MiniMatcha Kids Sandals with Velvet Bow | Soft EVA Sole Sandals for Girls', 'MiniMatcha sandals, kids bow sandals, girls velvet sandals, EVA sole sandals, stylish kids footwear, soft baby sandals, toddler girls sandals, elastic strap sandals, lightweight girls sandals, velvet fabric footwear', 'Shop MiniMatcha kids sandals featuring a soft velvet bow upper, lightweight EVA sole, cushioned synthetic insole, and comfortable elastic back strap. Stylish, durable, and perfect for everyday wear and special occasions', 'This product is eligible for a 7-day return and Replacement policy.', 'MiniMatcha,kids sandals,girls sandals,velvet bow sandals,toddler footwear,lightweight sandals,EVA sole sandals,stylish girls footwear,casual kids sandals,party wear sandals,baby girl sandals,soft sandals for kids,elastic strap sandals,trendy kids footwear', 'MiniMatcha sandals are designed to bring together comfort, elegance, and playful style for little feet. Featuring a soft velvet fabric upper with an oversized bow detail, these adorable sandals add a charming touch to every outfit. The lightweight EVA sole offers flexibility and comfort for all-day wear, while the cushioned synthetic insole provides gentle support for growing feet. The elastic sling-back strap ensures a secure and comfortable fit, making these sandals perfect for casual outings, parties, vacations, and everyday adventures.', 624, 623, 90, 1, 1, '2026-05-29 05:03:25', '2026-06-11 07:07:39', NULL),
(6, 'UBL-S001DL', NULL, 'MISS-MATCH', 'miss-match', '454_20260529074504.webp', 3, 14, 80, ',5,6', NULL, 'Miss-Match Kids Sandals with Cork Footbed | Stylish EVA Sole Sandals for Girls', 'Miss-Match sandals, kids sandals, stylish girls footwear, lightweight kids sandals, colorful girls sandals, trendy toddler sandals, comfortable kids sandals, casual girls sandals, supportive kids sandals, buckle strap sandals', 'Experience the perfect blend of comfort, lightweight support, and modern style with this premium footwear design. Crafted with a high-quality PU upper, the footwear offers a smooth finish, excellent durability, and a refined look suitable for everyday wear. The soft and flexible material ensures a comfortable fit while maintaining long-lasting performance.\nThe cork sole adds a natural cushioning effect and provides enhanced comfort by adapting to the shape of the foot over time. Known for its lightweight feel and shock-absorbing properties, cork helps reduce pressure during extended wear. Beneath the cork layer, an EVA sheet is added for extra flexibility, soft impact protection, and improved grip, making the footwear even more comfortable for daily use. With its combination of premium materials, lightweight construction, and supportive sole design, this footwear delivers both style and all-day comfort effortlessly.', 'This product is eligible for a 7-day return and Replacement policy.', 'Miss-Match,kids sandals,girls sandals,cork footbed sandals,colorful sandals for girls,lightweight EVA sandals,stylish kids footwear,synthetic upper sandals,casual girls sandals,trendy toddler sandals,comfortable kids footwear,supportive sandals for girls,buckle strap sandals,everyday kids sandals', 'Experience the perfect blend of comfort, lightweight support, and modern style with this premium footwear design. Crafted with a high-quality PU upper, the footwear offers a smooth finish, excellent durability, and a refined look suitable for everyday wear. The soft and flexible material ensures a comfortable fit while maintaining long-lasting performance.\r\nThe cork sole adds a natural cushioning effect and provides enhanced comfort by adapting to the shape of the foot over time. Known for its lightweight feel and shock-absorbing properties, cork helps reduce pressure during extended wear. Beneath the cork layer, an EVA sheet is added for extra flexibility, soft impact protection, and improved grip, making the footwear even more comfortable for daily use. With its combination of premium materials, lightweight construction, and supportive sole design, this footwear delivers both style and all-day comfort effortlessly.', 347, 345, 80, 2, 1, '2026-05-29 07:32:56', '2026-06-07 17:03:50', NULL),
(7, 'GBL-SN04GP', NULL, 'CUPCAKE', 'cupcake', '323_20260529091450.webp', 2, 11, 100, ',5,6', NULL, 'Cupcake Kids Sneakers for Girls | Stylish Suede Casual Shoes with TPR Sole', 'Cupcake kids sneakers, girls suede sneakers, casual girls shoes, TPR sole sneakers, stylish kids footwear, cute girls sneakers, lightweight casual shoes', 'Shop Cupcake kids sneakers featuring a soft suede upper, durable TPR sole, cushioned comfort, and stylish pastel detailing. Lightweight, trendy, and perfect for everyday wear, outings, and active play.', 'This product is eligible for a 7-day return and Replacement policy.', 'Cupcake sneakers,kids sneakers,girls casual shoes,suede kids shoes,TPR sole sneakers,stylish girls sneakers,pastel sneakers for girls,comfortable kids footwear,lightweight casual sneakers,toddler girls shoes,lace-up kids sneakers,trendy girls footwear,fashion sneakers for kids,everyday girls shoes', 'Cupcake kids sneakers are designed to combine playful charm with all-day comfort for little feet. Crafted with a soft suede upper and stylish pastel accents, these trendy sneakers bring a cute and fashionable touch to everyday outfits. The durable TPR sole provides flexibility, grip, and long-lasting wear, while the cushioned interior ensures maximum comfort during walking and playtime. With a secure lace-up design and lightweight feel, Cupcake sneakers are perfect for school, outings, vacations, and daily adventures.', 500, 500, 100, 0, 0, '2026-05-29 09:03:10', '2026-06-01 10:27:40', NULL),
(8, 'GBL-SN07PP', '64059000', 'GOLDEN GIGGLE', 'golden-giggle', '617_20260529093848.webp', 2, 11, 60, ',5,6', NULL, 'Golden Giggle Kids Sneakers | Stylish Suede & Shimmer Shoes with TPR Sole', 'girls shimmer sneakers, suede kids shoes, stylish girls sneakers, TPR sole shoes, glitter kids footwear, pink girls sneakers, casual kids shoes', 'Shop Golden Giggle kids sneakers featuring a soft suede finish, shimmering metallic detailing, and durable TPR sole. Lightweight, stylish, and comfortable sneakers perfect for everyday wear, outings, and playful adventures.', 'This product is eligible for a 7-day return and Replacement policy.', 'Golden Giggle,kids sneakers,girls shimmer shoes,suede sneakers for girls,TPR sole sneakers,stylish kids footwear,glitter sneakers,pink girls sneakers,casual kids shoes,lightweight girls footwear,lace-up sneakers for kids,trendy toddler shoes,fashionable girls sneakers,everyday kids sneakers', 'Golden Giggle sneakers are designed to add sparkle, comfort, and playful style to your child’s everyday look. Crafted with a premium suede finish combined with eye-catching shimmering material, these trendy sneakers deliver a fashionable and modern appeal. The durable TPR sole provides excellent flexibility, grip, and long-lasting support for active little feet. Featuring a lightweight design, cushioned interior, and secure lace-up closure, Golden Giggle sneakers are perfect for school, outings, vacations, and everyday adventures.', 450, 449, 60, 1, 1, '2026-05-29 09:27:48', '2026-06-08 06:33:47', NULL),
(9, 'BBL-BSN02CB', NULL, 'DUNE', 'dune', '135_20260529100657.webp', 1, 10, 40, ',5,6', NULL, 'Dune Kids Sneakers | Stylish Suede & PU Casual Shoes with TPR Sole', 'boys shoes , kid shoes , sneakers , kids shoes ,baby shoes ,kids sneakers, children\'s sneakers, trendy sneakers for kids, breathable kids sneakers', 'Shop Dune kids sneakers featuring premium suede, PU upper, breathable fabric detailing, and durable TPR sole. Lightweight, stylish, and comfortable footwear designed for everyday adventures, outings, and active kids.', 'This product is eligible for a 7-day return and Replacement policy.', 'Dune sneakers,kids sneakers,suede sneakers for girls,PU upper shoes,chain detail sneakers,TPR sole footwear,stylish girls sneakers,lightweight kids shoes,casual kids footwear,fashion sneakers for girls,lace-up kids sneakers,comfortable everyday shoes,trendy girls footwear,fabric panel sneakers,boys shoes,kid shoes,sneakers,kids shoes,baby shoes,children\'s sneakers,trendy sneakers for kids,breathable kids sneakers', 'Dune kids sneakers combine modern fashion with everyday comfort, making them a stylish choice for active kids. Designed with a premium mix of suede, PU upper, and breathable fabric panels, these trendy sneakers deliver a unique layered look with eye-catching metal chain detailing for added style. The durable TPR sole provides flexibility, grip, and long-lasting wear, while the cushioned interior ensures all-day comfort. With a secure lace-up closure and lightweight construction, Dune sneakers are perfect for school, outings, travel, and casual everyday wear.', 400, 400, 40, 0, 0, '2026-05-29 09:54:24', '2026-06-01 10:25:55', NULL),
(10, 'BBL-SN03WM', NULL, 'ATLAS', 'atlas', '858_20260529102751.webp', 1, 10, 40, ',5,6', NULL, 'Atlas Kids Casual Sneakers for Boys & Girls – Lightweight PU Suede Shoes | Belzzo', 'boys shoes , kid shoes , sneakers , kids shoes ,baby shoes ,kids sneakers, children\'s sneakers, trendy sneakers for kids, breathable kids sneakers', 'Atlas sneakers, kids casual shoes, kids sneakers, PU suede shoes, stylish kids footwear, lightweight kids shoes, velcro sneakers for kids, Belzzo shoes, comfortable kids sneakers, TPR sole shoes, casual sneakers for boys, casual sneakers for girls, everyday kids footwear, sporty kids shoes, trendy children shoes', 'This product is eligible for a 7-day return and Replacement policy.', 'boys shoes,kid shoes,sneakers,kids shoes,baby shoes,kids sneakers,children\'s sneakers,trendy sneakers for kids,breathable kids sneakers', 'The Atlas Casual Velcro Sneakers are designed for kids who love comfort, movement, and playful style. Crafted with a premium PU suede upper and a lightweight TPR sole, these sneakers deliver the perfect blend of durability, flexibility, and modern fashion. Featuring easy dual velcro straps and a fun character-inspired design, Atlas sneakers ensure a secure fit while adding a trendy touch to everyday outfits. Whether for school, outings, travel, or playtime, these sneakers provide all-day comfort and reliable support for active little feet.', 400, 400, 40, 0, 0, '2026-05-29 10:19:52', '2026-06-01 10:25:42', NULL),
(11, 'UBL-SN05USBY', NULL, 'TOKYO', 'tokyo', '118_20260529105123.webp', 3, 13, 60, ',5,6', NULL, 'Tokyo Kids Casual Sneakers – Premium Suede Shoes with TPR Cork Finish Sole | Belzzo', 'boys shoes , kid shoes , sneakers , kids shoes ,baby shoes ,kids sneakers, children\'s sneakers, trendy sneakers for kids, breathable kids sneakers', 'Shop Tokyo kids sneakers by Belzzo featuring a premium suede upper, lightweight TPR cork-finish sole, and stylish color-block design. Perfect for everyday comfort, durability, and trendy casual wear for active kids.', 'This product is eligible for a 7-day return and Replacement policy.', 'boys shoes,kid shoes,sneakers,kids shoes,baby shoes,kids sneakers,children\'s sneakers,trendy sneakers for kids,breathable kids sneakers', 'The Tokyo Casual Suede Sneakers are designed to bring modern street-style fashion and everyday comfort together for active kids. Crafted with a premium suede upper and finished with a lightweight TPR cork-finish sole, these sneakers offer durability, flexibility, and a stylish color-block look that stands out effortlessly. The soft inner cushioning and secure lace-up closure provide a comfortable and supportive fit for all-day wear. Perfect for casual outings, travel, playtime, and daily adventures, Tokyo sneakers combine trendy aesthetics with reliable performance.', 400, 400, 60, 0, 0, '2026-05-29 10:40:00', '2026-06-01 10:25:30', NULL),
(12, 'BBL-MLOBB', '64059000', 'SOL', 'sol', '513_20260529111527.webp', 1, 10, 60, ',5,6', NULL, 'Sol Kids Casual Sneakers – Premium Synthetic Suede Shoes with TPR Sole | Belzzo', 'comfortable kids mules,kids slip on mules,lightweight kids mules,trendy kids mules ,casual kids mules , kids backless shoes , kids closed toe mules ,kids,fashion mules,kids mule ,kids mules ,mule shoes for kids ,children\'s mules', 'Shop Sol kids sneakers by Belzzo featuring a premium synthetic suede upper, lightweight TPR sole, and stylish retro-inspired design. Crafted for comfort, flexibility, and trendy everyday wear for active kids.', 'This product is eligible for a 7-day return and Replacement policy.', 'comfortable kids mules,kids slip on mules,lightweight kids mules,trendy kids mules,casual kids mules,kids backless shoes,kids closed toe mules,kids,fashion mules,kids mule,kids mules,mule shoes for kids,children\'s mules,girls mule shoes,boys mule shoes', 'Dune kids sneakers combine modern fashion with everyday comfort, making them a stylish choice for active kids. Designed with a premium mix of suede, PU upper, and breathable fabric panels, these trendy sneakers deliver a unique layered look with eye-catching metal chain detailing for added style. The durable TPR sole provides flexibility, grip, and long-lasting wear, while the cushioned interior ensures all-day comfort. With a secure lace-up closure and lightweight construction, Dune sneakers are perfect for school, outings, travel, and casual everyday wear.', 400, 399, 60, 1, 1, '2026-05-29 11:00:26', '2026-06-09 18:55:11', NULL),
(13, 'PROD01', NULL, 'DEMO', 'demo', 'image-upload.png', 1, 10, 1, NULL, NULL, 'DemoBelzzo', 'DemoBelzzo', 'DemoBelzzo', NULL, NULL, NULL, 0, 0, 0, 0, 0, '2026-05-30 05:19:53', '2026-05-30 05:20:06', '2026-05-30 05:20:06'),
(14, 'PROD001', NULL, 'DemoBelzzo', 'demobelzzo', '15_20260530052358.webp', 1, 10, 1, NULL, NULL, 'DemoBelzzo', 'DemoBelzzo', 'DemoBelzzo', NULL, 'DemoBelzzo', 'DemoBelzzo', 100, 100, 10, 0, 1, '2026-05-30 05:20:38', '2026-05-30 05:35:04', '2026-05-30 05:35:04'),
(15, 'DemoBelzzo', NULL, 'DemoBelzzo', 'demobelzzo-2', '984_20260530054144.webp', 1, 10, 1, NULL, NULL, 'DemoBelzzo', 'DemoBelzzo', 'DemoBelzzo', NULL, 'DemoBelzzo', 'DemoBelzzo', 10, 9, 1, 1, 1, '2026-05-30 05:40:07', '2026-06-01 10:20:59', '2026-06-01 10:20:59'),
(16, 'GBL-M01B', '64041990', 'ELARA', 'elara', '195_20260601115441.webp', 2, 12, 30, ',5,6', NULL, 'Elara Girls Slingback Sandals for Kids – Raffia & Leather Bow Flats | Belzzo', 'comfortable kids mules,kids slip on mules,lightweight kids mules,trendy kids mules ,casual kids mules , kids backless shoes , kids closed toe mules ,kids,fashion mules,kids mule ,kids mules ,mule shoes for kids ,children\'s mules', 'The Elara Raffia Bow Slingback Sandals are designed for little girls who love to shine in comfort and style. Featuring a beautifully woven raffia upper, elegant leather accents, and a charming statement bow, these sandals add a touch of sophistication to every outfit. Whether it\'s a family gathering, festive celebration, birthday party, or a casual day out, Elara complements every occasion with its timeless design.\n\nBuilt for all-day comfort, the soft PU cushioned insole gently supports growing feet, while the lightweight and durable TPR sole offers excellent flexibility and grip for active kids. The secure slingback strap ensures a snug and comfortable fit, allowing children to move confidently with every step. Combining premium craftsmanship, comfort, and modern style, the Elara sandals are a perfect addition to any young fashionista\'s wardrobe.', 'This product is eligible for a 7-day return and Replacement policy.', 'comfortable kids mules,kids slip on mules,lightweight kids mules,trendy kids mules,casual kids mules,kids backless shoes,kids closed toe mules,kids,fashion mules,kids mule,kids mules,mule shoes for kids,children\'s mules,girls mule shoes,boys mule shoes', 'The Elara Raffia Bow Slingback Sandals are designed for little girls who love to shine in comfort and style. Featuring a beautifully woven raffia upper, elegant leather accents, and a charming statement bow, these sandals add a touch of sophistication to every outfit. Whether it\'s a family gathering, festive celebration, birthday party, or a casual day out, Elara complements every occasion with its timeless design.\r\n\r\nBuilt for all-day comfort, the soft PU cushioned insole gently supports growing feet, while the lightweight and durable TPR sole offers excellent flexibility and grip for active kids. The secure slingback strap ensures a snug and comfortable fit, allowing children to move confidently with every step. Combining premium craftsmanship, comfort, and modern style, the Elara sandals are a perfect addition to any young fashionista\'s wardrobe.', 230, 228, 44, 2, 1, '2026-06-01 10:22:50', '2026-06-08 06:34:03', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_accordion`
--

CREATE TABLE `tbl_product_accordion` (
  `accordion_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_product_accordion`
--

INSERT INTO `tbl_product_accordion` (`accordion_id`, `product_id`, `title`, `description`, `sort_order`, `created_at`, `updated_at`) VALUES
(25, 6, 'PRODUCT DESCRIPTION', 'Experience the perfect blend of comfort, lightweight support, and modern style with this premium footwear design. Crafted with a high-quality PU upper, the footwear offers a smooth finish, excellent durability, and a refined look suitable for everyday wear. The soft and flexible material ensures a comfortable fit while maintaining long-lasting performance.\nThe cork sole adds a natural cushioning effect and provides enhanced comfort by adapting to the shape of the foot over time. Known for its lightweight feel and shock-absorbing properties, cork helps reduce pressure during extended wear. Beneath the cork layer, an EVA sheet is added for extra flexibility, soft impact protection, and improved grip, making the footwear even more comfortable for daily use. With its combination of premium materials, lightweight construction, and supportive sole design, this footwear delivers both style and all-day comfort effortlessly.', 0, '2026-05-29 07:45:44', '2026-05-29 07:45:44'),
(26, 6, 'MATERIAL & CARE', '•	Upper Material: Premium Synthetic Upper \n•	Insole Material: Soft Synthetic Insole \n•	Midsole Material: Comfortable Cork Footbed \n•	Outsole Material: Lightweight EVA Outsole \nCare Instructions\n•	Clean gently using a soft damp cloth \n•	Avoid excessive water exposure \n•	Do not machine wash \n•	Store in a cool and dry place \n•	Keep away from direct sunlight and heat', 1, '2026-05-29 07:45:44', '2026-05-29 07:45:44'),
(27, 6, 'MIDSOLE & OUTSOLE', '•	Cushioned cork footbed midsole for superior comfort \n•	Lightweight EVA outsole supports easy movement \n•	Flexible sole construction for natural walking motion \n•	Durable outsole suitable for everyday activities \n•	Textured outsole helps improve grip and stability', 2, '2026-05-29 07:45:44', '2026-05-29 07:45:44'),
(28, 6, 'SUPPORT & FIT', '•	Adjustable sling-back strap for secure fitting \n•	Soft footbed provides day-long comfort \n•	Lightweight design reduces walking fatigue \n•	Flexible structure supports growing feet \n•	Easy slip-on style with supportive fit \n•	Ideal for active kids and everyday wear', 3, '2026-05-29 07:45:44', '2026-05-29 07:45:44'),
(29, 7, 'PRODUCT DESCRIPTION', 'Cupcake kids sneakers are designed to combine playful charm with all-day comfort for little feet. Crafted with a soft suede upper and stylish pastel accents, these trendy sneakers bring a cute and fashionable touch to everyday outfits. The durable TPR sole provides flexibility, grip, and long-lasting wear, while the cushioned interior ensures maximum comfort during walking and playtime. With a secure lace-up design and lightweight feel, Cupcake sneakers are perfect for school, outings, vacations, and daily adventures.', 0, '2026-05-29 09:03:10', '2026-05-29 09:03:10'),
(30, 7, 'MATERIAL & CARE', '•	Upper Material: Premium Suede Material \n•	Sole Material: Durable TPR Sole \n\nCare Instructions\n\n•	Clean gently with a soft dry cloth or suede brush \n•	Avoid excessive water exposure \n•	Do not machine wash \n•	Store in a cool and dry place \n•	Keep away from direct heat and sunlight', 1, '2026-05-29 09:03:10', '2026-05-29 09:03:10'),
(31, 7, 'MIDSOLE & OUTSOLE', '•	Flexible TPR outsole for improved movement\n•	Durable sole construction for daily wear\n•	Textured outsole enhances grip and stability\n•	Lightweight sole helps reduce walking fatigue\n•	Comfortable cushioning supports active kids', 2, '2026-05-29 09:03:10', '2026-05-29 09:03:10'),
(32, 7, 'SUPPORT & FIT', '•	Lace-up closure ensures secure fitting \n•	Soft inner cushioning for extra comfort \n•	Lightweight design supports natural movement \n•	Flexible sole adapts to active play \n•	Comfortable everyday fit for growing feet \n•	Ideal for casual wear, travel, and school use', 3, '2026-05-29 09:03:10', '2026-05-29 09:03:10'),
(43, 9, 'PRODUCT DESCRIPTION', 'Dune kids sneakers combine modern fashion with everyday comfort, making them a stylish choice for active kids. Designed with a premium mix of suede, PU upper, and breathable fabric panels, these trendy sneakers deliver a unique layered look with eye-catching metal chain detailing for added style. The durable TPR sole provides flexibility, grip, and long-lasting wear, while the cushioned interior ensures all-day comfort. With a secure lace-up closure and lightweight construction, Dune sneakers are perfect for school, outings, travel, and casual everyday wear.', 0, '2026-05-29 10:11:19', '2026-05-29 10:11:19'),
(44, 9, 'MATERIAL & CARE', '•	Upper Material: Suede, PU Upper & Fabric \n•	Sole Material: Durable TPR Sole \n\nCare Instructions\n•	Wipe clean with a soft dry cloth \n•	Use a suede brush for suede sections \n•	Avoid soaking in water \n•	Do not machine wash \n•	Store in a cool and dry place \n•	Keep away from direct sunlight and moisture', 1, '2026-05-29 10:11:19', '2026-05-29 10:11:19'),
(45, 9, 'MIDSOLE & OUTSOLE', '•	Durable TPR outsole for long-lasting wear \n•	Flexible sole supports natural foot movement \n•	Textured outsole enhances grip and stability \n•	Lightweight sole reduces walking fatigue \n•	Comfortable cushioning for active everyday use', 2, '2026-05-29 10:11:19', '2026-05-29 10:11:19'),
(46, 9, 'SUPPORT & FIT', '•	Lace-up closure ensures secure fitting \n•	Soft padded interior for all-day comfort \n•	Lightweight design supports active movement \n•	Flexible structure adapts to growing feet \n•	Comfortable fit for extended daily wear \n•	Ideal for casual outings, school, and travel', 3, '2026-05-29 10:11:19', '2026-05-29 10:11:19'),
(47, 10, 'PRODUCT DESCRIPTION', 'The Atlas Casual Velcro Sneakers are designed for kids who love comfort, movement, and playful style. Crafted with a premium PU suede upper and a lightweight TPR sole, these sneakers deliver the perfect blend of durability, flexibility, and modern fashion. Featuring easy dual velcro straps and a fun character-inspired design, Atlas sneakers ensure a secure fit while adding a trendy touch to everyday outfits. Whether for school, outings, travel, or playtime, these sneakers provide all-day comfort and reliable support for active little feet.', 0, '2026-05-29 10:19:52', '2026-05-29 10:19:52'),
(48, 10, 'MATERIAL & CARE', '•	Upper Material: PU Suede \n•	Sole Material: TPR \n•	Closure Type: Velcro Straps \n\nCare Instructions\n•	Clean gently using a soft dry or slightly damp cloth \n•	Avoid soaking in water \n•	Store in a cool and dry place \n•	Do not machine wash \n•	Keep away from direct heat and sunlight for long-lasting finish', 1, '2026-05-29 10:19:52', '2026-05-29 10:19:52'),
(49, 10, 'MIDSOLE & OUTSOLE', '•	Lightweight TPR outsole designed for flexibility and durability \n•	Anti-slip sole pattern for improved traction and stability \n•	Shock-absorbing sole helps reduce impact while walking and running \n•	Comfortable cushioning supports all-day wear \n•	Flexible sole movement for active kids', 2, '2026-05-29 10:19:52', '2026-05-29 10:19:52'),
(50, 10, 'SUPPORT & FIT', '•	Easy velcro closure ensures a snug and adjustable fit \n•	Cushioned inner lining provides extra comfort during extended wear \n•	Lightweight design supports natural foot movement \n•	True-to-size fitting with comfortable toe space \n•	Suitable for daily activities, walking, and outdoor play \n•	Secure heel support for better balance and stability', 3, '2026-05-29 10:19:52', '2026-05-29 10:19:52'),
(51, 11, 'PRODUCT DESCRIPTION', 'The Tokyo Casual Suede Sneakers are designed to bring modern street-style fashion and everyday comfort together for active kids. Crafted with a premium suede upper and finished with a lightweight TPR cork-finish sole, these sneakers offer durability, flexibility, and a stylish color-block look that stands out effortlessly. The soft inner cushioning and secure lace-up closure provide a comfortable and supportive fit for all-day wear. Perfect for casual outings, travel, playtime, and daily adventures, Tokyo sneakers combine trendy aesthetics with reliable performance.', 0, '2026-05-29 10:40:00', '2026-05-29 10:40:00'),
(52, 11, 'MATERIAL & CARE', '•	Upper Material: Suede \n•	Sole Material: TPR Cork Finish \n•	Closure Type: Lace-Up \n\nCare Instructions\n•	Clean gently using a soft brush or dry cloth \n•	Avoid direct contact with excessive water or moisture \n•	Store in a cool and dry place after use \n•	Do not machine wash \n•	Use suede cleaner for maintaining texture and finish', 1, '2026-05-29 10:40:00', '2026-05-29 10:40:00'),
(53, 11, 'MIDSOLE & OUTSOLE', '•	Lightweight TPR outsole designed for flexibility and durability \n•	Cork-finish sole adds a premium stylish touch \n•	Anti-slip sole pattern for improved grip and traction \n•	Shock-absorbing construction helps reduce walking impact \n•	Comfortable cushioning supports long hours of wear \n•	Durable outsole suitable for daily indoor and outdoor use', 2, '2026-05-29 10:40:00', '2026-05-29 10:40:00'),
(54, 11, 'SUPPORT & FIT', '•	Secure lace-up design offers adjustable fitting \n•	Soft padded collar and inner lining enhance comfort \n•	Flexible structure supports natural foot movement \n•	True-to-size fit with comfortable toe room \n•	Lightweight feel reduces pressure during active movement \n•	Ideal for casual styling, travel, walking, and daily activities', 3, '2026-05-29 10:40:00', '2026-05-29 10:40:00'),
(71, 2, 'PRODUCT DESCRIPTION', 'Bella by Belzzo is a stylish and comfortable sandal designed especially for little fashion lovers. Crafted with a premium raffia and leather upper featuring an elegant bow detail, these sandals offer a classy and trendy look for every occasion. The soft PU insole provides superior cushioning for all-day comfort, while the durable TPR sole ensures flexibility, grip, and long-lasting wear. Lightweight and easy to wear, Bella sandals are perfect for casual outings, festive events, vacations, and everyday styling.', 0, '2026-06-08 06:32:04', '2026-06-08 06:32:04'),
(72, 2, 'MATERIAL & CARE', '•	Upper Material: Raffia & Leather \n•	Insole Material: PU \n•	Sole Material: TPR \n•	Outsole Material: TPR \n\nCare Instructions\n\n•	Wipe gently with a soft dry cloth \n•	Avoid direct contact with water for long durations \n•	Store in a cool and dry place \n•	Do not machine wash \n•	Keep away from excessive heat and sunlight', 1, '2026-06-08 06:32:04', '2026-06-08 06:32:04'),
(73, 2, 'MIDSOLE & OUTSOLE', '•	Soft PU cushioned footbed for enhanced comfort \n•	Flexible TPR outsole for better grip and stability \n•	Lightweight sole construction for easy movement \n•	Durable outsole suitable for everyday wear', 2, '2026-06-08 06:32:04', '2026-06-08 06:32:04'),
(74, 2, 'SUPPORT & FIT', '•	Comfortable regular fit \n•	Easy slip-on style with secure support strap \n•	Soft inner lining for irritation-free wear \n•	Designed for long-lasting comfort during daily activities \n•	Suitable for kids’ casual and occasion wear', 3, '2026-06-08 06:32:04', '2026-06-08 06:32:04'),
(75, 3, 'PRODUCT DESCRIPTION', 'Rosella by Belzzo is a beautifully crafted sandal designed to add charm and comfort to every little step. Featuring a stylish cross-strap raffia upper with elegant scalloped edges, these sandals offer a modern and premium look for girls. The soft PU cushioned insole ensures lasting comfort, while the durable TPR outsole provides flexibility, stability, and grip for everyday activities. Lightweight and easy to wear, Rosella sandals are ideal for casual outings, summer vacations, family gatherings, and festive occasions.', 0, '2026-06-08 06:32:20', '2026-06-08 06:32:20'),
(76, 3, 'MATERIAL & CARE', '•	Upper Material: Raffia \n•	Insole Material: PU \n•	Sole Material: TPR \n•	Outsole Material: TPR \n\nCare Instructions\n•	Clean gently using a soft dry cloth \n•	Avoid soaking in water \n•	Store in a cool and dry place \n•	Do not machine wash \n•	Keep away from direct heat and sunlight', 1, '2026-06-08 06:32:20', '2026-06-08 06:32:20'),
(77, 3, 'MIDSOLE & OUTSOLE', '•	Soft PU cushioned insole for extra comfort \n•	Flexible TPR outsole for improved grip and durability \n•	Lightweight sole design for natural movement \n•	Stable outsole suitable for daily wear', 2, '2026-06-08 06:32:20', '2026-06-08 06:32:20'),
(78, 3, 'SUPPORT & FIT', '•	Comfortable regular fit \n•	Secure slingback strap for added stability \n•	Soft inner finish for irritation-free comfort \n•	Designed for long-lasting daily wear comfort \n•	Ideal for kids’ casual, vacation, and festive styling', 3, '2026-06-08 06:32:20', '2026-06-08 06:32:20'),
(79, 4, 'PRODUCT DESCRIPTION', 'Discover the perfect blend of style, comfort, and durability with Prisma Sandals by Belzzo. Designed for active little feet, these trendy girls’ sandals feature a lightweight EVA sole and a soft cork footbed that provide superior cushioning and all-day comfort. The pastel multi-strap synthetic upper adds a fashionable touch, while the smooth synthetic insole ensures a comfortable feel with every step. An adjustable slingback strap offers a secure and supportive fit, making these sandals ideal for casual outings, playdates, vacations, and everyday wear. Prisma sandals are the perfect choice for parents looking for comfortable, lightweight, and stylish kids’ footwear.', 0, '2026-06-08 06:32:37', '2026-06-08 06:32:37'),
(80, 4, 'MATERIAL & CARE', '•	Upper Material: Synthetic \n•	Insole Material: Synthetic \n•	Midsole Material: Cork Footbed \n•	Outsole Material: EVA Sole \nCare Instructions\n•	Wipe gently with a soft damp cloth \n•	Do not machine wash \n•	Keep away from excessive moisture and direct heat \n•	Store in a cool and dry place', 1, '2026-06-08 06:32:37', '2026-06-08 06:32:37'),
(81, 4, 'MIDSOLE & OUTSOLE', '•	Midsole: Soft cork footbed designed for enhanced comfort and natural support\n•	Outsole: Lightweight EVA sole offering flexibility, grip, and durability for everyday use', 2, '2026-06-08 06:32:37', '2026-06-08 06:32:37'),
(82, 4, 'SUPPORT & FIT', '•	Comfortable cushioned fit for daily wear \n•	Adjustable slingback strap for better support and stability \n•	Lightweight construction reduces foot fatigue \n•	Designed for easy movement and long-lasting comfort', 3, '2026-06-08 06:32:37', '2026-06-08 06:32:37'),
(83, 5, 'PRODUCT DESCRIPTION', 'MiniMatcha sandals are designed to bring together comfort, elegance, and playful style for little feet. Featuring a soft velvet fabric upper with an oversized bow detail, these adorable sandals add a charming touch to every outfit. The lightweight EVA sole offers flexibility and comfort for all-day wear, while the cushioned synthetic insole provides gentle support for growing feet. The elastic sling-back strap ensures a secure and comfortable fit, making these sandals perfect for casual outings, parties, vacations, and everyday adventures.', 0, '2026-06-08 06:33:00', '2026-06-08 06:33:00'),
(84, 5, 'MATERIAL & CARE', '•	Upper Material: Premium Velvet Fabric \n•	Insole Material: Soft Synthetic Insole \n•	Sole Material: Lightweight EVA Sole \n•	Outsole Material: Durable EVA Outsole\n\nCare Instructions\n•	Wipe gently with a soft dry cloth \n•	Avoid soaking in water \n•	Keep away from direct heat and sunlight \n•	Store in a cool and dry place \n•	Use a soft brush to remove dust and dirt', 1, '2026-06-08 06:33:00', '2026-06-08 06:33:00'),
(85, 5, 'MIDSOLE & OUTSOLE', '•	Lightweight EVA midsole for enhanced comfort \n•	Flexible EVA outsole supports natural foot movement \n•	Durable sole construction for everyday wear \n•	Anti-slip textured outsole for better grip and stability \n•	Shock-absorbing sole helps reduce foot fatigue', 2, '2026-06-08 06:33:00', '2026-06-08 06:33:00'),
(86, 5, 'SUPPORT & FIT', '•	Soft cushioned footbed for comfortable walking \n•	Elastic sling-back strap provides secure fitting \n•	Easy slip-on style for convenience \n•	Lightweight construction for effortless movement \n•	Designed for growing kids’ feet with flexible support \n•	Suitable for daily wear and extended comfort', 3, '2026-06-08 06:33:00', '2026-06-08 06:33:00'),
(87, 12, 'PRODUCT DESCRIPTION', 'The Sol Casual Synthetic Suede Sneakers are designed for kids who love effortless style and all-day comfort. Featuring a premium synthetic suede upper with a trendy retro-inspired silhouette, these sneakers combine modern fashion with everyday functionality. The lightweight TPR sole provides flexibility, durability, and reliable grip, while the cushioned inner support ensures enhanced comfort during active movement. With a secure lace-up design and versatile casual styling, Sol sneakers are perfect for daily wear, outings, travel, and playtime adventures.', 0, '2026-06-08 06:33:25', '2026-06-08 06:33:25'),
(88, 12, 'MATERIAL & CARE', '•	Upper Material: Synthetic Suede \n•	Sole Material: TPR \n•	Closure Type: Lace-Up \n\nCare Instructions\n•	Wipe gently using a soft dry cloth or suede brush \n•	Avoid direct exposure to excessive moisture \n•	Store in a cool and dry place \n•	Do not machine wash \n•	Keep away from direct heat to maintain finish and texture', 1, '2026-06-08 06:33:25', '2026-06-08 06:33:25'),
(89, 12, 'MIDSOLE & OUTSOLE', '•	Durable TPR outsole designed for long-lasting performance \n•	Flexible sole construction supports natural movement \n•	Anti-slip textured outsole improves grip and balance \n•	Lightweight sole reduces walking pressure on little feet \n•	Shock-absorbing comfort for active everyday use \n•	Suitable for indoor and outdoor wear', 2, '2026-06-08 06:33:25', '2026-06-08 06:33:25'),
(90, 12, 'SUPPORT & FIT', '•	Secure lace-up closure offers adjustable fitting \n•	Soft padded inner lining enhances comfort during long wear \n•	Lightweight structure allows easy and flexible movement \n•	True-to-size fit with comfortable toe space \n•	Supportive heel design helps maintain stability \n•	Ideal for walking, casual wear, travel, and daily activities', 3, '2026-06-08 06:33:25', '2026-06-08 06:33:25'),
(91, 8, 'PRODUCT DESCRIPTION', 'Golden Giggle sneakers are designed to add sparkle, comfort, and playful style to your child’s everyday look. Crafted with a premium suede finish combined with eye-catching shimmering material, these trendy sneakers deliver a fashionable and modern appeal. The durable TPR sole provides excellent flexibility, grip, and long-lasting support for active little feet. Featuring a lightweight design, cushioned interior, and secure lace-up closure, Golden Giggle sneakers are perfect for school, outings, vacations, and everyday adventures.', 0, '2026-06-08 06:33:47', '2026-06-08 06:33:47'),
(92, 8, 'MATERIAL & CARE', '•	Upper Material: Premium Suede & Shining Material \n•	Sole Material: Durable TPR Sole \n\nCare Instructions\n•	Clean gently using a soft dry cloth \n•	Use a suede brush for suede areas \n•	Avoid excessive water exposure \n•	Do not machine wash \n•	Store in a cool and dry place \n•	Keep away from direct sunlight and moisture', 1, '2026-06-08 06:33:47', '2026-06-08 06:33:47'),
(93, 8, 'MIDSOLE & OUTSOLE', '•	Flexible TPR outsole for enhanced movement \n•	Durable sole construction for daily activities \n•	Textured outsole improves traction and grip \n•	Lightweight sole helps reduce walking fatigue \n•	Comfortable cushioning supports active play', 2, '2026-06-08 06:33:47', '2026-06-08 06:33:47'),
(94, 8, 'SUPPORT & FIT', '•	Lace-up closure ensures secure and adjustable fit \n•	Soft inner cushioning provides lasting comfort \n•	Lightweight design supports natural foot movement \n•	Flexible sole adapts to growing feet \n•	Comfortable fit for daily wear and extended use \n•	Ideal for school, casual outings, and active kids', 3, '2026-06-08 06:33:47', '2026-06-08 06:33:47'),
(95, 16, 'PRODUCT DESCRIPTION', 'The Elara Raffia Bow Slingback Sandals are designed for little girls who love to shine in comfort and style. Featuring a beautifully woven raffia upper, elegant leather accents, and a charming statement bow, these sandals add a touch of sophistication to every outfit. Whether it\'s a family gathering, festive celebration, birthday party, or a casual day out, Elara complements every occasion with its timeless design.\n\nBuilt for all-day comfort, the soft PU cushioned insole gently supports growing feet, while the lightweight and durable TPR sole offers excellent flexibility and grip for active kids. The secure slingback strap ensures a snug and comfortable fit, allowing children to move confidently with every step. Combining premium craftsmanship, comfort, and modern style, the Elara sandals are a perfect addition to any young fashionista\'s wardrobe.', 0, '2026-06-08 06:34:03', '2026-06-08 06:34:03'),
(96, 16, 'MATERIAL & CARE', '•	Upper Material: Raffia & Leather \n•	Insole Material: PU \n•	Sole Material: TPR \n•	Outsole Material: TPR \nCare Instructions\n•	Wipe gently with a soft dry cloth \n•	Avoid direct exposure to water for long durations \n•	Store in a cool and dry place \n•	Do not machine wash', 1, '2026-06-08 06:34:03', '2026-06-08 06:34:03'),
(97, 16, 'MIDSOLE & OUTSOLE', '•	Soft PU cushioned insole for all-day comfort \n•	Durable TPR outsole ensures flexibility and long-lasting wear \n•	Anti-slip textured sole for improved grip and stability \n•	Lightweight sole construction supports natural movement', 2, '2026-06-08 06:34:03', '2026-06-08 06:34:03'),
(98, 16, 'SUPPORT & FIT', '•	Comfortable slingback design for a secure fit\n•	Soft inner lining reduces discomfort during long wear\n•	Flexible structure allows easy movement for active kids\n•	True-to-size fit with comfortable toe space\n•	Ideal for daily wear and occasion styling', 3, '2026-06-08 06:34:03', '2026-06-08 06:34:03');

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
(1, 1, 16, '861_20260528101734.png', 1, '2026-05-28 10:17:35', '2026-05-28 10:20:29', '2026-05-28 10:20:29'),
(2, 1, 16, '38_20260528101743.png', 1, '2026-05-28 10:17:45', '2026-05-28 10:20:31', '2026-05-28 10:20:31'),
(3, 1, 16, '305_20260528101754.png', 1, '2026-05-28 10:17:56', '2026-05-28 10:20:32', '2026-05-28 10:20:32'),
(4, 1, 16, '841_20260528101821.png', 1, '2026-05-28 10:18:22', '2026-05-28 10:20:32', '2026-05-28 10:20:32'),
(5, 1, 16, '282_20260528101833.png', 1, '2026-05-28 10:18:35', '2026-05-28 10:20:33', '2026-05-28 10:20:33'),
(6, 1, 16, '121_20260528102152.png', 1, '2026-05-28 10:21:56', '2026-05-28 10:23:15', NULL),
(7, 1, 16, '343_20260528102223.png', 1, '2026-05-28 10:22:23', '2026-05-28 10:23:15', NULL),
(8, 1, 16, '266_20260528102233.png', 1, '2026-05-28 10:22:34', '2026-05-28 10:23:15', NULL),
(9, 1, 16, '739_20260528102244.png', 1, '2026-05-28 10:22:45', '2026-05-28 10:23:15', NULL),
(10, 1, 16, '992_20260528102256.png', 1, '2026-05-28 10:22:57', '2026-05-28 10:23:15', NULL),
(11, 1, 16, '334_20260528102308.png', 1, '2026-05-28 10:23:09', '2026-05-28 10:23:15', NULL),
(12, 2, 14, '427_20260528110155.png', 1, '2026-05-28 11:01:57', '2026-05-28 11:03:28', NULL),
(13, 2, 14, '206_20260528110210.png', 1, '2026-05-28 11:02:11', '2026-05-28 11:03:28', NULL),
(14, 2, 14, '294_20260528110224.png', 1, '2026-05-28 11:02:25', '2026-05-28 11:03:28', NULL),
(15, 2, 14, '284_20260528110246.png', 1, '2026-05-28 11:02:46', '2026-05-28 11:03:28', NULL),
(16, 2, 14, '772_20260528110254.png', 1, '2026-05-28 11:02:55', '2026-05-28 11:03:28', NULL),
(17, 2, 14, '623_20260528110305.png', 1, '2026-05-28 11:03:07', '2026-05-28 11:03:28', NULL),
(18, 3, 18, '127_20260528113733.png', 1, '2026-05-28 11:37:35', '2026-05-28 11:39:53', NULL),
(19, 3, 18, '768_20260528113851.png', 1, '2026-05-28 11:38:52', '2026-05-28 11:39:53', NULL),
(20, 3, 18, '726_20260528113904.png', 1, '2026-05-28 11:39:05', '2026-05-28 11:39:53', NULL),
(21, 3, 18, '415_20260528113915.png', 1, '2026-05-28 11:39:16', '2026-05-28 11:39:53', NULL),
(22, 3, 18, '457_20260528113927.png', 1, '2026-05-28 11:39:28', '2026-05-28 11:39:53', NULL),
(23, 3, 18, '909_20260528113942.png', 1, '2026-05-28 11:39:43', '2026-05-28 11:39:53', NULL),
(24, 4, 9, '899_20260528123401.png', 1, '2026-05-28 12:34:05', '2026-05-28 12:36:32', NULL),
(25, 4, 9, '550_20260528123422.png', 1, '2026-05-28 12:34:23', '2026-05-28 12:36:32', NULL),
(26, 4, 9, '825_20260528123509.png', 1, '2026-05-28 12:35:10', '2026-05-28 12:36:32', NULL),
(27, 4, 9, '928_20260528123521.png', 1, '2026-05-28 12:35:22', '2026-05-28 12:36:32', NULL),
(28, 4, 9, '959_20260528123541.png', 1, '2026-05-28 12:35:42', '2026-05-28 12:36:32', NULL),
(29, 4, 9, '605_20260528123552.png', 1, '2026-05-28 12:35:53', '2026-05-28 12:36:32', NULL),
(30, 5, 6, '101_20260529052352.png', 1, '2026-05-29 05:23:56', '2026-05-29 05:35:39', NULL),
(31, 5, 6, '704_20260529052420.png', 1, '2026-05-29 05:24:20', '2026-05-29 05:35:39', NULL),
(32, 5, 6, '828_20260529052430.png', 1, '2026-05-29 05:24:31', '2026-05-29 05:35:39', NULL),
(33, 5, 6, '145_20260529052444.png', 1, '2026-05-29 05:24:44', '2026-05-29 05:35:39', NULL),
(34, 5, 6, '746_20260529052452.png', 1, '2026-05-29 05:24:52', '2026-05-29 05:35:39', NULL),
(35, 5, 6, '550_20260529052501.png', 1, '2026-05-29 05:25:03', '2026-05-29 05:35:39', NULL),
(36, 5, 10, '110_20260529052758.png', 1, '2026-05-29 05:28:01', '2026-05-29 05:35:39', NULL),
(37, 5, 10, '38_20260529052824.png', 1, '2026-05-29 05:28:25', '2026-05-29 05:35:39', NULL),
(38, 5, 10, '667_20260529052911.png', 1, '2026-05-29 05:29:12', '2026-05-29 05:35:39', NULL),
(39, 5, 10, '206_20260529053103.png', 1, '2026-05-29 05:31:04', '2026-05-29 05:35:39', NULL),
(40, 5, 10, '234_20260529053113.png', 1, '2026-05-29 05:31:14', '2026-05-29 05:35:39', NULL),
(41, 5, 10, '608_20260529053124.png', 1, '2026-05-29 05:31:26', '2026-05-29 05:35:39', NULL),
(42, 5, 15, '677_20260529053230.png', 1, '2026-05-29 05:32:33', '2026-05-29 05:35:39', NULL),
(43, 5, 15, '269_20260529053408.png', 1, '2026-05-29 05:34:09', '2026-05-29 05:35:39', NULL),
(44, 5, 15, '91_20260529053421.png', 1, '2026-05-29 05:34:22', '2026-05-29 05:35:39', NULL),
(45, 5, 15, '44_20260529053434.png', 1, '2026-05-29 05:34:35', '2026-05-29 05:35:39', NULL),
(46, 5, 15, '92_20260529053517.png', 1, '2026-05-29 05:35:17', '2026-05-29 05:35:39', NULL),
(47, 5, 15, '316_20260529053527.png', 1, '2026-05-29 05:35:29', '2026-05-29 05:35:39', NULL),
(48, 6, 19, '27_20260529074231.png', 1, '2026-05-29 07:42:34', '2026-05-29 07:45:04', NULL),
(49, 6, 19, '213_20260529074250.png', 1, '2026-05-29 07:42:51', '2026-05-29 07:45:04', NULL),
(50, 6, 19, '102_20260529074305.png', 1, '2026-05-29 07:43:06', '2026-05-29 07:45:04', NULL),
(51, 6, 19, '759_20260529074321.png', 1, '2026-05-29 07:43:22', '2026-05-29 07:45:04', NULL),
(52, 6, 19, '787_20260529074335.png', 1, '2026-05-29 07:43:36', '2026-05-29 07:45:04', NULL),
(53, 6, 19, '620_20260529074345.png', 1, '2026-05-29 07:43:47', '2026-05-29 07:45:04', NULL),
(54, 7, 17, '632_20260529091304.png', 1, '2026-05-29 09:13:07', '2026-05-29 09:14:50', NULL),
(55, 7, 17, '882_20260529091334.png', 1, '2026-05-29 09:13:35', '2026-05-29 09:14:50', NULL),
(56, 7, 17, '98_20260529091350.png', 1, '2026-05-29 09:13:51', '2026-05-29 09:14:50', NULL),
(57, 7, 17, '104_20260529091412.png', 1, '2026-05-29 09:14:13', '2026-05-29 09:14:50', NULL),
(58, 7, 17, '736_20260529091430.png', 1, '2026-05-29 09:14:31', '2026-05-29 09:14:50', NULL),
(59, 7, 17, '526_20260529091440.png', 1, '2026-05-29 09:14:41', '2026-05-29 09:14:50', NULL),
(60, 8, 8, '656_20260529093701.png', 1, '2026-05-29 09:37:03', '2026-05-29 09:38:49', NULL),
(61, 8, 8, '458_20260529093715.png', 0, '2026-05-29 09:37:16', '2026-05-29 09:37:16', NULL),
(62, 8, 8, '218_20260529093723.png', 1, '2026-05-29 09:37:24', '2026-05-29 09:38:49', NULL),
(63, 8, 8, '688_20260529093757.png', 1, '2026-05-29 09:37:58', '2026-05-29 09:38:49', NULL),
(64, 8, 8, '767_20260529093817.png', 1, '2026-05-29 09:38:18', '2026-05-29 09:38:49', NULL),
(65, 8, 8, '78_20260529093831.png', 1, '2026-05-29 09:38:32', '2026-05-29 09:38:49', NULL),
(66, 8, 8, '503_20260529093841.png', 1, '2026-05-29 09:38:42', '2026-05-29 09:38:49', NULL),
(67, 9, 16, '209_20260529100548.png', 1, '2026-05-29 10:05:49', '2026-05-29 10:06:57', NULL),
(68, 9, 16, '40_20260529100604.png', 1, '2026-05-29 10:06:06', '2026-05-29 10:06:57', NULL),
(69, 9, 16, '758_20260529100618.png', 1, '2026-05-29 10:06:19', '2026-05-29 10:06:57', NULL),
(70, 9, 16, '935_20260529100629.png', 1, '2026-05-29 10:06:30', '2026-05-29 10:06:57', NULL),
(71, 9, 16, '984_20260529100639.png', 1, '2026-05-29 10:06:40', '2026-05-29 10:06:57', NULL),
(72, 9, 16, '572_20260529100648.png', 1, '2026-05-29 10:06:50', '2026-05-29 10:06:57', NULL),
(73, 10, 11, '268_20260529102605.png', 1, '2026-05-29 10:26:09', '2026-05-29 10:27:52', NULL),
(74, 10, 11, '116_20260529102628.png', 1, '2026-05-29 10:26:29', '2026-05-29 10:27:52', NULL),
(75, 10, 11, '875_20260529102641.png', 1, '2026-05-29 10:26:42', '2026-05-29 10:27:52', NULL),
(76, 10, 11, '848_20260529102657.png', 1, '2026-05-29 10:26:58', '2026-05-29 10:27:52', NULL),
(77, 10, 11, '813_20260529102707.png', 1, '2026-05-29 10:27:08', '2026-05-29 10:27:52', NULL),
(78, 10, 11, '270_20260529102742.png', 1, '2026-05-29 10:27:43', '2026-05-29 10:27:52', NULL),
(79, 11, 7, '890_20260529104945.png', 1, '2026-05-29 10:49:48', '2026-05-29 10:51:24', NULL),
(80, 11, 7, '668_20260529105014.png', 1, '2026-05-29 10:50:15', '2026-05-29 10:51:24', NULL),
(81, 11, 7, '188_20260529105035.png', 1, '2026-05-29 10:50:35', '2026-05-29 10:51:24', NULL),
(82, 11, 7, '400_20260529105051.png', 1, '2026-05-29 10:50:52', '2026-05-29 10:51:24', NULL),
(83, 11, 7, '494_20260529105103.png', 1, '2026-05-29 10:51:04', '2026-05-29 10:51:24', NULL),
(84, 11, 7, '718_20260529105115.png', 1, '2026-05-29 10:51:17', '2026-05-29 10:51:24', NULL),
(85, 12, 13, '769_20260529111354.png', 1, '2026-05-29 11:13:58', '2026-05-29 11:15:27', NULL),
(86, 12, 13, '452_20260529111416.png', 1, '2026-05-29 11:14:17', '2026-05-29 11:15:27', NULL),
(87, 12, 13, '526_20260529111427.png', 1, '2026-05-29 11:14:28', '2026-05-29 11:15:27', NULL),
(88, 12, 13, '261_20260529111455.png', 1, '2026-05-29 11:14:57', '2026-05-29 11:15:27', NULL),
(89, 12, 13, '262_20260529111507.png', 1, '2026-05-29 11:15:08', '2026-05-29 11:15:27', NULL),
(90, 12, 13, '525_20260529111518.png', 1, '2026-05-29 11:15:19', '2026-05-29 11:15:27', NULL),
(91, 14, 13, '433_20260530052348.png', 1, '2026-05-30 05:23:49', '2026-05-30 05:23:58', NULL),
(92, 15, 14, '524_20260530054136.png', 1, '2026-05-30 05:41:37', '2026-05-30 05:41:44', NULL),
(93, 16, 16, '894_20260601115142.png', 1, '2026-06-01 11:51:46', '2026-06-01 11:54:41', NULL),
(94, 16, 16, '86_20260601115316.png', 1, '2026-06-01 11:53:17', '2026-06-01 11:54:41', NULL),
(95, 16, 16, '863_20260601115331.png', 1, '2026-06-01 11:53:33', '2026-06-01 11:54:41', NULL),
(96, 16, 16, '118_20260601115342.png', 1, '2026-06-01 11:53:44', '2026-06-01 11:54:41', NULL),
(97, 16, 16, '486_20260601115356.png', 1, '2026-06-01 11:53:56', '2026-06-01 11:54:41', NULL),
(98, 16, 16, '106_20260601115424.png', 1, '2026-06-01 11:54:25', '2026-06-01 11:54:41', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_product_review`
--

CREATE TABLE `tbl_product_review` (
  `review_id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED NOT NULL,
  `order_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `star` tinyint(4) NOT NULL DEFAULT 5 COMMENT 'Rating 1-5 stars',
  `status` tinyint(4) NOT NULL DEFAULT 0 COMMENT '0=Pending, 1=Approved, 2=Rejected',
  `description` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
  `weight` varchar(250) DEFAULT NULL,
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

INSERT INTO `tbl_product_sell` (`product_sell_id`, `product_id`, `stock_id`, `vender_id`, `color_id`, `size_id`, `total_qty`, `weight`, `purchase_price`, `reserve_qty`, `sell_price`, `offer_price`, `remain_qty`, `sell_qty`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 1, 1, 16, 18, 20, '240', 705.00, 5, 1599.00, 1799.00, 20, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(2, 1, 1, 1, 16, 19, 20, '244', 705.00, 5, 1599.00, 1799.00, 20, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(3, 1, 1, 1, 16, 20, 25, '247', 705.00, 5, 1599.00, 1799.00, 25, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(4, 1, 1, 1, 16, 21, 25, '251', 705.00, 5, 1599.00, 1799.00, 25, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(5, 1, 1, 1, 16, 22, 25, '255', 705.00, 5, 1599.00, 1799.00, 25, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(6, 1, 1, 1, 16, 23, 25, '259', 705.00, 5, 1599.00, 1799.00, 25, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(7, 1, 1, 1, 16, 24, 30, '262', 705.00, 5, 1599.00, 1799.00, 30, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(8, 1, 1, 1, 16, 25, 30, '266', 705.00, 5, 1599.00, 1799.00, 30, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(9, 1, 1, 1, 16, 26, 15, '267', 705.00, 5, 1599.00, 1799.00, 15, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(10, 1, 1, 1, 16, 27, 15, '268', 705.00, 5, 1599.00, 1799.00, 15, 0, 0, '2026-05-28 10:15:24', '2026-05-28 11:00:10', NULL),
(11, 2, 2, 2, 14, 18, 10, '0.578', 490.00, 4, 1399.00, 1599.00, 10, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(12, 2, 2, 2, 14, 19, 10, '0.778', 490.00, 4, 1399.00, 1599.00, 10, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(13, 2, 2, 2, 14, 20, 10, '0.793', 490.00, 4, 1399.00, 1599.00, 10, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(14, 2, 2, 2, 14, 21, 20, '0.799', 490.00, 4, 1399.00, 1599.00, 20, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(15, 2, 2, 2, 14, 22, 30, '0.82', 490.00, 4, 1399.00, 1599.00, 30, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(16, 2, 2, 2, 14, 23, 30, '0.818', 489.00, 4, 1399.00, 1599.00, 30, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(17, 2, 2, 2, 14, 24, 30, '0.841', 490.00, 4, 1399.00, 1599.00, 30, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(18, 2, 2, 2, 14, 25, 30, '0.86', 490.00, 4, 1399.00, 1599.00, 30, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(19, 2, 2, 2, 14, 26, 15, '0.859', 490.00, 4, 1399.00, 1599.00, 15, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(20, 2, 2, 2, 14, 27, 15, '0.879', 490.00, 4, 1399.00, 1599.00, 15, 0, 1, '2026-05-28 10:59:16', '2026-06-08 06:39:28', NULL),
(21, 3, 3, 2, 18, 18, 13, '0.586', 450.00, 1, 1399.00, 1599.00, 9, 3, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(22, 3, 3, 2, 18, 19, 10, '0.788', 450.00, 3, 1399.00, 1599.00, 10, 0, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(23, 3, 3, 2, 18, 20, 10, '0.799', 450.00, 3, 1399.00, 1599.00, 10, 0, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(24, 3, 3, 2, 18, 21, 20, '0.812', 450.00, 3, 1399.00, 1599.00, 20, 0, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(25, 3, 3, 2, 18, 22, 20, '0.824', 450.00, 3, 1399.00, 1599.00, 20, 0, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(26, 3, 3, 2, 18, 23, 20, '0.823', 450.00, 3, 1399.00, 1599.00, 20, 0, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(27, 3, 3, 2, 18, 24, 30, '0.844', 450.00, 3, 1399.00, 1599.00, 29, 1, 1, '2026-05-28 11:32:43', '2026-06-10 05:44:27', NULL),
(28, 3, 3, 2, 18, 25, 30, '0.873', 450.00, 3, 1399.00, 1599.00, 29, 1, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(29, 3, 3, 2, 18, 26, 15, '0.866', 450.00, 3, 1399.00, 1599.00, 15, 0, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(30, 3, 3, 2, 18, 27, 15, '0.882', 450.00, 3, 1399.00, 1599.00, 15, 0, 1, '2026-05-28 11:32:43', '2026-06-08 06:43:09', NULL),
(31, 4, 4, 3, 9, 13, 20, '0.557', 465.00, 5, 1499.00, 1699.00, 17, 1, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(32, 4, 4, 3, 9, 14, 20, '0.556', 465.00, 5, 1499.00, 1699.00, 20, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(33, 4, 4, 3, 9, 15, 20, '0.596', 465.00, 5, 1499.00, 1699.00, 20, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(34, 4, 4, 3, 9, 16, 25, '0.606', 465.00, 5, 1499.00, 1699.00, 25, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(35, 4, 4, 3, 9, 17, 30, '0.615', 465.00, 5, 1499.00, 1699.00, 30, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(36, 4, 4, 3, 9, 18, 30, '0.598', 465.00, 5, 1499.00, 1699.00, 30, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(37, 4, 4, 3, 9, 19, 30, '0.804', 465.00, 5, 1499.00, 1699.00, 30, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(38, 4, 4, 3, 9, 20, 30, '0.841', 465.00, 5, 1499.00, 1699.00, 30, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(39, 4, 4, 3, 9, 21, 25, '0.918', 465.00, 5, 1499.00, 1699.00, 25, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(40, 4, 4, 3, 9, 22, 20, '0.853', 465.00, 5, 1499.00, 1699.00, 20, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(41, 4, 4, 3, 9, 23, 25, '0.899', 465.00, 5, 1499.00, 1699.00, 25, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(42, 4, 4, 3, 9, 24, 25, '0.905', 465.00, 5, 1499.00, 1699.00, 25, 0, 1, '2026-05-28 12:26:30', '2026-06-08 06:49:00', NULL),
(43, 5, 5, 3, 6, 13, 15, '0.462', 400.00, 3, 1399.00, 1699.00, 15, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(44, 5, 5, 3, 6, 14, 20, '0.47', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(45, 5, 5, 3, 6, 15, 20, '0.478', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(46, 5, 5, 3, 6, 16, 25, '0.486', 400.00, 3, 1399.00, 1699.00, 25, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(47, 5, 5, 3, 6, 17, 25, '0.497', 400.00, 3, 1399.00, 1699.00, 25, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(48, 5, 5, 3, 6, 18, 20, '0.509', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(49, 5, 5, 3, 6, 19, 20, '0.713', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(50, 5, 5, 3, 6, 20, 20, '0.716', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(51, 5, 5, 3, 6, 21, 25, '0.727', 400.00, 2, 1399.00, 1699.00, 25, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(52, 5, 5, 3, 6, 22, 20, '0.732', 400.00, 2, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(53, 5, 5, 3, 6, 23, 20, '0.745', 400.00, 2, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-13 12:04:28', NULL),
(54, 5, 5, 3, 10, 13, 12, '0.462', 400.00, 3, 1399.00, 1699.00, 12, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(55, 5, 5, 3, 10, 14, 16, '0.47', 400.00, 3, 1399.00, 1699.00, 16, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(56, 5, 5, 3, 10, 15, 18, '0.478', 400.00, 3, 1399.00, 1699.00, 18, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(57, 5, 5, 3, 10, 16, 23, '0.486', 400.00, 3, 1399.00, 1699.00, 23, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(58, 5, 5, 3, 10, 17, 14, '0.497', 400.00, 3, 1399.00, 1699.00, 14, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(59, 5, 5, 3, 10, 18, 15, '0.509', 400.00, 3, 1399.00, 1699.00, 15, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(60, 5, 5, 3, 10, 19, 17, '0.713', 400.00, 3, 1399.00, 1699.00, 17, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(61, 5, 5, 3, 10, 20, 13, '0.716', 400.00, 3, 1399.00, 1699.00, 13, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(62, 5, 5, 3, 10, 21, 19, '0.727', 400.00, 2, 1399.00, 1699.00, 19, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(63, 5, 5, 3, 10, 22, 18, '0.732', 400.00, 2, 1399.00, 1699.00, 18, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(64, 5, 5, 3, 10, 23, 17, '0.745', 400.00, 2, 1399.00, 1699.00, 17, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(65, 5, 5, 3, 15, 13, 14, '0.462', 400.00, 3, 1399.00, 1699.00, 13, 1, 1, '2026-05-29 05:21:33', '2026-06-11 07:07:39', NULL),
(66, 5, 5, 3, 15, 14, 17, '0.47', 400.00, 3, 1399.00, 1699.00, 17, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(67, 5, 5, 3, 15, 15, 20, '0.478', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-10 09:02:24', NULL),
(68, 5, 5, 3, 15, 16, 20, '0.486', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(69, 5, 5, 3, 15, 17, 23, '0.497', 400.00, 3, 1399.00, 1699.00, 23, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(70, 5, 5, 3, 15, 18, 18, '0.509', 400.00, 3, 1399.00, 1699.00, 18, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(71, 5, 5, 3, 15, 19, 20, '0.713', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-10 09:02:24', NULL),
(72, 5, 5, 3, 15, 20, 20, '0.716', 400.00, 3, 1399.00, 1699.00, 20, 0, 1, '2026-05-29 05:21:33', '2026-06-10 09:02:24', NULL),
(73, 5, 5, 3, 15, 21, 23, '0.727', 400.00, 2, 1399.00, 1699.00, 23, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(74, 5, 5, 3, 15, 22, 18, '0.732', 400.00, 2, 1399.00, 1699.00, 18, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(75, 5, 5, 3, 15, 23, 19, '0.745', 400.00, 2, 1399.00, 1699.00, 19, 0, 1, '2026-05-29 05:21:33', '2026-06-10 11:18:21', NULL),
(76, 6, 6, 3, 19, 13, 29, '0.556', 465.00, 8, 1699.00, 1999.00, 29, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(77, 6, 6, 3, 19, 14, 40, '0.561', 465.00, 8, 1699.00, 1999.00, 40, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(78, 6, 6, 3, 19, 15, 39, '0.576', 465.00, 8, 1699.00, 1999.00, 39, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(79, 6, 6, 3, 19, 16, 40, '0.601', 465.00, 7, 1699.00, 1999.00, 40, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(80, 6, 6, 3, 19, 17, 40, '0.603', 465.00, 7, 1699.00, 1999.00, 39, 1, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(81, 6, 6, 3, 19, 18, 29, '0.604', 465.00, 7, 1699.00, 1999.00, 29, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(82, 6, 6, 3, 19, 19, 30, '0.812', 465.00, 7, 1699.00, 1999.00, 30, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(83, 6, 6, 3, 19, 20, 32, '0.844', 465.00, 7, 1699.00, 1999.00, 32, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(84, 6, 6, 3, 19, 21, 30, '0.848', 465.00, 7, 1699.00, 1999.00, 30, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(85, 6, 6, 3, 19, 22, 17, '0.855', 465.00, 7, 1699.00, 1999.00, 17, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(86, 6, 6, 3, 19, 23, 21, '0.914', 465.00, 7, 1699.00, 1999.00, 21, 0, 1, '2026-05-29 07:40:26', '2026-06-08 06:50:17', NULL),
(87, 7, 7, 1, 17, 15, 30, '180', 550.00, 10, 2499.00, 2899.00, 30, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(88, 7, 7, 1, 17, 16, 30, '185', 550.00, 10, 2499.00, 2899.00, 30, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(89, 7, 7, 1, 17, 17, 20, '187', 550.00, 8, 2499.00, 2899.00, 20, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(90, 7, 7, 1, 17, 18, 40, '191', 550.00, 8, 2499.00, 2899.00, 40, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(91, 7, 7, 1, 17, 19, 40, '195', 550.00, 8, 2499.00, 2899.00, 40, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(92, 7, 7, 1, 17, 20, 40, '197', 550.00, 8, 2499.00, 2899.00, 40, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(93, 7, 7, 1, 17, 21, 50, '199', 585.00, 8, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(94, 7, 7, 1, 17, 22, 50, '203', 585.00, 8, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(95, 7, 7, 1, 17, 23, 50, '212', 585.00, 8, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(96, 7, 7, 1, 17, 24, 50, '220', 585.00, 8, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(97, 7, 7, 1, 17, 25, 50, '228', 585.00, 8, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(98, 7, 7, 1, 17, 26, 50, '235', 585.00, 8, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 09:10:42', '2026-06-01 10:27:40', NULL),
(99, 8, 8, 1, 8, 15, 20, '0.618', 575.00, 5, 2499.00, 2899.00, 20, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(100, 8, 8, 1, 8, 16, 30, '0.624', 575.00, 5, 2499.00, 2899.00, 30, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(101, 8, 8, 1, 8, 17, 30, '0.644', 575.00, 5, 2499.00, 2899.00, 29, 1, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(102, 8, 8, 1, 8, 18, 40, '0.647', 575.00, 5, 2499.00, 2899.00, 40, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(103, 8, 8, 1, 8, 19, 40, '0.851', 575.00, 5, 2499.00, 2899.00, 40, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(104, 8, 8, 1, 8, 20, 40, '0.867', 575.00, 5, 2499.00, 2899.00, 40, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(105, 8, 8, 1, 8, 21, 20, '0.879', 610.00, 5, 2499.00, 2899.00, 20, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(106, 8, 8, 1, 8, 22, 40, '0.902', 610.00, 5, 2499.00, 2899.00, 40, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(107, 8, 8, 1, 8, 23, 50, '0.933', 610.00, 5, 2499.00, 2899.00, 50, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(108, 8, 8, 1, 8, 24, 50, '0.924', 610.00, 5, 2499.00, 2899.00, 50, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(109, 8, 8, 1, 8, 25, 50, '0.942', 610.00, 5, 2499.00, 2899.00, 50, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(110, 8, 8, 1, 8, 26, 40, '0.947', 610.00, 5, 2499.00, 2899.00, 40, 0, 1, '2026-05-29 09:35:46', '2026-06-08 06:51:25', NULL),
(111, 9, 9, 1, 16, 17, 20, '210', 550.00, 4, 2499.00, 2899.00, 20, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(112, 9, 9, 1, 16, 18, 20, '220', 550.00, 4, 2499.00, 2899.00, 20, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(113, 9, 9, 1, 16, 19, 40, '230', 550.00, 4, 2499.00, 2899.00, 40, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(114, 9, 9, 1, 16, 20, 40, '240', 550.00, 4, 2499.00, 2899.00, 40, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(115, 9, 9, 1, 16, 21, 40, '250', 550.00, 4, 2499.00, 2899.00, 40, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(116, 9, 9, 1, 16, 22, 40, '260', 585.00, 4, 2499.00, 2899.00, 40, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(117, 9, 9, 1, 16, 23, 50, '270', 585.00, 4, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(118, 9, 9, 1, 16, 24, 50, '280', 585.00, 4, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(119, 9, 9, 1, 16, 25, 50, '290', 585.00, 4, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(120, 9, 9, 1, 16, 26, 50, '295', 585.00, 4, 2499.00, 2899.00, 50, 0, 0, '2026-05-29 10:03:50', '2026-06-11 07:02:13', NULL),
(121, 10, 10, 1, 11, 15, 50, '190', 575.00, 5, 2299.00, 2499.00, 50, 0, 0, '2026-05-29 10:23:54', '2026-06-01 10:25:42', NULL),
(122, 10, 10, 1, 11, 16, 50, '198', 575.00, 5, 2299.00, 2499.00, 50, 0, 0, '2026-05-29 10:23:54', '2026-06-01 10:25:42', NULL),
(123, 10, 10, 1, 11, 17, 50, '203', 575.00, 5, 2299.00, 2499.00, 50, 0, 0, '2026-05-29 10:23:54', '2026-06-01 10:25:42', NULL),
(124, 10, 10, 1, 11, 18, 50, '209', 575.00, 5, 2299.00, 2499.00, 50, 0, 0, '2026-05-29 10:23:55', '2026-06-01 10:25:42', NULL),
(125, 10, 10, 1, 11, 19, 50, '211', 575.00, 5, 2299.00, 2499.00, 50, 0, 0, '2026-05-29 10:23:55', '2026-06-01 10:25:42', NULL),
(126, 10, 10, 1, 11, 20, 50, '213', 575.00, 5, 2299.00, 2499.00, 50, 0, 0, '2026-05-29 10:23:55', '2026-06-01 10:25:42', NULL),
(127, 10, 10, 1, 11, 21, 50, '215', 610.00, 5, 2299.00, 2499.00, 50, 0, 0, '2026-05-29 10:23:55', '2026-06-01 10:25:42', NULL),
(128, 10, 10, 1, 11, 22, 50, '221', 610.00, 5, 2299.00, 2499.00, 50, 0, 0, '2026-05-29 10:23:55', '2026-06-01 10:25:42', NULL),
(129, 11, 11, 1, 7, 15, 20, '160', 550.00, 5, 2199.00, 2399.00, 20, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(130, 11, 11, 1, 7, 16, 30, '162', 550.00, 5, 2199.00, 2399.00, 30, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(131, 11, 11, 1, 7, 17, 40, '165', 550.00, 5, 2199.00, 2399.00, 40, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(132, 11, 11, 1, 7, 18, 40, '167', 550.00, 5, 2199.00, 2399.00, 40, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(133, 11, 11, 1, 7, 19, 20, '171', 550.00, 5, 2199.00, 2399.00, 20, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(134, 11, 11, 1, 7, 20, 20, '175', 550.00, 5, 2199.00, 2399.00, 20, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(135, 11, 11, 1, 7, 21, 20, '176', 610.00, 5, 2199.00, 2399.00, 20, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(136, 11, 11, 1, 7, 22, 30, '179', 610.00, 5, 2199.00, 2399.00, 30, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(137, 11, 11, 1, 7, 23, 30, '181', 610.00, 5, 2199.00, 2399.00, 30, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(138, 11, 11, 1, 7, 24, 50, '183', 610.00, 5, 2199.00, 2399.00, 50, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(139, 11, 11, 1, 7, 25, 50, '188', 610.00, 5, 2199.00, 2399.00, 50, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(140, 11, 11, 1, 7, 26, 50, '191', 610.00, 5, 2199.00, 2399.00, 50, 0, 0, '2026-05-29 10:47:25', '2026-06-01 10:25:30', NULL),
(141, 12, 12, 1, 13, 15, 20, '0.603', 550.00, 5, 2499.00, 2899.00, 20, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(142, 12, 12, 1, 13, 16, 30, '0.602', 550.00, 5, 2499.00, 2899.00, 30, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(143, 12, 12, 1, 13, 17, 40, '0.611', 550.00, 5, 2499.00, 2899.00, 40, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(144, 12, 12, 1, 13, 18, 40, '0.634', 550.00, 5, 2499.00, 2899.00, 40, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(145, 12, 12, 1, 13, 19, 20, '0.832', 550.00, 5, 2499.00, 2899.00, 20, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(146, 12, 12, 1, 13, 20, 20, '0.854', 550.00, 5, 2499.00, 2899.00, 20, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(147, 12, 12, 1, 13, 21, 20, '0.851', 585.00, 5, 2499.00, 2899.00, 20, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(148, 12, 12, 1, 13, 22, 30, '0.873', 585.00, 5, 2499.00, 2899.00, 30, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(149, 12, 12, 1, 13, 23, 30, '0.897', 585.00, 5, 2499.00, 2899.00, 30, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(150, 12, 12, 1, 13, 24, 50, '0.888', 585.00, 5, 2499.00, 2899.00, 50, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:28', NULL),
(151, 12, 12, 1, 13, 25, 50, '0.902', 585.00, 5, 2499.00, 2899.00, 49, 1, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(152, 12, 12, 1, 13, 26, 50, '0.908', 585.00, 5, 2499.00, 2899.00, 50, 0, 1, '2026-05-29 11:11:51', '2026-06-10 08:12:00', NULL),
(153, 14, 13, 2, 13, 27, 100, '347', 10.00, 10, 120.00, 100.00, 100, 0, 1, '2026-05-30 05:23:00', '2026-05-30 05:27:57', NULL),
(154, 15, 14, 1, 14, 27, 10, '347', 15.00, 1, 15.00, 20.00, 9, 1, 1, '2026-05-30 05:40:50', '2026-05-30 05:52:07', NULL),
(155, 16, 15, 2, 16, 18, 20, '582.00', 515.00, 4, 1599.00, 1799.00, 20, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(156, 16, 15, 2, 16, 19, 20, '594.00', 515.00, 4, 1599.00, 1799.00, 20, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(157, 16, 15, 2, 16, 20, 25, '841.00', 515.00, 4, 1599.00, 1799.00, 25, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(158, 16, 15, 2, 16, 21, 25, '853.00', 515.00, 4, 1599.00, 1799.00, 25, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(159, 16, 15, 2, 16, 22, 25, '865.00', 515.00, 4, 1599.00, 1799.00, 25, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(160, 16, 15, 2, 16, 23, 25, '877.00', 515.00, 4, 1599.00, 1799.00, 25, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(161, 16, 15, 2, 16, 24, 30, '889.00', 515.00, 6, 1599.00, 1799.00, 30, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(162, 16, 15, 2, 16, 25, 30, '901.00', 515.00, 6, 1599.00, 1799.00, 30, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(163, 16, 15, 2, 16, 26, 15, '913.00', 515.00, 4, 1599.00, 1799.00, 15, 0, 1, '2026-06-01 11:50:11', '2026-06-01 12:16:02', NULL),
(164, 16, 15, 2, 16, 27, 15, '925.00', 515.00, 4, 1599.00, 1799.00, 13, 1, 1, '2026-06-01 11:50:11', '2026-06-03 15:05:15', NULL);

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
(1, 2, '', 1, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_review_images`
--

CREATE TABLE `tbl_review_images` (
  `image_id` bigint(20) UNSIGNED NOT NULL,
  `review_id` bigint(20) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `display_order` tinyint(4) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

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
(5, 'Inventory Management', 'Dashboard-Stock-Management,Dashboard-Order-Management,Manage-Stock-Published,Manage-Stock-Draft,Manage-Stock-Market-Place,Manage-Order-View-Order,Sales-Return-Return-View,Sales-Return-Replacement-View,Customer-View-Profile,Cancellation-Request-View-Order,Market-Place-Order-Update,Notification-Send', 1, NULL, '2026-06-04 11:39:42'),
(6, 'Stock manager', 'Vender-Add,Vender-Edit,Purchase-Stock-Add,Purchase-Stock-Edit,Purchase-Return-Add,Purchase-Return-View-Return,Purchase-Return-Update,Payment-History-View-Order,Notification-Send', 1, NULL, NULL),
(7, 'Operations Manager', 'Dashboard-Stock-Management,Dashboard-Order-Management,Manage-Order-View-Order,Sales-Return-Return-View,Sales-Return-Replacement-View,Customer-View-Profile,Cancellation-Request-View-Order', 1, NULL, NULL);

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
  `facebook_link` varchar(500) DEFAULT NULL,
  `instagram_link` varchar(500) DEFAULT NULL,
  `youtube_link` varchar(500) DEFAULT NULL,
  `linkedin_link` varchar(500) DEFAULT NULL,
  `header_logo` varchar(255) DEFAULT NULL,
  `footer_logo` varchar(255) DEFAULT NULL,
  `primary_color` varchar(255) DEFAULT '#f59e0b',
  `secondary_color` varchar(255) DEFAULT '#1f2937',
  `button_color` varchar(255) DEFAULT '#f59e0b',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `invoice_company_name` varchar(255) DEFAULT NULL,
  `invoice_phone` varchar(50) DEFAULT NULL,
  `invoice_email` varchar(255) DEFAULT NULL,
  `invoice_domain` varchar(255) DEFAULT NULL,
  `invoice_customer_care` varchar(100) DEFAULT NULL,
  `return_policy_days` smallint(5) NOT NULL DEFAULT 7
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_setting`
--

INSERT INTO `tbl_setting` (`id`, `website_title`, `about`, `contact_1`, `contact_2`, `email_1`, `email_2`, `address`, `facebook_link`, `instagram_link`, `youtube_link`, `linkedin_link`, `header_logo`, `footer_logo`, `primary_color`, `secondary_color`, `button_color`, `created_at`, `updated_at`, `invoice_company_name`, `invoice_phone`, `invoice_email`, `invoice_domain`, `invoice_customer_care`, `return_policy_days`) VALUES
(1, 'Belzzo', '<p>Founded with love and purpose, Belzzo is a children\'s footwear brand dedicated to delivering comfort, style, and reliability for growing feet. We understand that childhood is full of discovery, play, and imagination — and every step counts. That’s why we design shoes that support not only healthy foot development but also a child’s sense of confidence and joy.</p><p>In addition to our extensive collection, we\'re equally devoted to ensuring your shopping experience is seamless and enjoyable. Our website is designed with your convenience in mind, offering secure transactions and a responsive customer support team to assist you every step of the way.</p>', '18008890876', NULL, 'support@belzzo.com', NULL, 'Block A GF 2,Rudram Skyview ,Gota Police Station , Daskroi , Ahmedabad , Gujarat , 382481.', 'https://www.facebook.com/people/Belzzo/61590284619076/?rdid=zNvM8ZUm42xpmTxw&share_url=https%3A%2F%2Fwww.facebook.com%2Fshare%2F18uajHxoPU%2F', 'https://www.instagram.com/belzzo.in/', 'https://www.youtube.com/@BelzzoKids', 'https://www.linkedin.com/company/belzzo/', '866_20250705045636.png', '290_20250705045500.png', '#f59e0b', '#1f2937', '#f59e0b', NULL, '2026-06-02 11:14:51', 'Belzzo', NULL, 'support@belzzo.com', 'www.belzzo.com', '18008890876', 7);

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
  `gst_number` varchar(20) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_shipping_billing_address`
--

INSERT INTO `tbl_shipping_billing_address` (`address_id`, `user_id`, `address_type`, `first_name`, `last_name`, `company_name`, `phone_no`, `country`, `street_address_1`, `street_address_2`, `city`, `state`, `pincode`, `email_address`, `gst_number`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 10, 'SA', 'Mukesh', 'Suthar', NULL, '7296930519', 'India', '1, Thakur ji Gali', 'Sutharo ka vaas', 'Kota', 'Punjab', '307001', 'mukeshsthr690@gmail.com', NULL, '2025-07-02 23:19:15', '2026-06-02 04:08:30', '2026-06-02 04:08:30'),
(2, 10, 'BA', 'Dhawal', 'Thakor', 'demo', '7867564534', 'India', 'Sutharo ka vaas', 'thakurji gali krishnaganj', 'Kota', 'Manipur', '307001', 'superadmin@gmail.com', NULL, '2025-07-03 03:51:41', '2025-07-03 04:03:47', NULL),
(3, 11, 'SA', 'Anil', 'Patel', NULL, '7867564534', 'India', 'Sutharo ka vaas', 'thakurji gali krishnaganj', 'Kota', 'Nagaland', '307001', 'anil@gmail.com', NULL, '2025-07-06 23:56:56', '2025-07-06 23:56:56', NULL),
(4, 11, 'BA', 'Anil', 'Patel', NULL, '7296930519', 'India', 'Anadra Choraha', 'thakurji gali krishnaganj', 'krishnaganj', 'Madhya Pradesh', '307001', 'anil123@gmail.com', NULL, '2025-07-06 23:57:29', '2025-07-06 23:57:29', NULL),
(5, 13, 'SA', 'Jiglo', 'Jansari j', 'zetko', '1234432144', 'IND', '22 sankalp falts', 'highway road, palanpur', 'palanpur', 'gujarat', '1212', 'jigo@gmail.com', NULL, '2025-09-24 05:19:02', '2025-09-24 06:41:03', NULL),
(6, 13, 'BA', 'jj', 'jansari', 'z tech', '1234432166', 'India', '10', 'abc buliding, palanpur', 'mehsana', 'gujarat', '1214', 'jj@gmail com', NULL, '2025-09-24 05:37:41', '2025-09-24 06:42:54', NULL),
(7, 15, 'SA', 'Hardk', 'Iv', NULL, '8980704575', 'India', 'Radhanpur road', 'Apartment', 'Mehshana', 'Gujarat', '384002', 'hardiktest@gmail.com', NULL, '2025-10-30 04:35:22', '2025-10-30 04:35:22', NULL),
(8, 16, 'SA', 'hardik', 'patel', 'ai ltd', '1234123412', 'India', '44', 'Radhanpur road', 'mehsana', 'gujarat', '400001', 'hardik@gmail.com', NULL, '2025-12-26 04:09:39', '2025-12-26 05:53:19', NULL),
(9, 10, 'SA', 'Mukesh', 'Suthar', NULL, '7296930519', 'India', 'B-409', 'Himalaya Arcade, Opposite Vastrapur Lake', 'Ahmedabad', 'Gujarat', '380015', 'mukeshsthr690@gmail.com', NULL, '2026-02-22 22:52:10', '2026-06-02 04:08:30', '2026-06-02 04:08:30'),
(10, 17, 'SA', 'Pinal', 'Patel', NULL, '9924426361', 'India', 'B 409 Himalaya Arcade', 'Vastrapur', 'Vastrapur', 'Gujarat', '380015', 'pinal@gmail.com', NULL, '2026-03-10 04:30:28', '2026-03-10 04:30:28', NULL),
(11, 17, 'BA', 'Ronak', 'Patel', NULL, '7296930567', 'India', 'Mehsana Main Road', 'Mehsana', 'Mehsana', 'Gujarat', '380067', 'ronak26361@gmail.com', NULL, '2026-03-10 04:31:16', '2026-03-10 04:31:16', NULL),
(12, 10, 'SA', 'dhaea', 'demo', 'dem', '8978675645', 'India', 'dmo 7467', 'demo huse', 'sirohi', 'Karnataka', '307001', 'demi@gmail.com', NULL, '2026-06-02 04:08:30', '2026-06-02 03:50:57', '2026-06-02 03:50:57'),
(13, 10, 'SA', 'dhaea', 'demo', 'dem', '8978675645', 'India', 'dmo 7467', 'demo huse', 'sirohi', 'Karnataka', '307001', 'demi@gmail.com', NULL, '2026-06-02 03:50:57', '2026-06-02 03:54:59', '2026-06-02 03:54:59'),
(14, 10, 'SA', 'dhaea', 'demo', 'dem', '8978675645', 'India', 'dmo 7467', 'demo huse', 'sirohi', 'Karnataka', '307001', 'mukeshsthr690@gmail.com', NULL, '2026-06-02 03:54:59', '2026-06-06 06:44:09', '2026-06-06 06:44:09'),
(15, 25, 'SA', 'Smit', 'solanki', NULL, '8490911603', 'India', '----', '-----', 'AHMEDABAD', 'Gujarat', '382345', 'smitsolanki327@gmail.com', NULL, '2026-06-04 04:59:23', '2026-06-04 04:59:23', NULL),
(16, 31, 'SA', 'Shivani', 'Bisht', NULL, '8394900296', 'India', 'Gujronwali chowk', 'Pushp vihar', 'Raipur', 'Uttarakhand', '248001', 'bishtshivi51@gmail.com', NULL, '2026-06-04 16:39:50', '2026-06-04 16:39:50', NULL),
(17, 10, 'SA', 'dhaea', 'demo', 'dem', '8978675645', 'India', 'dmo 7467', 'demo huse', 'sirohi', 'Karnataka', '307001', 'mukeshsthr690@gmail.com', 'HUJYUDH7867HHYE', '2026-06-06 06:44:09', '2026-06-06 06:50:11', NULL),
(18, 32, 'SA', 'Hima', 'Reddy', NULL, '6356384536', 'India', '401 - Srinivasa Nilya , 2 cross Vinakaya Layout , SGR Dental College Road', 'Munnekolala, near miami supermarket, Marthahalli Multiplex', 'Bangalore', 'Andhra Pradesh', '560037', 'reddyhima2001@gmail.com', NULL, '2026-06-07 17:03:54', '2026-06-07 17:03:54', NULL),
(19, 33, 'SA', 'harsh', 'dave', 'fintech', '7874674238', 'India', 'Timesqure 2', 'near shilaj , bhagban circle', 'thaltej', 'Gujarat', '382481', 'daveh6400@gmail.com', NULL, '2026-06-09 18:55:14', '2026-06-09 18:55:14', NULL),
(20, 36, 'SA', 'Prateek', 'Rawat', NULL, '7060299172', 'India', '104, first floor', 'Light House Enclave, Rajarajeshwara Nagar', 'Kondapur', 'Telangana', '500084', 'prateekrawathere@gmail.com', NULL, '2026-06-10 05:44:30', '2026-06-10 05:44:30', NULL),
(21, 38, 'SA', 'Shivani', 'Singh', NULL, '9485136471', 'India', 'A3-39 Girls Hostel, Century Pulp and Paper', 'Staff Colony Lalkuan', 'Lalkuan Haldwani', 'Uttarakhand', '262402', 'shivani3007.s@gmail.com', NULL, '2026-06-11 07:07:43', '2026-06-11 07:07:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_shop_videos`
--

CREATE TABLE `tbl_shop_videos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `video_url` varchar(500) NOT NULL,
  `thumbnail_img` varchar(255) DEFAULT NULL,
  `button_text` varchar(100) NOT NULL DEFAULT 'SHOP NOW',
  `button_link` varchar(500) DEFAULT NULL,
  `display_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(4) NOT NULL DEFAULT 1 COMMENT '1=Active, 0=Inactive',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_shop_videos`
--

INSERT INTO `tbl_shop_videos` (`id`, `title`, `video_url`, `thumbnail_img`, `button_text`, `button_link`, `display_order`, `status`, `created_at`, `updated_at`) VALUES
(2, 'BELLA', 'https://www.youtube.com/shorts/my_n2Gdai80', '741_20260602111740.png', 'SHOP NOW', 'https://belzzo.com/product-details/bella', 1, 1, '2026-04-04 04:09:30', '2026-06-02 11:17:40'),
(3, 'MISS-MATCH', 'https://www.youtube.com/shorts/vnAuxZlttbA', '493_20260602111901.png', 'SHOP NOW', 'https://belzzo.com/product-details/miss-match', 2, 1, '2026-04-04 04:10:01', '2026-06-02 11:19:01'),
(4, 'ROSELLA', 'https://www.youtube.com/shorts/L0mR7dci_Wk', '888_20260602111952.png', 'SHOP NOW', 'https://belzzo.com/product-details/rosella', 3, 1, '2026-04-04 04:10:17', '2026-06-02 11:19:52');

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
(1, '1-2Y', 1, '2025-06-13 08:54:44', '2026-05-28 08:33:45', '2026-05-28 08:33:45'),
(2, '2-4Y', 2, '2025-06-13 08:54:51', '2026-05-28 08:33:50', '2026-05-28 08:33:50'),
(3, '4-8Y', 3, '2025-06-13 08:54:59', '2026-05-28 08:33:55', '2026-05-28 08:33:55'),
(4, '8-12Y', 4, '2025-06-13 08:55:08', '2026-05-28 08:34:01', '2026-05-28 08:34:01'),
(5, '12-14Y', 5, '2026-03-10 09:37:31', '2026-05-28 08:34:06', '2026-05-28 08:34:06'),
(6, '12', 32, '2026-04-29 12:20:39', '2026-04-29 06:50:51', '2026-04-29 06:50:51'),
(7, '0-3 MTS', 1, '2026-05-28 08:34:21', '2026-05-28 08:34:21', NULL),
(8, '3-6 MTS', 2, '2026-05-28 08:34:43', '2026-05-28 08:34:43', NULL),
(9, '6-9 MTS', 3, '2026-05-28 08:34:56', '2026-05-28 08:34:56', NULL),
(10, '9-12 MTS', 4, '2026-05-28 08:35:08', '2026-05-28 08:35:08', NULL),
(11, '1-1.5 YRS', 5, '2026-05-28 08:35:27', '2026-05-28 08:35:27', NULL),
(12, '1.5 - 2 YRS', 6, '2026-05-28 08:35:45', '2026-05-28 08:35:45', NULL),
(13, '2 - 2.5 YRS', 7, '2026-05-28 08:35:59', '2026-05-28 08:36:20', NULL),
(14, '2.5 - 3 YRS', 8, '2026-05-28 08:36:55', '2026-05-28 08:36:55', NULL),
(15, '3-3.5 YRS', 9, '2026-05-28 08:39:49', '2026-05-28 08:39:49', NULL),
(16, '3.5-4 YRS', 10, '2026-05-28 08:40:29', '2026-05-28 08:40:29', NULL),
(17, '4 - 4.5YRS', 11, '2026-05-28 08:40:54', '2026-05-28 08:40:54', NULL),
(18, '4.5-5 YRS', 12, '2026-05-28 08:41:13', '2026-05-28 08:41:13', NULL),
(19, '5-5.5YRS', 13, '2026-05-28 08:41:32', '2026-05-28 08:41:32', NULL),
(20, '5.5 - 6 YRS', 14, '2026-05-28 08:41:59', '2026-05-28 08:41:59', NULL),
(21, '6-6.5 YRS', 15, '2026-05-28 08:42:14', '2026-05-28 08:42:14', NULL),
(22, '6.5-7 YRS', 16, '2026-05-28 08:42:42', '2026-05-28 08:42:42', NULL),
(23, '7-8 YRS', 17, '2026-05-28 08:43:01', '2026-05-28 08:43:01', NULL),
(24, '8 -9 YRS', 18, '2026-05-28 08:43:18', '2026-05-28 08:43:18', NULL),
(25, '9 - 10 YRS', 19, '2026-05-28 08:43:43', '2026-05-28 08:43:43', NULL),
(26, '10 - 11 YRS', 20, '2026-05-28 08:44:02', '2026-05-28 08:44:02', NULL),
(27, '11-12 YRS', 21, '2026-05-28 08:44:17', '2026-05-28 08:44:17', NULL),
(28, '12-13 YRS', 22, '2026-05-28 08:44:33', '2026-05-28 08:44:33', NULL),
(29, '13-14 YRS', 23, '2026-05-28 08:44:46', '2026-05-28 08:44:46', NULL);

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
(1, 1, 230, 'AGL/001', 1, '2026-05-22', 162150.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(2, 2, 200, 'AGL/002', 2, '2026-05-22', 97970.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(3, 3, 180, 'AGL/003', 2, '2026-05-22', 81000.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(4, 4, 300, 'INVOICE0001', 3, '2026-05-21', 139500.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(5, 5, 690, 'INVOICE0002', 3, '2026-06-02', 276000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(6, 6, 347, 'INVOICE0003', 3, '2026-05-22', 161355.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(7, 7, 500, 'INVOICE0004', 1, '2026-06-10', 285500.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(8, 8, 450, 'INVOICE00001', 1, '2026-06-10', 267500.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(9, 9, 400, 'INVOICE00002', 1, '2026-06-15', 228400.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(10, 10, 400, 'INVOICE00003', 1, '2026-06-10', 233500.00, '2026-05-29 10:23:54', '2026-05-29 10:23:54', NULL),
(11, 11, 400, 'INVOICE00004', 1, '2026-06-05', 233800.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(12, 12, 400, 'INVOICE00005', 1, '2026-05-30', 228050.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(13, 14, 100, 'DEMO001', 2, '2026-05-30', 1000.00, '2026-05-30 05:23:00', '2026-05-30 05:23:00', NULL),
(14, 15, 10, 'DemoBelzzo', 1, '2026-05-30', 150.00, '2026-05-30 05:40:50', '2026-05-30 05:40:50', NULL),
(15, 16, 230, 'AGL/004', 2, '2026-06-01', 118450.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL);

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
  `weight` varchar(250) DEFAULT NULL,
  `price_per_unit` decimal(10,2) NOT NULL,
  `total_amt` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_stock_variant`
--

INSERT INTO `tbl_stock_variant` (`stock_variant_id`, `stock_id`, `color_id`, `size_id`, `qty_purchase`, `weight`, `price_per_unit`, `total_amt`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, 16, 18, 20, '240', 705.00, 14100.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(2, 1, 16, 19, 20, '244', 705.00, 14100.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(3, 1, 16, 20, 25, '247', 705.00, 17625.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(4, 1, 16, 21, 25, '251', 705.00, 17625.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(5, 1, 16, 22, 25, '255', 705.00, 17625.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(6, 1, 16, 23, 25, '259', 705.00, 17625.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(7, 1, 16, 24, 30, '262', 705.00, 21150.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(8, 1, 16, 25, 30, '266', 705.00, 21150.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(9, 1, 16, 26, 15, '267', 705.00, 10575.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(10, 1, 16, 27, 15, '268', 705.00, 10575.00, '2026-05-28 10:15:24', '2026-05-28 10:15:24', NULL),
(11, 2, 14, 18, 10, '242', 490.00, 4900.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(12, 2, 14, 19, 10, '246', 490.00, 4900.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(13, 2, 14, 20, 10, '261', 490.00, 4900.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(14, 2, 14, 21, 20, '266', 490.00, 9800.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(15, 2, 14, 22, 30, '288', 490.00, 14700.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(16, 2, 14, 23, 30, '286', 489.00, 14670.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(17, 2, 14, 24, 30, '309', 490.00, 14700.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(18, 2, 14, 25, 30, '328', 490.00, 14700.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(19, 2, 14, 26, 15, '327', 490.00, 7350.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(20, 2, 14, 27, 15, '347', 490.00, 7350.00, '2026-05-28 10:59:16', '2026-05-28 10:59:16', NULL),
(21, 3, 18, 18, 10, '250', 450.00, 4500.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(22, 3, 18, 19, 10, '256', 450.00, 4500.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(23, 3, 18, 20, 10, '267', 450.00, 4500.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(24, 3, 18, 21, 20, '280', 450.00, 9000.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(25, 3, 18, 22, 20, '292', 450.00, 9000.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(26, 3, 18, 23, 20, '291', 450.00, 9000.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(27, 3, 18, 24, 30, '312', 450.00, 13500.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(28, 3, 18, 25, 30, '341', 450.00, 13500.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(29, 3, 18, 26, 15, '334', 450.00, 6750.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(30, 3, 18, 27, 15, '350', 450.00, 6750.00, '2026-05-28 11:32:43', '2026-05-28 11:32:43', NULL),
(31, 4, 9, 13, 20, '221', 465.00, 9300.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(32, 4, 9, 14, 20, '220', 465.00, 9300.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(33, 4, 9, 15, 20, '260', 465.00, 9300.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(34, 4, 9, 16, 25, '270', 465.00, 11625.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(35, 4, 9, 17, 30, '279', 465.00, 13950.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(36, 4, 9, 18, 30, '262', 465.00, 13950.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(37, 4, 9, 19, 30, '272', 465.00, 13950.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(38, 4, 9, 20, 30, '309', 465.00, 13950.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(39, 4, 9, 21, 25, '386', 465.00, 11625.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(40, 4, 9, 22, 20, '321', 465.00, 9300.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(41, 4, 9, 23, 25, '367', 465.00, 11625.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(42, 4, 9, 24, 25, '373', 465.00, 11625.00, '2026-05-28 12:26:30', '2026-05-28 12:26:30', NULL),
(43, 5, 6, 13, 15, '100', 400.00, 6000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(44, 5, 6, 14, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(45, 5, 6, 15, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(46, 5, 6, 16, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(47, 5, 6, 17, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(48, 5, 6, 18, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(49, 5, 6, 19, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(50, 5, 6, 20, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(51, 5, 6, 21, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(52, 5, 6, 22, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(53, 5, 6, 23, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(54, 5, 10, 13, 15, '100', 400.00, 6000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(55, 5, 10, 14, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(56, 5, 10, 15, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(57, 5, 10, 16, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(58, 5, 10, 17, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(59, 5, 10, 18, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(60, 5, 10, 19, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(61, 5, 10, 20, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(62, 5, 10, 21, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(63, 5, 10, 22, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(64, 5, 10, 23, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(65, 5, 15, 13, 15, '100', 400.00, 6000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(66, 5, 15, 14, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(67, 5, 15, 15, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(68, 5, 15, 16, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(69, 5, 15, 17, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(70, 5, 15, 18, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(71, 5, 15, 19, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(72, 5, 15, 20, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(73, 5, 15, 21, 25, '100', 400.00, 10000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(74, 5, 15, 22, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(75, 5, 15, 23, 20, '100', 400.00, 8000.00, '2026-05-29 05:21:33', '2026-05-29 05:21:33', NULL),
(76, 6, 19, 13, 29, '220', 465.00, 13485.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(77, 6, 19, 14, 40, '225', 465.00, 18600.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(78, 6, 19, 15, 39, '240', 465.00, 18135.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(79, 6, 19, 16, 40, '265', 465.00, 18600.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(80, 6, 19, 17, 40, '267', 465.00, 18600.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(81, 6, 19, 18, 29, '268', 465.00, 13485.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(82, 6, 19, 19, 30, '280', 465.00, 13950.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(83, 6, 19, 20, 32, '312', 465.00, 14880.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(84, 6, 19, 21, 30, '316', 465.00, 13950.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(85, 6, 19, 22, 17, '323', 465.00, 7905.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(86, 6, 19, 23, 21, '382', 465.00, 9765.00, '2026-05-29 07:40:26', '2026-05-29 07:40:26', NULL),
(87, 7, 17, 15, 30, '180', 550.00, 16500.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(88, 7, 17, 16, 30, '185', 550.00, 16500.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(89, 7, 17, 17, 20, '187', 550.00, 11000.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(90, 7, 17, 18, 40, '191', 550.00, 22000.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(91, 7, 17, 19, 40, '195', 550.00, 22000.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(92, 7, 17, 20, 40, '197', 550.00, 22000.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(93, 7, 17, 21, 50, '199', 585.00, 29250.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(94, 7, 17, 22, 50, '203', 585.00, 29250.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(95, 7, 17, 23, 50, '212', 585.00, 29250.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(96, 7, 17, 24, 50, '220', 585.00, 29250.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(97, 7, 17, 25, 50, '228', 585.00, 29250.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(98, 7, 17, 26, 50, '235', 585.00, 29250.00, '2026-05-29 09:10:42', '2026-05-29 09:10:42', NULL),
(99, 8, 8, 15, 20, '190', 575.00, 11500.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(100, 8, 8, 16, 30, '191', 575.00, 17250.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(101, 8, 8, 17, 30, '192', 575.00, 17250.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(102, 8, 8, 18, 40, '195', 575.00, 23000.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(103, 8, 8, 19, 40, '198', 575.00, 23000.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(104, 8, 8, 20, 40, '201', 575.00, 23000.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(105, 8, 8, 21, 20, '207', 610.00, 12200.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(106, 8, 8, 22, 40, '209', 610.00, 24400.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(107, 8, 8, 23, 50, '215', 610.00, 30500.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(108, 8, 8, 24, 50, '217', 610.00, 30500.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(109, 8, 8, 25, 50, '221', 610.00, 30500.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(110, 8, 8, 26, 40, '225', 610.00, 24400.00, '2026-05-29 09:35:46', '2026-05-29 09:35:46', NULL),
(111, 9, 16, 17, 20, '210', 550.00, 11000.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(112, 9, 16, 18, 20, '220', 550.00, 11000.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(113, 9, 16, 19, 40, '230', 550.00, 22000.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(114, 9, 16, 20, 40, '240', 550.00, 22000.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(115, 9, 16, 21, 40, '250', 550.00, 22000.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(116, 9, 16, 22, 40, '260', 585.00, 23400.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(117, 9, 16, 23, 50, '270', 585.00, 29250.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(118, 9, 16, 24, 50, '280', 585.00, 29250.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(119, 9, 16, 25, 50, '290', 585.00, 29250.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(120, 9, 16, 26, 50, '295', 585.00, 29250.00, '2026-05-29 10:03:50', '2026-05-29 10:03:50', NULL),
(121, 10, 11, 15, 50, '190', 575.00, 28750.00, '2026-05-29 10:23:54', '2026-05-29 10:23:54', NULL),
(122, 10, 11, 16, 50, '198', 575.00, 28750.00, '2026-05-29 10:23:54', '2026-05-29 10:23:54', NULL),
(123, 10, 11, 17, 50, '203', 575.00, 28750.00, '2026-05-29 10:23:54', '2026-05-29 10:23:54', NULL),
(124, 10, 11, 18, 50, '209', 575.00, 28750.00, '2026-05-29 10:23:54', '2026-05-29 10:23:54', NULL),
(125, 10, 11, 19, 50, '211', 575.00, 28750.00, '2026-05-29 10:23:55', '2026-05-29 10:23:55', NULL),
(126, 10, 11, 20, 50, '213', 575.00, 28750.00, '2026-05-29 10:23:55', '2026-05-29 10:23:55', NULL),
(127, 10, 11, 21, 50, '215', 610.00, 30500.00, '2026-05-29 10:23:55', '2026-05-29 10:23:55', NULL),
(128, 10, 11, 22, 50, '221', 610.00, 30500.00, '2026-05-29 10:23:55', '2026-05-29 10:23:55', NULL),
(129, 11, 7, 15, 20, '160', 550.00, 11000.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(130, 11, 7, 16, 30, '162', 550.00, 16500.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(131, 11, 7, 17, 40, '165', 550.00, 22000.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(132, 11, 7, 18, 40, '167', 550.00, 22000.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(133, 11, 7, 19, 20, '171', 550.00, 11000.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(134, 11, 7, 20, 20, '175', 550.00, 11000.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(135, 11, 7, 21, 20, '176', 610.00, 12200.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(136, 11, 7, 22, 30, '179', 610.00, 18300.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(137, 11, 7, 23, 30, '181', 610.00, 18300.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(138, 11, 7, 24, 50, '183', 610.00, 30500.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(139, 11, 7, 25, 50, '188', 610.00, 30500.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(140, 11, 7, 26, 50, '191', 610.00, 30500.00, '2026-05-29 10:47:25', '2026-05-29 10:47:25', NULL),
(141, 12, 13, 15, 20, '190', 550.00, 11000.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(142, 12, 13, 16, 30, '197', 550.00, 16500.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(143, 12, 13, 17, 40, '202', 550.00, 22000.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(144, 12, 13, 18, 40, '207', 550.00, 22000.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(145, 12, 13, 19, 20, '210', 550.00, 11000.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(146, 12, 13, 20, 20, '212', 550.00, 11000.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(147, 12, 13, 21, 20, '217', 585.00, 11700.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(148, 12, 13, 22, 30, '220', 585.00, 17550.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(149, 12, 13, 23, 30, '232', 585.00, 17550.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(150, 12, 13, 24, 50, '240', 585.00, 29250.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(151, 12, 13, 25, 50, '245', 585.00, 29250.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(152, 12, 13, 26, 50, '251', 585.00, 29250.00, '2026-05-29 11:11:51', '2026-05-29 11:11:51', NULL),
(153, 13, 13, 27, 100, '347', 10.00, 1000.00, '2026-05-30 05:23:00', '2026-05-30 05:23:00', NULL),
(154, 14, 14, 27, 10, '347', 15.00, 150.00, '2026-05-30 05:40:50', '2026-05-30 05:40:50', NULL),
(155, 15, 16, 18, 20, '582.00', 515.00, 10300.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(156, 15, 16, 19, 20, '594.00', 515.00, 10300.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(157, 15, 16, 20, 25, '841.00', 515.00, 12875.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(158, 15, 16, 21, 25, '853.00', 515.00, 12875.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(159, 15, 16, 22, 25, '865.00', 515.00, 12875.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(160, 15, 16, 23, 25, '877.00', 515.00, 12875.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(161, 15, 16, 24, 30, '889.00', 515.00, 15450.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(162, 15, 16, 25, 30, '901.00', 515.00, 15450.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(163, 15, 16, 26, 15, '913.00', 515.00, 7725.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL),
(164, 15, 16, 27, 15, '925.00', 515.00, 7725.00, '2026-06-01 11:50:11', '2026-06-01 11:50:11', NULL);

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
(1, 1, 'Sneakers', 1, NULL, '2026-04-14 00:49:09', '2026-04-14 00:49:09'),
(2, 2, 'Sandals', 2, NULL, '2026-05-28 08:28:18', '2026-05-28 08:28:18'),
(3, 3, 'Ballet Flats', 3, NULL, '2026-05-28 08:28:24', '2026-05-28 08:28:24'),
(4, 5, 'Shoes less', 1, NULL, '2026-04-13 00:09:37', '2026-04-13 00:09:37'),
(7, 5, 'df', 4, '2026-04-14 00:51:27', '2026-04-14 00:51:27', NULL),
(8, 1, 'dfffsdfd656556556', 23256665, NULL, '2026-04-29 06:50:31', '2026-04-29 06:50:31'),
(9, 1, 'Sneakers', 1, NULL, '2026-05-28 08:28:13', '2026-05-28 08:28:13'),
(10, 1, 'Sneakers', 1, NULL, NULL, NULL),
(11, 2, 'Sneakers', 2, NULL, NULL, NULL),
(12, 2, 'Sandals', 2, NULL, NULL, NULL),
(13, 3, 'Sneakers', 3, NULL, NULL, NULL),
(14, 3, 'Sandals', 3, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_testimonial`
--

CREATE TABLE `tbl_testimonial` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `designation` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `rating` tinyint(4) NOT NULL DEFAULT 5 COMMENT 'Rating from 1 to 5 stars',
  `user_img` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tbl_testimonial`
--

INSERT INTO `tbl_testimonial` (`id`, `name`, `designation`, `description`, `rating`, `user_img`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Rahul Patel', 'Customer', '\"Great fit, premium quality, and attractive designs. Belzzo has become our go-to brand for kids\' footwear.\"', 5, '943_20260218105100.png', 1, '2026-02-18 05:21:00', '2026-06-01 10:46:15'),
(3, 'Ananya Shah', 'Customer', 'I bought these for my 6-year-old daughter, and she absolutely loves them. She even wanted to wear them at home for the first few days! They’re comfortable, lightweight, and look really cute', 5, '737_20260218105128.png', 1, '2026-02-18 05:21:28', '2026-06-01 10:45:14'),
(4, 'Pooja Nair', 'Customer', 'Great balance of comfort and style. My son wears them to school, birthday parties, and even weekend trips', 5, '82_20260218105200.png', 1, '2026-02-18 05:22:00', '2026-06-01 10:48:54'),
(5, 'Meera Kapoor', 'Customer', 'We received so many compliments on these sandals. More importantly, my daughter says they\'re her most comfortable pair', 5, '900_20260218105231.png', 1, '2026-02-18 05:22:31', '2026-06-01 10:54:20');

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
(1, 'Super Admin', NULL, 'superadmin@gmail.com', '7867564534', 'Rajasthan', 'ahmedabad', 'demo', '307001', NULL, '$2y$10$kkOXTBBijlSsof4W1dP1/ez5KTQA1nFXlOUhqStudH8eWu6qg9xA6', 'zBVanUrFfQaQv2a0T5ABJDC9KyijP1', NULL, 'Super-Admin', 0, 4632, 1, 0, 0, NULL, NULL, NULL, '2026-06-15 05:16:43'),
(10, 'Mukesh Suthar', 'USR0001', 'mukeshsthr690@gmail.com', '7296930519', 'Rajasthan', 'Sirohi', 'Krishnaganj', '307001', NULL, '$2y$10$uQHLfkWcJWhb62QoLLPq3OePTevCwpe3p4WD9ZjaH76jj.8w/uPFi', 'w9caK3s1PPsHL7UqpINYJMBsqilqxQ', '2026-01-08 10:52:48', 'User', 0, NULL, 1, 0, 0, '2025-07-03', NULL, NULL, '2026-06-14 11:21:20'),
(11, 'Anil Patel', 'USR0002', 'anil@gmail.com', '7867564531', 'Rajasthan', 'Ahmedabad', 'Demo', '307001', NULL, '$2y$10$bmSzBnzsU.rxfh721hx5Ze52yXSS9tqqeLDOU8vtJx6FNNIELjjWq', 'whs0MaP1AdrQrcqo4zEutGU8f16ezc', NULL, 'User', 0, 9342, 1, 0, 0, '2025-07-07', NULL, NULL, '2025-07-06 23:52:55'),
(12, 'Rakesh', 'BLZ-STF0001', 'rakesh@gmail.com', '7878676756', 'Rajsthan', 'Palanpur', NULL, '786756', 'Demo', '$2y$10$rNS4r83gC6X.zZXvataEY.uQaFqxuU9lfNHWMZ5ChEZM3.fTdWnzi', NULL, NULL, 'Admin', 1, NULL, 1, 0, 1, NULL, '2026-05-28 08:45:53', NULL, '2026-05-28 08:45:53'),
(13, 'Jigar Jj', 'USR0001', 'jigarjhansari@gmail.com', '1264567890', 'Gujarat Jj', 'Palanpur Jj', 'D-Mart Road', '123446', 'tuknbkldbjikndnbkkbhfhohbnkhbkhhijffbjijjhhggvgg', '$2y$10$.0elsyx/rFLdNTHsdGhVWuNHJFuruc9GpC0d4VfYxb8cupFf2CcFW', 'hNHxb6ZWe010XXoOIFBvz1DTSUWQBN', NULL, 'User', 0, 7977, 1, 0, 0, '2025-09-19', NULL, '2025-09-19 07:15:00', '2025-09-26 03:34:02'),
(14, '1111', 'USR0002', 'test', '9876', '10', '10', '10', '10', NULL, '$2y$10$ELnR9hS652DRVpGEDhJOw.GaLfAYhpI3nhXlxJhHSAHIITuUCSW/a', 'qkSoud5bQTmC9Xq1cQbpD0JJJQLxeT', NULL, 'User', 0, 9972, 1, 0, 0, '2025-10-29', NULL, NULL, NULL),
(15, 'Hardik', 'USR0003', 'jenebaf100@haotuwu.com', '8976546789', 'Gujarat', 'Ahemdabad', 'Scube', '567897', NULL, '$2y$10$.98Pbz/ruTa7B8DweKy8Sec7rLGdBZZKNLpQvBTHomEIjYPf1dGtC', 'OLpXumfUAaDAdh4DSp5ZZOu6dnO9Ef', '2025-11-03 05:48:01', 'User', 0, 1727, 1, 0, 0, '2025-10-29', NULL, NULL, '2025-12-29 05:21:33'),
(16, 'hardik', 'USR0004', 'hardik@gmail.com', '9510254405', 'gujrat', 'mehsana', 'visnagar', '384315', NULL, '$2y$10$mYr9xhafsvSTeBs7g7oQCO7fkWu8fJAbnPxp5rNUoKXP8REjHkyZ2', 'qIbkjrs3CJPLkpX5JUqmMDFTxlUOhI', '2025-12-26 12:46:54', 'User', 0, 5265, 1, 0, 0, '2025-12-03', NULL, NULL, '2025-12-26 12:46:54'),
(17, 'Pinal Patel', 'USR0005', 'pinal@gmail.com', '7867568978', 'Gujrat', 'Ahmedabad', 'Vastrapur', '380015', NULL, '$2y$10$FKygwBnrzr5L/jMCqz.eH.L.VpzEKMeU53RokAiq0eUFn8DsUqPIK', 'RqTdWj2asLyNhfnfJpMCw19FyOWYHr', NULL, 'User', 0, 5995, 1, 0, 0, '2026-03-10', NULL, NULL, '2026-03-10 04:28:50'),
(18, 'Ramesh', 'BLZ-STF0002', 'ramesh@gmail.com', '8978675645', 'Rajasthan', 'krishnaganj', NULL, '307001', 'thakurji gali\nsutharo ka vass', '$2y$10$vkRH6vkZoybJwixaTQyzOu0SEruvgAcKiElTDQQkao4Rz1vhrDLUi', 'p2VM5of0UqF1XUvGgTdkyclrip5D98', NULL, 'Admin', 2, NULL, 1, 0, 1, NULL, '2026-05-28 08:45:48', NULL, '2026-05-28 08:45:48'),
(19, 'Ramesh Patel', 'BLZ-STF0003', 'rameshpatel@gmail.com', '8978675645', 'Rajasthan', 'krishnaganj', NULL, '307001', 'thakurji gali\nsutharo ka vass', '$2y$10$Ma5H74QZliBhOa7nA4VHauAEmc1PUpW9EuhDRM3qdogeMQBQ33SDG', NULL, NULL, 'Admin', 4, NULL, 1, 0, 1, NULL, '2026-05-28 08:45:43', NULL, '2026-05-28 08:45:43'),
(20, 'ABHISHEK GUPTA', 'USR0006', 'abshekgupta112233@gmail.com', '9877115398', 'AHMEDABAD', 'AHMEDABAD', 'Gota', '382481', NULL, '$2y$10$gxbQon/PfXl/AnY2jKjTveYLXXDwOa07OqMFxU4iOrB/nKsC94d.6', 'f3Ottd9V7UAhyFjKnT56Oar0sEAYJ9', NULL, 'User', 0, 5706, 1, 0, 0, '2026-05-02', NULL, NULL, '2026-05-04 06:18:00'),
(21, 'Ravi Rajput', 'USR0007', 'ravi.r@belzzo.com', '8849296321', 'Gujarat', 'Mehsana', 'Heduva Rajgar', '384003', NULL, '$2y$10$29tWSWnupub/TciBBvePiuBxd86PHmLTehXWIdJ.ApRMS14ijtlL2', 'KiqPtCzGQwsSAmzB3Xe620c6OWL7fu', NULL, 'User', 0, NULL, 1, 0, 0, '2026-05-11', NULL, NULL, '2026-06-06 10:42:04'),
(22, 'Smit', 'USR0008', 'smitsolanki327@gmail.com', '8490911603', 'Gujarat', 'Ahmedabad', 'Naroda', '382345', NULL, '$2y$10$kzTGFskDoYApqZZVErCFNOtgbk7rEaaMvfuKPlbxtAegoUkpvmXv2', 'DkrPVsKMTV6y1nPoZmazDOYfBNp1av', NULL, 'User', 0, 4987, 1, 0, 0, '2026-05-21', NULL, NULL, '2026-05-21 05:35:32'),
(23, 'Smit Solanki', 'BLZ-STF0001', 'smit.s@belzzo.com', '8490911603', 'Gujarat', 'Ahmedabad', NULL, '382345', '06/D,Mehsana Avenue,Krishnanagar,Ahemdabad', '$2y$10$Zvgc7hYhI/IS.jEri7NEW.re5a5Cg7bNoXmH5cQdGdjjDHYbgvfea', 'Gmo1sDcNObPfH0D1BqO8SXjitqbzPw', NULL, 'Admin', 5, NULL, 1, 0, 1, NULL, NULL, NULL, '2026-06-15 05:15:11'),
(24, 'Sweta Sharma', 'BLZ-STF0002', 'sweta.s@belzzo.com', '9102298184', 'Assam', 'Dibrugarh', NULL, '786001', 'Dibrugarh,Assam', '$2y$10$4Q.aPA.o8GdxzJhNvBK.5u3n8j1iSLpf6VKU4o45ofMGX5/aTkoJS', NULL, NULL, 'Admin', 6, NULL, 1, 0, 1, NULL, NULL, NULL, NULL),
(25, 'Smit', 'USR0009', 'smits4142@gmail.com', '9316378706', 'Gujarat', 'Ahmedabad', 'Naroda', '382345', NULL, '$2y$10$kDIQro6W3/bZUDhE75M2c.F8sG6LrAK1AQY/n7FDaWwUFhPKZ9A/W', 'GmltabZhuoICOzSiSsXZj460VJCH4E', NULL, 'User', 0, 3764, 1, 0, 0, '2026-05-30', NULL, NULL, '2026-06-13 10:37:42'),
(26, 'Raj', 'USR0010', 'mukeshsthr690@gnail.om', '8490974440', 'Gujrat', 'Chansma', 'Railway', '384220', NULL, '$2y$10$Px2q2vJVLwHHuS5yAfMateJQgobE7lNY2Umk/tD5TtXE7WqNXPiyu', '9uqH4wQclaVjfYzCh6VnrNKXf8JoMV', NULL, 'User', 0, 6272, 1, 0, 0, '2026-06-01', NULL, NULL, '2026-06-02 04:00:49'),
(27, 'umangkumar patel', 'USR0011', 'umangkumar2019@gmail.com', '8469474634', 'Gujarat', 'Visnagar', 'Mahesna road', '384315', NULL, '$2y$10$Bi5iebD.4Z3agEUpNKxLEOXxyNLCgKECZ7NQ3onPrOnx7JdWLXdye', 'w7jsb12zY2oaxRpVmjrhK76wH0FXgp', NULL, 'User', 0, 8277, 1, 0, 0, '2026-06-01', NULL, NULL, NULL),
(29, 'Pushpa Sahni', 'USR0012', 'sahnipushpa04@gmail.com', '7676421764', 'karnataka', 'bangalore', 'dinne palya', '560083', NULL, '$2y$10$dZeUAmzOYQb9.GSgWdwUre8G4bGKzHtK9PjHsRDZT3sSb4GfoVvM2', 'P81B6J9nCiFWuJRITykns1eekU3bdI', NULL, 'User', 0, 5856, 1, 0, 0, '2026-06-03', NULL, NULL, '2026-06-15 05:16:16'),
(30, 'Pankaj khatri', 'USR0013', 'khatripankaj1012@gmail.com', '9717968048', 'Uttrakhand', 'Chakhutia', 'Bhatkot', '263656', NULL, '$2y$10$XDRN7yXGliizgeIxduhBoumeOWcN2B5ms9WIGf5V8P/dg2Tlrxdai', 'LmqKOZfiMG0YXCXCQAJsf5vX2EQi4y', NULL, 'User', 0, 9837, 1, 0, 0, '2026-06-03', NULL, NULL, '2026-06-03 16:25:54'),
(31, 'Shivani bisht', 'USR0014', 'bishtshivi51@gmail.com', '8394900296', 'Uttarakhand', 'Dehradun', 'Raipur', '248001', NULL, '$2y$10$MsUR4F4NlNgf9eukWSNC4.Xtm7bizFpaJPeun.98BXkV9tfPnRrRm', 'cUlgt3O4wqOM1gUu9wgSwnMDBicsG6', NULL, 'User', 0, 4420, 1, 0, 0, '2026-06-04', NULL, NULL, '2026-06-09 07:36:37'),
(32, 'Hima Reddy', 'USR0015', 'reddyhima2001@gmail.com', '6356384536', 'Karnataka', 'Bangalore', 'Marthahalli Multiplex', '560037', NULL, '$2y$10$lDUV3tycBKZ3Im6n5cbnJ.nQbxsiEvyZJilDjIXetdAOftbwG7ke2', 'WnNzcU4nzrDURz5eJP6UGuDNhFijo2', NULL, 'User', 0, NULL, 1, 0, 0, '2026-06-07', NULL, NULL, '2026-06-11 06:28:13'),
(33, 'harsh dave', 'USR0016', 'daveh6400@gmail.com', '7874674238', 'gujarat', 'ahmedabad', 'SG higway', '382481', NULL, '$2y$10$8JYstzwWJP3bLKmFpxnFQej5ZH5Wkk5trf4wJAfMByVXK7Z14Lhpa', 'IDMsQzTXOHZUdz5wVAq4n8KLaw2VIg', NULL, 'User', 0, 8477, 1, 0, 0, '2026-06-09', NULL, NULL, '2026-06-09 18:51:19'),
(34, 'Ashwani saini', 'USR0017', 'ashwanisaini08@gmail.com', '9810247753', 'Delhi', 'Goa', 'North goa', '403510', NULL, '$2y$10$ET8YTbfI45fpGTj5GzmsM.c8SB5FieD.VZo8kXIq2pr2FKMLbWlIe', 'N3BtkL4Itn3HSyAjwTJVSIhVrNHqlc', NULL, 'User', 0, 1704, 1, 0, 0, '2026-06-09', NULL, NULL, '2026-06-09 19:04:56'),
(35, 'Ashwani saini', 'USR0018', 'sainipavitra015@gmail.com', '8595917525', 'Delhi', 'Goa', 'North goa', '403510', NULL, '$2y$10$nfBEzAT1L1kyefK3f3X62OIE6E7bBlToXYFuSLzwYkZsPIM2vVS3C', 'KD5xSFpLqSgNx2idRQfuzGVQxBuGBw', NULL, 'User', 0, 6855, 1, 0, 0, '2026-06-09', NULL, NULL, '2026-06-09 19:11:10'),
(36, 'Prateek Rawat', 'USR0019', 'prateekrawathere@gmail.com', '7060299172', 'Telangana', 'Hyderabad', 'Kondapur', '500084', NULL, '$2y$10$IIZO9M7V/uP27sjxxp3rDeN4Ppf.xusET44XJBTYXns7GyJZ3MjuS', 'EuOu3tP5YBA6NWxEwx2BuGfGYRVtpk', NULL, 'User', 0, 8199, 1, 0, 0, '2026-06-10', NULL, NULL, '2026-06-10 05:41:05'),
(37, 'Rajveer Bhandari', 'BLZ-STF0003', 'rajveer.b@belzzo.com', '8758053004', 'Gujarat', 'Mehsana', NULL, '384003', 'Ahemdabad', '$2y$10$IY7MofAsOYlmGYPGvlncZ.6QtMvhYQkt.U5rK5bJCpl91VbGzKEoe', 'lmuw4b6R9wil6SKswfBXoZY6eoaikt', NULL, 'Admin', 7, NULL, 1, 0, 1, NULL, NULL, NULL, '2026-06-12 11:24:39'),
(38, 'Shivani Singh', 'USR0020', 'shivani3007.s@gmail.con', '9485136471', 'Uttarakhand', 'Lalkuan Haldwani', 'Lalkuan', '262402', NULL, '$2y$10$IM0f3kLeIWcZMI0/t8e..OwDcJXHRSnQ4gkFLj1/EzCK36WTmxgqC', 'osJacICJOVWtjSY0o4IuH8LKHS4I6Q', NULL, 'User', 0, 6899, 1, 0, 0, '2026-06-11', NULL, NULL, '2026-06-11 07:02:37');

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
(1, 'GOURAV FOOTWEAR PVTLTD.', 'Subhika', '9927078916', '7906170831', 'luthrasubhika@gmail.com', 'ASDFG1212AS1', '12121212121', 'India', 'Uttar Pradesh', 'Agra', 'GORAV FOOTWEAR PVT.LTD,\nD 37 Site-C , UPSIDC , Sikandra \nAgra , Uttar Pradesh  282007', 1, NULL, '2026-06-10 13:28:33', NULL),
(2, 'Zain Shoe Exports', 'Zeeshan', '8755381537', NULL, 'zainshoe@gmail.com', '09AAAFZ1619G1Z6', '00000000', 'India', 'Uttar Pradesh', 'Agra', '31/2 , Loha Mandi ,Agra 282001', 1, NULL, NULL, NULL),
(3, 'Belle And Boots India Private Limited', 'Divya', '8929991337', NULL, 'divya@bbipl.com', '09AAJCB1908N1ZC', '00000000', 'India', 'Uttar Pradesh', 'Noida', 'B-107,Industrial area Phase 2 , Gautam Buddha Nagar , Uttar Pradesh -201305', 1, NULL, '2026-05-28 12:11:51', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `tbl_wishlist`
--

CREATE TABLE `tbl_wishlist` (
  `wishlist_id` bigint(20) UNSIGNED NOT NULL,
  `usertemp_id` varchar(255) DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `accessory_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hero_section`
--
ALTER TABLE `hero_section`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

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
-- Indexes for table `refund_details`
--
ALTER TABLE `refund_details`
  ADD PRIMARY KEY (`id`),
  ADD KEY `refund_details_order_id_index` (`order_id`),
  ADD KEY `refund_details_user_id_index` (`user_id`);

--
-- Indexes for table `refund_transactions`
--
ALTER TABLE `refund_transactions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `refund_transactions_order_id_refund_status_index` (`order_id`,`refund_status`),
  ADD KEY `refund_transactions_order_id_index` (`order_id`),
  ADD KEY `refund_transactions_user_id_index` (`user_id`);

--
-- Indexes for table `tbl_about_us`
--
ALTER TABLE `tbl_about_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_accessory`
--
ALTER TABLE `tbl_accessory`
  ADD PRIMARY KEY (`accessory_id`),
  ADD UNIQUE KEY `tbl_accessory_slug_unique` (`slug`);

--
-- Indexes for table `tbl_accessory_accordion`
--
ALTER TABLE `tbl_accessory_accordion`
  ADD PRIMARY KEY (`accordion_id`);

--
-- Indexes for table `tbl_accessory_img`
--
ALTER TABLE `tbl_accessory_img`
  ADD PRIMARY KEY (`img_id`);

--
-- Indexes for table `tbl_banner`
--
ALTER TABLE `tbl_banner`
  ADD PRIMARY KEY (`banner_id`);

--
-- Indexes for table `tbl_blog`
--
ALTER TABLE `tbl_blog`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `tbl_features`
--
ALTER TABLE `tbl_features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_hero_banner`
--
ALTER TABLE `tbl_hero_banner`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `tbl_impact`
--
ALTER TABLE `tbl_impact`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `tbl_product_accordion`
--
ALTER TABLE `tbl_product_accordion`
  ADD PRIMARY KEY (`accordion_id`),
  ADD KEY `tbl_product_accordion_product_id_foreign` (`product_id`);

--
-- Indexes for table `tbl_product_img`
--
ALTER TABLE `tbl_product_img`
  ADD PRIMARY KEY (`img_id`);

--
-- Indexes for table `tbl_product_review`
--
ALTER TABLE `tbl_product_review`
  ADD PRIMARY KEY (`review_id`),
  ADD KEY `idx_product_status` (`product_id`,`status`);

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
-- Indexes for table `tbl_review_images`
--
ALTER TABLE `tbl_review_images`
  ADD PRIMARY KEY (`image_id`),
  ADD KEY `tbl_review_images_review_id_foreign` (`review_id`);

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
-- Indexes for table `tbl_shop_videos`
--
ALTER TABLE `tbl_shop_videos`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `contact_inquiries`
--
ALTER TABLE `contact_inquiries`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `hero_section`
--
ALTER TABLE `hero_section`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=151;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `refund_details`
--
ALTER TABLE `refund_details`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `refund_transactions`
--
ALTER TABLE `refund_transactions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_about_us`
--
ALTER TABLE `tbl_about_us`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_accessory`
--
ALTER TABLE `tbl_accessory`
  MODIFY `accessory_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_accessory_accordion`
--
ALTER TABLE `tbl_accessory_accordion`
  MODIFY `accordion_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_accessory_img`
--
ALTER TABLE `tbl_accessory_img`
  MODIFY `img_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_banner`
--
ALTER TABLE `tbl_banner`
  MODIFY `banner_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=35;

--
-- AUTO_INCREMENT for table `tbl_blog`
--
ALTER TABLE `tbl_blog`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_cart`
--
ALTER TABLE `tbl_cart`
  MODIFY `cart_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=51;

--
-- AUTO_INCREMENT for table `tbl_category`
--
ALTER TABLE `tbl_category`
  MODIFY `category_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_color`
--
ALTER TABLE `tbl_color`
  MODIFY `color_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `tbl_coupon_code`
--
ALTER TABLE `tbl_coupon_code`
  MODIFY `code_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_coupon_code_history`
--
ALTER TABLE `tbl_coupon_code_history`
  MODIFY `history_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `tbl_features`
--
ALTER TABLE `tbl_features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_hero_banner`
--
ALTER TABLE `tbl_hero_banner`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_impact`
--
ALTER TABLE `tbl_impact`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_market_place`
--
ALTER TABLE `tbl_market_place`
  MODIFY `market_place_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_market_place_order`
--
ALTER TABLE `tbl_market_place_order`
  MODIFY `sell_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_order`
--
ALTER TABLE `tbl_order`
  MODIFY `order_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `tbl_order_activity`
--
ALTER TABLE `tbl_order_activity`
  MODIFY `activity_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_order_details`
--
ALTER TABLE `tbl_order_details`
  MODIFY `order_detail_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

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
  MODIFY `product_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `tbl_product_accordion`
--
ALTER TABLE `tbl_product_accordion`
  MODIFY `accordion_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `tbl_product_img`
--
ALTER TABLE `tbl_product_img`
  MODIFY `img_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `tbl_product_review`
--
ALTER TABLE `tbl_product_review`
  MODIFY `review_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_product_sell`
--
ALTER TABLE `tbl_product_sell`
  MODIFY `product_sell_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `tbl_purchase_return`
--
ALTER TABLE `tbl_purchase_return`
  MODIFY `return_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_purchase_return_detail`
--
ALTER TABLE `tbl_purchase_return_detail`
  MODIFY `return_detail_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_return_images`
--
ALTER TABLE `tbl_return_images`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_review_images`
--
ALTER TABLE `tbl_review_images`
  MODIFY `image_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `tbl_role_permission`
--
ALTER TABLE `tbl_role_permission`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_setting`
--
ALTER TABLE `tbl_setting`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `tbl_shipping_billing_address`
--
ALTER TABLE `tbl_shipping_billing_address`
  MODIFY `address_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `tbl_shop_videos`
--
ALTER TABLE `tbl_shop_videos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tbl_size`
--
ALTER TABLE `tbl_size`
  MODIFY `size_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `tbl_stock`
--
ALTER TABLE `tbl_stock`
  MODIFY `stock_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `tbl_stock_variant`
--
ALTER TABLE `tbl_stock_variant`
  MODIFY `stock_variant_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=165;

--
-- AUTO_INCREMENT for table `tbl_sub_category`
--
ALTER TABLE `tbl_sub_category`
  MODIFY `sub_category_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `tbl_testimonial`
--
ALTER TABLE `tbl_testimonial`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `user_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `tbl_vender`
--
ALTER TABLE `tbl_vender`
  MODIFY `vender_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `tbl_wishlist`
--
ALTER TABLE `tbl_wishlist`
  MODIFY `wishlist_id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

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
-- Constraints for table `tbl_product_accordion`
--
ALTER TABLE `tbl_product_accordion`
  ADD CONSTRAINT `tbl_product_accordion_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `tbl_product` (`product_id`) ON DELETE CASCADE;

--
-- Constraints for table `tbl_review_images`
--
ALTER TABLE `tbl_review_images`
  ADD CONSTRAINT `tbl_review_images_review_id_foreign` FOREIGN KEY (`review_id`) REFERENCES `tbl_product_review` (`review_id`) ON DELETE CASCADE;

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
