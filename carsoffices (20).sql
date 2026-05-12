-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Sep 17, 2023 at 08:55 AM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `carsoffices`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role_id` bigint UNSIGNED DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Enabled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `mobile`, `role_id`, `image`, `description`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Admin Admin', 'admin@gmail.com', '$2y$10$UIx554dcq9FeVa7k33yOYe6LhCQ1/QInH5fMv/Lh0IfUKNQKA4Bl2', '0599999999', 1, '52931.png', 'aaa', 'Enabled', '2023-07-28 16:16:21', '2023-08-05 07:46:01', NULL),
(2, 'Test', 'cila@mailinator.com', '$2y$10$Oh5mwEdjIEjpFlKxb9m4uO6KiEnH3Kn5VWeg/1KBreIuW.y5hYX22', '44', NULL, NULL, NULL, 'Enabled', '2023-08-02 17:05:32', '2023-08-02 17:05:32', NULL),
(4, 'Test', 'cisla@mailinator.com', '$2y$10$Oh5mwEdjIEjpFlKxb9m4uO6KiEnH3Kn5VWeg/1KBreIuW.y5hYX22', '44', NULL, NULL, NULL, 'Enabled', '2023-08-02 17:08:18', '2023-08-02 17:08:18', NULL),
(5, 'dd', 'dddddddd@dddddddd.com', '$2y$10$Oh5mwEdjIEjpFlKxb9m4uO6KiEnH3Kn5VWeg/1KBreIuW.y5hYX22', '55555999', NULL, NULL, NULL, 'Enabled', '2023-08-02 17:24:12', '2023-08-02 17:24:12', NULL),
(6, 'sd', 'admin@dd.com', '$2y$10$k64sigu72Ya/ZOwS9XX5lu2Y63bS1m9DOdRfeN/eO467Y3hvwnxKa', '555559999999', NULL, NULL, NULL, NULL, '2023-08-02 17:28:13', '2023-08-02 18:01:55', '2023-08-02 18:01:55'),
(7, 'dd', 'd@d.com', '$2y$10$6kSOBz1b4/5BpguAmetNkuoaOzTn5fxYVUUiJH0OUU41vCa3abuDS', '555559999999', NULL, NULL, NULL, 'Disabled', '2023-08-02 17:42:08', '2023-08-02 18:01:47', '2023-08-02 18:01:47'),
(8, 'ss', 'ss@ss.com', '$2y$10$8ivh1xGpVX8FtCSteTDS8eLemvYqZBMzuU7elOwr3k6VTeOOlk4hS', '0596969696', NULL, NULL, NULL, 'Enabled', '2023-08-02 17:43:41', '2023-08-02 17:59:34', '2023-08-02 17:59:34'),
(9, 'sss', 's@s', '$2y$10$er3eLROF0hrIgpe3oko0xeM0zJ5XJorLdApv5fGa35fqSrwn6O60m', '0596969696', NULL, NULL, NULL, 'Enabled', '2023-08-02 17:47:09', '2023-08-02 17:59:34', '2023-08-02 17:59:34'),
(10, 'dd', 'bb@bb.com', '$2y$10$rdf2K9mZmhKEfBFYwaoI4.2LaoReTJ/G/d9K4wrddiQ8wsO9VcQ4q', '555559999999', NULL, '60182.jpg', NULL, 'Disabled', '2023-08-02 17:54:44', '2023-08-02 17:58:18', NULL),
(11, 'Salem Ahmed', 'salem@gmail.com', '$2y$10$Tw/.JtWtzKXgU74KmWo/AuV0aVnml7vcfMjtzFKfaerRZZELQYofy', '333', NULL, '72044.jpg', NULL, 'Enabled', '2023-08-02 17:59:20', '2023-08-02 18:08:57', NULL),
(12, 'mohammed', 'moh@gmail.com', '$2y$10$PL6NbNBM11Y.8iSLp.H1KectEw2l.urSPROrSuwC7Nx2hiea9PrlC', '444', NULL, NULL, NULL, 'Enabled', '2023-08-02 18:10:16', '2023-08-02 18:10:16', NULL),
(13, 'مازن السيد', 'mazan@admin.com', '$2y$10$HTgvSEqgDs9C3o7VUpXPgud6hQRCD5QrGIo3iXfTEJPwi8Nu.iQ06', '125412', 2, '98000.jpg', NULL, 'Disabled', '2023-08-03 14:39:58', '2023-08-04 14:13:37', NULL),
(14, 'محمد جهاد', 'mohJehad@admin.com', '$2y$10$J383lkYw6ZFgCWhoc75ANOgI82nO5770Pho6uLnrFh5ED5qSdou02', '123', 1, '21420.jpg', NULL, 'Enabled', '2023-08-03 18:17:56', '2023-08-05 07:20:37', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cars`
--

CREATE TABLE `cars` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Enabled',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cars`
--

INSERT INTO `cars` (`id`, `name`, `image`, `status`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'KIA', NULL, 'Enabled', '2023-06-29 16:32:12', '2023-06-29 16:32:12', NULL),
(2, 'Hundai', NULL, 'Enabled', '2023-06-29 16:32:12', '2023-07-29 09:36:18', NULL),
(3, 'Fiat', NULL, 'Enabled', '2023-06-29 16:32:12', '2023-07-29 09:36:18', NULL),
(4, 'BMW', NULL, 'Enabled', '2023-06-29 16:32:12', '2023-07-29 09:34:27', NULL),
(5, 'Mercedes', NULL, 'Enabled', '2023-06-29 16:32:12', '2023-07-29 09:45:02', NULL),
(6, 'Test', NULL, 'Enabled', '2023-07-29 09:55:55', '2023-07-29 09:55:55', NULL),
(7, 'Test2', NULL, 'Disabled', '2023-07-29 10:18:14', '2023-07-29 10:28:53', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `car_categories`
--

CREATE TABLE `car_categories` (
  `id` bigint UNSIGNED NOT NULL,
  `car_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT 'Enabled',
  `number_of_passengers` int NOT NULL DEFAULT '5',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_categories`
--

INSERT INTO `car_categories` (`id`, `car_id`, `name`, `image`, `status`, `number_of_passengers`, `created_at`, `updated_at`, `deleted_at`) VALUES
(3, 2, 'Elantra', 'Elantra.png', 'Enabled', 5, '2023-07-18 20:49:55', '2023-07-29 09:36:18', NULL),
(4, 2, 'Accent', 'Accent.jpg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-07-29 09:36:18', NULL),
(5, 3, 'Panda', 'Panda.jpg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-07-29 09:36:18', NULL),
(6, 3, 'Scodo', 'Scodo.jpeg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-07-29 09:36:18', NULL),
(9, 1, 'Sportage', 'Sportage.jpg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-07-29 11:39:40', NULL),
(10, 1, 'Cerato', 'Cerato.jpg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-07-28 22:00:00', NULL),
(11, 4, 'BMW M4', 'BMW M4.jpg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-01-15 22:00:00', NULL),
(12, 4, 'BMW X7', 'BMW X7.jpg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-01-16 11:40:30', NULL),
(13, 5, 'AMG GT', 'AMG GT.jpg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-07-30 07:27:10', NULL),
(14, 5, 'A-Class', 'a-classjpg.jpg', 'Enabled', 5, '2023-01-14 22:00:00', '2023-07-30 07:27:10', NULL),
(15, 1, 'Test', '61525.jpg', 'Enabled', 5, '2023-07-30 07:44:38', '2023-07-30 07:58:36', '2023-07-30 07:58:36'),
(16, 1, 'Test', '52457.jpg', 'Enabled', 5, '2023-07-30 07:45:26', '2023-07-30 07:58:36', '2023-07-30 07:58:36'),
(17, 2, 'Test', '52824.jpg', 'Disabled', 5, '2023-07-30 07:45:51', '2023-07-30 07:58:36', '2023-07-30 07:58:36'),
(18, 2, 'sd', '16677.jpg', 'Enabled', 5, '2023-07-30 07:46:55', '2023-07-30 07:58:36', '2023-07-30 07:58:36'),
(19, 3, 'ddd', '75183.jpg', 'Enabled', 5, '2023-07-30 07:48:12', '2023-07-30 07:58:36', '2023-07-30 07:58:36'),
(20, 2, 'mohammed', '20882.jpg', 'Enabled', 5, '2023-07-30 07:54:03', '2023-07-30 07:58:36', '2023-07-30 07:58:36'),
(21, 1, 'morad', '60243.jpg', 'Disabled', 5, '2023-07-30 07:54:27', '2023-07-30 07:58:36', '2023-07-30 07:58:36'),
(22, 1, 'Test', '43581.jpg', 'Enabled', 5, '2023-07-30 09:12:51', '2023-07-30 09:40:49', '2023-07-30 09:40:49'),
(23, 2, 'sdsds', '76262.jpg', 'Disabled', 5, '2023-07-30 09:14:33', '2023-07-30 09:40:49', '2023-07-30 09:40:49'),
(24, 1, 'ddd', '83374.jpg', 'Enabled', 5, '2023-07-30 09:26:33', '2023-07-30 09:40:49', '2023-07-30 09:40:49'),
(25, 2, 'mohammed', '90620.jpg', 'Disabled', 5, '2023-07-30 09:28:01', '2023-07-30 09:28:01', NULL),
(26, 1, 'Test', '79129.jpg', 'Enabled', 5, '2023-07-30 09:37:59', '2023-07-30 10:54:46', NULL),
(27, 4, 'Testccc', '86245.jpg', 'Enabled', 5, '2023-07-30 10:47:24', '2023-07-30 10:48:13', '2023-07-30 10:48:13'),
(28, 1, 'csc', '25838.jpg', 'Disabled', 5, '2023-07-30 10:54:22', '2023-07-30 10:54:22', NULL),
(29, 2, 'Test1201', '61477.jpeg', 'Enabled', 5, '2023-07-30 11:00:29', '2023-07-30 11:00:29', NULL),
(30, 1, 'mohammed77', '14032.jpg', 'Enabled', 5, '2023-07-30 11:02:03', '2023-07-30 11:02:03', NULL),
(31, 1, 'morad', '26487.jpeg', 'Enabled', 5, '2023-07-30 11:06:10', '2023-07-30 11:06:10', NULL),
(32, 1, 'mohammed', '12913.jpeg', 'Enabled', 5, '2023-07-30 11:07:44', '2023-07-30 11:07:54', '2023-07-30 11:07:54'),
(33, 2, 'cvbbb', '21588.jpeg', 'Enabled', 5, '2023-07-30 11:11:44', '2023-07-30 11:11:44', NULL),
(34, 1, 'sd', '40493.png', 'Enabled', 5, '2023-07-30 11:13:38', '2023-07-30 11:13:38', NULL),
(35, 1, 'mohammed', '26138.jpg', 'Enabled', 5, '2023-07-30 11:15:11', '2023-07-30 11:15:11', NULL),
(36, 1, 'admin', '61531.jpg', 'Enabled', 5, '2023-07-30 11:16:13', '2023-07-30 11:23:16', NULL),
(37, 2, '55mohammed', '17513.jpeg', 'Disabled', 5, '2023-07-30 11:28:34', '2023-07-30 11:30:52', NULL),
(38, 1, 'Test', '63615.jpg', 'Enabled', 5, '2023-07-30 16:37:20', '2023-08-01 10:38:01', NULL),
(39, 1, 'Test test', '78267.jpg', 'Enabled', 7, '2023-08-26 13:42:25', '2023-08-26 13:43:01', NULL),
(40, 1, 'ddd', '88036.jpg', 'Enabled', 5, '2023-08-26 13:45:50', '2023-08-26 13:45:50', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `car_offices`
--

CREATE TABLE `car_offices` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `owner_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `license_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `license_expire` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_lon` double(10,6) DEFAULT NULL,
  `location_lat` double(10,6) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `car_offices`
--

INSERT INTO `car_offices` (`id`, `name`, `email`, `password`, `phone`, `mobile`, `address`, `logo`, `owner_name`, `license_image`, `license_expire`, `status`, `location_lon`, `location_lat`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'mohammed', 'marcos65@example.net', '$2y$10$tMsjFjelMwpipfs72emYKumo1UE19sCp.GLPab.mqBStCw7SBg6US', '123456789', '123456789', 'adad', '62782.jpg', 'aaaa', '82725.jpg', '2023-01-01', 'Enabled', 150.951617, -34.399266, '2023-06-26 14:50:21', '2023-07-31 06:43:54', '2023-07-31 06:43:54'),
(3, 'ةة', 'mm@example.net', '$2y$10$WQ4z/5miEPXa0Dz3IH5TPe3hno6pzLgHCgMoGccg2kuSEo0c6JuGq', '123654789', '123456789', 'erer', NULL, 'erer', NULL, '20-10-23023', NULL, NULL, NULL, '2023-06-26 16:32:17', '2023-07-31 06:38:36', NULL),
(4, 'Al Shariqa', 'mm5@example.net', '$2y$10$DGMjSQxFhydxmdbHnDCaXOBZ9TlCHqr7PjwKNdDwwob709JsW9PNK', '123456789', '123456789', 'dubai', NULL, 'Ali Ali', NULL, '20-10-2023', NULL, NULL, NULL, '2023-06-27 12:02:06', '2023-07-31 06:39:04', NULL),
(5, 'Al Shariqa', 'mm9@example.net', '$2y$10$3sRE2GGztGQoTsPZTgZk9.0LgJVW4L6Wf2YNnZcu/Km4u4hYS76IC', '123456789', '123456789', 'dubai', NULL, 'Ali Ali', NULL, '20-10-2023', NULL, NULL, NULL, '2023-06-27 12:02:23', '2023-07-31 06:40:29', NULL),
(6, 'Al Shariqa', 'mm900@example.net', '$2y$10$2Y5YXn6/93lnx7UtHXrC6.glBn1N/eXgVJlCuHyQS.lAjxm2V5102', '123456789', '123456789', 'dubai', NULL, 'Ali Ali', NULL, '20-10-2023', NULL, NULL, NULL, '2023-06-27 12:05:28', '2023-07-31 06:41:23', NULL),
(7, 'Al Shariqa', 'mm9003@example.net', '$2y$10$JhPHmklzz8zXEcNWMD3BvOMqBBcYnox/61k3gbXHJP/lP5OmvwVc6', '123456789', '123456789', 'dubai', NULL, 'Ali Ali', NULL, '20-10-2023', NULL, NULL, NULL, '2023-06-27 12:05:57', '2023-06-27 12:05:57', NULL),
(8, 'Al Shariqa', 'mmd9003@example.net', '$2y$10$ie2h.4c1lTRem94/hreRI.Gar432YSxgfuXc2.EIyMr.byLMvWZPi', '123456789', '123456789', 'dubai', NULL, 'Ali Ali', NULL, '20-10-2023', NULL, NULL, NULL, '2023-06-27 12:06:36', '2023-06-27 12:06:36', NULL),
(9, 'Al Shariqa', 'mmd90d03@example.net', '$2y$10$SYdoW2p03HkaNOQK30ns3udNzj4uMrHu2CpQLW5Bd7aBj5xLxQtme', '123456789', '123456789', 'dubai', '50412.jpg', 'Ali Ali', '43419.jpg', '20-10-2023', NULL, NULL, NULL, '2023-06-27 12:07:42', '2023-06-27 12:07:42', NULL),
(10, 'Al Shariqa', 'mmd90dd03@example.net', '$2y$10$jJhbjZmqgX3/oW5gqq9xYOs.v5z6riLGUBIpqJzqvZc0KoHkH1uG.', '123456789', '123456789', 'dubai', '24823.jpg', 'Ali Ali', '11705.jpg', '20-10-2023', NULL, NULL, NULL, '2023-06-27 12:08:27', '2023-06-27 12:08:27', NULL),
(11, 'qqq', 'mffm@example.net', '$2y$10$cRjK/Q3amqN.OyZ/TMl8Zus2i9be0QHBt0/Qh6VI/vcUiSzTWosIu', '123456789', '123456789', 'sdfs', '83630.jpg', 'sdsd', '50689.jpg', '10-01-2023', 'Disabled', NULL, NULL, '2023-06-29 15:58:02', '2023-06-29 15:58:03', NULL),
(12, 'qqq', 'mffm3@example.net', '$2y$10$ttEpXZ7RQOlcvxM/wvnd2uUjy.XajXjoUnM1nJV3kgYUOaOW9bbWK', '123456789', '123456789', 'sdfs', '22623.jpg', 'sdsd', '89206.jpg', '10-01-2023', 'Disabled', NULL, NULL, '2023-06-29 15:58:24', '2023-06-29 15:58:24', NULL),
(13, 'qqq', 'mffm43@example.net', '$2y$10$KPNrQZqmsPImAsYb.ZYY..paCtFrMwkO9/bfqH09LTsdrkEdmasOa', '123456789', '123456789', 'sdfs', '97801.jpg', 'sdsd', '93909.jpg', '10-01-2023', 'Disabled', NULL, NULL, '2023-06-29 16:01:03', '2023-06-29 16:01:03', NULL),
(14, 'dd', 'msdsm@example.net', '$2y$10$KYHKbrO1T4fYWvM2e3PKqeJIofLw7C5vpVRAHpxCzymksil2UYrry', '123456987', '369852147', 'fff', '92541.jpg', 'fff', '34375.jpg', '20-10-2303', 'Disabled', NULL, NULL, '2023-06-29 16:02:27', '2023-06-29 16:02:27', NULL),
(15, 'dd', 'msdsem@example.net', '$2y$10$z2IueQNOFcFNvSijmjZ.6e7hfbNkht9QtdHvvU/nDKAHQ1xlt.7Ha', '123456987', '369852147', 'fff', '40597.jpg', 'fff', '87957.jpg', '20-10-2303', 'Disabled', NULL, NULL, '2023-06-29 16:02:50', '2023-06-29 16:02:51', NULL),
(16, 'rr', 'mreos65@example.net', '$2y$10$e5BuYTTxR.0.3Aal.g24VuaZz4n0.wZPDUz13zKe8Z2HXommqlnCi', '2323232323', '2323', '23232', '49776.jpg', 'fff', '48852.jpg', '2023-07-26', 'Disabled', NULL, NULL, '2023-07-03 18:13:13', '2023-07-03 18:13:13', NULL),
(17, 'rr', 'mrep65@example.net', '$2y$10$jKYJcPyX/u2ra3epFbATSuRaRRMZ6JR4mvidKgzq/6BIMBVOb0Pjm', '2323232323', '2323', '23232', '94411.jpg', 'fff', '72335.jpg', '2023-07-26', 'Disabled', NULL, NULL, '2023-07-03 18:13:28', '2023-07-03 18:13:28', NULL),
(18, 'rr', 'mre111p65@example.net', '$2y$10$Vr/TBxyVxpFzheNyqMf3Muz7WY12wNw0F/S/6ai96KjTWO68jj7EK', '2323232323', '2323', '23232', '22834.jpg', 'fff', '68851.jpg', '2023-07-26', 'Disabled', NULL, NULL, '2023-07-03 18:13:41', '2023-07-03 18:13:41', NULL),
(19, 'asas', 'dddtt@example.net', '$2y$10$ZPpg0xGCXQw.WZbGxAo.e.OvQ9ZQ2jW5JgQqWRQEwJ7ZSDiPCSWXK', '543545454', '45454545454', '4545454', '88120.jpg', '4545', '39676.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-03 18:15:22', '2023-07-03 18:15:22', NULL),
(20, 'asas', 'd5ddtt@example.net', '$2y$10$2/Lh5sMrMhxMPk0012lVfeMeRxkLXa0youYkJF/WbG6EdvG.npDOq', '543545454', '45454545454', '4545454', '42866.jpg', '4545', '95490.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-03 18:15:39', '2023-07-03 18:15:39', NULL),
(21, 'asas', 'd54ddtt@example.net', '$2y$10$6lyV2tGyJpbF42hz/J/njO0vSo5WOiVsoJjaPlDQpO6GJ3blTwzCW', '543545454', '45454545454', '4545454', '61839.jpg', '4545', '25852.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-03 18:15:48', '2023-07-03 18:15:48', NULL),
(22, 'asas', 'd44454ddtt@example.net', '$2y$10$1mo89/1N4cF5N8YM7uICBeMazfWdK5.R3cnCsStVRUoUrkLLJnKI.', '543545454', '45454545454', '4545454', '35119.jpg', '4545', '57356.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-03 18:15:59', '2023-07-03 18:15:59', NULL),
(23, 'asas', 'd444594ddtt@example.net', '$2y$10$7DfRu2oHbHMCLEt69AM2ue0sg175fAUokpfEThsZDWHGSGEHhr4la', '543545454', '45454545454', '4545454', '39556.jpg', '4545', '75759.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-03 18:17:59', '2023-07-03 18:17:59', NULL),
(24, 'sd', '2ddd@example.net', '$2y$10$2r817O5REekGdg31lo/LCOCNcH5h8sjT.3Ws/sgWVYe8FljbCVKK6', '33232', '2323', '3232', '88261.jpg', '23', '90257.jpg', '2023-07-03', 'Disabled', NULL, NULL, '2023-07-03 18:19:24', '2023-07-03 18:19:24', NULL),
(25, 'sd', '2ddrd@example.net', '$2y$10$W8YbXJGP8/bVOYn9b2wtN.KrDAoSE2pyGsqgrZrbvbeacb00WTT0S', '33232', '2323', '3232', '51508.jpg', '23', '16555.jpg', '2023-07-03', 'Disabled', NULL, NULL, '2023-07-03 18:20:32', '2023-07-03 18:20:32', NULL),
(26, 'dd', 'sdsds@example.net', '$2y$10$cT8t8fH1f2WRmDBKqmcr5eEfnXJ41GpAQglkY7l4ckkrD5mBPkDb6', '23', '23', '23', '18014.jpg', 'sds', '71404.jpg', '2023-07-24', 'Disabled', NULL, NULL, '2023-07-03 18:23:14', '2023-07-03 18:23:14', NULL),
(27, 'dd', 'sdsdsd@example.net', '$2y$10$3nfUVPI3/GzeFijfuwE0HOqeLkhGfgPQVf7yJqmYX5GnX7ywZtczm', '23', '23', '23', '43186.jpg', 'sds', '80243.jpg', '2023-07-24', 'Disabled', NULL, NULL, '2023-07-03 18:23:27', '2023-07-03 18:23:27', NULL),
(28, 'dd', 'sdsdssd@example.net', '$2y$10$/v0X5w9inHPGsNsYQwiqcucj4pZubvygDOoIgPDuzkEPufJL4piBi', '23', '23', '23', '53225.jpg', 'sds', '79513.jpg', '2023-07-24', 'Disabled', NULL, NULL, '2023-07-03 18:24:18', '2023-07-03 18:24:18', NULL),
(29, 'qsd', 'ssawqqw@example.net', '$2y$10$Pxe8NqIU0dqMmDtAqOtexe6ZUWY9qK3aorqb98cRAXQ3bKjQCe9UG', '222', '22', '22', '74791.jpg', 'sdfs', '27526.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-03 18:25:36', '2023-07-03 18:25:36', NULL),
(30, 'sds', 'dsdsdsds@example.net', '$2y$10$NG2wn/A/HYzbejhT//XQx.ViQxx4xrR7OqvvWWGSapTDll9X0LI6O', '3333', '333', '232fc', '36234.jpg', 'svr3', '19751.jpg', '2023-07-10', 'Disabled', NULL, NULL, '2023-07-03 18:27:25', '2023-07-03 18:27:25', NULL),
(31, 'asd', 'ssa@example.net', '$2y$10$CAR9w4T86nEWBMIalAfSCOmBTMu6YAgXZd.096sIOJgOxt5pNL.mG', '33', '33', 'czsd', '19194.jpg', 'swds', '85269.jpg', '2023-07-11', 'Disabled', NULL, NULL, '2023-07-03 18:29:55', '2023-07-03 18:29:55', NULL),
(32, 'ed', 'ddddddd@example.net', '$2y$10$iC9795SXnIJFRomgO6525utExJt.ZelYWAPgT6x7OVB3z8iRNiDbm', '3', '3', 'sdfs', '37277.jpg', 'sdfsdf', '39314.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-03 18:31:42', '2023-07-03 18:31:42', NULL),
(33, 'bb bb', 'mafd@example.net', '$2y$10$o6HK7koy...quAe7Rnt.0eL1D7gmWWRjX5ToMx.PBvFQvMBPSPZj6', '023145698', '053214523', 'sss', '56307.jpg', 'sss', '94819.jpg', '2023-07-09', 'Disabled', NULL, NULL, '2023-07-09 04:44:21', '2023-07-09 04:44:21', NULL),
(34, 'ss', 'marcossss@example.net', '$2y$10$Fd6FWhn/aJXLbJ2HuDuPyefk/OdQYBXaS.MNNMmERK58Dhw9fuY8S', '0123564', '5151', 'ss', '24990.jpg', 'ss', '71018.jpg', '2023-07-12', 'Disabled', NULL, NULL, '2023-07-09 04:47:28', '2023-07-09 04:47:28', NULL),
(35, 'ss', 'marcosssss@example.net', '$2y$10$kjTBSAPFt8oQaZ3GTeOcN.bnGlUHg9gBaDUYy5KvOeyH9S04wjeRa', '0123564', '5151', 'ss', '73208.jpg', 'ss', '21995.jpg', '2023-07-12', 'Disabled', NULL, NULL, '2023-07-09 04:54:18', '2023-07-09 04:54:18', NULL),
(36, 'dd', 'marcosd5@example.net', '$2y$10$MITfAE7sE.MLAAhZgltI8eUvO7ELrOUOFbZY9tSVWsyoz6bEx0z12', '232', '232', 'fdgv', '84027.jpg', 'xd', '27788.jpg', '2023-07-10', 'Disabled', NULL, NULL, '2023-07-09 04:55:14', '2023-07-09 04:55:14', NULL),
(37, 'dd', 'marcosd54@example.net', '$2y$10$PEbMlV1wSl2nCXJz6XLzr.GM.j24wViqCVeX1r1yO0oakD6E/jHN.', '232', '232', 'fdgv', '77212.jpg', 'xd', '98279.jpg', '2023-07-10', 'Disabled', NULL, NULL, '2023-07-09 04:55:30', '2023-07-09 04:55:30', NULL),
(38, 'dd', 'marcosd549@example.net', '$2y$10$1XHMMJOwBhNotlJMZp5dfOrsAs5zs.7mjux7cK4p4Cj1qG1yl8mA2', '232', '232', 'fdgv', '44958.jpg', 'xd', '18193.jpg', '2023-07-10', 'Disabled', NULL, NULL, '2023-07-09 04:59:26', '2023-07-09 04:59:26', NULL),
(39, 'dsdsdad', 'marcsaas65@example.net', '$2y$10$3RdDvYvkXLP2RSKnlhOiZeLeySN5Q0H61Ks32Pbxwur7i15Y9/sZK', '323232', '2323', 'csdc', '57577.jpg', 'sdcsd', '51647.jpg', '2023-07-19', 'Disabled', NULL, NULL, '2023-07-09 05:00:32', '2023-07-09 05:00:32', NULL),
(40, 'ssss', 'masasasa5@example.net', '$2y$10$7t9DcmYloGrhoGFxF5qpWekdlAXyzKUDOS8V5JQ3In3O2g/ZgtS2a', '21', '221', 'sdsd', '75705.jpg', 'sds', '65458.jpg', '2023-07-12', 'Disabled', NULL, NULL, '2023-07-09 05:02:03', '2023-07-09 05:02:03', NULL),
(41, 'ssss', 'msasasasa5@example.net', '$2y$10$XGj1NxJwSjqK.BA6lpEadu/IAQML0RP24FqbTgvc7fnhlrFp.mOee', '21', '221', 'sdsd', '67872.jpg', 'sds', '65935.jpg', '2023-07-12', 'Disabled', NULL, NULL, '2023-07-09 05:06:58', '2023-07-09 05:06:58', NULL),
(42, 'asa', 'marasa5@example.net', '$2y$10$gW.Hezir0aA8VQCiRdmE2uwMPsDOkv/d7RHVGVfToRHUcGdlgyQoC', '23', '23', 'z', '60929.jpg', 'sd', '72924.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-09 05:07:44', '2023-07-09 05:07:44', NULL),
(43, 'ff', 'mdfdfs65@example.net', '$2y$10$w50JR7oOQloe/wcxa1mu7elcjHOyk5y5QCCwrZtAgeBd2FaWsBdNO', '34', '34', 'bv', '26660.jpg', 'vbv', '41744.jpg', '2023-07-10', 'Disabled', NULL, NULL, '2023-07-09 05:15:05', '2023-07-09 05:15:05', NULL),
(44, 'sdfsf', 'mffffs65@example.net', '$2y$10$/Iax.3YeNFI/yrVV.pjQv.cvVE4e1WY935Vk1IuCivy/ljDE5vLRq', '33', '444', 'sd', '15351.jpg', 'sds', '94639.jpg', '2023-06-28', 'Disabled', NULL, NULL, '2023-07-09 05:18:32', '2023-07-09 05:18:32', NULL),
(45, 'df', 'marsdews65@example.net', '$2y$10$bU6NLMaoof0c5gE7Ep6ktO4bfly1Vk28/mOoGjt1GEeKhGNAved3e', '33', '33', 'dfd', '49670.jpg', 'xcx', '11783.jpg', '2023-07-05', 'Disabled', NULL, NULL, '2023-07-09 05:31:16', '2023-07-09 05:31:16', NULL),
(46, 'asd', 'aaaa65@example.net', '$2y$10$dahtosywzNLE4SvDuN1Pc.yfPdsW1CC/8/dP47.u6Axp66SYFDBD2', '222', '222', 'sdfsf', '74340.jpg', 'sdfsdf', '46695.jpg', '2023-07-04', 'Disabled', NULL, NULL, '2023-07-09 05:32:43', '2023-07-09 05:32:43', NULL),
(47, 'ere', 'merer65@example.net', '$2y$10$zZxcCLmnVsYOx03IkJ3y1eYsBh37B2MDnqtfmoSfPXWJsp27njB.6', '23', '23', 'cv', '63246.jpg', 'df', '32852.jpg', '2023-07-18', 'Disabled', NULL, NULL, '2023-07-09 05:36:54', '2023-07-09 05:36:54', NULL),
(48, 'ere', 'merer6599@example.net', '$2y$10$h0KzndxmABwDkGmF1U05LuZS/OGOnD24VkeGxHORofcbiLdxzHHlG', '23', '23', 'cv', '81402.jpg', 'df', '79335.jpg', '2023-07-18', 'Disabled', NULL, NULL, '2023-07-09 05:37:13', '2023-07-09 05:37:14', NULL),
(49, 'ff', 'ffarcos65@example.net', '$2y$10$qIALxzx3CbIfQBFPeOkaXuJUSD5sa0NJ7mk5jPIqmyX8ptyRGOcCq', '33', '23', '23', '35603.jpg', '23', '34660.jpg', '2023-07-11', 'Disabled', NULL, NULL, '2023-07-09 05:48:09', '2023-07-09 05:48:09', NULL),
(50, 'ss', 'marss5@example.net', '$2y$10$chWVV4ItRxyykXxympfOYuSrhhyeeioty0UVA.kzcgF/01PAo98mC', '23', '23', 'xdsd', '80562.jpg', 'as', '58850.jpg', '2023-06-27', 'Disabled', NULL, NULL, '2023-07-09 05:48:56', '2023-07-09 05:48:56', NULL),
(51, 'asas', 'asasa@example.net', '$2y$10$hr1Due7j28q645Ov1y9VuuHZqveCrw0trtMB9Bkr9yPeWzLCvTDgW', '23', '23', 'zdx', '47262.jpg', 'sd', '97991.jpg', '2023-07-03', 'Disabled', NULL, NULL, '2023-07-09 05:51:26', '2023-07-09 05:51:26', NULL),
(52, 'ff', 'mdw65@example.net', '$2y$10$RUPwtjRwfEMvHCBXsZ98yura/BYG2kmTMpCea4qa23CIBv4GRfFqW', '332', '2323', 'dsd', '84464.jpg', 'sds', '20755.jpg', '2023-07-24', 'Disabled', NULL, NULL, '2023-07-09 11:08:19', '2023-07-09 11:08:20', NULL),
(53, 'we', 'marsdsd5@example.net', '$2y$10$gcEZfcjvGPHPZ0CNT0iOMOMLek0GH11SCDlILvyNKIgWblXMb2YWy', '33', '33', '33', '37712.jpg', '33', '32725.jpg', '2023-07-03', 'Disabled', NULL, NULL, '2023-07-09 11:09:39', '2023-07-09 11:09:39', NULL),
(54, 're', 'marere5@example.net', '$2y$10$YcpliF7VGYvxSbqdk74rWe7Cm7A9kouo25pApUTMT2rwCjKK52cNW', '3232', '3232', '3232', '43105.jpg', '3232', '91543.jpg', '2023-07-25', 'Disabled', NULL, NULL, '2023-07-09 11:10:29', '2023-07-09 11:10:29', NULL),
(55, 'sd', 'msdsdcos65@example.net', '$2y$10$AQn6bTvdiSkmr1lNkYla.eQJ96n.wPXTlqqzcbIFifS5cRkoJEyym', '23', '23', 'zdc', '48259.jpg', 'zdf', '85190.jpg', '2023-07-19', 'Disabled', NULL, NULL, '2023-07-09 11:13:17', '2023-07-09 11:13:17', NULL),
(56, 'sd', 'msdsd65@example.net', '$2y$10$bPVPIophJl5Wx8kcd1o7UuwI6O04xWju6vrGCGXxVT8gYVicfgRBi', '33', '33', 'sdf', '41144.jpg', 'sdf', '39702.jpg', '2023-07-03', 'Disabled', NULL, NULL, '2023-07-09 11:14:30', '2023-07-09 11:14:30', NULL),
(57, 'gg', 'ggg@example.net', '$2y$10$Vt1WYlM1t9rMp2/CHEAM/uLG8s0PtHzMQqSbejGNWuOM1bBgHI1WC', '33333', '222', 'sdf', '79192.jpg', 'sdf', '26846.jpg', '2023-07-10', 'Enabled', NULL, NULL, '2023-07-09 11:23:56', '2023-07-09 11:23:57', NULL),
(58, 'fff', 'vdfdf@example.net', '$2y$10$BjpQpoZpYyc/Nk.NV1iKbecuDiDjcBbAKpOXS7fZfofvynZ0O9dpS', '44', '44', 'dd', '29878.jpg', 'dd', '30061.jpg', '2023-06-28', 'Enabled', NULL, NULL, '2023-07-09 11:31:36', '2023-07-09 11:31:36', NULL),
(59, 'wwwwwwwww', 'dfd65@example.net', '$2y$10$rh480n70WCyMpoCqT160QeQW/qIQslC.BE27I7l1lPiDihuoN59mi', '33', '33', 'cdd', '81293.jpg', 'dd', '44402.jpg', '2023-07-26', 'Enabled', NULL, NULL, '2023-07-09 11:32:54', '2023-07-09 11:32:54', NULL),
(60, 'dd', 'd65@example.net', '$2y$10$6r1ISmeT0Hw2duFL5BPoyu2QhtWujGfOJ8SANnGgfgz831.hbYJRu', '33', '33', 'df', '73852.jpg', 'df', '83048.jpg', '2023-07-25', 'Enabled', NULL, NULL, '2023-07-09 11:33:56', '2023-07-09 11:33:56', NULL),
(61, 'aa', 'maa5@example.net', '$2y$10$3GLo87EDtyQplFVkNoV/e.eSVKUsSJpbCG.ZteW7i9YxF.BM25oU2', '33', '33', 'fddsa', '71777.jpg', 'asdf', '98292.jpg', '2023-07-18', 'Enabled', NULL, NULL, '2023-07-09 11:34:50', '2023-07-09 11:34:50', NULL),
(62, 'ss', 'marcuu5@example.net', '$2y$10$U1xYEU24h0yvZwMLrdjy2uyNDCqufNHzZLbt29URXctUcsWqfaF26', '33', '33', 'xcb', '82990.jpg', 'af', '18769.jpg', '2023-07-18', 'Enabled', NULL, NULL, '2023-07-09 11:45:41', '2023-07-09 11:45:41', NULL),
(63, 'ss', 'msarcuu5@example.net', '$2y$10$DQZA4vFdcx9KM8Rn7ZAZCelLHYAXlJh40oE7c0FpR164iyrPxFnp6', '33', '33', 'xcb', '23482.jpg', 'af', '64571.jpg', '2023-07-18', 'Enabled', NULL, NULL, '2023-07-09 11:52:39', '2023-07-09 11:52:39', NULL),
(64, 'ss', 'msarwcuu5@example.net', '$2y$10$sdvh7Af24wpyLhP/Er2OX.jQG4EPnJG15t1otfodB29xLC4wpYIxO', '33', '33', 'xcb', '40795.jpg', 'af', '80121.jpg', '2023-07-18', 'Enabled', NULL, NULL, '2023-07-09 11:53:32', '2023-07-09 11:53:33', NULL),
(65, 'sd', 'sdrcos65@example.net', '$2y$10$6qk3/YCfltt45U7nfOp.fO6bkEGAuIkRfnocv.T3MoSsXl7WAmX1m', '22', '22', 'dc', '89114.jpg', 'ads', '39237.jpg', '2023-06-27', 'Enabled', NULL, NULL, '2023-07-09 11:55:34', '2023-07-09 11:55:34', NULL),
(66, 'sd', 'sdrcosrr65@example.net', '$2y$10$dSZglFkYratUXtWJjo9MYO4wHGGlBBui/qAsoQAD3AOd8jvIykIqS', '22', '22', 'dc', '90247.jpg', 'ads', '80820.jpg', '2023-06-27', 'Enabled', NULL, NULL, '2023-07-09 11:56:54', '2023-07-09 11:56:54', NULL),
(67, 'ss', 'sssarcos65@example.net', '$2y$10$oP1u/f9XbCIyKv3VTaRg4uuLVpdnYYX6XWWUr/7RXqjaWrY/4Ryym', '23', '23', 'sd', '92796.jpg', 'sd', '51276.jpg', '2023-07-02', 'Enabled', NULL, NULL, '2023-07-09 11:57:43', '2023-07-09 11:57:44', NULL),
(68, 'sdsd', 'msdsds65@example.net', '$2y$10$iiRoxJa8u/9taqCKnpcQm.qBjBSMKKS9METsO4BVeB9SViaLJCf3q', '32', '32', '23', '92401.jpg', 'sd', '71810.jpg', '2023-07-18', 'Enabled', NULL, NULL, '2023-07-09 12:00:00', '2023-07-09 12:00:00', NULL),
(69, 'sdsd', 'msdssssds65@example.net', '$2y$10$whm3.QWSCM4Q/bQFOotW5uYktDqlD2pJduiyWNEpiUndzYbCOU5Ka', '32', '32', '23', '65892.jpg', 'sd', '35559.jpg', '2023-07-18', 'Enabled', NULL, NULL, '2023-07-09 12:04:14', '2023-07-09 12:04:14', NULL),
(70, 'sdsd', 'msdssssdss65@example.net', '$2y$10$jarTdZ0fOMsjGZBzM.uakelOcV5LQR4rw8uGcLWb/FY3McPileFF6', '32', '32', '23', '75063.jpg', 'sd', '36846.jpg', '2023-07-18', 'Enabled', NULL, NULL, '2023-07-09 12:08:28', '2023-07-09 12:08:28', NULL),
(71, 'asasas', 'marcous65@example.net', '$2y$10$H.aMUE0w6YyqbDIBDzOJ1eoIV0JmGUJpnJDr.wOuN5yj8uST69mMi', '22', '22', 'as', '11907.jpg', 'as', '32680.jpg', '2023-07-26', 'Enabled', NULL, NULL, '2023-07-09 12:09:11', '2023-07-09 12:09:11', NULL),
(72, 'sd', 'sdsdsdw5@example.net', '$2y$10$nupTQnbfvHQ9BQ2wADclN.5qQ7VjsPCgIiQvz2gkOGRvGu4BAHUvu', '32', '233', '23fe', '74720.jpg', 'sadf', '72554.jpg', '2023-07-03', 'Enabled', NULL, NULL, '2023-07-09 12:12:28', '2023-07-09 12:12:28', NULL),
(73, 'df', 'ooo@example.net', '$2y$10$u.B.JUTNWqtzNp9p7IJ0U.Dt4iNi0r5FzW7IjtnTDnw0rdT00bKbW', '3', '3', 's', '40924.jpg', 's', '68401.jpg', '2023-07-04', 'Enabled', NULL, NULL, '2023-07-09 12:15:00', '2023-07-09 12:15:00', NULL),
(74, 'ss', 'mayy65@example.net', '$2y$10$Sh8FJTG8v68jP35rLiFN0OBsgPFZ9X9FmsutGXcX03Ptveh5S2LAq', '3', '3', 'ff', '95685.jpg', '3f', '28526.jpg', '33', 'Enabled', NULL, NULL, '2023-07-09 12:20:13', '2023-07-09 12:20:13', NULL),
(75, 'ww ww', 'wwbb@example.net', '$2y$10$.JRuqV.ksSAnhZZFD7NqVu1EbhjjcZR57L.MlJB64w9U4fNjLEMoS', '123', '123', 'ww', '83506.jpg', 'ww', '20037.jpg', '20120', 'Enabled', NULL, NULL, '2023-07-09 12:22:24', '2023-07-09 12:22:24', NULL),
(76, 'Ali Osama', 'mali@example.net', '$2y$10$dwpPa0GyCmZMJm.xM5FVN.D8BpEDHW6VboC4GVwvFsjB65HuzF4Vy', '234', '321', 'sds', NULL, 'sdds', NULL, '32323', 'Enabled', NULL, NULL, '2023-07-09 12:50:38', '2023-07-09 12:50:38', NULL),
(77, 'bbb', 'ppp@example.net', '$2y$10$RYordWEi7VZKiX27IiiIOOj9i9MAWgzHOotGKButH82JKiq5U8IP.', '44', '22', '44', NULL, 'dddd', NULL, '2023-07-24', 'Enabled', NULL, NULL, '2023-07-09 12:57:30', '2023-07-09 12:57:30', NULL),
(78, 'Al Rehab', 'al-rehab@gmail.net', '$2y$10$mbBKGgUC./Fc8RLkKbiXce62kVaojrBCd05OjeGfcn0jXcYAlurSO', '123', '123', 'Rafah', '72273.jpg', 'Omar Ahmed', NULL, '2023-07-19', 'Enabled', 149.567340, -34.415129, '2023-07-11 05:01:04', '2023-07-16 15:46:32', NULL),
(79, 'dd dd', 'al-rehab2@gmail.net', '$2y$10$QDVFn3o2PTKUwv5xVM6fauotuDZxly3rPdImSHqaCkdBMmwmtT2Y6', '12333', '123', 'aa', NULL, 'aa', NULL, '2023-07-26', 'Enabled', NULL, NULL, '2023-07-12 16:18:07', '2023-07-12 16:18:07', NULL),
(80, 'yy333', 'yyos65@example.net', '$2y$10$YZFNP3gpmDzU3/IIgDvOEe4Eodg2L1QSSo5tjrxWppIOY/TuWaEn.', '555555', '554', '55555555', '80145.jpg', '555555', '64371.jpg', '2023-07-20', 'Enabled', 150.517657, -34.464962, '2023-07-13 08:21:44', '2023-07-13 10:48:05', NULL),
(81, 'new test2023', 'marc595@example.net', '$2y$10$h7WHk6h5LGLzvpKKQHYMvukG9WaQvoRwtKHKF.qNLWSE8P2eF3OYa', '445', '445', 'test2', '42056.jpeg', 'test12', '66833.jpeg', '2023-07-15', 'Enabled', 140.578082, -140.406065, '2023-07-13 10:49:20', '2023-07-13 10:54:56', NULL),
(82, 'tt tt', 'mnnzz@example.net', '$2y$10$9gc9yqNsXm/YrHj1ZqFpcuXsfqu47LrJlYZm5JiPSOK9LWCM6Gqge', '4443', '3434', 'tt tt', '15805.jpg', 'trtr', '57756.png', '2023-07-27', 'Enabled', 150.138629, -34.397000, '2023-07-13 11:03:35', '2023-07-13 11:56:58', NULL),
(83, 'New Office', 'new-office@gmail.net', '$2y$10$kGKBWPcsoaLUO/xGev6OHeIuRetODcycdcf9XqlVMkfXeTvtRRcLm', '123', '123', 'gaza', '89896.jpg', 'Ali Mohammed', '96793.jpg', '2023-07-25', 'Enabled', NULL, NULL, '2023-07-16 05:48:48', '2023-07-16 05:48:48', NULL),
(84, 'Al Rehab', 'al-rehab6@gmail.net', '$2y$10$IRvy64PSvm.khvBQ2VSOu.NtjqvUCxSYS/O0ujcj/3q3MWqI0Eepy', '1254099', '4455099', 'fgfdg', '30333.jpg', 'fff000', '41869.jpg', '2023-10-02', 'Enabled', NULL, NULL, '2023-07-16 15:53:34', '2023-09-09 06:10:40', NULL),
(85, 'مازن موسى', 'al-rehab8@gmail.net', '$2y$10$Mgst6542oKcsX5M2.hbz/e0Fs.MxPOBs7Qdm1baczmP/jdZlBFPDC', '123', '0523145214', 'الوسطى', '53948.jpg', 'محمد جهاد', NULL, '2023-07-21', 'Enabled', NULL, NULL, '2023-07-22 05:44:49', '2023-07-22 05:44:49', NULL),
(86, 'ss', 'ss@gmail.com', '$2y$10$plie0y1lUvhuo0esT07bpOOzA33JSHQvSYcC2YjzYFYkSAaWEJhXe', '1254', '4455', 'fgfdg', '54215.jpg', 'fff', '35585.jpg', '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:02:25', '2023-07-22 11:02:25', NULL),
(87, 'ss', 'sas@gmail.com', '$2y$10$8OaZcA7wspPqLlwqH/R/Sev/pXDWyGlj0IzMFs7HWN4kwEaCpNl7q', '1254', '4455', 'fgfdg', '61838.jpg', 'fff', '98635.jpg', '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:05:33', '2023-07-22 11:05:33', NULL),
(88, 'ss', 'sasm@gmail.com', '$2y$10$Ccm2YqyyA.zFrkwHjXB6VubIkipLgyEBhf/dilFvo0ReNMqYWCtGC', '1254', '4455', 'fgfdg', '91705.jpg', 'fff', '54917.jpg', '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:07:37', '2023-07-22 11:07:37', NULL),
(89, 'ss', 'sasm2@gmail.com', '$2y$10$UN9X9owXghxx3MW1CdKkeucFpm8ZPPtpJKQ7kwLoRYLjKluJHL4LO', '1254', '4455', 'fgfdg', '18195.jpg', 'fff', '16762.jpg', '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:08:23', '2023-07-22 11:08:23', NULL),
(90, 'ss', 'sasm1@gmail.com', '$2y$10$R75ojcKldhPqPZ2yWZIu0efMCvzDNYX9Xe9SOSoN/QSwoFcPAWXXO', '1254', '4455', 'fgfdg', '64181.jpg', 'fff', NULL, '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:08:44', '2023-07-22 11:08:44', NULL),
(91, 'ss', 'sasm32@gmail.com', '$2y$10$mrd4EzjSteObX4XT4OscL.3e4QHFwYWco0vvtFHoSXtKNtLzC3X1q', '1254', '4455', 'fgfdg', '56215.jpg', 'fff', NULL, '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:09:24', '2023-07-22 11:09:24', NULL),
(92, 'ss', 'sasm72@gmail.com', '$2y$10$YGL5vbb8EJraqw/Y5IXLz.9IElvfNCdjxMCnPAax4Hf.TRkL2zfy6', '1254', '4455', 'fgfdg', '45562.jpg', 'fff', NULL, '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:10:15', '2023-07-22 11:10:15', NULL),
(93, 'ss', 'saim72@gmail.com', '$2y$10$Bhd1uV39eLpPVBN74s/s8.kPBbfh9zl5Gj6gfUf/8VZhf9slNMfHW', '1254', '4455', 'fgfdg', '18654.jpg', 'fff', NULL, '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:12:54', '2023-07-22 11:12:54', NULL),
(94, 'ss', 'saim725@gmail.com', '$2y$10$AM3fBqwuYrKO221/0lIxQe/KoU8QE9vg2.BClegTqhesX0q7UKT0C', '1254', '4455', 'fgfdg', '40861.jpg', 'fff', NULL, '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:14:21', '2023-07-22 11:14:21', NULL),
(95, 'Al Shams', 'yyy2023@gmail.com', '$2y$10$/MyFUJk/oLy4VStKUizx4eljNdFajahwgseYmi40vHqLZ6rn7cs8G', '2222', '3333', 'Gaza', '40725.jpg', 'Amro', NULL, '2024-10-31', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:14:56', '2023-08-02 06:38:33', NULL),
(96, 'ss', 'yyy1@gmail.com', '$2y$10$Yxh1CcxC8PHwT7nQIYS1MuazfYyNhwRevOBvZMBJ027acnIhmDFpu', '1254', '4455', 'fgfdg', '95719.jpg', 'fff', NULL, '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-22 11:25:02', '2023-07-31 07:27:20', '2023-07-31 07:27:20'),
(97, 'ss', 'yyy12@gmail.com', '$2y$10$7eYjr/EiWB02d5weyOmEF.zeeNmfUzxrNGQnBrwBm7FClPfl.tUmS', '1254', '4455', 'fgfdg', NULL, 'fff', NULL, '2023-10-02', 'Enabled', 112.200000, 11.100000, '2023-07-23 05:41:03', '2023-07-31 07:33:47', '2023-07-31 07:33:47'),
(98, 'Test', 'o1@gmail.com', '$2y$10$BjaDjXSI275SQ1vgcG3u9.gvyk3353oVWDREAwr1l2jXm9lTyykCe', '25021', '520120', 'ss', '23531.jpeg', 'sqer', NULL, '2023-08-02', 'Enabled', NULL, NULL, '2023-07-31 08:32:39', '2023-07-31 08:32:39', NULL),
(99, 'Test', 'o2@gmail.com', '$2y$10$t1PAPGI5QASQ1J7tWUFmeeGphXxpC3Jo13ZnPX3B90vY2pe6Wzmn6', '25021', '520120', 'ss', '29187.jpeg', 'sqer', NULL, '2023-08-02', 'Enabled', NULL, NULL, '2023-07-31 08:33:25', '2023-07-31 08:33:25', NULL),
(100, 'Fast', 'f1@gmail.com', '$2y$10$JqlAOM.p8/kifO2I7EzMHOpmE0X4fdyG4TJEL/VKtyLxZ9tcBj6bO', '212123', '2123', 'test', '38759.jpg', 'Khaled Ali', NULL, '2023-07-26', 'Enabled', NULL, NULL, '2023-07-31 08:36:49', '2023-07-31 08:36:49', NULL),
(101, 'ssww', 'w@w.com', '$2y$10$uF4KnlvNRRhtw85C79A3Zef1zW11zTlYbNzKFq.wBB34PCY0NO4V2', '23232323', '23232', 'sdfs', '44155.jpg', 'sdfsf', NULL, '2023-07-19', 'Enabled', NULL, NULL, '2023-07-31 08:40:21', '2023-07-31 08:40:21', NULL),
(102, 'dmm', 'e@gmail.com', '$2y$10$LmBqEk7x34ulR0tzcQf91.BkhCcVCzez/gZFpYqGpouqZ8TuyPEOK', '21313', '231', 'dfd', '23096.jpg', 'dfd', '24586.jpg', '2023-07-18', 'Disabled', 150.517657, -34.383401, '2023-07-31 08:43:40', '2023-07-31 08:44:36', NULL),
(103, 'Testلل', 'aa@gmail.com', '$2y$10$ircDtPCA8/4.TVZfKasXuuGlNp0VJDx5LOB77HbE2y90Du8BJUr1m', '5545', '4545', 'فغعف', '69582.jpg', 'فغعفغ', NULL, '2023-08-30', 'Enabled', NULL, NULL, '2023-08-02 06:54:56', '2023-08-02 06:54:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Gaza', '2023-06-29 16:32:12', '2023-06-29 16:32:12'),
(2, 'Rafah', '2023-06-29 16:32:12', '2023-06-29 16:32:12'),
(3, 'Khanunies', '2023-06-29 16:32:12', '2023-06-29 16:32:12'),
(4, 'Al-Nusirat', '2023-06-29 16:32:12', '2023-06-29 16:32:12');

-- --------------------------------------------------------

--
-- Table structure for table `customers`
--

CREATE TABLE `customers` (
  `id` bigint UNSIGNED NOT NULL,
  `wallet_id` bigint UNSIGNED DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_id` bigint UNSIGNED DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'Enabled',
  `fcm_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `forget_password_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers`
--

INSERT INTO `customers` (`id`, `wallet_id`, `name`, `mobile`, `password`, `image`, `office_id`, `status`, `fcm_token`, `forget_password_code`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 'Test', '123559', '$2y$10$ovviLERXPDCAiYiMCrhageMfPRTj9ARsQtONPDPXWnbX96A8djlG.', '66774.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:34:50', '2023-07-04 08:20:12', NULL),
(3, NULL, 'Test', '12355', '$2y$10$ZVaXRd/7pHXCiJqPWLDDl.vrfI09lEVXtnxA.vT6zFlntYMFx.NyC', '33300.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:35:43', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(4, NULL, 'Test', '123556', '$2y$10$cYuWuDvnjMhrB03y8j0gmev7g3ldEV/tYUMUSJVd5Wnc6RI8zXXEW', '87867.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:36:31', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(6, NULL, 'Test', '1235569', '$2y$10$5MMWQX/0hNpMdfApHAYL9eW0pH/EkaHUXeHBhEt.D4yAla1f3Y46i', '42513.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:38:56', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(8, NULL, 'Test', '12355698', '$2y$10$XKIFbBGVTc0F5chAFS/5keYBIq/UWa1zdF6/ptM7m083VkjHyBmiK', '30726.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:39:51', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(10, NULL, 'mohammed Jehad', '12356', '$2y$10$n3hr8do8Pxg2qEQM1X96d.kfmQvPL01Hi/g3zc7xZbB6K/KAV2aCK', '41890.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:42:29', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(12, NULL, 'mohammed Jehad', '123568', '$2y$10$JjYyRCJZ3KrbFqujdLkRpuQggStFBWWvqfoTclK4lFMYzNX3ZnDku', '83482.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:44:23', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(14, NULL, 'mohammed Jehad', '1235687', '$2y$10$YDfdGjpsM4wgthK8pOdKWO6vMl5K0OI3JoD36WwqwUxm/YPNhVQzW', '71324.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:47:04', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(16, NULL, 'mohammed Jehad', '12356879', '$2y$10$Q7bUeKEyZfS6NBEvGy8Y7uK70VLFbFkUeX03ALiNBF7qHo/77k8.G', '49720.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:47:58', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(18, NULL, 'mohammed Jehad', '123568793', '$2y$10$B5POHWwJJX0EaoKevqOTQ.bw.HXUMy0W1IOlJR3I7u.Y6XkDWsnZi', '33585.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:50:40', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(20, NULL, 'mohammed Jehad', '232323', '$2y$10$5r5erk.EKjnRkhD8.s/L9.B5SxiMy403czbztYqWlnxQ0LskZJP8.', '21183.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:51:18', '2023-07-03 09:12:46', '2023-07-03 09:12:46'),
(22, NULL, 'mohammed Jehad', '2323236', '$2y$10$pnt.zoLzY.vGzNWZgb/vPO4f1xo2ld8K8WoOb0kQEj6UhKyzww7Nq', '61170.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:52:28', '2023-07-03 09:11:53', '2023-07-03 09:11:53'),
(24, NULL, 'mohammed Jehad', '23232365', '$2y$10$OuGiaFZOeXO4lXG/4gNRfO4WUPwCvwhWNuJuXoHfY/asMs4qgX3tG', '97981.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:53:27', '2023-07-03 09:11:53', '2023-07-03 09:11:53'),
(26, NULL, 'mohammed Jehad', '232323654', '$2y$10$/uNrBd6NxEHWk7AfFyvSvuQaXXAV2HpkH4miYl3F50BvOuxSpR9wW', '98085.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:54:07', '2023-07-03 09:11:53', '2023-07-03 09:11:53'),
(27, NULL, 'mohammed Jehad', '2323236543', '$2y$10$gyI6nFcL/yhzFeXe5uxu/u68M7PNdSNHzftN9pR1Wi3PrN9bjrCNC', '87686.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:54:27', '2023-07-03 09:11:53', '2023-07-03 09:11:53'),
(29, NULL, 'mohammed Jehad', '9968', '$2y$10$rhkdusnHetNJO6HHtmtw0.hnyaJnlBZYuPWUB6EkkDY4/r/RbfXwi', '29299.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:56:19', '2023-07-03 09:11:53', '2023-07-03 09:11:53'),
(30, NULL, 'mohammed Jehad', '32323232', '$2y$10$nY78b9I9ZNu45oj6t.BX6eVjzsWC5K47MK2o42GBJAjYuZu/LleqC', '43400.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:56:49', '2023-07-03 09:11:18', '2023-07-03 09:11:18'),
(31, NULL, 'mohammed Jehad', '323232323', '$2y$10$F.PuhD2tcjEoIsG2odqozuYPqkRquZ1IoIfBr.Rf6VPr4yPO/1Qla', '24310.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:57:24', '2023-07-03 09:11:18', '2023-07-03 09:11:18'),
(32, NULL, 'mohammed Jehad', '3232323236', '$2y$10$nvQvYs/ymjg1Ohy7n8.VQeOQwvcxSB.WL8uwua68zGAC.ZPY/ZeIa', '50830.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:58:11', '2023-07-03 09:11:18', NULL),
(34, NULL, 'mohammed Jehad', '32323232369', '$2y$10$qRP37AE5697qQIVW.C6OgeN28wF9xSi6FFeiucAIyUqdu7K0SZ2VG', '95855.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:58:34', '2023-07-03 09:11:18', '2023-07-03 09:11:18'),
(36, NULL, 'محمد جهاد زكار', '552', '$2y$10$wcRboEelkdMqJ/mYd5eM5O4b7pp9yQepLSaLG.UMdTHT4kaLeoK7W', '36851.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 08:58:55', '2023-07-03 09:11:18', NULL),
(37, NULL, 'wsw', '3333333', '$2y$10$PWvSyf.peKPDw9l.QhY74.z.1Eb3.PebSdnO2cgL1Ef23RoUiZnT2', NULL, 1, 'Disabled', NULL, NULL, '2023-07-03 08:59:54', '2023-07-03 09:12:36', '2023-07-03 09:12:36'),
(38, NULL, 'wsw', '33333332', '$2y$10$Q8tUnVLzDssTclxco.ZJ9OT/pu0c33JDbBp1zuq/AYTQn8ksBeM6W', NULL, 1, 'Disabled', NULL, NULL, '2023-07-03 09:00:05', '2023-07-03 09:12:36', NULL),
(40, NULL, 'wsw', '333333325', '$2y$10$Q8KjLsX2GMkG9uPV2Y7ey.pJW2Nwx8eSW/B8aI.ficXsCZKm.Gb5e', NULL, 1, 'Disabled', NULL, NULL, '2023-07-03 09:04:41', '2023-07-03 09:12:29', '2023-07-03 09:12:29'),
(41, NULL, 'wsw', '3333333259', '$2y$10$Yi52kDPXNZaJdLrRSmNnlusawu6cAAzKybskR1U840BDPVBZ9llJS', NULL, 1, 'Disabled', NULL, NULL, '2023-07-03 09:09:15', '2023-07-03 09:11:02', '2023-07-03 09:11:02'),
(42, NULL, 'wsw', '33333332594', '$2y$10$89uO223frERExKGVBng.FeqR3dljT23TPW2246wxGw/3A3px4cOSa', NULL, 1, 'Disabled', NULL, NULL, '2023-07-03 09:09:50', '2023-07-03 09:11:02', '2023-07-03 09:11:02'),
(43, NULL, 'wsw', '777', '$2y$10$/2lc1QZ8gUgwvoZLGoaeguXSWDAOc3zjeWhzxQ3USBBRfCer6Ucqa', NULL, 1, 'Disabled', NULL, NULL, '2023-07-03 09:10:44', '2023-07-03 09:12:14', '2023-07-03 09:12:14'),
(44, NULL, 'Ali Ali', '0596321456', '$2y$10$2jhFJuCrYRZWo7WocvY0iO9ar8plgolBpAL2CkJbYe1hiIlrKe2y.', '18933.jpg', 84, 'Enabled', NULL, NULL, '2023-07-03 11:25:16', '2023-07-04 07:36:19', NULL),
(45, NULL, 'sfddfs', '222444444444', '$2y$10$ihMp4u9WMpYO06wR.vNoaO.F80HD3BIUfmVdk9pqlLbbFPwA26wi6', '51587.jpg', 1, 'Enabled', NULL, NULL, '2023-07-03 17:07:52', '2023-07-04 07:55:45', '2023-07-04 07:55:45'),
(46, NULL, 'شريف نعيم', '0599999999', '$2y$10$rhZF.ZcqB2/9LHvX1vMnNODj8snbkiydkDRLswXS7i/YsiOk60Qty', '23980.jpg', 1, 'Enabled', NULL, NULL, '2023-07-04 11:25:38', '2023-07-06 07:05:39', NULL),
(47, NULL, 'mohammed', '0597854785', '$2y$10$qlc.GPOTMnminbxNlAC2rOt/QXs7ilbZfi60WkD4NBOtdsNrEJPey', '98164.jpg', 1, 'Enabled', NULL, NULL, '2023-07-06 07:07:44', '2023-07-06 07:07:44', NULL),
(48, NULL, 'mohammed5555', '44', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-07 15:47:59', '2023-07-07 15:47:59', NULL),
(49, NULL, 'Test 5555', '000000000', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-07 16:01:12', '2023-07-07 16:01:12', NULL),
(50, NULL, 'Ali Ali', '1111112235', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-07 16:09:51', '2023-07-07 16:09:51', NULL),
(52, NULL, 'Ali Ali', '1111112237', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-07 16:10:15', '2023-07-07 16:10:15', NULL),
(55, NULL, 'Ali Ali', '33012', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-07 16:10:57', '2023-07-07 16:10:57', NULL),
(57, NULL, 'Ali Ali', '99966255', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-07 16:12:06', '2023-07-07 16:12:06', NULL),
(58, NULL, 'Ali Ali', '99966258', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-07 16:12:36', '2023-07-07 16:12:36', NULL),
(59, NULL, 'ss ss', '23232', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-07 16:14:51', '2023-07-07 16:14:51', NULL),
(60, NULL, 'Morad Ahmed', '0599999987', NULL, NULL, 1, NULL, NULL, NULL, '2023-07-09 07:35:22', '2023-07-16 15:39:40', '2023-07-16 15:39:40'),
(61, NULL, 'ff', '2323', '$2y$10$NC5KXZ1/D4n.iZX02dhwxe2qsAt8FrwTuq8.y8eohy6.xdKuJSVwG', NULL, 1, 'Enabled', NULL, NULL, '2023-07-10 12:18:24', '2023-07-10 12:19:14', NULL),
(62, NULL, 'Yazan Mohammed', '12345688', '$2y$10$YhT.8QIppAj1V54sNqz1IuemvtYm21FeTKOBFlJMqAWFoGSXv3p2e', NULL, 78, 'Enabled', NULL, NULL, '2023-07-11 05:06:39', '2023-07-11 05:06:39', NULL),
(63, NULL, 'Ali Ali', '1253', '$2y$10$NlBlrryLsnverOk66xFA0uV7ELgqZDer9gIv9.CpODNXmFkpYtLjm', NULL, 78, 'Enabled', NULL, NULL, '2023-07-11 05:18:12', '2023-07-11 05:18:12', NULL),
(64, NULL, 'morad', '5523', '$2y$10$y8YDdy7zFcmbqLfWZC2.0OJxjSSEcQPZuloWqnGz8KqPimgfRWUke', NULL, 79, 'Enabled', NULL, NULL, '2023-07-12 16:38:48', '2023-07-12 16:38:48', NULL),
(65, NULL, 'Khalid Ahmaed', '5595', '$2y$10$uUWDGt2vR6qs0MWaQmsoE.uxXwtq0XH01c0RYfd4FOEXexkk63JlW', '54161.jpg', 83, 'Enabled', NULL, NULL, '2023-07-16 05:54:43', '2023-07-16 05:54:43', NULL),
(66, NULL, 'محمد عبدالقادر', '05221458', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-16 16:06:32', '2023-07-16 16:06:32', NULL),
(69, NULL, 'محمد عبدالقادر', '52214584', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-16 16:06:56', '2023-07-16 16:06:56', NULL),
(70, NULL, 'محمد عبدالقادر', '119', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-16 16:07:06', '2023-07-16 16:07:06', NULL),
(72, NULL, 'محمد عبدالقادر', '06540', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-16 16:07:50', '2023-07-16 16:07:50', NULL),
(74, NULL, 'محمد عبدالقادر', '065409', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-16 16:09:52', '2023-07-16 16:09:52', NULL),
(76, NULL, 'محمد عبدالقادر', '6540917', '$2y$10$BYv8mubbcRnzwsbF7gPDIuBvoYU2cWVYK0r/tUJx9Y.6D4QoIq2p.', NULL, 84, 'Enabled', NULL, NULL, '2023-07-16 16:13:40', '2023-08-24 07:09:40', NULL),
(77, NULL, 'لا', '0022222222', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-16 16:30:38', '2023-07-16 16:30:38', NULL),
(78, NULL, 'vss', '22222221', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-16 16:32:01', '2023-07-16 16:32:01', NULL),
(82, NULL, 'dsd', '00222222220', NULL, '', 84, 'Enabled', NULL, NULL, '2023-07-16 16:37:57', '2023-07-16 16:37:57', NULL),
(83, NULL, 'فؤاد احمد', '33423', NULL, NULL, 84, 'Enabled', NULL, NULL, '2023-07-17 09:08:06', '2023-09-02 11:31:46', NULL),
(84, NULL, 'محمود زياد', '22012', NULL, NULL, 85, NULL, NULL, NULL, '2023-07-22 06:08:21', '2023-07-22 06:08:21', NULL),
(85, NULL, 'Test', '5547540', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-25 15:14:07', '2023-07-25 15:14:07', NULL),
(87, NULL, 'Test', '8884520', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-25 15:14:46', '2023-07-25 15:14:46', NULL),
(89, NULL, 'Test', '2212113', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-25 15:15:50', '2023-07-25 15:15:50', NULL),
(90, NULL, 'ee', '3332', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-25 15:16:36', '2023-07-25 15:16:36', NULL),
(92, NULL, 'ssd', '9865821', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-25 15:27:06', '2023-07-25 15:27:06', NULL),
(94, NULL, 'ssd', '213132', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-25 15:30:49', '2023-07-25 15:30:49', NULL),
(95, NULL, 'mnmn', '2131314', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-25 15:43:54', '2023-07-25 15:43:54', NULL),
(96, NULL, 'eee', '3232', NULL, NULL, 84, NULL, NULL, NULL, '2023-07-25 15:46:17', '2023-07-25 15:46:17', NULL),
(97, NULL, 'AA ZZ', '1254215095', '$2y$10$EmyHl3SjQ7hhowjrKT.rT.sEse1.iJfIXzku6ZTasb642KZDKOkgO', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 06:52:57', '2023-07-26 06:52:57', NULL),
(99, NULL, 'AA ZZ', '12542150950', '$2y$10$8uMgp7K5OfxkT.WdcV.2oeBp7o3nejhVgqbYuxgdpxRemmYZdQzUO', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 06:55:13', '2023-07-26 06:55:13', NULL),
(101, NULL, 'AA ZZ', '12542150959', '$2y$10$JOlN8FzvJEpeFYLJ7bJwWuI0nJf9xUbcqh//pOmLzlR5hWbn9vFv2', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 06:56:54', '2023-07-26 06:56:54', NULL),
(102, NULL, 'AA ZZ', '12542150958', '$2y$10$5.aGJe3PqH2jyzg2jwFDLuXcVwzrXPk.Wk1dBKEjmwMg8EzYorYX6', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 06:57:25', '2023-07-26 06:57:25', NULL),
(103, NULL, 'AA ZZ', '77044', '$2y$10$hyJ/JqHzdja3XkhbIjBlhep8xAyySmPs8Zpm.N.Fw58oL59kZKHYW', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 06:57:56', '2023-07-26 06:57:56', NULL),
(104, NULL, 'AA ZZ', '88558', '$2y$10$q5HfuxoFyVd7vVdUu7.St.5uWwBVMDUdExCpGsYMXxgi1H7FPlCxG', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 06:58:49', '2023-07-26 06:58:49', NULL),
(106, NULL, 'AA ZZ', '22332', '$2y$10$w9/DvyJLSP.cA1Rj2wpdf.Ce/aktjJW1n5FTw8.HVY3MIm/mEl9mu', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 06:59:15', '2023-07-26 06:59:15', NULL),
(107, NULL, 'AA ZZ', '55454', '$2y$10$/1QzzQ22YHR35aT9CoVhTubFaKI5UdgtaHKWA85pZUtuZl5/w4B8a', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 07:04:59', '2023-07-26 07:04:59', NULL),
(109, NULL, 'AA ZZ', '554548', '$2y$10$DeXvXFlp2a8OQ150umCffujJ2LcPk5YQM9G35yXsFMfaK5VqZQhfa', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 07:05:32', '2023-07-26 07:05:32', NULL),
(110, NULL, 'AA ZZ', '5545480', '$2y$10$62gazJ51dZamPfHHxu2oy.vVi9dCEWKHtk9WSS13mnIBOkrdUQ6bu', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 07:07:34', '2023-07-26 07:07:34', NULL),
(111, NULL, 'AA ZZ', '22020', '$2y$10$YVvX/nGmvdnonmmS/bu77e6EE/6At/acT7IxXZ0DqgRjDSZdrPP9K', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 07:08:04', '2023-07-26 07:08:04', NULL),
(117, NULL, 'AA ZZ', '220200', '$2y$10$dZiewf1WVclkjamOC6lgtu19J3/Yl6v444aD19CYLMc0Lyt/Yo8QW', NULL, 84, 'Enabled', NULL, NULL, '2023-07-26 07:16:26', '2023-07-26 07:16:26', NULL),
(119, NULL, 'AA ZZ', '2202005', '$2y$10$dZiewf1WVclkjamOC6lgtu19J3/Yl6v444aD19CYLMc0Lyt/Yo8QW', NULL, 97, 'Enabled', NULL, NULL, '2023-07-26 07:16:26', '2023-07-31 07:33:47', '2023-07-31 07:33:47'),
(120, NULL, 'بليل', '434343', '$2y$10$DITfJjLBqdJdk0wljG4bR.eb/96h6U5uPYahC.I909xaTcfue2Jf.', NULL, 84, 'Enabled', NULL, NULL, '2023-08-19 07:56:28', '2023-08-19 08:00:18', NULL),
(121, NULL, 'موسى صيام', '880258', '$2y$10$lc6Du4yWbN.7.sPiBj56kelZiaevGQ22.Kn9P4lUJAhPnDgG7JmBW', '74420.jpg', 84, 'Enabled', 'ec_-N5rkR1SRK8WohVL6Zh:APA91bELrZM3qd5hAyscsNoJE0zwrD8TckdURYdmV0AQ871vywDj8pd2_iRTafLS5AB8tM5H-utai4tTHDovHY7Pp0nLKwzzccZ-RQAc78Xm26Qav3pyFy9mWqF7_dYwtHBrMHNjqUqB', NULL, '2023-08-27 05:01:53', '2023-09-04 07:17:27', NULL),
(122, NULL, 'ferer', '33434', '$2y$10$wFYF4bz3xYXO6nEao4Ju0ut/bCjSDWUDTqt0eNUlO/jRBzmdh0H7G', NULL, 84, 'Enabled', NULL, NULL, '2023-08-28 08:23:43', '2023-08-28 08:36:37', NULL),
(123, NULL, 'ali ahmed', '0522220', '$2y$10$ScDHp1IPNMUqKyLEDxktd.t5ZlGjEVq0VvzvTSO3xrO5jg.7DKbje', NULL, 84, 'Enabled', NULL, NULL, '2023-09-02 08:28:27', '2023-09-02 08:28:27', NULL),
(125, NULL, 'Mohammed Ahmed', '0522225', '$2y$10$vgCsRLccFPGRZKot0N2kcucMc7.edx9tIASUAtIAETKu5NXOjsaxi', NULL, 84, 'Enabled', NULL, NULL, '2023-09-02 08:33:48', '2023-09-02 08:33:48', NULL),
(126, NULL, 'Mohammed Ahmed', '052333', '$2y$10$ToNC4JJOJV.Iwfd5UmgcxuzFKKzQUEUMBNBofKLv2sn61XMyznzHe', NULL, 84, 'Enabled', NULL, NULL, '2023-09-13 10:38:52', '2023-09-13 10:38:52', NULL),
(127, NULL, 'Mohammed Ahmed', '0523335', '$2y$10$c79jqwRLw3C1KZGpnG1GROmwDks/0T50dvFMmjZ3WvNO.1wLs/6pu', NULL, 84, 'Enabled', NULL, NULL, '2023-09-13 10:39:58', '2023-09-13 10:39:58', NULL),
(128, NULL, 'Mohammed Ahmed', '05230335', '$2y$10$qGGNNYgkze/tRXzrx6LHC.IZhrrsJ1xt1htOqedFGBLCwQjTlJWnm', NULL, 84, 'Enabled', NULL, NULL, '2023-09-13 10:40:38', '2023-09-13 10:40:38', NULL),
(129, NULL, 'Mohammed Ahmed', '05230035', '$2y$10$R0AL6tPdIRCxYiEfka5sDumSc/aqSKzbzSNtWGy8nI3QfhXwxX8H2', NULL, 84, 'Enabled', NULL, NULL, '2023-09-13 10:41:12', '2023-09-13 10:41:12', NULL),
(130, NULL, 'sdcs', '4343434', '$2y$10$o.oUmFuTfIVorT46mCge6OCpCJqM8XUBCUu3utf8vnVJJjhxVmATW', NULL, 84, 'Enabled', NULL, NULL, '2023-09-13 10:41:43', '2023-09-13 10:41:43', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customers_wallets`
--

CREATE TABLE `customers_wallets` (
  `id` bigint UNSIGNED NOT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `amount` double(8,2) NOT NULL DEFAULT '0.00',
  `currency` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NIS',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customers_wallets`
--

INSERT INTO `customers_wallets` (`id`, `customer_id`, `amount`, `currency`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 44, 270.00, 'NIS', '2023-09-13 10:40:38', '2023-09-16 10:45:48', NULL),
(2, 129, 0.00, 'NIS', '2023-09-13 10:41:12', '2023-09-13 10:41:12', NULL),
(3, 130, 0.00, 'NIS', '2023-09-13 10:41:43', '2023-09-13 10:41:43', NULL),
(4, 121, 180.00, 'NIS', '2023-09-13 10:41:43', '2023-09-16 13:11:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `customer_addresses`
--

CREATE TABLE `customer_addresses` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city_id` bigint UNSIGNED DEFAULT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `location_lon` double(10,6) DEFAULT NULL,
  `location_lat` double(10,6) DEFAULT NULL,
  `is_default` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `customer_addresses`
--

INSERT INTO `customer_addresses` (`id`, `title`, `address`, `city_id`, `customer_id`, `location_lon`, `location_lat`, `is_default`, `created_at`, `updated_at`, `deleted_at`) VALUES
(10, 'ddd', 'dd', 1, 46, 150.890643, -34.367476, 0, '2023-07-05 10:12:23', '2023-07-05 10:12:23', NULL),
(11, 'd', 'dd', 1, 46, 150.418780, -34.469491, 0, '2023-07-05 10:15:28', '2023-07-05 10:15:28', NULL),
(12, 'sd', 'gaza', 2, 46, 111.000000, 322.000000, 0, '2023-07-05 11:51:17', '2023-07-05 11:51:17', NULL),
(13, 'dddddddd', 'dd', 1, 46, 150.418780, -34.469491, 0, '2023-07-05 11:51:31', '2023-07-05 11:51:31', NULL),
(14, 'ggggg', 'dd', 1, 46, 150.418780, -34.469491, 0, '2023-07-05 11:53:29', '2023-07-05 11:53:29', NULL),
(15, 'ggggg', 'dd', 1, 46, 150.418780, -34.469491, 0, '2023-07-05 11:53:46', '2023-07-05 11:53:46', NULL),
(16, 'ggggg', 'fffff', 1, 46, 150.418780, -34.469491, 0, '2023-07-05 11:54:15', '2023-07-05 11:54:15', NULL),
(17, 'ggggg', 'fffff', 3, 46, 150.418780, -34.469491, 0, '2023-07-05 11:56:26', '2023-07-05 11:56:26', NULL),
(18, 'ggggg55', 'fffff', 3, 46, 150.418780, -34.469491, 0, '2023-07-05 11:57:08', '2023-07-05 11:57:08', NULL),
(22, 'Home', 'Rafah', 2, 46, 144.387286, -32.624634, 0, '2023-07-06 06:42:15', '2023-07-06 06:42:15', NULL),
(23, 'ggggg55', 'Gaza', 3, 46, 149.781573, -34.288146, 0, '2023-07-06 06:43:33', '2023-07-06 06:43:33', NULL),
(24, 'home', 'gaza', 1, 46, 150.363849, -34.378867, 0, '2023-07-06 06:43:58', '2023-07-06 06:43:58', NULL),
(25, 'sd', 'gaza', 2, 46, 128.193438, -28.308315, 0, '2023-07-06 06:59:41', '2023-07-06 06:59:41', NULL),
(27, 'Work', 'Gaza 2', 1, 47, 163.541949, -36.097111, 0, '2023-07-06 07:08:13', '2023-07-06 07:08:13', NULL),
(28, 'Work1', 'Gaza 2', 1, 47, 163.541949, -36.097111, 0, '2023-07-06 07:08:30', '2023-07-06 07:08:30', NULL),
(29, 'WW', 'Gaza 1', 1, 47, 163.541949, -36.097111, 0, '2023-07-06 07:10:28', '2023-07-06 07:10:28', NULL),
(30, 'work', 'Gaza', NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL),
(31, 'Home', 'TTT', NULL, NULL, NULL, NULL, 0, NULL, NULL, NULL),
(32, 'ss', 'ss', 4, 59, 150.275958, -34.369800, 0, NULL, '2023-07-07 16:44:12', NULL),
(33, 'ss', 'ss', 3, 59, 150.407794, -34.360731, 0, NULL, '2023-07-07 16:43:46', NULL),
(34, 'work', 'gaza', 2, 59, 149.314654, -34.260910, 0, '2023-07-07 16:43:34', '2023-07-07 16:43:34', NULL),
(38, 'hhhhhhhhhhhhhh', 'kkkkkkk', NULL, 46, NULL, NULL, 0, '2023-07-08 12:33:32', '2023-07-08 12:33:32', NULL),
(39, 'Work', 'Gaza', NULL, 60, NULL, NULL, 0, NULL, NULL, NULL),
(40, 'Home', 'Rafah', NULL, 60, NULL, NULL, 0, NULL, NULL, NULL),
(41, 'work', 'Gaza', NULL, 36, NULL, NULL, 0, '2023-07-09 09:04:33', '2023-07-09 09:04:33', NULL),
(42, 'Home', 'Rafah', NULL, 36, NULL, NULL, 0, '2023-07-09 09:04:33', '2023-07-09 09:04:33', NULL),
(43, 'work', 'Gaza', NULL, 36, NULL, NULL, 0, '2023-07-09 09:04:42', '2023-07-09 09:04:42', NULL),
(44, 'Home', 'Rafah', NULL, 36, NULL, NULL, 0, '2023-07-09 09:04:42', '2023-07-09 09:04:42', NULL),
(45, 'work', 'Jabalia', NULL, 46, NULL, NULL, 0, '2023-07-09 09:06:32', '2023-07-09 09:06:32', NULL),
(46, 'work', 'Jabalia', NULL, 46, NULL, NULL, 0, '2023-07-09 09:11:32', '2023-07-09 09:11:32', NULL),
(47, 'work', 'Jabalia', NULL, 46, NULL, NULL, 0, '2023-07-09 09:11:52', '2023-07-09 09:11:52', NULL),
(48, 'Stadium', 'Nusirate', NULL, 46, NULL, NULL, 0, '2023-07-09 09:13:01', '2023-07-09 09:13:01', NULL),
(49, 'ddd', 'gaza', 1, 60, 22.000000, 22.000000, 0, '2023-07-10 11:32:45', '2023-07-10 11:32:45', NULL),
(50, NULL, 'aa', 3, 60, 150.451739, -34.446844, 0, '2023-07-10 11:33:47', '2023-07-10 11:41:39', NULL),
(51, NULL, '2323', 1, 61, 150.232013, -34.397000, 1, '2023-07-10 12:18:24', '2023-07-10 12:18:24', NULL),
(52, NULL, 'Gaza', 1, 62, 150.506671, -34.397000, 1, '2023-07-11 05:06:39', '2023-07-11 05:06:39', NULL),
(53, 'Work', 'khanyounis', NULL, 62, NULL, NULL, 0, '2023-07-11 05:14:00', '2023-07-11 05:14:00', NULL),
(54, NULL, 'khanyounis', 3, 63, 150.347369, -34.419660, 1, '2023-07-11 05:18:12', '2023-07-11 05:18:12', NULL),
(58, 'Home', 'Rafah', NULL, 63, NULL, NULL, 0, '2023-07-11 05:27:25', '2023-07-11 05:27:25', NULL),
(59, 'test', 'test', NULL, 62, NULL, NULL, 0, '2023-07-11 05:43:26', '2023-07-11 05:43:26', NULL),
(60, NULL, 'غزة', 1, 64, 150.435260, -34.406065, 1, '2023-07-12 16:38:48', '2023-07-12 16:38:48', NULL),
(61, 'المنزل الثاني', 'رفح', NULL, 64, NULL, NULL, 0, '2023-07-12 16:39:20', '2023-07-12 16:39:20', NULL),
(62, NULL, 'Gaza', 1, 65, 150.369342, -34.392467, 1, '2023-07-16 05:54:44', '2023-07-16 05:54:44', NULL),
(63, 'Home', 'Rafah', NULL, 65, NULL, NULL, 0, '2023-07-16 05:55:11', '2023-07-16 05:55:11', NULL),
(64, NULL, 'النصر', NULL, 66, -122.404004, 37.774905, 0, NULL, '2023-08-31 06:36:14', NULL),
(65, 'العمل', 'النصر', NULL, 66, -123.404004, 38.774905, 0, NULL, '2023-08-23 07:18:58', NULL),
(66, 'المنزل', 'غزة', NULL, 69, NULL, NULL, 0, NULL, '2023-08-19 08:51:53', NULL),
(67, 'العمل', 'رفح', NULL, 69, NULL, NULL, 0, NULL, '2023-08-19 08:51:53', NULL),
(68, 'المنزل', 'غزة', NULL, 70, NULL, NULL, 0, NULL, NULL, NULL),
(69, 'العمل', 'رفح', NULL, 70, NULL, NULL, 0, NULL, NULL, NULL),
(70, 'المنزل', 'غزة', NULL, 72, NULL, NULL, 0, NULL, NULL, NULL),
(71, 'العمل', 'رفح5', NULL, 72, NULL, NULL, 0, NULL, NULL, NULL),
(72, 'المنزل', 'غزة', NULL, 74, NULL, NULL, 0, NULL, NULL, NULL),
(73, 'العمل', 'رفح5', NULL, 74, NULL, NULL, 0, NULL, NULL, NULL),
(74, 'المنزل', 'test55', 1, 76, 111.111000, -34.383401, 1, '2023-07-16 16:13:40', '2023-08-31 10:02:47', NULL),
(75, 'العمل', 'رفح5', NULL, 76, NULL, NULL, 0, '2023-07-16 16:13:40', '2023-09-09 10:46:07', NULL),
(76, 'صديق', 'البريج', NULL, 70, NULL, NULL, 0, '2023-07-16 16:19:49', '2023-07-16 16:19:49', NULL),
(77, '22', '22', NULL, 77, NULL, NULL, 0, '2023-07-16 16:30:38', '2023-07-16 16:30:38', NULL),
(78, '22', '22', NULL, 77, NULL, NULL, 0, '2023-07-16 16:30:38', '2023-07-16 16:30:38', NULL),
(79, 'as', 'as', NULL, 78, NULL, NULL, 0, '2023-07-16 16:32:01', '2023-07-16 16:32:01', NULL),
(80, 'as', 'as', NULL, 78, NULL, NULL, 0, '2023-07-16 16:32:01', '2023-07-16 16:32:01', NULL),
(81, 'zxz', 'asasd', NULL, 82, NULL, NULL, 0, '2023-07-16 16:37:57', '2023-08-22 10:07:58', NULL),
(82, 'ad', 'asda', NULL, 82, NULL, NULL, 0, '2023-07-16 16:37:57', '2023-08-30 16:07:17', NULL),
(83, 'العمل', 'البريج', NULL, 82, NULL, NULL, 0, '2023-07-17 09:03:10', '2023-08-30 16:07:17', NULL),
(84, 'yyyyyy', 'الغفري-جديد', NULL, 83, -123.990000, 38.990000, 1, '2023-07-17 09:08:06', '2023-08-31 06:57:50', NULL),
(85, 'المنزل', 'النصر55', NULL, 83, -123.404004, 38.774905, 0, '2023-07-17 09:08:06', '2023-08-31 07:05:30', NULL),
(86, 'العمل', 'خانيونس', NULL, 66, NULL, NULL, 0, '2023-07-18 15:11:12', '2023-08-31 06:36:14', NULL),
(87, 'المنزل', 'خانيونس', NULL, 84, NULL, NULL, 0, '2023-07-22 06:08:21', '2023-07-22 06:08:21', NULL),
(88, 'العمل', 'النصيرات', NULL, 84, NULL, NULL, 0, '2023-07-22 06:08:21', '2023-07-22 06:08:21', NULL),
(89, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 14:59:57', '2023-07-25 14:59:57', NULL),
(90, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:00:33', '2023-07-25 15:00:33', NULL),
(91, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:00:58', '2023-07-25 15:00:58', NULL),
(92, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:01:10', '2023-07-25 15:01:10', NULL),
(93, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:01:46', '2023-07-25 15:01:46', NULL),
(94, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:01:46', '2023-07-25 15:01:46', NULL),
(95, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:02:25', '2023-07-25 15:02:25', NULL),
(96, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:02:25', '2023-07-25 15:02:25', NULL),
(97, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:02:37', '2023-07-25 15:02:37', NULL),
(98, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:02:37', '2023-07-25 15:02:37', NULL),
(99, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:03:35', '2023-07-25 15:03:35', NULL),
(100, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:03:35', '2023-07-25 15:03:35', NULL),
(101, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:03:42', '2023-07-25 15:03:42', NULL),
(102, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:03:42', '2023-07-25 15:03:42', NULL),
(103, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:06:32', '2023-07-25 15:06:32', NULL),
(104, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:06:32', '2023-07-25 15:06:32', NULL),
(105, 'kj', 'hjhg', NULL, 85, NULL, NULL, 0, NULL, NULL, NULL),
(106, 'rr', 'rr', NULL, 85, NULL, NULL, 0, NULL, NULL, NULL),
(107, 'kj', 'hjhg', NULL, 87, NULL, NULL, 0, NULL, NULL, NULL),
(108, 'rr', 'rr', NULL, 87, NULL, NULL, 0, NULL, NULL, NULL),
(109, 'kj', 'النصر', NULL, 89, -122.404004, 37.774905, 0, NULL, '2023-08-23 07:26:22', NULL),
(110, 'rr', 'النصر', NULL, 89, -123.404004, 38.774905, 0, NULL, '2023-08-23 07:27:00', NULL),
(111, 'dsd', 'sds', NULL, 90, NULL, NULL, 0, NULL, NULL, NULL),
(112, 'sdsd', 'sdsd', NULL, 90, NULL, NULL, 0, NULL, NULL, NULL),
(113, 'sdsds', 'dsds', NULL, 92, NULL, NULL, 0, NULL, NULL, NULL),
(114, 'sdsds', 'sdsdsd', NULL, 92, NULL, NULL, 0, NULL, NULL, NULL),
(115, 'sdsds', 'dsds', NULL, 94, NULL, NULL, 0, '2023-07-25 15:30:49', '2023-07-25 15:30:49', NULL),
(116, 'sdsds', 'sdsdsd', NULL, 94, NULL, NULL, 0, '2023-07-25 15:30:50', '2023-07-25 15:30:50', NULL),
(117, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:31:23', '2023-07-25 15:31:23', NULL),
(118, 'ty', 'ty', NULL, 1, NULL, NULL, 0, '2023-07-25 15:32:15', '2023-07-25 15:32:15', NULL),
(119, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-25 15:32:15', '2023-07-25 15:32:15', NULL),
(120, 'ddd', 'dd', NULL, 95, NULL, NULL, 0, '2023-07-25 15:43:54', '2023-07-25 15:43:54', NULL),
(121, 'dd', 'dd', NULL, 95, NULL, NULL, 0, '2023-07-25 15:43:54', '2023-07-25 15:43:54', NULL),
(122, 'ddd', 'ddd', NULL, 95, NULL, NULL, 0, '2023-07-25 15:45:23', '2023-07-25 15:45:23', NULL),
(123, 'w', 'e', NULL, 95, NULL, NULL, 0, '2023-07-25 15:45:23', '2023-07-25 15:45:23', NULL),
(124, 'dd', 'dd', NULL, 96, NULL, NULL, 0, '2023-07-25 15:46:17', '2023-07-25 15:46:17', NULL),
(125, 'dwe', 'wewe', NULL, 96, NULL, NULL, 0, '2023-07-25 15:46:17', '2023-07-25 15:46:17', NULL),
(126, 'ty', 'ty', NULL, 1, NULL, NULL, 0, '2023-07-26 06:07:49', '2023-07-26 06:07:49', NULL),
(127, 'test', 'test', NULL, 1, NULL, NULL, 0, '2023-07-26 06:07:49', '2023-07-26 06:07:49', NULL),
(128, NULL, 'gaza', 1, 97, 11.120000, 11.110000, 1, '2023-07-26 06:52:57', '2023-07-26 06:52:57', NULL),
(129, NULL, 'gaza', 1, 99, 11.120000, 11.110000, 1, '2023-07-26 06:55:13', '2023-08-27 15:57:00', NULL),
(130, NULL, 'gaza', 1, 101, 11.120000, 11.110000, 1, '2023-07-26 06:56:54', '2023-07-26 06:56:54', NULL),
(131, NULL, 'gaza', 1, 102, 11.120000, 11.110000, 1, '2023-07-26 06:57:25', '2023-07-26 06:57:25', NULL),
(132, NULL, 'gaza', 1, 103, 11.120000, 11.110000, 1, '2023-07-26 06:57:56', '2023-07-26 06:57:56', NULL),
(133, NULL, 'gaza', 1, 104, 11.120000, 11.110000, 1, '2023-07-26 06:58:49', '2023-07-26 06:58:49', NULL),
(134, NULL, 'gaza', 1, 106, 11.120000, 11.110000, 1, '2023-07-26 06:59:15', '2023-07-26 06:59:15', NULL),
(135, NULL, 'gaza', 1, 107, 11.120000, 11.110000, 1, '2023-07-26 07:04:59', '2023-07-26 07:04:59', NULL),
(136, NULL, 'gaza', 1, 109, 11.120000, 11.110000, 1, '2023-07-26 07:05:32', '2023-07-26 07:05:32', NULL),
(137, NULL, 'gaza', 1, 110, 11.120000, 11.110000, 1, '2023-07-26 07:07:34', '2023-07-26 07:07:34', NULL),
(138, NULL, 'gaza', 1, 111, 11.120000, 11.110000, 1, '2023-07-26 07:08:04', '2023-08-15 07:03:46', NULL),
(139, NULL, 'gaza', 1, 117, 11.120000, 11.110000, 1, '2023-07-26 07:16:26', '2023-08-15 07:00:23', NULL),
(140, NULL, 'رفح', 2, 117, 111.111000, -34.397000, 0, '2023-08-12 05:45:26', '2023-08-15 07:02:36', NULL),
(141, 'المنزل الثاني', 'غزة', NULL, 117, NULL, NULL, 0, '2023-08-12 05:56:15', '2023-08-15 07:02:36', NULL),
(142, NULL, 'النصر55', NULL, 83, 36.122000, 34.532000, 0, '2023-08-15 08:52:05', '2023-08-15 08:52:05', NULL),
(143, 'النصر55', 'النصر55', NULL, 83, 36.122000, 34.532000, 0, '2023-08-15 08:53:45', '2023-09-05 06:59:52', NULL),
(144, 'النصر55', 'النصر55', NULL, 83, 36.122000, 34.532000, 0, '2023-08-15 08:54:27', '2023-08-15 08:54:27', NULL),
(145, 'النصر55', 'النصر55', NULL, 83, 36.122000, 34.532000, 0, '2023-08-15 08:55:18', '2023-08-15 08:55:18', NULL),
(146, 'النصر55', 'النصر55', NULL, 83, 36.122000, 34.532000, 0, '2023-08-15 08:56:00', '2023-08-15 08:56:00', NULL),
(147, 'الجلاء', 'النصر', NULL, 83, -122.404004, 37.774905, 0, '2023-08-15 08:56:26', '2023-08-30 14:54:37', NULL),
(148, NULL, 'يبلي', 3, 120, NULL, NULL, 1, '2023-08-19 07:56:28', '2023-08-19 08:00:18', NULL),
(149, 'العمل', 'رفح', NULL, 66, NULL, NULL, 0, '2023-08-22 18:06:24', '2023-08-22 18:06:24', NULL),
(150, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 09:49:59', '2023-08-30 14:15:38', NULL),
(151, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 09:51:51', '2023-08-23 09:51:51', NULL),
(152, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 09:52:42', '2023-08-23 09:52:42', NULL),
(153, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 09:54:17', '2023-08-23 09:54:17', NULL),
(154, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 09:54:36', '2023-08-23 09:54:36', NULL),
(155, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 09:56:52', '2023-08-23 09:56:52', NULL),
(156, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 09:57:10', '2023-09-05 06:59:52', NULL),
(157, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:10:18', '2023-08-23 10:10:18', NULL),
(158, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:11:06', '2023-08-28 19:41:20', NULL),
(159, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:11:13', '2023-08-31 07:05:30', NULL),
(160, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:15:14', '2023-08-23 10:15:14', NULL),
(161, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:16:27', '2023-08-23 10:16:27', NULL),
(162, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:17:04', '2023-08-23 10:17:04', NULL),
(163, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:17:25', '2023-08-23 10:17:25', NULL),
(164, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:17:44', '2023-08-23 10:17:44', NULL),
(165, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:18:15', '2023-08-23 10:18:15', NULL),
(166, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:19:18', '2023-08-23 10:19:18', NULL),
(167, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:20:00', '2023-08-23 10:20:00', NULL),
(168, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:20:23', '2023-08-23 10:20:23', NULL),
(169, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:21:07', '2023-08-23 10:21:07', NULL),
(170, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:22:32', '2023-08-23 10:22:32', NULL),
(171, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:22:59', '2023-08-23 10:22:59', NULL),
(172, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:23:39', '2023-08-23 10:23:39', NULL),
(173, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:24:07', '2023-08-23 10:24:07', NULL),
(174, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:24:46', '2023-08-23 10:24:46', NULL),
(175, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-23 10:30:27', '2023-08-23 10:30:27', NULL),
(176, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:32:11', '2023-08-24 09:32:11', NULL),
(177, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:33:38', '2023-08-24 09:33:38', NULL),
(178, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:36:42', '2023-08-24 09:36:42', NULL),
(179, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:37:49', '2023-08-24 09:37:49', NULL),
(180, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:44:00', '2023-08-24 09:44:00', NULL),
(181, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:45:29', '2023-08-24 09:45:29', NULL),
(182, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:46:12', '2023-08-24 09:46:12', NULL),
(183, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:47:20', '2023-08-24 09:47:20', NULL),
(184, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:48:01', '2023-08-24 09:48:01', NULL),
(185, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:49:21', '2023-08-24 09:49:21', NULL),
(186, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:49:44', '2023-08-24 09:49:44', NULL),
(187, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:50:41', '2023-08-24 09:50:41', NULL),
(188, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:53:31', '2023-08-24 09:53:31', NULL),
(189, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:56:08', '2023-08-24 09:56:08', NULL),
(190, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:57:09', '2023-08-24 09:57:09', NULL),
(191, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 09:59:39', '2023-08-24 09:59:39', NULL),
(192, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:06:25', '2023-08-24 10:06:25', NULL),
(193, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:06:42', '2023-08-24 10:06:42', NULL),
(194, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:07:25', '2023-08-24 10:07:25', NULL),
(195, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:07:50', '2023-08-24 10:07:50', NULL),
(196, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:09:16', '2023-08-24 10:09:16', NULL),
(197, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:09:33', '2023-08-24 10:09:33', NULL),
(198, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:10:05', '2023-08-24 10:10:05', NULL),
(199, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:11:18', '2023-08-24 10:11:18', NULL),
(200, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:12:23', '2023-08-24 10:12:23', NULL),
(201, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:14:21', '2023-08-24 10:14:21', NULL),
(202, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:14:37', '2023-08-24 10:14:37', NULL),
(203, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:15:16', '2023-08-24 10:15:16', NULL),
(204, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:16:42', '2023-08-24 10:16:42', NULL),
(205, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:17:18', '2023-08-24 10:17:18', NULL),
(206, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:17:45', '2023-08-24 10:17:45', NULL),
(207, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:18:27', '2023-08-24 10:18:27', NULL),
(208, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:19:02', '2023-08-24 10:19:02', NULL),
(209, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:19:55', '2023-08-24 10:19:55', NULL),
(210, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:21:49', '2023-08-24 10:21:49', NULL),
(211, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:22:13', '2023-08-24 10:22:13', NULL),
(212, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-24 10:25:46', '2023-08-24 10:25:46', NULL),
(213, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 15:39:31', '2023-08-25 15:39:31', NULL),
(214, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 15:40:59', '2023-08-25 15:40:59', NULL),
(215, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 15:41:42', '2023-08-25 15:41:42', NULL),
(216, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 15:48:56', '2023-08-25 15:48:56', NULL),
(217, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 16:11:37', '2023-08-25 16:11:37', NULL),
(218, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 16:12:39', '2023-08-25 16:12:39', NULL),
(219, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 16:13:26', '2023-08-25 16:13:26', NULL),
(220, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 16:14:29', '2023-08-25 16:14:29', NULL),
(221, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 16:15:42', '2023-08-25 16:15:42', NULL),
(222, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 16:18:17', '2023-08-25 16:18:17', NULL),
(223, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 16:20:17', '2023-08-25 16:20:17', NULL),
(224, 'العمل', 'النصر', NULL, 83, -123.404004, 38.774905, 0, '2023-08-25 16:28:06', '2023-08-25 16:42:18', NULL),
(225, NULL, 'النصر', NULL, 83, -123.404004, 38.774905, 0, '2023-08-25 16:43:21', '2023-08-25 16:43:21', NULL),
(226, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 17:37:22', '2023-08-25 17:37:22', NULL),
(227, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 17:37:53', '2023-08-25 17:37:53', NULL),
(228, 'العمل', 'رفح', NULL, 83, NULL, NULL, 0, '2023-08-25 17:39:05', '2023-08-30 13:21:43', NULL),
(229, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:40:12', '2023-08-25 17:40:12', NULL),
(230, 'العمل', 'رفح', NULL, 76, NULL, NULL, 0, '2023-08-25 17:41:07', '2023-09-09 10:46:07', NULL),
(231, 'العمل', 'رفح', NULL, 76, NULL, NULL, 0, '2023-08-25 17:41:58', '2023-08-30 12:56:20', NULL),
(232, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:42:23', '2023-08-25 17:42:23', NULL),
(233, 'العمل', 'رفح', NULL, 76, NULL, NULL, 0, '2023-08-25 17:43:54', '2023-08-31 07:47:18', NULL),
(234, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:44:08', '2023-08-25 17:44:08', NULL),
(235, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:44:18', '2023-08-25 17:44:18', NULL),
(236, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:44:46', '2023-08-25 17:44:46', NULL),
(237, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:45:55', '2023-08-25 17:45:55', NULL),
(238, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:46:31', '2023-08-25 17:46:31', NULL),
(239, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:47:41', '2023-08-25 17:47:41', NULL),
(240, 'العمل', 'رفح', NULL, 84, NULL, NULL, 0, '2023-08-25 17:55:29', '2023-08-25 17:55:29', NULL),
(241, 'العمل', 'رفح', NULL, 44, -122.404004, 37.774905, 0, '2023-08-25 17:56:00', '2023-09-16 08:26:53', NULL),
(242, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 17:56:40', '2023-09-17 06:59:12', NULL),
(243, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 17:59:43', '2023-08-25 17:59:43', NULL),
(244, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:03:56', '2023-08-25 18:03:56', NULL),
(245, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:04:41', '2023-08-25 18:04:41', NULL),
(246, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:05:24', '2023-08-25 18:05:24', NULL),
(247, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:05:59', '2023-08-25 18:05:59', NULL),
(248, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:06:48', '2023-08-25 18:06:48', NULL),
(249, 'العمل', 'النصر', NULL, 44, -123.404004, 38.774905, 0, '2023-08-25 18:07:23', '2023-09-17 06:59:12', NULL),
(250, 'العمل القديم', 'خانيونس', NULL, 44, NULL, NULL, 0, '2023-08-25 18:07:23', '2023-08-28 18:52:33', NULL),
(251, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:09:23', '2023-08-25 18:09:23', NULL),
(252, 'العمل', 'خانيونس', NULL, 44, NULL, NULL, 0, '2023-08-25 18:09:23', '2023-08-25 18:09:23', NULL),
(253, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:10:46', '2023-08-25 18:10:46', NULL),
(254, 'العمل', 'خانيونس', NULL, 44, -122.404004, 37.774905, 0, '2023-08-25 18:10:46', '2023-09-16 13:11:58', NULL),
(255, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:10:58', '2023-08-25 18:10:58', NULL),
(256, 'العمل', 'خانيونس', NULL, 44, NULL, NULL, 0, '2023-08-25 18:10:58', '2023-08-30 14:49:45', NULL),
(257, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:11:10', '2023-08-25 18:11:10', NULL),
(258, 'العمل', 'خانيونس', NULL, 44, NULL, NULL, 0, '2023-08-25 18:11:10', '2023-08-30 12:46:44', NULL),
(259, 'العمل', 'النصر', NULL, 44, -123.990000, 38.990000, 0, '2023-08-25 18:11:24', '2023-08-30 12:48:20', NULL),
(260, 'العمل', 'النصر', NULL, 44, -123.404004, 38.774905, 0, '2023-08-25 18:11:24', '2023-08-25 18:32:39', NULL),
(261, 'العمل', 'رفح', NULL, 44, NULL, NULL, 0, '2023-08-25 18:33:37', '2023-08-25 18:33:37', NULL),
(262, 'العمل', 'خانيونس', NULL, 44, NULL, NULL, 0, '2023-08-25 18:33:37', '2023-08-28 19:22:25', NULL),
(263, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-08-25 19:42:12', '2023-08-25 19:42:12', NULL),
(264, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-08-25 19:42:12', '2023-08-25 19:42:12', NULL),
(265, 'العمل', 'النصر', NULL, 77, -123.404004, 38.774905, 0, '2023-08-25 19:42:27', '2023-08-25 19:43:12', NULL),
(266, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-08-25 19:42:27', '2023-08-25 19:42:27', NULL),
(267, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-08-26 16:03:11', '2023-08-26 20:15:48', NULL),
(268, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-08-26 16:03:11', '2023-08-26 20:15:48', NULL),
(269, 'العمل', 'النصر', NULL, 77, -123.404004, 38.774905, 0, '2023-08-26 16:03:24', '2023-08-26 16:04:08', NULL),
(270, 'العمل', 'النصر', NULL, 77, -123.404004, 38.774905, 0, '2023-08-26 16:03:24', '2023-08-26 16:04:23', NULL),
(271, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-08-26 20:41:48', '2023-08-26 20:41:48', NULL),
(272, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-08-26 20:41:48', '2023-08-26 20:41:48', NULL),
(273, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-08-26 20:42:50', '2023-08-26 20:42:50', NULL),
(274, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-08-26 20:42:50', '2023-08-26 20:42:50', NULL),
(275, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-08-26 20:43:39', '2023-08-26 20:43:39', NULL),
(276, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-08-26 20:43:39', '2023-08-26 20:43:39', NULL),
(277, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-08-26 20:44:05', '2023-08-26 20:44:05', NULL),
(278, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-08-26 20:44:05', '2023-08-26 20:44:05', NULL),
(279, 'المنزل', 'غزة', NULL, 121, NULL, NULL, 0, '2023-08-27 05:01:53', '2023-08-31 07:05:23', NULL),
(280, 'العمل', 'البريج', NULL, 121, NULL, NULL, 0, '2023-08-27 05:01:53', '2023-09-05 07:16:17', NULL),
(281, 'المنزل الاول', 'غزة', NULL, 121, NULL, NULL, 0, '2023-08-27 05:20:55', '2023-08-27 05:20:55', NULL),
(282, 'المنزل الثاني', 'خانيونس', NULL, 121, NULL, NULL, 0, '2023-08-27 05:20:55', '2023-08-31 07:05:23', NULL),
(283, 'المنزل', 'البريج', NULL, 99, NULL, NULL, 0, '2023-08-27 15:57:00', '2023-08-27 15:57:00', NULL),
(284, NULL, 'fff', 2, 122, NULL, NULL, 1, '2023-08-28 08:23:43', '2023-08-28 08:23:43', NULL),
(285, 'work', 'الغفري', NULL, NULL, -123.990000, 38.990000, 0, '2023-08-28 19:52:11', '2023-08-28 19:52:11', NULL),
(286, 'work', 'الغفري', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 19:53:23', '2023-08-28 19:53:23', NULL),
(287, 'work', 'الغفري', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 19:54:42', '2023-08-28 19:54:42', NULL),
(288, 'work', 'الغفري', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 19:54:49', '2023-08-28 19:54:49', NULL),
(289, 'ddd', 'الغفري', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 19:55:06', '2023-08-28 19:55:28', NULL),
(290, 'work', 'الغفري', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 19:59:01', '2023-08-28 19:59:57', NULL),
(291, 'الجديد5', 'الغفري-جديد', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 20:02:30', '2023-08-28 20:03:34', NULL),
(292, 'work55', 'الغفري-جديد55', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 20:06:22', '2023-08-28 20:06:52', NULL),
(293, 'test', 'الغفري-جديد', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 20:09:18', '2023-08-28 20:09:18', NULL),
(294, 'd', 'الغفري-جديد', NULL, 83, -123.990000, 38.990000, 0, '2023-08-28 20:55:35', '2023-08-28 20:55:35', NULL),
(295, 'test5', 'test5', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 07:28:52', '2023-09-05 07:28:52', NULL),
(296, 'test', 'test', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 07:29:42', '2023-09-05 07:29:42', NULL),
(297, 'test', 'test', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 07:29:57', '2023-09-05 07:29:57', NULL),
(298, 'test', 'test5', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 07:30:38', '2023-09-05 07:30:38', NULL),
(299, 'New Title', 'New address', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 07:30:49', '2023-09-05 07:33:46', NULL),
(300, 'New Title', 'New address', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 07:35:37', '2023-09-05 07:41:15', NULL),
(301, 'test5', 'test5', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 07:41:34', '2023-09-05 07:41:34', NULL),
(302, 'test', 'test', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 07:42:42', '2023-09-05 07:43:02', NULL),
(304, 'test', 'test', NULL, 121, 11.212000, 12.223000, 0, '2023-09-05 09:42:18', '2023-09-05 09:49:15', '2023-09-05 09:49:15'),
(305, 'test', 'test', NULL, 121, 11.212000, 12.223000, 0, '2023-09-05 09:42:45', '2023-09-05 09:42:45', NULL),
(306, 'test', 'test5', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 09:59:05', '2023-09-05 09:59:16', NULL),
(307, 'test to5', 'rest to5', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 10:02:54', '2023-09-05 10:02:54', NULL),
(308, 'test to599', 'rest to5000', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 10:03:07', '2023-09-05 10:03:32', NULL),
(309, 'test to', 'rest to', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 10:04:05', '2023-09-05 10:04:05', NULL),
(310, 'test to', 'rest to', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 10:04:17', '2023-09-05 10:04:17', NULL),
(311, 'test to', 'rest to', NULL, 121, 55.230000, 53.222100, 0, '2023-09-05 10:04:22', '2023-09-05 10:04:22', NULL),
(312, 'test', 'test', NULL, 121, 11.212000, 12.223000, 0, '2023-09-05 14:13:58', '2023-09-05 14:13:58', NULL),
(313, 'test', 'test', NULL, 121, 11.212000, 12.223000, 0, '2023-09-05 14:14:02', '2023-09-05 14:14:02', NULL),
(314, 'test5', 'test5', NULL, 121, 11.212000, 12.223000, 0, '2023-09-05 14:15:43', '2023-09-05 14:16:37', '2023-09-05 14:16:37'),
(315, 'test5', 'test5', NULL, 121, -122.404004, 37.774905, 0, '2023-09-05 15:39:05', '2023-09-05 15:39:05', NULL),
(316, 'test A', 'test B', NULL, 121, -122.404004, 37.774905, 0, '2023-09-05 15:41:56', '2023-09-05 15:43:04', NULL),
(317, 'المنزل الثاني', 'رمزون الغفري', NULL, 121, -122.404004, 37.774905, 0, '2023-09-05 15:44:00', '2023-09-05 15:44:36', NULL),
(318, 'المنزل الثاني', 'رمزون الغفري', NULL, 121, -122.404004, 37.774905, 0, '2023-09-05 15:45:06', '2023-09-05 15:45:06', NULL),
(319, 'test to5', 'rest to5', NULL, 121, -122.404004, 37.774905, 0, '2023-09-06 05:28:05', '2023-09-06 09:41:21', NULL),
(320, 'test', 'test', NULL, 121, -122.404004, 37.774905, 0, '2023-09-06 05:28:32', '2023-09-06 09:41:08', NULL),
(321, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-09-06 07:43:54', '2023-09-06 07:43:54', NULL),
(322, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-09-06 07:43:54', '2023-09-06 07:43:54', NULL),
(323, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-09-06 07:44:11', '2023-09-06 07:44:11', NULL),
(324, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-09-06 07:44:11', '2023-09-06 07:44:11', NULL),
(325, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-09-06 07:44:22', '2023-09-06 07:44:22', NULL),
(326, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-09-06 07:44:22', '2023-09-06 07:44:22', NULL),
(327, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-09-06 07:46:32', '2023-09-06 07:46:32', NULL),
(328, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-09-06 07:46:32', '2023-09-06 07:46:32', NULL),
(329, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-09-06 07:47:08', '2023-09-06 07:47:08', NULL),
(330, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-09-06 07:47:08', '2023-09-06 07:47:08', NULL),
(331, 'العمل', 'رفح', NULL, 77, -122.404004, 37.774905, 0, '2023-09-06 08:02:27', '2023-09-06 08:04:31', NULL),
(332, 'العمل', 'خانيونس', NULL, 77, -122.404004, 37.774905, 0, '2023-09-06 08:02:27', '2023-09-06 08:04:43', NULL),
(333, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-09-07 08:12:58', '2023-09-07 08:12:58', NULL),
(334, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-09-07 08:12:58', '2023-09-07 08:12:58', NULL),
(335, 'العمل', 'رفح', NULL, 77, NULL, NULL, 0, '2023-09-07 08:15:31', '2023-09-07 08:15:31', NULL),
(336, 'العمل', 'خانيونس', NULL, 77, NULL, NULL, 0, '2023-09-07 08:15:31', '2023-09-07 08:15:31', NULL),
(338, 'العمل', 'رفح', NULL, 77, -122.404004, 37.774905, 0, '2023-09-13 07:51:16', '2023-09-13 07:53:22', NULL),
(339, 'العمل', 'خانيونس', NULL, 77, -122.404004, 37.774905, 0, '2023-09-13 07:51:16', '2023-09-13 07:55:35', NULL),
(340, 'العمل', 'رفح', NULL, 121, NULL, NULL, 0, '2023-09-13 08:18:58', '2023-09-13 08:18:58', NULL),
(341, 'العمل', 'خانيونس', NULL, 121, NULL, NULL, 0, '2023-09-13 08:18:58', '2023-09-13 08:18:58', NULL),
(342, 'العمل', 'رفح', NULL, 121, NULL, NULL, 0, '2023-09-13 08:23:23', '2023-09-13 08:23:23', NULL),
(343, 'العمل', 'خانيونس', NULL, 121, NULL, NULL, 0, '2023-09-13 08:23:23', '2023-09-13 08:23:23', NULL),
(344, 'العمل', 'رفح', NULL, 121, -122.404004, 37.774905, 0, '2023-09-13 08:24:27', '2023-09-13 08:44:26', NULL),
(345, 'العمل', 'خانيونس', NULL, 121, -122.404004, 37.774905, 0, '2023-09-13 08:24:27', '2023-09-13 08:44:38', NULL),
(346, NULL, 'test55', 3, 130, NULL, NULL, 1, '2023-09-13 10:41:43', '2023-09-13 10:41:43', NULL),
(347, 'العمل', 'رفح', NULL, 77, -122.404004, 37.774905, 0, '2023-09-13 11:51:59', '2023-09-13 11:54:15', NULL),
(348, 'العمل', 'خانيونس', NULL, 77, -122.404004, 37.774905, 0, '2023-09-13 11:51:59', '2023-09-13 11:56:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `drivers`
--

CREATE TABLE `drivers` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gender` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mobile` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_card_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_card_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_card_expire_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `license_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `license_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `license_expire_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_id` bigint UNSIGNED DEFAULT NULL,
  `car_id` bigint UNSIGNED DEFAULT NULL,
  `car_category_id` bigint UNSIGNED DEFAULT NULL,
  `car_model` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `online` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `free` tinyint DEFAULT NULL,
  `location_lon` double(10,6) DEFAULT NULL,
  `location_lat` double(10,6) DEFAULT NULL,
  `forget_password_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fcm_token` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `drivers`
--

INSERT INTO `drivers` (`id`, `name`, `email`, `gender`, `mobile`, `password`, `id_card_number`, `id_card_image`, `id_card_expire_date`, `license_number`, `license_image`, `license_expire_date`, `address`, `image`, `office_id`, `car_id`, `car_category_id`, `car_model`, `status`, `online`, `free`, `location_lon`, `location_lat`, `forget_password_code`, `fcm_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Al Sham', NULL, NULL, '059632589', 'dfgdfg', NULL, NULL, NULL, NULL, NULL, NULL, 'Gaza', '42423.jpg', 84, 2, NULL, '2023', 'Enabled', '1', 1, NULL, NULL, NULL, NULL, '2023-07-03 08:02:48', '2023-07-09 06:42:17', NULL),
(2, 'sdfsd', NULL, NULL, '323', '$2y$10$Qxuy0lAZAHb8jUzB/uxese1xyhMWdHF5YqS8dhT0lcQsQKG.t7pOS', NULL, NULL, NULL, NULL, NULL, NULL, 'fsdf', NULL, 7, 2, NULL, '3232', 'Disabled', '1', 0, 3.000000, 3.000000, NULL, NULL, '2023-07-01 11:38:33', '2023-07-09 07:17:27', NULL),
(3, 'sas', NULL, NULL, '3333', '$2y$10$5JsAPd62EOlKqDvwp49kkOg1ZLGpSlAokwXJmxnXoPEAEuMj1yAMq', NULL, NULL, NULL, NULL, NULL, NULL, 'cvbd', NULL, 7, 3, NULL, '333', 'Disabled', '1', 0, 3.000000, 3.000000, NULL, NULL, '2023-07-01 11:40:35', '2023-07-09 07:30:37', NULL),
(4, 'sdsd', NULL, NULL, '4343', '$2y$10$fvR2DC1CnsVq2Lkp5o9JfewowyaBJueiIujs1PCHDnFgc1VvV.xzO', NULL, NULL, NULL, NULL, NULL, NULL, 'wdf', NULL, 7, 4, NULL, '3232', 'Enabled', '1', 0, 33.000000, 34.000000, NULL, NULL, '2023-07-01 11:44:33', '2023-07-09 07:35:22', NULL),
(5, 'sds', NULL, NULL, '32', '$2y$10$CIyDcHwCXYqfLAChP0gsuuZ1nxv/M.WFNv4qIbmzhL/X.LtcH2bGm', NULL, NULL, NULL, NULL, NULL, NULL, 'sdsd', NULL, 1, 5, NULL, '2015', 'Enabled', '1', 0, 2.000000, 2.000000, NULL, NULL, '2023-07-01 11:47:18', '2023-07-31 06:43:54', '2023-07-31 06:43:54'),
(6, 'sdsdsdsdsd', NULL, NULL, '222', '$2y$10$VuHAyDlgP2sRT752KnDraupHa1IlNLBOa00r8nbUbd3ejndNY2idG', NULL, NULL, NULL, NULL, NULL, NULL, 'sd', NULL, NULL, NULL, NULL, '2015', 'Disabled', '1', 0, 111.000000, 102.000000, NULL, NULL, '2023-07-01 11:50:19', '2023-07-09 09:02:55', NULL),
(9, 'wewew', NULL, NULL, '333332', '$2y$10$khIOgbGcZPaTjOqxZApOledgKDvZzKyVVMG3jMVu4AIuPCTnkZ/Xu', NULL, NULL, NULL, NULL, NULL, NULL, 'cd', NULL, 1, 4, NULL, '2015', 'Enabled', '1', 0, 55.000000, 555.000000, NULL, NULL, '2023-07-01 11:51:30', '2023-07-31 06:43:54', '2023-07-31 06:43:54'),
(10, 'tgrt', NULL, NULL, '344354660', '$2y$10$VuKaTSMH.rFn0dyz2jPLO.B6KQ/n4Hg3okZolQExFqQOQ5ZoddUw6', NULL, NULL, NULL, NULL, NULL, NULL, 'bb', '17727.jpeg', 1, 2, NULL, '2015', 'Enabled', '1', 1, 44.000000, 4.000000, NULL, NULL, '2023-07-01 11:54:56', '2023-07-31 06:43:54', '2023-07-31 06:43:54'),
(11, 'ffff', NULL, NULL, '0596969696', '$2y$10$mG.3RmnyUlEntdyIilA6jOwjhagau5RBcuVWE67MlXSB1KppD9KyO', NULL, NULL, NULL, NULL, NULL, NULL, 'gazaaaaaa', '42423.jpg', 1, 5, NULL, '3232', 'Disabled', '1', 0, 111.000000, 102.000000, NULL, NULL, '2023-07-01 11:55:58', '2023-07-31 06:43:54', '2023-07-31 06:43:54'),
(12, 'Khalid Khalid', NULL, NULL, '123456', '$2y$10$vFNlVP1F8r8PaFybjjOadu/HD0sSfi3AGztouBiF3d/fN9z7LSvCS', NULL, NULL, NULL, NULL, NULL, NULL, 'Gaza', '80723.jpg', 78, 5, NULL, '2023', 'Enabled', '1', 0, 148.111220, 149.111110, NULL, NULL, '2023-07-11 05:05:02', '2023-07-11 05:43:26', NULL),
(13, 'Morad Mohammed', NULL, NULL, '12345599', '$2y$10$Tk/rzpg/uganodKRyP.wm.enNvUNhcwkTA0w.avPsYZxkhLmafXG6', NULL, NULL, NULL, NULL, NULL, NULL, 'khanyounis', NULL, 78, 4, NULL, '2020', 'Enabled', '1', 1, 111.111000, 112.221000, NULL, NULL, '2023-07-11 05:16:43', '2023-07-11 05:51:47', NULL),
(14, 'mohammed', NULL, NULL, '563249', '$2y$10$LqAnQClDPrGzIoGaNZJlvOOEDZ//Tm58rECPCuygeBF6dAVCwkLjm', NULL, NULL, NULL, NULL, NULL, NULL, 'غزة', NULL, 79, 4, NULL, '2023', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-07-12 16:37:57', '2023-07-12 16:39:20', NULL),
(15, 'Mohammed Mohammed', NULL, NULL, '55632', '$2y$10$rYKR0driyI5j1FcyQaklnul0BiZ.yaXqzQzjhKLuScvXbw4AmhY4W', NULL, NULL, NULL, NULL, NULL, NULL, 'asd', '52713.png', 83, 4, NULL, '2032', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-07-16 05:53:43', '2023-07-16 05:55:11', NULL),
(16, 'محمود زياد', NULL, NULL, '8895532', '$2y$10$PE7bYpiDRdXyObDx2mYwzeZnHz0t3lMWrKRUeF65EuuMXDLyaEH4S', NULL, NULL, NULL, NULL, NULL, NULL, 'غزة', '22976.jpg', 84, 5, NULL, '2016', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-07-16 15:55:43', '2023-07-19 10:02:10', '2023-07-19 10:02:10'),
(17, 'غسان', NULL, NULL, '052145214', '$2y$10$xxyBfy/jDEC4YjqfRtoP.uTbL4RqLoVes1FoxWCQvZzlHFJ2ClvpG', NULL, NULL, NULL, NULL, NULL, NULL, 'غزة', '72193.png', 84, 4, NULL, '2023', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-07-17 08:46:26', '2023-07-19 10:02:10', '2023-07-19 10:02:10'),
(18, 'مازن موسى', NULL, NULL, '88748', '$2y$10$Oh3KoWVfLaZqkFb4kXYxROOLuZftJcSNHMx5Qcx7Fc4NNNWA0bWYO', NULL, NULL, NULL, NULL, NULL, NULL, 'غزة', '41204.jpg', 84, 4, NULL, '2023', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-07-17 09:07:02', '2023-07-19 10:02:10', '2023-07-19 10:02:10'),
(19, 'علي خالد', NULL, NULL, '225552', '$2y$10$cCkycEiCkWneYsj80K68eu28b7G3He/m638R.zXvk.DRgISA6z2zW', NULL, NULL, NULL, NULL, NULL, NULL, 'رفح', '70999.png', 84, 4, NULL, '2015', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-07-18 15:01:09', '2023-07-19 10:02:10', '2023-07-19 10:02:10'),
(20, 'محمود سالم', NULL, NULL, '35803', '$2y$10$x56GHL9daP9VE0yBNTctz.9plsgpK7Qt6eF3K1RY50rky3vb1AK.G', '5555699609', '88213.jpeg', '12-02-2026', '10004', '40670.jpg', '12-10-2024', 'رفح', '90120.jpeg', 84, 2, 3, '2023', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, 'ec_-N5rkR1SRK8WohVL6Zh:APA91bELrZM3qd5hAyscsNoJE0zwrD8TckdURYdmV0AQ871vywDj8pd2_iRTafLS5AB8tM5H-utai4tTHDovHY7Pp0nLKwzzccZ-RQAc78Xm26Qav3pyFy9mWqF7_dYwtHBrMHNjqUqB', '2023-07-18 17:52:45', '2023-09-17 08:17:42', NULL),
(25, 'Amro ahmed', NULL, NULL, '125421509', '$2y$10$SJifPxl6PHpetOdoGW0GjuT7YOTmS2uvxzGEz4wM/tfVgxVrtIUTK', NULL, NULL, NULL, NULL, NULL, NULL, 'gaza', NULL, 84, 1, 10, '2023', 'Enabled', '1', 0, 11.120000, 11.110000, NULL, '999999', '2023-07-23 06:21:41', '2023-08-31 07:04:13', NULL),
(27, 'AA ZZ', NULL, NULL, '1254215099', '$2y$10$0b1HVI0eORh4dQTgwQVOg.fSz.A26NV6sgBjWq3uFFu6sYUdTpHAq', NULL, NULL, NULL, NULL, NULL, NULL, 'gaza', '24782.jpg', 84, 1, 10, '2023', 'Enabled', '0', 0, 11.120000, 11.110000, NULL, NULL, '2023-07-23 06:23:55', '2023-08-14 07:35:56', NULL),
(28, 'AA ZZ', NULL, NULL, '12542150909', '$2y$10$0b1HVI0eORh4dQTgwQVOg.fSz.A26NV6sgBjWq3uFFu6sYUdTpHAq', NULL, NULL, NULL, NULL, NULL, NULL, 'gaza', '24782.jpg', 97, 1, 10, '2023', 'Enabled', '1', 0, 11.120000, 11.110000, NULL, NULL, '2023-07-23 06:23:55', '2023-07-31 07:33:47', '2023-07-31 07:33:47'),
(29, 'Test', NULL, NULL, '88585', '$2y$10$0lxAnfMOb.T7Oymq4eeP6uN8b0bgkZnYr5b9eFiGt.R4Lu/uIvOny', NULL, NULL, NULL, NULL, NULL, NULL, 'test55', '94863.jpeg', 84, 5, 14, '2015', 'Enabled', '1', 0, 111.111000, 3.000000, NULL, NULL, '2023-08-07 07:46:05', '2023-08-12 05:50:52', NULL),
(30, 'mohammed', NULL, NULL, '22023', '$2y$10$7UdZ/WdIRhGnB59ouN6gkuIgHnG//1i40k1/Nj2Xv07kWBzhpp0K2', NULL, NULL, NULL, NULL, NULL, NULL, 'test55', NULL, 84, 5, 13, '2015', 'Disabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-08-07 07:48:04', '2023-08-12 05:56:15', NULL),
(31, 'علي علي', NULL, NULL, '885025', '$2y$10$loSOCmXwMVOEfI6olKs.PO/l3qvSsOh3cohfWyk/Fru41WMK2sQWy', NULL, NULL, NULL, NULL, NULL, NULL, 'غزة', NULL, 84, 3, 6, '2023', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-08-12 06:14:49', '2023-08-12 06:17:58', NULL),
(32, 'ssss', NULL, NULL, '7847854', '$2y$10$oI3ghlHxzgJ.8YSVa8hwMOAr/RC/09wlUKSubzGgmz5AmsIMf/13i', NULL, NULL, NULL, NULL, NULL, NULL, 'ss', NULL, 84, 4, 27, '2023', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-08-12 06:18:27', '2023-08-15 05:13:10', NULL),
(33, 'morad', NULL, NULL, '2030542', '$2y$10$G2lP2tV6OugLFSLSw3QqJuyJpiiTB51LNoF9Gk6ZA42463mN7.Q/u', NULL, NULL, NULL, NULL, NULL, NULL, 'test55', NULL, 84, 5, 14, '2023', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, 'ec_-N5rkR1SRK8WohVL6Zh:APA91bELrZM3qd5hAyscsNoJE0zwrD8TckdURYdmV0AQ871vywDj8pd2_iRTafLS5AB8tM5H-utai4tTHDovHY7Pp0nLKwzzccZ-RQAc78Xm26Qav3pyFy9mWqF7_dYwtHBrMHNjqUqB', '2023-08-14 04:48:38', '2023-08-19 08:53:43', NULL),
(34, 'علي الخطيب', NULL, NULL, '998566', '$2y$10$u8tjF3jDfsqmq/Ruk6QR.uVOU8x..BjhiDOKVYrOiJYUCT2nZR1NG', NULL, NULL, NULL, NULL, NULL, NULL, 'غزة', NULL, 84, 4, 12, '3232', 'Enabled', '1', 0, 111.000000, -34.397000, NULL, NULL, '2023-08-19 07:00:35', '2023-08-19 08:52:31', NULL),
(35, 'عمرو موسى', NULL, NULL, '888545', '$2y$10$FYwdjf2664KONdnrQlgqvuW5Mzw8J2luwI1x4ZBLc17LnI//nBrLm', NULL, NULL, NULL, NULL, NULL, NULL, 'الشاطئ', NULL, 84, 2, 4, '2015', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-08-19 07:01:24', '2023-08-27 05:30:43', NULL),
(36, 'sds', NULL, NULL, '23232323', '$2y$10$Xe4NlfvQpUfr5c/Noox3/Ozh0tNLB4gfaburT.3ak7pGbzUgDCPY2', NULL, NULL, NULL, NULL, NULL, NULL, 'سيبسيب', NULL, 84, 5, 13, '2015', 'Enabled', '1', 0, 111.111000, -34.397000, NULL, NULL, '2023-08-19 07:51:26', '2023-09-09 10:46:07', NULL),
(37, 'باسم ابو عابد', NULL, NULL, '802202', '$2y$10$DEZ8T7Jj1pJJJ0SNTmB79etdUcnCd5f2QPRAcO2Vg2A7sHthIcRzS', NULL, NULL, NULL, NULL, NULL, NULL, 'الوسطى- النصيرات', '24061.jpg', 84, 5, 14, '2015', 'Enabled', '1', 1, 111.111000, -34.397000, NULL, '55555', '2023-08-26 17:21:49', '2023-09-17 08:11:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `driver_locations`
--

CREATE TABLE `driver_locations` (
  `id` bigint UNSIGNED NOT NULL,
  `driver_id` bigint UNSIGNED DEFAULT NULL,
  `location_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_long` double DEFAULT NULL,
  `location_lat` double DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `driver_locations`
--

INSERT INTO `driver_locations` (`id`, `driver_id`, `location_title`, `location_long`, `location_lat`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:00:52', '2023-08-15 08:00:52', NULL),
(2, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:17:36', '2023-08-15 08:17:36', NULL),
(3, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:25:50', '2023-08-15 08:25:50', NULL),
(4, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:28:50', '2023-08-15 08:28:50', NULL),
(5, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:37:12', '2023-08-15 08:37:12', NULL),
(6, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:42:15', '2023-08-15 08:42:15', NULL),
(7, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:44:43', '2023-08-15 08:44:43', NULL),
(8, 20, 'النصر55', 36.122, 34.532, '2023-08-15 08:49:00', '2023-08-15 08:49:00', NULL),
(9, 20, 'النصر55', 36.122, 34.532, '2023-08-15 08:52:05', '2023-08-15 08:52:05', NULL),
(10, 20, 'النصر55', 36.122, 34.532, '2023-08-15 08:56:26', '2023-08-15 08:56:26', NULL),
(11, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:56:54', '2023-08-15 08:56:54', NULL),
(12, 20, 'النصر', 36.122, 34.532, '2023-08-15 08:59:05', '2023-08-15 08:59:05', NULL),
(13, 20, 'النصر', 36.122, 34.532, '2023-08-15 09:01:01', '2023-08-15 09:01:01', NULL),
(14, 20, 'النصر99', 36.122, 34.532, '2023-08-15 09:04:07', '2023-08-15 09:04:07', NULL),
(15, 20, 'النصر99', 36.122, 34.532, '2023-08-15 09:10:27', '2023-08-15 09:10:27', NULL),
(16, 20, 'النصر99', 36.122, 34.532, '2023-08-15 09:10:38', '2023-08-15 09:10:38', NULL),
(17, 20, 'النصر99', 36.122, 34.532, '2023-08-15 09:12:43', '2023-08-15 09:12:43', NULL),
(18, 20, 'النصر99', 36.122, 34.532, '2023-08-15 09:12:59', '2023-08-15 09:12:59', NULL),
(19, 20, 'النصر99', 36.122, 34.532, '2023-08-15 09:13:13', '2023-08-15 09:13:13', NULL),
(20, 20, 'النصر99', 36.122, 34.532, '2023-08-15 09:13:29', '2023-08-15 09:13:29', NULL),
(21, 20, 'النصر99', 36.122, 34.532, '2023-08-15 09:14:03', '2023-08-15 09:14:03', NULL),
(22, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 09:14:15', '2023-08-15 09:14:15', NULL),
(23, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:17:13', '2023-08-15 17:17:13', NULL),
(24, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:17:51', '2023-08-15 17:17:51', NULL),
(25, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:18:15', '2023-08-15 17:18:15', NULL),
(26, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:42:06', '2023-08-15 17:42:06', NULL),
(27, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:45:30', '2023-08-15 17:45:30', NULL),
(28, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:45:54', '2023-08-15 17:45:54', NULL),
(29, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:52:23', '2023-08-15 17:52:23', NULL),
(30, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:52:49', '2023-08-15 17:52:49', NULL),
(31, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:53:22', '2023-08-15 17:53:22', NULL),
(32, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 17:53:42', '2023-08-15 17:53:42', NULL),
(33, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 18:12:00', '2023-08-15 18:12:00', NULL),
(34, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 18:12:50', '2023-08-15 18:12:50', NULL),
(35, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 18:14:46', '2023-08-15 18:14:46', NULL),
(36, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 18:14:59', '2023-08-15 18:14:59', NULL),
(37, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 18:16:20', '2023-08-15 18:16:20', NULL),
(38, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 18:21:20', '2023-08-15 18:21:20', NULL),
(39, 20, 'الجلاء', 36.122, 34.532, '2023-08-15 18:22:09', '2023-08-15 18:22:09', NULL),
(40, 20, 'الجلاء', 37.122, 35.532, '2023-08-15 18:50:11', '2023-08-15 18:50:11', NULL),
(41, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:10:33', '2023-08-15 19:10:33', NULL),
(42, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:13:01', '2023-08-15 19:13:01', NULL),
(43, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:13:30', '2023-08-15 19:13:30', NULL),
(44, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:14:10', '2023-08-15 19:14:10', NULL),
(45, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:15:12', '2023-08-15 19:15:12', NULL),
(46, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:18:22', '2023-08-15 19:18:22', NULL),
(47, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:22:28', '2023-08-15 19:22:28', NULL),
(48, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:22:58', '2023-08-15 19:22:58', NULL),
(49, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:31:09', '2023-08-15 19:31:09', NULL),
(50, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:31:41', '2023-08-15 19:31:41', NULL),
(51, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:32:09', '2023-08-15 19:32:09', NULL),
(52, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:32:23', '2023-08-15 19:32:23', NULL),
(53, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:33:41', '2023-08-15 19:33:41', NULL),
(54, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:34:49', '2023-08-15 19:34:49', NULL),
(55, 20, 'الجلاء', -74.006, 40.7128, '2023-08-15 19:36:36', '2023-08-15 19:36:36', NULL),
(56, 20, 'الجلاء', -74.006, 40.7128, '2023-08-15 19:37:50', '2023-08-15 19:37:50', NULL),
(57, 20, 'الجلاء', -74.006, 40.7128, '2023-08-15 19:38:17', '2023-08-15 19:38:17', NULL),
(58, 20, 'الجلاء', -74.006, 40.7128, '2023-08-15 19:39:03', '2023-08-15 19:39:03', NULL),
(59, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:44:38', '2023-08-15 19:44:38', NULL),
(60, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:45:07', '2023-08-15 19:45:07', NULL),
(61, 20, 'الجلاء', -118.2437, 34.0522, '2023-08-15 19:45:49', '2023-08-15 19:45:49', NULL),
(62, 20, 'الجلاء', -122.4194, 37.7749, '2023-08-15 19:52:29', '2023-08-15 19:52:29', NULL),
(63, 20, 'الجلاء', -122.40400448651, 37.774905322586, '2023-08-15 19:56:39', '2023-08-15 19:56:39', NULL),
(64, 20, 'الجلاء', -122.4194, 37.7749, '2023-08-16 08:53:20', '2023-08-16 08:53:20', NULL),
(65, 20, 'الجلاء', -122.4194, 37.7749, '2023-08-16 09:11:31', '2023-08-16 09:11:31', NULL),
(66, 20, 'الجلاء', -122.4194, 37.7749, '2023-08-16 09:11:54', '2023-08-16 09:11:54', NULL),
(67, 20, 'الجلاء', -122.4194, 37.7749, '2023-08-16 09:12:19', '2023-08-16 09:12:19', NULL),
(68, 20, 'الجلاء', -122.4194, 37.7749, '2023-08-16 09:13:45', '2023-08-16 09:13:45', NULL),
(69, 20, 'الجلاء', -122.4194, 37.7749, '2023-08-16 09:14:19', '2023-08-16 09:14:19', NULL),
(70, 20, 'الجلاء55', -122.4194, 37.7749, '2023-08-16 09:14:30', '2023-08-16 09:14:30', NULL),
(71, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-16 09:26:22', '2023-08-16 09:26:22', NULL),
(72, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-16 09:29:18', '2023-08-16 09:29:18', NULL),
(73, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-16 09:31:42', '2023-08-16 09:31:42', NULL),
(74, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-16 09:38:33', '2023-08-16 09:38:33', NULL),
(75, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-16 09:40:20', '2023-08-16 09:40:20', NULL),
(76, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-16 09:40:40', '2023-08-16 09:40:40', NULL),
(77, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:41:13', '2023-08-18 14:41:13', NULL),
(78, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:43:14', '2023-08-18 14:43:14', NULL),
(79, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:44:49', '2023-08-18 14:44:49', NULL),
(80, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:46:58', '2023-08-18 14:46:58', NULL),
(81, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:48:32', '2023-08-18 14:48:32', NULL),
(82, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:48:57', '2023-08-18 14:48:57', NULL),
(83, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:50:07', '2023-08-18 14:50:07', NULL),
(84, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:50:46', '2023-08-18 14:50:46', NULL),
(85, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:51:02', '2023-08-18 14:51:02', NULL),
(86, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:51:38', '2023-08-18 14:51:38', NULL),
(87, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:52:00', '2023-08-18 14:52:00', NULL),
(88, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 14:52:32', '2023-08-18 14:52:32', NULL),
(89, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:01:43', '2023-08-18 18:01:43', NULL),
(90, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:01:59', '2023-08-18 18:01:59', NULL),
(91, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:02:19', '2023-08-18 18:02:19', NULL),
(92, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:04:23', '2023-08-18 18:04:23', NULL),
(93, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:04:46', '2023-08-18 18:04:46', NULL),
(94, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:05:05', '2023-08-18 18:05:05', NULL),
(95, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:06:13', '2023-08-18 18:06:13', NULL),
(96, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:11:08', '2023-08-18 18:11:08', NULL),
(97, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:11:16', '2023-08-18 18:11:16', NULL),
(98, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:14:03', '2023-08-18 18:14:03', NULL),
(99, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:17:24', '2023-08-18 18:17:24', NULL),
(100, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:18:00', '2023-08-18 18:18:00', NULL),
(101, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:18:18', '2023-08-18 18:18:18', NULL),
(102, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:25:34', '2023-08-18 18:25:34', NULL),
(103, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:25:46', '2023-08-18 18:25:46', NULL),
(104, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:33:38', '2023-08-18 18:33:38', NULL),
(105, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:36:28', '2023-08-18 18:36:28', NULL),
(106, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:38:49', '2023-08-18 18:38:49', NULL),
(107, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:39:02', '2023-08-18 18:39:02', NULL),
(108, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:39:46', '2023-08-18 18:39:46', NULL),
(109, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:40:21', '2023-08-18 18:40:21', NULL),
(110, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:40:33', '2023-08-18 18:40:33', NULL),
(111, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:41:29', '2023-08-18 18:41:29', NULL),
(112, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:41:49', '2023-08-18 18:41:49', NULL),
(113, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:41:58', '2023-08-18 18:41:58', NULL),
(114, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:42:51', '2023-08-18 18:42:51', NULL),
(115, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:43:27', '2023-08-18 18:43:27', NULL),
(116, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:43:54', '2023-08-18 18:43:54', NULL),
(117, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:44:24', '2023-08-18 18:44:24', NULL),
(118, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:45:05', '2023-08-18 18:45:05', NULL),
(119, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:45:32', '2023-08-18 18:45:32', NULL),
(120, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:46:18', '2023-08-18 18:46:18', NULL),
(121, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:49:08', '2023-08-18 18:49:08', NULL),
(122, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:49:24', '2023-08-18 18:49:24', NULL),
(123, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:50:46', '2023-08-18 18:50:46', NULL),
(124, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:51:03', '2023-08-18 18:51:03', NULL),
(125, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:51:35', '2023-08-18 18:51:35', NULL),
(126, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:52:30', '2023-08-18 18:52:30', NULL),
(127, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:53:21', '2023-08-18 18:53:21', NULL),
(128, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:53:46', '2023-08-18 18:53:46', NULL),
(129, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 18:54:38', '2023-08-18 18:54:38', NULL),
(130, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:01:46', '2023-08-18 19:01:46', NULL),
(131, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:03:38', '2023-08-18 19:03:38', NULL),
(132, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:04:35', '2023-08-18 19:04:35', NULL),
(133, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:06:06', '2023-08-18 19:06:06', NULL),
(134, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:07:01', '2023-08-18 19:07:01', NULL),
(135, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:07:30', '2023-08-18 19:07:30', NULL),
(136, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:08:52', '2023-08-18 19:08:52', NULL),
(137, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:11:06', '2023-08-18 19:11:06', NULL),
(138, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:12:34', '2023-08-18 19:12:34', NULL),
(139, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:13:12', '2023-08-18 19:13:12', NULL),
(140, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:14:49', '2023-08-18 19:14:49', NULL),
(141, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:15:28', '2023-08-18 19:15:28', NULL),
(142, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:19:45', '2023-08-18 19:19:45', NULL),
(143, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:20:29', '2023-08-18 19:20:29', NULL),
(144, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:20:56', '2023-08-18 19:20:56', NULL),
(145, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:21:49', '2023-08-18 19:21:49', NULL),
(146, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:22:04', '2023-08-18 19:22:04', NULL),
(147, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:22:15', '2023-08-18 19:22:15', NULL),
(148, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:23:39', '2023-08-18 19:23:39', NULL),
(149, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:23:52', '2023-08-18 19:23:52', NULL),
(150, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:24:06', '2023-08-18 19:24:06', NULL),
(151, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:24:54', '2023-08-18 19:24:54', NULL),
(152, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:25:04', '2023-08-18 19:25:04', NULL),
(153, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:27:09', '2023-08-18 19:27:09', NULL),
(154, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:27:17', '2023-08-18 19:27:17', NULL),
(155, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:30:51', '2023-08-18 19:30:51', NULL),
(156, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:30:59', '2023-08-18 19:30:59', NULL),
(157, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:31:08', '2023-08-18 19:31:08', NULL),
(158, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:31:29', '2023-08-18 19:31:29', NULL),
(159, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:31:38', '2023-08-18 19:31:38', NULL),
(160, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:32:16', '2023-08-18 19:32:16', NULL),
(161, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:32:25', '2023-08-18 19:32:25', NULL),
(162, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:32:35', '2023-08-18 19:32:35', NULL),
(163, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:34:18', '2023-08-18 19:34:18', NULL),
(164, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:34:26', '2023-08-18 19:34:26', NULL),
(165, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:34:59', '2023-08-18 19:34:59', NULL),
(166, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:35:19', '2023-08-18 19:35:19', NULL),
(167, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:35:56', '2023-08-18 19:35:56', NULL),
(168, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:36:11', '2023-08-18 19:36:11', NULL),
(169, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:36:34', '2023-08-18 19:36:34', NULL),
(170, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:56:52', '2023-08-18 19:56:52', NULL),
(171, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:57:13', '2023-08-18 19:57:13', NULL),
(172, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:57:59', '2023-08-18 19:57:59', NULL),
(173, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:58:14', '2023-08-18 19:58:14', NULL),
(174, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 19:59:50', '2023-08-18 19:59:50', NULL),
(175, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:00:11', '2023-08-18 20:00:11', NULL),
(176, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:00:33', '2023-08-18 20:00:33', NULL),
(177, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:00:43', '2023-08-18 20:00:43', NULL),
(178, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:02:01', '2023-08-18 20:02:01', NULL),
(179, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:02:41', '2023-08-18 20:02:41', NULL),
(180, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:03:18', '2023-08-18 20:03:18', NULL),
(181, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:03:25', '2023-08-18 20:03:25', NULL),
(182, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:03:48', '2023-08-18 20:03:48', NULL),
(183, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:04:01', '2023-08-18 20:04:01', NULL),
(184, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:04:21', '2023-08-18 20:04:21', NULL),
(185, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:06:52', '2023-08-18 20:06:52', NULL),
(186, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:08:12', '2023-08-18 20:08:12', NULL),
(187, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:08:48', '2023-08-18 20:08:48', NULL),
(188, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:08:58', '2023-08-18 20:08:58', NULL),
(189, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:09:23', '2023-08-18 20:09:23', NULL),
(190, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:09:40', '2023-08-18 20:09:40', NULL),
(191, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:09:44', '2023-08-18 20:09:44', NULL),
(192, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:09:56', '2023-08-18 20:09:56', NULL),
(193, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:10:33', '2023-08-18 20:10:33', NULL),
(194, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:10:59', '2023-08-18 20:10:59', NULL),
(195, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:11:08', '2023-08-18 20:11:08', NULL),
(196, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:11:21', '2023-08-18 20:11:21', NULL),
(197, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:15:24', '2023-08-18 20:15:24', NULL),
(198, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:16:01', '2023-08-18 20:16:01', NULL),
(199, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:16:07', '2023-08-18 20:16:07', NULL),
(200, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:16:40', '2023-08-18 20:16:40', NULL),
(201, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:18:06', '2023-08-18 20:18:06', NULL),
(202, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:18:39', '2023-08-18 20:18:39', NULL),
(203, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:18:46', '2023-08-18 20:18:46', NULL),
(204, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:18:51', '2023-08-18 20:18:51', NULL),
(205, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:19:03', '2023-08-18 20:19:03', NULL),
(206, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:33:22', '2023-08-18 20:33:22', NULL),
(207, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:34:44', '2023-08-18 20:34:44', NULL),
(208, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:52:40', '2023-08-18 20:52:40', NULL),
(209, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:52:54', '2023-08-18 20:52:54', NULL),
(210, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:53:03', '2023-08-18 20:53:03', NULL),
(211, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-18 20:53:14', '2023-08-18 20:53:14', NULL),
(212, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 06:20:40', '2023-08-19 06:20:40', NULL),
(213, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 06:20:50', '2023-08-19 06:20:50', NULL),
(214, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 06:21:05', '2023-08-19 06:21:05', NULL),
(215, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 06:22:52', '2023-08-19 06:22:52', NULL),
(216, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 07:20:05', '2023-08-19 07:20:05', NULL),
(217, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 07:21:27', '2023-08-19 07:21:27', NULL),
(218, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 07:21:33', '2023-08-19 07:21:33', NULL),
(219, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 07:22:19', '2023-08-19 07:22:19', NULL),
(220, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 07:22:26', '2023-08-19 07:22:26', NULL),
(221, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 07:23:23', '2023-08-19 07:23:23', NULL),
(222, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 07:35:02', '2023-08-19 07:35:02', NULL),
(223, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 07:37:02', '2023-08-19 07:37:02', NULL),
(224, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 08:01:02', '2023-08-19 08:01:02', NULL),
(225, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 08:18:33', '2023-08-19 08:18:33', NULL),
(226, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 08:22:31', '2023-08-19 08:22:31', NULL),
(227, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:49:07', '2023-08-19 19:49:07', NULL),
(228, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:51:06', '2023-08-19 19:51:06', NULL),
(229, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:52:10', '2023-08-19 19:52:10', NULL),
(230, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:52:28', '2023-08-19 19:52:28', NULL),
(231, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:54:01', '2023-08-19 19:54:01', NULL),
(232, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:54:10', '2023-08-19 19:54:10', NULL),
(233, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:54:49', '2023-08-19 19:54:49', NULL),
(234, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:55:13', '2023-08-19 19:55:13', NULL),
(235, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:55:31', '2023-08-19 19:55:31', NULL),
(236, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:55:49', '2023-08-19 19:55:49', NULL),
(237, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:56:23', '2023-08-19 19:56:23', NULL),
(238, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-19 19:56:36', '2023-08-19 19:56:36', NULL),
(239, 25, 'النصر', 35.99, 33.99, '2023-08-19 20:01:58', '2023-08-19 20:01:58', NULL),
(240, 20, 'النصر', 34.99, 31.99, '2023-08-19 20:02:22', '2023-08-19 20:02:22', NULL),
(241, 1, 'النصر', 34.2614, 31.287, '2023-08-19 20:02:22', '2023-08-19 20:02:22', NULL),
(242, 1, 'النصر', 34.2614, 31.287, '2023-08-19 20:02:22', '2023-08-19 20:02:22', NULL),
(243, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-20 10:53:27', '2023-08-20 10:53:27', NULL),
(244, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-20 10:53:49', '2023-08-20 10:53:49', NULL),
(245, 20, 'النصر', 35.2614, 32.287, '2023-08-20 10:54:17', '2023-08-20 10:54:17', NULL),
(246, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-23 05:41:50', '2023-08-23 05:41:50', NULL),
(247, 20, 'النصر', -122.40400448651, 37.774905322586, '2023-08-23 05:42:15', '2023-08-23 05:42:15', NULL),
(248, 20, 'النصر', -122.404004, 37.774905, '2023-08-23 05:43:31', '2023-08-23 05:43:31', NULL),
(249, 20, 'النصر', -122.404004, 37.774905, '2023-08-23 05:44:54', '2023-08-23 05:44:54', NULL),
(250, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 05:48:33', '2023-08-23 05:48:33', NULL),
(251, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 05:49:51', '2023-08-23 05:49:51', NULL),
(252, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 06:01:39', '2023-08-23 06:01:39', NULL),
(253, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 06:04:24', '2023-08-23 06:04:24', NULL),
(254, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 06:05:12', '2023-08-23 06:05:12', NULL),
(255, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 06:08:43', '2023-08-23 06:08:43', NULL),
(256, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:10:39', '2023-08-23 07:10:39', NULL),
(257, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:11:59', '2023-08-23 07:11:59', NULL),
(258, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:12:35', '2023-08-23 07:12:35', NULL),
(259, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:13:20', '2023-08-23 07:13:20', NULL),
(260, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:16:01', '2023-08-23 07:16:01', NULL),
(261, 20, 'النصر', -122.404004, 37.774905, '2023-08-23 07:17:29', '2023-08-23 07:17:29', NULL),
(262, 20, 'النصر', -122.404004, 37.774905, '2023-08-23 07:17:42', '2023-08-23 07:17:42', NULL),
(263, 20, 'النصر', -122.404004, 37.774905, '2023-08-23 07:18:29', '2023-08-23 07:18:29', NULL),
(264, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:18:58', '2023-08-23 07:18:58', NULL),
(265, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:19:56', '2023-08-23 07:19:56', NULL),
(266, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:23:40', '2023-08-23 07:23:40', NULL),
(267, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:25:20', '2023-08-23 07:25:20', NULL),
(268, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:25:29', '2023-08-23 07:25:29', NULL),
(269, 20, 'النصر', -122.404004, 37.774905, '2023-08-23 07:26:22', '2023-08-23 07:26:22', NULL),
(270, 20, 'النصر', -123.404004, 38.774905, '2023-08-23 07:27:00', '2023-08-23 07:27:00', NULL),
(271, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:36:55', '2023-08-25 16:36:55', NULL),
(272, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:38:32', '2023-08-25 16:38:32', NULL),
(273, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:38:44', '2023-08-25 16:38:44', NULL),
(274, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:39:27', '2023-08-25 16:39:27', NULL),
(275, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:42:18', '2023-08-25 16:42:18', NULL),
(276, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:43:21', '2023-08-25 16:43:21', NULL),
(277, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:44:40', '2023-08-25 16:44:40', NULL),
(278, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:47:03', '2023-08-25 16:47:03', NULL),
(279, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:48:07', '2023-08-25 16:48:07', NULL),
(280, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:50:22', '2023-08-25 16:50:22', NULL),
(281, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:52:54', '2023-08-25 16:52:54', NULL),
(282, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:54:04', '2023-08-25 16:54:04', NULL),
(283, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:54:28', '2023-08-25 16:54:28', NULL),
(284, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:55:03', '2023-08-25 16:55:03', NULL),
(285, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:55:51', '2023-08-25 16:55:51', NULL),
(286, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 16:59:32', '2023-08-25 16:59:32', NULL),
(287, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:01:23', '2023-08-25 17:01:23', NULL),
(288, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:05:01', '2023-08-25 17:05:01', NULL),
(289, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:05:56', '2023-08-25 17:05:56', NULL),
(290, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:06:12', '2023-08-25 17:06:12', NULL),
(291, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:06:39', '2023-08-25 17:06:39', NULL),
(292, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:08:23', '2023-08-25 17:08:23', NULL),
(293, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:09:16', '2023-08-25 17:09:16', NULL),
(294, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:09:48', '2023-08-25 17:09:48', NULL),
(295, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:10:01', '2023-08-25 17:10:01', NULL),
(296, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:57:03', '2023-08-25 17:57:03', NULL),
(297, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:57:12', '2023-08-25 17:57:12', NULL),
(298, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 17:59:35', '2023-08-25 17:59:35', NULL),
(299, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:07:48', '2023-08-25 18:07:48', NULL),
(300, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:07:57', '2023-08-25 18:07:57', NULL),
(301, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:08:06', '2023-08-25 18:08:06', NULL),
(302, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:08:19', '2023-08-25 18:08:19', NULL),
(303, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:08:28', '2023-08-25 18:08:28', NULL),
(304, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:32:07', '2023-08-25 18:32:07', NULL),
(305, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:32:15', '2023-08-25 18:32:15', NULL),
(306, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:32:27', '2023-08-25 18:32:27', NULL),
(307, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:32:39', '2023-08-25 18:32:39', NULL),
(308, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:33:01', '2023-08-25 18:33:01', NULL),
(309, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:33:17', '2023-08-25 18:33:17', NULL),
(310, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:46:14', '2023-08-25 18:46:14', NULL),
(311, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 18:47:02', '2023-08-25 18:47:02', NULL),
(312, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 19:42:57', '2023-08-25 19:42:57', NULL),
(313, 20, 'النصر', -123.404004, 38.774905, '2023-08-25 19:43:13', '2023-08-25 19:43:13', NULL),
(314, 20, 'النصر', -123.404004, 38.774905, '2023-08-26 16:03:41', '2023-08-26 16:03:41', NULL),
(315, 20, 'النصر', -123.404004, 38.774905, '2023-08-26 16:03:58', '2023-08-26 16:03:58', NULL),
(316, 20, 'النصر', -123.404004, 38.774905, '2023-08-26 16:04:08', '2023-08-26 16:04:08', NULL),
(317, 20, 'النصر', -123.404004, 38.774905, '2023-08-26 16:04:23', '2023-08-26 16:04:23', NULL),
(318, 20, 'النصر', -123.404004, 38.774905, '2023-08-27 15:21:37', '2023-08-27 15:21:37', NULL),
(319, 20, 'النصر', -123.404004, 38.774905, '2023-08-27 15:51:31', '2023-08-27 15:51:31', NULL),
(320, 20, 'شارع الفالوجة', -123.404004, 38.774905, '2023-08-28 19:25:17', '2023-08-28 19:25:17', NULL),
(321, 20, 'شارع الفالوجة', -123.404004, 38.774905, '2023-08-28 19:25:30', '2023-08-28 19:25:30', NULL),
(322, 20, 'شارع الفالوجة', -123.404004, 38.774905, '2023-08-28 19:25:39', '2023-08-28 19:25:39', NULL),
(323, 20, 'الغفري', -123.404004, 38.774905, '2023-08-28 19:26:45', '2023-08-28 19:26:45', NULL),
(324, 20, 'الغفري', -123.404007, 38.774905, '2023-08-28 19:27:24', '2023-08-28 19:27:24', NULL),
(325, 20, 'الغفري', -123.40400774, 38.774905, '2023-08-28 19:28:14', '2023-08-28 19:28:14', NULL),
(326, 20, 'الغفري', -123.40400774, 38.774905, '2023-08-28 19:30:42', '2023-08-28 19:30:42', NULL),
(327, 20, 'الغفري', -123.40400555, 38.774222, '2023-08-28 19:36:18', '2023-08-28 19:36:18', NULL),
(328, 20, 'الغفري', -123.40400555, 38.774222, '2023-08-28 19:39:09', '2023-08-28 19:39:09', NULL),
(329, 20, 'الغفري', -123.40400555, 38.774222, '2023-08-28 19:39:23', '2023-08-28 19:39:23', NULL),
(330, 20, 'الغفري', -123.99, 38.99, '2023-08-28 19:40:18', '2023-08-28 19:40:18', NULL),
(331, 20, 'الغفري', -123.99, 38.99, '2023-08-28 19:46:53', '2023-08-28 19:46:53', NULL),
(332, 20, 'الغفري', -123.99, 38.99, '2023-08-28 19:46:59', '2023-08-28 19:46:59', NULL),
(333, 20, 'الغفري', -123.99, 38.99, '2023-08-28 19:47:05', '2023-08-28 19:47:05', NULL),
(334, 20, 'الغفري', -123.99, 38.99, '2023-08-28 19:47:37', '2023-08-28 19:47:37', NULL),
(335, 20, 'الغفري', -123.99, 38.99, '2023-08-28 19:47:43', '2023-08-28 19:47:43', NULL),
(336, 20, 'الغفري', -123.99, 38.99, '2023-08-28 19:47:49', '2023-08-28 19:47:49', NULL),
(337, 20, 'الغفري', -123.99, 38.99, '2023-08-28 19:48:01', '2023-08-28 19:48:01', NULL),
(338, 20, 'الغفري55', -123.99, 38.99, '2023-08-28 20:01:21', '2023-08-28 20:01:21', NULL),
(339, 20, 'الغفري-جديد', -123.99, 38.99, '2023-08-28 20:01:50', '2023-08-28 20:01:50', NULL),
(340, 20, 'الغفري-جديد', -123.99, 38.99, '2023-08-28 20:05:06', '2023-08-28 20:05:06', NULL),
(341, 20, 'الغفري-جديد', -123.99, 38.99, '2023-08-28 20:09:06', '2023-08-28 20:09:06', NULL),
(342, 20, 'الغفري-جديد', -123.99, 38.99, '2023-08-28 20:25:16', '2023-08-28 20:25:16', NULL),
(343, 37, 'الجلاء', 36.122, 34.532, '2023-08-15 17:18:15', '2023-08-15 17:18:15', NULL),
(344, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-04 10:44:51', '2023-09-04 10:44:51', NULL),
(345, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-04 10:47:24', '2023-09-04 10:47:24', NULL),
(346, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-04 10:47:34', '2023-09-04 10:47:34', NULL),
(347, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-04 11:17:31', '2023-09-04 11:17:31', NULL),
(348, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-04 11:18:30', '2023-09-04 11:18:30', NULL),
(349, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-05 14:26:12', '2023-09-05 14:26:12', NULL),
(350, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-05 14:27:09', '2023-09-05 14:27:09', NULL),
(351, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-05 14:27:39', '2023-09-05 14:27:39', NULL),
(352, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-05 14:29:27', '2023-09-05 14:29:27', NULL),
(353, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-05 14:30:20', '2023-09-05 14:30:20', NULL),
(354, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 07:32:16', '2023-09-06 07:32:16', NULL),
(355, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 07:32:34', '2023-09-06 07:32:34', NULL),
(356, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 07:33:24', '2023-09-06 07:33:24', NULL),
(357, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 07:34:03', '2023-09-06 07:34:03', NULL),
(358, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 07:34:50', '2023-09-06 07:34:50', NULL),
(359, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 07:35:24', '2023-09-06 07:35:24', NULL),
(360, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 07:37:03', '2023-09-06 07:37:03', NULL),
(361, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 08:03:47', '2023-09-06 08:03:47', NULL),
(362, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 08:04:21', '2023-09-06 08:04:21', NULL),
(363, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 08:04:31', '2023-09-06 08:04:31', NULL),
(364, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 08:04:43', '2023-09-06 08:04:43', NULL),
(365, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 09:40:35', '2023-09-06 09:40:35', NULL),
(366, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 09:40:46', '2023-09-06 09:40:46', NULL),
(367, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 09:41:08', '2023-09-06 09:41:08', NULL),
(368, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-06 09:41:21', '2023-09-06 09:41:21', NULL),
(369, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-07 09:03:38', '2023-09-07 09:03:38', NULL),
(370, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:29:33', '2023-09-13 07:29:33', NULL),
(371, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:30:46', '2023-09-13 07:30:46', NULL),
(372, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:31:26', '2023-09-13 07:31:26', NULL),
(373, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:31:46', '2023-09-13 07:31:46', NULL),
(374, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:32:18', '2023-09-13 07:32:18', NULL),
(375, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:48:42', '2023-09-13 07:48:42', NULL),
(376, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:50:18', '2023-09-13 07:50:18', NULL),
(377, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:51:38', '2023-09-13 07:51:38', NULL),
(378, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:51:49', '2023-09-13 07:51:49', NULL),
(379, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:53:22', '2023-09-13 07:53:22', NULL),
(380, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 07:55:35', '2023-09-13 07:55:35', NULL),
(381, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:13:35', '2023-09-13 08:13:35', NULL),
(382, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:14:16', '2023-09-13 08:14:16', NULL),
(383, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:14:56', '2023-09-13 08:14:56', NULL),
(384, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:16:03', '2023-09-13 08:16:03', NULL),
(385, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:43:27', '2023-09-13 08:43:27', NULL),
(386, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:44:02', '2023-09-13 08:44:02', NULL),
(387, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:44:15', '2023-09-13 08:44:15', NULL),
(388, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:44:26', '2023-09-13 08:44:26', NULL),
(389, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:44:38', '2023-09-13 08:44:38', NULL),
(390, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 08:44:49', '2023-09-13 08:44:49', NULL),
(391, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 09:06:42', '2023-09-13 09:06:42', NULL),
(392, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 09:07:23', '2023-09-13 09:07:23', NULL),
(393, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 09:08:55', '2023-09-13 09:08:55', NULL),
(394, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 11:53:10', '2023-09-13 11:53:10', NULL),
(395, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 11:53:42', '2023-09-13 11:53:42', NULL),
(396, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 11:54:15', '2023-09-13 11:54:15', NULL),
(397, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-13 11:56:55', '2023-09-13 11:56:55', NULL),
(398, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-14 06:47:14', '2023-09-14 06:47:14', NULL),
(399, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-14 06:47:57', '2023-09-14 06:47:57', NULL),
(400, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-14 06:48:58', '2023-09-14 06:48:58', NULL),
(401, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-14 06:51:14', '2023-09-14 06:51:14', NULL),
(402, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:26:29', '2023-09-16 08:26:29', NULL),
(403, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:26:44', '2023-09-16 08:26:44', NULL),
(404, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:26:53', '2023-09-16 08:26:53', NULL),
(405, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:28:06', '2023-09-16 08:28:06', NULL),
(406, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:28:35', '2023-09-16 08:28:35', NULL),
(407, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:30:27', '2023-09-16 08:30:27', NULL),
(408, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:31:26', '2023-09-16 08:31:26', NULL),
(409, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:31:47', '2023-09-16 08:31:47', NULL),
(410, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:33:12', '2023-09-16 08:33:12', NULL),
(411, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:33:46', '2023-09-16 08:33:46', NULL),
(412, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:43:42', '2023-09-16 08:43:42', NULL),
(413, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:43:57', '2023-09-16 08:43:57', NULL),
(414, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:44:17', '2023-09-16 08:44:17', NULL),
(415, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:44:45', '2023-09-16 08:44:45', NULL),
(416, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:44:55', '2023-09-16 08:44:55', NULL),
(417, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:45:32', '2023-09-16 08:45:32', NULL),
(418, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:45:42', '2023-09-16 08:45:42', NULL),
(419, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 08:45:50', '2023-09-16 08:45:50', NULL),
(420, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 10:33:20', '2023-09-16 10:33:20', NULL),
(421, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 10:44:14', '2023-09-16 10:44:14', NULL),
(422, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 10:44:48', '2023-09-16 10:44:48', NULL),
(423, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 10:45:48', '2023-09-16 10:45:48', NULL),
(424, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 11:30:02', '2023-09-16 11:30:02', NULL),
(425, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 11:30:32', '2023-09-16 11:30:32', NULL),
(426, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 11:31:43', '2023-09-16 11:31:43', NULL),
(427, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 11:32:03', '2023-09-16 11:32:03', NULL),
(428, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 11:32:44', '2023-09-16 11:32:44', NULL),
(429, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 13:08:42', '2023-09-16 13:08:42', NULL),
(430, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 13:08:59', '2023-09-16 13:08:59', NULL),
(431, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 13:09:46', '2023-09-16 13:09:46', NULL),
(432, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 13:10:01', '2023-09-16 13:10:01', NULL),
(433, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 13:11:29', '2023-09-16 13:11:29', NULL),
(434, 20, 'الغفري', -122.40400448651, 37.774905322586, '2023-09-16 13:11:58', '2023-09-16 13:11:58', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `driver_waitings`
--

CREATE TABLE `driver_waitings` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED DEFAULT NULL,
  `start_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_time` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `location_long` double DEFAULT NULL,
  `location_lat` double DEFAULT NULL,
  `waiting_time` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `order_id` bigint UNSIGNED DEFAULT NULL,
  `amount` double(8,2) DEFAULT NULL,
  `tax` double(8,2) DEFAULT NULL,
  `total_amount` double(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `title`, `user_id`, `order_id`, `amount`, `tax`, `total_amount`, `created_at`, `updated_at`, `deleted_at`) VALUES
(11, 'العمل الثاني', 83, 220, NULL, NULL, NULL, '2023-08-23 09:49:59', '2023-08-23 09:49:59', NULL),
(12, 'العمل الثاني', 83, 221, NULL, NULL, NULL, '2023-08-23 09:51:51', '2023-08-23 09:51:51', NULL),
(13, 'العمل الثاني', 83, 222, NULL, NULL, NULL, '2023-08-23 09:52:42', '2023-08-23 09:52:42', NULL),
(14, 'العمل الثاني', 83, 223, NULL, NULL, NULL, '2023-08-23 09:54:17', '2023-08-23 09:54:17', NULL),
(15, 'العمل الثاني', 83, 224, NULL, NULL, NULL, '2023-08-23 09:54:36', '2023-08-23 09:54:36', NULL),
(16, 'العمل الثاني', 83, 225, NULL, NULL, NULL, '2023-08-23 09:56:52', '2023-08-23 09:56:52', NULL),
(17, 'العمل الثاني', 83, 226, NULL, NULL, NULL, '2023-08-23 09:57:10', '2023-08-23 09:57:10', NULL),
(18, 'العمل الثاني', 83, 227, NULL, NULL, NULL, '2023-08-23 10:10:18', '2023-08-23 10:10:18', NULL),
(19, 'العمل الثاني', 83, 228, NULL, NULL, NULL, '2023-08-23 10:11:06', '2023-08-23 10:11:06', NULL),
(20, 'العمل الثاني', 83, 229, NULL, NULL, NULL, '2023-08-23 10:11:13', '2023-08-23 10:11:13', NULL),
(21, 'العمل الثاني', 83, 230, NULL, NULL, NULL, '2023-08-23 10:15:14', '2023-08-23 10:15:14', NULL),
(22, 'العمل الثاني', 83, 231, NULL, NULL, NULL, '2023-08-23 10:16:27', '2023-08-23 10:16:27', NULL),
(23, 'العمل الثاني', 83, 232, NULL, NULL, NULL, '2023-08-23 10:17:04', '2023-08-23 10:17:04', NULL),
(24, 'العمل الثاني', 83, 233, NULL, NULL, NULL, '2023-08-23 10:17:26', '2023-08-23 10:17:26', NULL),
(25, 'العمل الثاني', 83, 234, NULL, NULL, NULL, '2023-08-23 10:17:44', '2023-08-23 10:17:44', NULL),
(26, 'العمل الثاني', 83, 235, NULL, NULL, NULL, '2023-08-23 10:18:15', '2023-08-23 10:18:15', NULL),
(27, 'العمل الثاني', 83, 236, NULL, NULL, NULL, '2023-08-23 10:19:18', '2023-08-23 10:19:18', NULL),
(28, 'العمل الثاني', 83, 237, NULL, NULL, NULL, '2023-08-23 10:20:00', '2023-08-23 10:20:00', NULL),
(29, 'العمل الثاني', 83, 238, NULL, NULL, NULL, '2023-08-23 10:20:23', '2023-08-23 10:20:23', NULL),
(30, 'العمل الثاني', 83, 239, NULL, NULL, NULL, '2023-08-23 10:21:07', '2023-08-23 10:21:07', NULL),
(31, 'العمل الثاني', 83, 240, NULL, NULL, NULL, '2023-08-23 10:22:32', '2023-08-23 10:22:32', NULL),
(32, 'العمل الثاني', 83, 241, NULL, NULL, NULL, '2023-08-23 10:22:59', '2023-08-23 10:22:59', NULL),
(33, 'العمل الثاني', 83, 242, NULL, NULL, NULL, '2023-08-23 10:23:39', '2023-08-23 10:23:39', NULL),
(34, 'العمل الثاني', 83, 243, NULL, NULL, NULL, '2023-08-23 10:24:07', '2023-08-23 10:24:07', NULL),
(35, 'العمل الثاني', 83, 244, NULL, NULL, NULL, '2023-08-23 10:24:46', '2023-08-23 10:24:46', NULL),
(36, 'العمل الثاني', 83, 245, NULL, NULL, NULL, '2023-08-23 10:30:27', '2023-08-23 10:30:27', NULL),
(37, 'العمل الثاني', 83, 246, NULL, NULL, NULL, '2023-08-24 09:32:11', '2023-08-24 09:38:08', '2023-08-24 09:38:08'),
(38, 'العمل الثاني', 83, 247, NULL, NULL, NULL, '2023-08-24 09:33:38', '2023-08-24 09:38:08', '2023-08-24 09:38:08'),
(39, 'العمل الثاني', 83, 248, NULL, NULL, NULL, '2023-08-24 09:36:42', '2023-08-24 09:38:08', '2023-08-24 09:38:08'),
(40, 'العمل الثاني', 83, 249, NULL, NULL, NULL, '2023-08-24 09:37:49', '2023-08-24 09:38:15', '2023-08-24 09:38:15'),
(41, 'العمل الثاني', 83, 250, NULL, NULL, NULL, '2023-08-24 09:44:00', '2023-08-24 09:45:03', '2023-08-24 09:45:03'),
(42, 'العمل الثاني', 83, 251, NULL, NULL, NULL, '2023-08-24 09:45:29', '2023-08-24 09:47:56', '2023-08-24 09:47:56'),
(43, 'العمل الثاني', 83, 252, NULL, NULL, NULL, '2023-08-24 09:46:12', '2023-08-24 09:47:56', '2023-08-24 09:47:56'),
(44, 'العمل الثاني', 83, 253, NULL, NULL, NULL, '2023-08-24 09:47:20', '2023-08-24 09:47:56', '2023-08-24 09:47:56'),
(45, 'العمل الثاني', 83, 254, NULL, NULL, NULL, '2023-08-24 09:48:01', '2023-08-24 09:49:10', '2023-08-24 09:49:10'),
(46, 'العمل الثاني', 83, 255, NULL, NULL, NULL, '2023-08-24 09:49:21', '2023-08-24 09:56:32', '2023-08-24 09:56:32'),
(47, 'العمل الثاني', 83, 256, NULL, NULL, NULL, '2023-08-24 09:49:44', '2023-08-24 09:56:32', '2023-08-24 09:56:32'),
(48, 'العمل الثاني', 83, 257, NULL, NULL, NULL, '2023-08-24 09:50:41', '2023-08-24 09:56:32', '2023-08-24 09:56:32'),
(49, 'العمل الثاني', 83, 258, NULL, NULL, NULL, '2023-08-24 09:53:31', '2023-08-24 09:56:32', '2023-08-24 09:56:32'),
(50, 'العمل الثاني', 83, 259, NULL, NULL, NULL, '2023-08-24 09:56:08', '2023-08-24 09:56:32', '2023-08-24 09:56:32'),
(51, 'العمل الثاني', 83, 260, NULL, NULL, NULL, '2023-08-24 09:57:09', '2023-08-24 09:59:27', '2023-08-24 09:59:27'),
(52, 'العمل الثاني', 83, 261, NULL, NULL, NULL, '2023-08-24 09:59:39', '2023-08-24 10:07:12', '2023-08-24 10:07:12'),
(53, 'العمل الثاني', 83, 262, NULL, NULL, NULL, '2023-08-24 10:06:25', '2023-08-24 10:07:12', '2023-08-24 10:07:12'),
(54, 'العمل الثاني', 83, 263, NULL, NULL, NULL, '2023-08-24 10:06:42', '2023-08-24 10:07:12', '2023-08-24 10:07:12'),
(55, 'العمل الثاني', 83, 264, NULL, NULL, NULL, '2023-08-24 10:07:25', '2023-08-24 10:07:38', '2023-08-24 10:07:38'),
(56, 'العمل الثاني', 83, 265, NULL, NULL, NULL, '2023-08-24 10:07:50', '2023-08-24 10:09:30', '2023-08-24 10:09:30'),
(57, 'العمل الثاني', 83, 266, NULL, NULL, NULL, '2023-08-24 10:09:16', '2023-08-24 10:09:44', '2023-08-24 10:09:44'),
(58, 'العمل الثاني', 83, 267, NULL, NULL, NULL, '2023-08-24 10:09:33', '2023-08-24 10:09:55', '2023-08-24 10:09:55'),
(59, 'العمل الثاني', 83, 268, NULL, NULL, NULL, '2023-08-24 10:10:05', '2023-08-24 10:14:58', '2023-08-24 10:14:58'),
(60, 'العمل الثاني', 83, 269, NULL, NULL, NULL, '2023-08-24 10:11:18', '2023-08-24 10:14:58', '2023-08-24 10:14:58'),
(61, 'العمل الثاني', 83, 270, NULL, NULL, NULL, '2023-08-24 10:12:23', '2023-08-24 10:14:58', '2023-08-24 10:14:58'),
(62, 'العمل الثاني', 83, 271, NULL, NULL, NULL, '2023-08-24 10:14:21', '2023-08-24 10:14:58', '2023-08-24 10:14:58'),
(63, 'العمل الثاني', 83, 272, NULL, NULL, NULL, '2023-08-24 10:14:37', '2023-08-24 10:14:58', '2023-08-24 10:14:58'),
(64, 'العمل الثاني', 83, 273, NULL, NULL, NULL, '2023-08-24 10:15:16', '2023-08-24 10:17:29', '2023-08-24 10:17:29'),
(65, 'العمل الثاني', 83, 274, NULL, NULL, NULL, '2023-08-24 10:16:42', '2023-08-24 10:17:29', '2023-08-24 10:17:29'),
(66, 'العمل الثاني', 83, 275, NULL, NULL, NULL, '2023-08-24 10:17:18', '2023-08-24 10:17:34', '2023-08-24 10:17:34'),
(67, 'العمل الثاني', 83, 276, NULL, NULL, NULL, '2023-08-24 10:17:45', '2023-08-24 10:18:15', '2023-08-24 10:18:15'),
(68, 'العمل الثاني', 83, 277, NULL, NULL, NULL, '2023-08-24 10:18:27', '2023-08-24 10:18:56', '2023-08-24 10:18:56'),
(69, 'العمل الثاني', 83, 278, NULL, NULL, NULL, '2023-08-24 10:19:02', '2023-08-24 10:21:37', '2023-08-24 10:21:37'),
(70, 'العمل الثاني', 83, 279, NULL, NULL, NULL, '2023-08-24 10:19:55', '2023-08-24 10:21:37', '2023-08-24 10:21:37'),
(71, 'العمل الثاني', 83, 280, NULL, NULL, NULL, '2023-08-24 10:21:49', '2023-08-25 15:40:51', '2023-08-25 15:40:51'),
(72, 'العمل الثاني', 83, 281, NULL, NULL, NULL, '2023-08-24 10:22:13', '2023-08-25 15:40:51', '2023-08-25 15:40:51'),
(73, 'العمل الثاني', 83, 282, NULL, NULL, NULL, '2023-08-24 10:25:46', '2023-08-25 15:40:51', '2023-08-25 15:40:51'),
(74, 'العمل الثاني', 83, 283, NULL, NULL, NULL, '2023-08-25 15:39:31', '2023-08-25 15:40:51', '2023-08-25 15:40:51'),
(75, 'العمل الثاني', 83, 284, NULL, NULL, NULL, '2023-08-25 15:40:59', '2023-08-25 15:41:37', '2023-08-25 15:41:37'),
(76, 'العمل الثاني', 83, 285, NULL, NULL, NULL, '2023-08-25 15:41:42', '2023-08-25 16:12:22', '2023-08-25 16:12:22'),
(77, 'العمل الثاني', 83, 286, NULL, NULL, NULL, '2023-08-25 15:48:56', '2023-08-25 16:12:22', '2023-08-25 16:12:22'),
(78, 'العمل الثاني', 83, 287, NULL, NULL, NULL, '2023-08-25 16:11:37', '2023-08-25 16:12:22', '2023-08-25 16:12:22'),
(79, 'العمل الثاني', 83, 288, NULL, NULL, NULL, '2023-08-25 16:12:39', '2023-08-25 16:15:27', '2023-08-25 16:15:27'),
(80, 'العمل الثاني', 83, 289, NULL, NULL, NULL, '2023-08-25 16:13:26', '2023-08-25 16:15:27', '2023-08-25 16:15:27'),
(81, 'العمل الثاني', 83, 290, NULL, NULL, NULL, '2023-08-25 16:14:29', '2023-08-25 16:15:27', '2023-08-25 16:15:27'),
(82, 'العمل الثاني', 83, 291, NULL, NULL, NULL, '2023-08-25 16:15:42', '2023-08-25 16:20:06', '2023-08-25 16:20:06'),
(83, 'العمل الثاني', 83, 292, NULL, NULL, NULL, '2023-08-25 16:18:17', '2023-08-25 16:20:06', '2023-08-25 16:20:06'),
(84, 'العمل الثاني', 83, 293, NULL, NULL, NULL, '2023-08-25 16:20:17', '2023-08-25 16:28:02', '2023-08-25 16:28:02'),
(85, 'العمل الثاني', 83, 294, 30.00, 1.00, 29.00, '2023-08-25 16:28:06', '2023-08-25 16:43:21', NULL),
(86, 'العمل الثاني', 83, 295, NULL, NULL, NULL, '2023-08-25 17:37:22', '2023-08-25 17:41:03', '2023-08-25 17:41:03'),
(87, 'العمل الثاني', 83, 296, NULL, NULL, NULL, '2023-08-25 17:37:53', '2023-08-25 17:41:03', '2023-08-25 17:41:03'),
(88, 'العمل الثاني', 83, 297, NULL, NULL, NULL, '2023-08-25 17:39:05', '2023-08-25 17:41:03', '2023-08-25 17:41:03'),
(89, 'العمل الثاني', 84, 298, NULL, NULL, NULL, '2023-08-25 17:40:12', '2023-08-25 17:41:03', '2023-08-25 17:41:03'),
(90, 'العمل الثاني', 76, 299, NULL, NULL, NULL, '2023-08-25 17:41:07', '2023-08-25 17:41:07', NULL),
(91, 'العمل الثاني', 76, 300, NULL, NULL, NULL, '2023-08-25 17:41:58', '2023-08-25 17:41:58', NULL),
(92, 'العمل الثاني', 84, 301, NULL, NULL, NULL, '2023-08-25 17:42:23', '2023-08-25 17:42:23', NULL),
(93, 'العمل الثاني', 76, 302, NULL, NULL, NULL, '2023-08-25 17:43:54', '2023-08-25 17:43:54', NULL),
(94, 'العمل الثاني', 84, 303, NULL, NULL, NULL, '2023-08-25 17:44:08', '2023-08-25 17:44:08', NULL),
(95, 'العمل الثاني', 84, 304, NULL, NULL, NULL, '2023-08-25 17:44:18', '2023-08-25 17:44:18', NULL),
(96, 'العمل الثاني', 84, 305, NULL, NULL, NULL, '2023-08-25 17:44:46', '2023-08-25 17:44:46', NULL),
(97, 'العمل الثاني', 84, 306, NULL, NULL, NULL, '2023-08-25 17:45:55', '2023-08-25 17:46:26', '2023-08-25 17:46:26'),
(98, 'العمل الثاني', 84, 307, NULL, NULL, NULL, '2023-08-25 17:46:31', '2023-08-25 18:03:51', '2023-08-25 18:03:51'),
(99, 'العمل الثاني', 84, 308, NULL, NULL, NULL, '2023-08-25 17:47:41', '2023-08-25 18:03:51', '2023-08-25 18:03:51'),
(100, 'العمل الثاني', 84, 309, NULL, NULL, NULL, '2023-08-25 17:55:29', '2023-08-25 18:03:51', '2023-08-25 18:03:51'),
(101, 'العمل الثاني', 44, 310, NULL, NULL, NULL, '2023-08-25 17:56:00', '2023-08-25 18:03:51', '2023-08-25 18:03:51'),
(102, 'العمل الثاني', 44, 311, NULL, NULL, NULL, '2023-08-25 17:56:40', '2023-08-25 18:03:51', '2023-08-25 18:03:51'),
(103, 'العمل الثاني', 44, 312, NULL, NULL, NULL, '2023-08-25 17:59:43', '2023-08-25 18:03:51', '2023-08-25 18:03:51'),
(104, 'العمل الثاني', 44, 313, NULL, NULL, NULL, '2023-08-25 18:03:56', '2023-08-25 18:05:19', '2023-08-25 18:05:19'),
(105, 'العمل الثاني', 44, 314, NULL, NULL, NULL, '2023-08-25 18:04:41', '2023-08-25 18:05:19', '2023-08-25 18:05:19'),
(106, 'العمل الثاني', 44, 315, NULL, NULL, NULL, '2023-08-25 18:05:24', '2023-08-25 18:05:55', '2023-08-25 18:05:55'),
(107, 'العمل الثاني', 44, 316, NULL, NULL, NULL, '2023-08-25 18:05:59', '2023-08-25 18:06:45', '2023-08-25 18:06:45'),
(108, 'العمل الثاني', 44, 317, NULL, NULL, NULL, '2023-08-25 18:06:48', '2023-08-25 18:06:48', NULL),
(109, 'العمل الثاني', 44, 318, NULL, NULL, NULL, '2023-08-25 18:07:23', '2023-08-25 18:07:23', NULL),
(110, 'العمل الثاني', 44, 320, NULL, NULL, NULL, '2023-08-25 18:10:46', '2023-08-25 18:10:46', NULL),
(111, 'العمل الثاني', 44, 321, NULL, NULL, NULL, '2023-08-25 18:10:58', '2023-08-25 18:10:58', NULL),
(112, 'العمل الثاني', 44, 323, 50.00, 1.00, 49.00, '2023-08-25 18:11:24', '2023-08-25 18:47:02', NULL),
(113, 'العمل الثاني', 44, 324, NULL, NULL, NULL, '2023-08-25 18:33:37', '2023-08-25 18:33:37', NULL),
(114, 'العمل الثاني', 77, 325, NULL, NULL, NULL, '2023-08-25 19:42:12', '2023-08-25 19:42:12', NULL),
(115, 'العمل الثاني', 77, 326, NULL, NULL, NULL, '2023-08-25 19:42:27', '2023-08-25 19:42:27', NULL),
(116, 'العمل الثاني', 77, 327, NULL, NULL, NULL, '2023-08-26 16:03:11', '2023-08-27 05:26:05', '2023-08-27 05:26:05'),
(117, 'العمل الثاني', 77, 328, 30.00, 1.00, 29.00, '2023-08-26 16:03:24', '2023-08-27 05:18:32', '2023-08-27 05:18:32'),
(118, 'Ali Ali', 44, 329, NULL, NULL, NULL, '2023-08-26 18:06:01', '2023-08-26 18:07:09', '2023-08-26 18:07:09'),
(119, 'Ali Ali', 44, 330, NULL, NULL, NULL, '2023-08-26 18:06:58', '2023-08-26 18:41:09', '2023-08-26 18:41:09'),
(120, 'Ali Ali', 44, 332, NULL, NULL, NULL, '2023-08-26 18:13:14', '2023-08-26 18:41:09', '2023-08-26 18:41:09'),
(121, 'Ali Ali', 44, 333, NULL, NULL, NULL, '2023-08-26 18:20:28', '2023-08-26 18:41:09', '2023-08-26 18:41:09'),
(122, 'فؤاد احمد', 83, 334, NULL, NULL, NULL, '2023-08-26 20:28:11', '2023-08-27 05:08:37', '2023-08-27 05:08:37'),
(123, 'العمل الثاني', 77, 335, NULL, NULL, NULL, '2023-08-26 20:41:48', '2023-08-27 05:08:37', '2023-08-27 05:08:37'),
(124, 'العمل الثاني', 77, 336, NULL, NULL, NULL, '2023-08-26 20:42:50', '2023-08-27 05:08:37', '2023-08-27 05:08:37'),
(125, 'العمل الثاني', 77, 337, NULL, NULL, NULL, '2023-08-26 20:43:39', '2023-08-27 05:08:37', '2023-08-27 05:08:37'),
(126, 'العمل الثاني', 77, 338, NULL, NULL, NULL, '2023-08-26 20:44:05', '2023-08-27 05:08:37', '2023-08-27 05:08:37'),
(127, 'Ali Ali', 44, 340, NULL, NULL, NULL, '2023-08-27 04:59:37', '2023-08-27 05:08:37', '2023-08-27 05:08:37'),
(128, 'موسى صيام', 121, 341, NULL, NULL, NULL, '2023-08-27 05:01:53', '2023-08-27 05:08:37', '2023-08-27 05:08:37'),
(129, 'موسى صيام', 121, 344, NULL, NULL, NULL, '2023-08-27 05:17:29', '2023-08-27 05:18:32', '2023-08-27 05:18:32'),
(130, 'موسى صيام', 121, 346, NULL, NULL, NULL, '2023-08-27 05:20:55', '2023-08-27 05:22:35', '2023-08-27 05:22:35'),
(131, 'موسى صيام', 121, 347, NULL, NULL, NULL, '2023-08-27 05:23:48', '2023-08-27 05:26:05', '2023-08-27 05:26:05'),
(132, 'Ali Ali', 44, 348, NULL, NULL, NULL, '2023-08-27 05:24:46', '2023-08-27 05:26:05', '2023-08-27 05:26:05'),
(135, 'Ali Ali', 44, 3, NULL, NULL, NULL, '2023-08-27 05:30:43', '2023-08-30 12:47:15', '2023-08-30 12:47:15'),
(136, 'محمد عبدالقادر', 76, 4, NULL, NULL, NULL, '2023-08-27 15:21:09', '2023-08-30 12:56:47', '2023-08-30 12:56:47'),
(139, 'AA ZZ', 99, 9, NULL, NULL, NULL, '2023-08-27 15:57:00', '2023-08-27 15:57:00', NULL),
(141, 'العمل الثاني', 77, 63, NULL, NULL, NULL, '2023-09-06 07:43:54', '2023-09-06 07:43:54', NULL),
(142, 'العمل الثاني', 77, 64, NULL, NULL, NULL, '2023-09-06 07:44:11', '2023-09-06 07:44:30', '2023-09-06 07:44:30'),
(143, 'العمل الثاني', 77, 65, NULL, NULL, NULL, '2023-09-06 07:44:22', '2023-09-06 07:44:22', NULL),
(144, 'العمل الثاني', 77, 67, NULL, NULL, NULL, '2023-09-06 07:46:32', '2023-09-06 07:46:32', NULL),
(145, 'العمل الثاني', 77, 68, NULL, NULL, NULL, '2023-09-06 07:47:08', '2023-09-06 07:47:08', NULL),
(146, 'العمل الثاني', 77, 87, 30.00, 1.00, 29.00, '2023-09-06 08:02:27', '2023-09-06 08:04:43', NULL),
(147, 'العمل الثاني', 77, 90, NULL, NULL, NULL, '2023-09-07 08:12:58', '2023-09-07 08:12:58', NULL),
(148, 'العمل الثاني', 77, 91, NULL, NULL, NULL, '2023-09-07 08:15:31', '2023-09-07 08:15:31', NULL),
(149, 'العمل الثاني', 77, 99, 30.00, 1.00, 29.00, '2023-09-13 07:51:16', '2023-09-13 07:55:35', NULL),
(150, 'العمل الثاني', 121, 100, NULL, NULL, NULL, '2023-09-13 08:18:58', '2023-09-13 08:18:58', NULL),
(151, 'العمل الثاني', 121, 102, 30.00, 1.00, 29.00, '2023-09-13 08:24:27', '2023-09-13 08:44:38', NULL),
(152, 'العمل الثاني', 77, 103, 42.00, 1.00, 41.00, '2023-09-13 11:51:59', '2023-09-13 11:56:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `key`, `name`, `created_at`, `updated_at`) VALUES
(1, 'users', 'Users Management', '2023-08-02 08:58:57', '2023-08-02 08:58:57'),
(2, 'offices', 'Offices Management', '2023-08-02 08:58:57', '2023-08-02 08:58:57'),
(3, 'customers', 'Customers Management', '2023-08-02 08:58:57', '2023-08-02 08:58:57'),
(4, 'drivers', 'Driver Management', '2023-08-02 08:58:57', '2023-08-02 08:58:57'),
(5, 'cars', 'Cars Management', '2023-08-02 08:58:57', '2023-08-02 08:58:57'),
(6, 'categories', 'Categories Management', '2023-08-02 08:58:57', '2023-08-02 08:58:57'),
(7, 'roles', 'Roles & Permissions Management', '2023-08-02 08:58:57', '2023-08-02 08:58:57');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2023_06_26_105117_create_car_offices_table', 2),
(7, '2023_06_29_181049_create_cities_table', 3),
(8, '2023_06_29_181115_create_cars_table', 3),
(14, '2023_06_29_184030_create_drivers_table', 4),
(15, '2023_07_03_083507_create_customers_table', 5),
(16, '2023_07_03_092357_create_customer_addresses_table', 6),
(18, '2023_07_05_111119_add_column_title_to_customer_addresses_table', 8),
(21, '2023_07_04_074902_create_orders_table', 10),
(22, '2023_07_07_165622_add_some_columns_to_orders_table', 11),
(23, '2023_07_08_125228_add_column_free_to_drivers_table', 12),
(24, '2023_07_09_092031_change_default_status_column_to_orders_table', 13),
(25, '2023_07_09_102319_add_some_columns_to_orders_table', 14),
(26, '2023_07_18_182541_create_car_categories_table', 15),
(27, '2023_07_18_182848_add_car_category_column_to_drivers_table', 15),
(28, '2023_07_19_121050_create_office_settings_table', 16),
(29, '2023_07_20_153945_create_permission_tables', 16),
(30, '2023_07_28_153611_create_admins_table', 16),
(31, '2023_07_29_111934_add_some_columns_to_cars_table', 17),
(32, '2023_07_29_113540_add_some_columns_to_car_categories_table', 18),
(33, '2023_07_29_111934_add_some_columns_to_car_categories_table', 19),
(34, '2023_08_02_102436_create_menus_table', 20),
(35, '2023_08_02_102702_add_column_menu_id_to_permissions_table', 20),
(36, '2023_07_29_111934_add_some_columns_to_admins_table', 21),
(37, '2023_08_02_193709_create_jobs_table', 22),
(38, '2023_08_06_082250_add_column_forget_password_code_to_drivers_table', 23),
(41, '2023_08_07_081201_add_some_columns_to_drivers_table', 24),
(42, '2023_08_08_095644_create_settings_table', 25),
(43, '2023_08_08_104452_create_notifications_table', 26),
(44, '2023_08_15_054920_add_some_columns_to_orders_table', 27),
(45, '2023_08_15_065858_add_fcm_token_column_to_drivers_table', 28),
(46, '2023_08_15_084313_create_driver_locations_table', 29),
(47, '2023_08_15_165739_add_some_columns_to_office_settings_table', 30),
(48, '0000_00_00_000000_create_websockets_statistics_entries_table', 31),
(49, '2023_08_22_115922_add_some_columns_to_office_settings_table', 32),
(50, '2023_08_22_120410_create_invoices_table', 33),
(51, '2023_08_23_081608_add_some_columns_to_orders_table', 34),
(53, '2023_08_26_163718_add_column_number_of_passengers_to_car_categories_table', 35),
(54, '2023_08_26_194940_add_column_number_of_passengers_to_orders_table', 36),
(55, '2023_08_31_112714_create_driver_waitings_table', 37),
(56, '2023_09_02_103637_add_column_fcm_token_to_customers_table', 38),
(57, '2023_09_04_102405_create_reviews_table', 39),
(58, '2023_09_05_124758_add_soft_delete_to_customer_addresses_table', 40),
(60, '2023_09_07_112009_add_driver_ids_to_orders', 41),
(61, '2023_09_13_095346_add_column_accept_time_to_orders_table', 42),
(62, '2023_09_13_132417_create_customer_wallets_table', 43),
(63, '2023_09_13_132802_add_column_wallet_id_to_customers_table', 43),
(65, '2023_09_16_104333_add_column_paid_amount_to_orders_table', 44),
(66, '2023_09_17_104333_add_column_driver_wallet_to_orders_table', 45);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\Admin', 1),
(1, 'App\\Models\\Admin', 4),
(1, 'App\\Models\\Admin', 5),
(1, 'App\\Models\\Admin', 6),
(1, 'App\\Models\\Admin', 7),
(1, 'App\\Models\\Admin', 8),
(1, 'App\\Models\\Admin', 9),
(1, 'App\\Models\\Admin', 10),
(1, 'App\\Models\\Admin', 11),
(1, 'App\\Models\\Admin', 12),
(2, 'App\\Models\\Admin', 14),
(2, 'App\\Models\\Admin', 15);

-- --------------------------------------------------------

--
-- Table structure for table `notifications`
--

CREATE TABLE `notifications` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `body` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `isRead` tinyint(1) NOT NULL DEFAULT '0',
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `object` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifyable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifyable_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `notifications`
--

INSERT INTO `notifications` (`id`, `title`, `body`, `isRead`, `type`, `object`, `notifyable_type`, `notifyable_id`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'طلب جديد', 'من : موسى صيام', 1, 'new order', '{\"order_id\":1}', 'App\\Models\\Driver', 20, '2023-09-14 06:30:45', '2023-09-14 06:32:45', NULL),
(2, 'طلب جديد', 'من : موسى صيام', 0, 'new order', '{\"order_id\":1}', 'App\\Models\\Driver', 25, '2023-09-14 06:30:47', '2023-09-14 06:30:47', NULL),
(3, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":1,\"status\":1}', 'App\\Models\\Customer', 121, '2023-09-14 06:47:14', '2023-09-14 06:47:14', NULL),
(4, 'طلب جديد', 'من : موسى صيام', 0, 'new order', '{\"order_id\":2}', 'App\\Models\\Driver', 20, '2023-09-14 06:47:28', '2023-09-14 06:47:28', NULL),
(5, 'طلب جديد', 'من : موسى صيام', 0, 'new order', '{\"order_id\":2}', 'App\\Models\\Driver', 25, '2023-09-14 06:47:28', '2023-09-14 06:47:28', NULL),
(6, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":2,\"status\":1}', 'App\\Models\\Customer', 121, '2023-09-14 06:47:57', '2023-09-14 06:47:57', NULL),
(7, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":2,\"status\":1}', 'App\\Models\\Customer', 121, '2023-09-14 06:48:42', '2023-09-14 06:48:42', NULL),
(8, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":2,\"status\":2}', 'App\\Models\\Customer', 121, '2023-09-14 06:48:58', '2023-09-14 06:48:58', NULL),
(9, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":2,\"status\":6}', 'App\\Models\\Customer', 121, '2023-09-14 06:51:14', '2023-09-14 06:51:14', NULL),
(10, 'طلب جديد', 'من : موسى صيام', 0, 'new order', '{\"order_id\":3}', 'App\\Models\\Driver', 20, '2023-09-15 17:22:16', '2023-09-15 17:22:16', NULL),
(11, 'طلب جديد', 'من : موسى صيام', 0, 'new order', '{\"order_id\":3}', 'App\\Models\\Driver', 25, '2023-09-15 17:22:18', '2023-09-15 17:22:18', NULL),
(12, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":4}', 'App\\Models\\Driver', 20, '2023-09-16 06:34:40', '2023-09-16 06:34:40', NULL),
(13, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 11:30:02', '2023-09-16 11:30:02', NULL),
(14, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 11:30:32', '2023-09-16 11:30:32', NULL),
(15, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 11:31:43', '2023-09-16 11:31:43', NULL),
(16, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 11:32:03', '2023-09-16 11:32:03', NULL),
(17, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 11:32:44', '2023-09-16 11:32:44', NULL),
(18, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 13:08:42', '2023-09-16 13:08:42', NULL),
(19, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 13:08:59', '2023-09-16 13:08:59', NULL),
(20, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 13:09:46', '2023-09-16 13:09:46', NULL),
(21, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 13:10:01', '2023-09-16 13:10:01', NULL),
(22, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 13:11:29', '2023-09-16 13:11:29', NULL),
(23, 'تحديث الطلب', 'من السائق : محمود سالم', 0, 'order_update', '{\"order_id\":5,\"status\":4}', 'App\\Models\\Customer', 121, '2023-09-16 13:11:58', '2023-09-16 13:11:58', NULL),
(24, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 20, '2023-09-17 06:59:12', '2023-09-17 06:59:12', NULL),
(25, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 37, '2023-09-17 07:58:44', '2023-09-17 07:58:44', NULL),
(26, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 37, '2023-09-17 07:58:56', '2023-09-17 07:58:56', NULL),
(27, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 37, '2023-09-17 07:59:39', '2023-09-17 07:59:39', NULL),
(28, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 20, '2023-09-17 08:05:09', '2023-09-17 08:05:09', NULL),
(29, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 20, '2023-09-17 08:12:49', '2023-09-17 08:12:49', NULL),
(30, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 20, '2023-09-17 08:15:27', '2023-09-17 08:15:27', NULL),
(31, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 20, '2023-09-17 08:16:18', '2023-09-17 08:16:18', NULL),
(32, 'طلب جديد', 'من : Ali Ali', 0, 'new order', '{\"order_id\":7}', 'App\\Models\\Driver', 20, '2023-09-17 08:17:42', '2023-09-17 08:17:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `office_settings`
--

CREATE TABLE `office_settings` (
  `id` int NOT NULL,
  `office_id` int NOT NULL,
  `commission` float NOT NULL,
  `min_cost` float NOT NULL,
  `kl_cost` float NOT NULL,
  `min_balance` float NOT NULL,
  `min_waiting` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL DEFAULT '0',
  `cost_waiting` double NOT NULL DEFAULT '0',
  `tax_value` double(8,2) DEFAULT NULL,
  `invoice_start` int NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `office_settings`
--

INSERT INTO `office_settings` (`id`, `office_id`, `commission`, `min_cost`, `kl_cost`, `min_balance`, `min_waiting`, `cost_waiting`, `tax_value`, `invoice_start`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 83, 0, 0, 0, 0, '0', 0, NULL, 1, '2023-07-19 12:40:05', '2023-07-19 14:40:05', NULL),
(2, 1, 0, 0, 0, 0, '0', 0, NULL, 1, '2023-07-19 12:30:20', '2023-07-19 14:30:20', NULL),
(3, 84, 10, 30, 1.5, 2.3, '10', 2, 2.00, 1, '2023-08-23 07:15:18', '2023-08-23 10:13:10', NULL),
(4, 85, 0, 0, 0, 0, '0', 0, NULL, 1, '2023-07-22 05:44:53', '2023-07-22 07:44:53', NULL),
(5, 97, 2, 1.5, 1.3, -23, '0', 0, NULL, 1, '2023-07-23 05:43:08', '2023-07-31 09:33:47', '2023-07-31 09:33:47');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_number` int DEFAULT NULL,
  `number_of_passengers` int NOT NULL DEFAULT '5',
  `office_id` bigint UNSIGNED DEFAULT NULL,
  `driver_id` bigint UNSIGNED DEFAULT NULL,
  `drivers_ids` json DEFAULT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `address_from_id` bigint UNSIGNED DEFAULT NULL,
  `from_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_from` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from_lon` double(10,6) DEFAULT NULL,
  `from_lat` double(10,6) DEFAULT NULL,
  `address_to_id` bigint UNSIGNED DEFAULT NULL,
  `to_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address_to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to_lon` double(10,6) DEFAULT NULL,
  `to_lat` double(10,6) DEFAULT NULL,
  `started_at` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `end_at` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cost` double NOT NULL DEFAULT '0',
  `paid_amount` double(8,2) NOT NULL DEFAULT '0.00',
  `wallet_transactions` double(8,2) NOT NULL DEFAULT '0.00',
  `driver_wallet_transactions` double(8,2) NOT NULL DEFAULT '0.00',
  `commission_value` double DEFAULT NULL,
  `distance` double NOT NULL DEFAULT '0',
  `duration` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `office_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driver_notes` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT '0',
  `accept_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `arrive_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `pickUp_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `pickOff_time` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `waiting_time` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `waiting_cost` float DEFAULT '0',
  `duration_from_arrived_to_pickOff` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `driver_profit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `total_amount` double(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `invoice_number`, `number_of_passengers`, `office_id`, `driver_id`, `drivers_ids`, `customer_id`, `address_from_id`, `from_title`, `address_from`, `from_lon`, `from_lat`, `address_to_id`, `to_title`, `address_to`, `to_lon`, `to_lat`, `started_at`, `end_at`, `cost`, `paid_amount`, `wallet_transactions`, `driver_wallet_transactions`, `commission_value`, `distance`, `duration`, `office_notes`, `customer_notes`, `driver_notes`, `status`, `accept_time`, `arrive_time`, `pickUp_time`, `pickOff_time`, `waiting_time`, `waiting_cost`, `duration_from_arrived_to_pickOff`, `driver_profit`, `total_amount`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, NULL, 5, 84, 20, '[20, 25, 19]', 121, NULL, 'test', 'test', 111.111100, 121.995200, NULL, 'test to', 'rest to', 55.230000, 53.222100, NULL, NULL, 0, 0.00, 0.00, 0.00, NULL, 0, NULL, NULL, NULL, NULL, '1', '2023-09-14 09:47:14', '0', '0', '0', '0', 0, '0', '0', 0.00, '2023-09-14 06:30:45', '2023-09-17 07:45:07', '2023-09-17 07:45:07'),
(2, NULL, 5, 84, 20, '[20, 25, 19]', 121, NULL, 'test', 'test', 111.111100, 121.995200, NULL, 'test to', 'rest to', 55.230000, 53.222100, NULL, NULL, 0, 0.00, 0.00, 0.00, NULL, 0, NULL, NULL, NULL, NULL, '6', '2023-09-14 09:51:14', '2023-09-14 09:48:58', '0', '0', '0', 0, '0', '0', 0.00, '2023-09-14 06:47:28', '2023-09-17 07:45:07', '2023-09-17 07:45:07'),
(3, NULL, 5, 84, NULL, '[20, 25, 19, 48]', 121, NULL, 'test', 'test', 111.111100, 121.995200, NULL, 'test to', 'rest to', 55.230000, 53.222100, NULL, NULL, 0, 0.00, 0.00, 0.00, NULL, 0, NULL, NULL, NULL, NULL, '0', '0', '0', '0', '0', '0', 0, '0', '0', 0.00, '2023-09-15 17:22:16', '2023-09-17 07:45:07', '2023-09-17 07:45:07'),
(4, NULL, 5, 84, 20, NULL, 44, 241, 'العمل', 'رفح', -123.990000, 38.990000, 254, 'العمل', 'خانيونس', NULL, NULL, NULL, NULL, 0, 0.00, 0.00, 0.00, NULL, 0, NULL, NULL, NULL, NULL, '0', '0', '0', '0', '0', '0', 0, '0', '0', 0.00, '2023-09-15 06:34:40', '2023-09-17 07:45:07', '2023-09-17 07:45:07'),
(5, NULL, 5, 84, 20, NULL, 121, 241, 'العمل', 'رفح', -122.404004, 37.774905, 254, 'العمل', 'خانيونس', -122.404004, 37.774905, '11:26:53 AM', '04:11:58 PM', 100, 130.00, 30.00, -40.00, 10, 20, '30', NULL, NULL, NULL, '4', '2023-09-16 11:26:29', '2023-09-16 11:26:44', '2023-09-16 11:26:53', '2023-09-16 16:11:58', '10', 0, '0', '90', 0.00, '2023-09-14 06:34:40', '2023-09-17 07:45:07', '2023-09-17 07:45:07'),
(6, NULL, 5, 84, 18, NULL, 44, 241, 'العمل', 'رفح', -123.990000, 38.990000, 254, 'العمل', 'خانيونس', NULL, NULL, NULL, NULL, 0, 0.00, 0.00, 0.00, NULL, 0, NULL, NULL, NULL, NULL, '1', '0', '0', '0', '0', '0', 0, '0', '0', 0.00, '2023-09-16 06:34:40', '2023-09-17 07:45:07', '2023-09-17 07:45:07'),
(7, NULL, 5, 84, 20, NULL, 44, 242, 'العمل', 'رفح', NULL, NULL, 249, 'العمل', 'النصر', -123.404004, 38.774905, NULL, NULL, 0, 0.00, 0.00, 0.00, NULL, 0, NULL, NULL, NULL, NULL, '1', '0', '0', '0', '0', '0', 0, '0', '0', 0.00, '2023-09-17 06:59:12', '2023-09-17 08:17:42', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('al-rehab6@gmail.net', 'xY2qr9CHqKLzFYlkyHD1QWbGfUx981y8CznNv1gFGVATOc2iSntDxgbipm7xEhzL', '2023-09-06 07:24:27'),
('marcos65@example.net', 'vaRLbn7Ro1BcZoUjlnqW15xxtQSNK6mAGMluGXwuATNOPnWqlxlAEayQ1zodWqLH', '2023-07-01 17:48:17');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `menu_id` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `menu_id`, `created_at`, `updated_at`) VALUES
(1, 'roles-list', 'admin', 7, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(2, 'roles-create', 'admin', 7, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(3, 'roles-edit', 'admin', 7, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(4, 'roles-delete', 'admin', 7, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(5, 'roles-export', 'admin', 7, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(6, 'user-list', 'admin', 1, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(7, 'user-create', 'admin', 1, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(8, 'user-edit', 'admin', 1, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(9, 'user-delete', 'admin', 1, '2023-08-02 09:07:00', '2023-08-02 09:07:00'),
(10, 'user-export', 'admin', 1, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(11, 'offices-list', 'admin', 2, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(12, 'offices-create', 'admin', 2, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(13, 'offices-edit', 'admin', 2, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(14, 'offices-delete', 'admin', 2, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(15, 'offices-export', 'admin', 2, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(16, 'customers-list', 'admin', 3, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(17, 'customers-export', 'admin', 3, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(18, 'drivers-list', 'admin', 4, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(19, 'drivers-export', 'admin', 4, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(20, 'cars-list', 'admin', 5, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(21, 'cars-create', 'admin', 5, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(22, 'cars-edit', 'admin', 5, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(23, 'cars-delete', 'admin', 5, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(24, 'cars-export', 'admin', 5, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(25, 'categories-list', 'admin', 6, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(26, 'categories-create', 'admin', 6, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(27, 'categories-edit', 'admin', 6, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(28, 'categories-delete', 'admin', 6, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(29, 'categories-export', 'admin', 6, '2023-08-02 09:07:01', '2023-08-02 09:07:01'),
(30, 'roles-show', 'admin', 7, '2023-08-02 09:07:00', '2023-08-02 09:07:00');

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(3, 'App\\Models\\Driver', 22, '12345', '8d32ee9c17faf6de02a72768b9e48ce3c5a5e8eaf1550555f76460b1c07fb513', '[\"*\"]', NULL, NULL, '2023-07-21 07:20:47', '2023-07-21 07:20:47'),
(4, 'App\\Models\\Driver', 22, '12345', 'bf91c31aaaff6822159628fff1e27291b525df18581896b371d68ffde8227b48', '[\"*\"]', NULL, NULL, '2023-07-21 07:23:45', '2023-07-21 07:23:45'),
(5, 'App\\Models\\Driver', 22, '12345', '3e252da5cdbbe53387572958364a078d50cf5c5a37edf4777d40415b8b5cc0a3', '[\"*\"]', NULL, NULL, '2023-07-21 07:28:43', '2023-07-21 07:28:43'),
(6, 'App\\Models\\Driver', 22, '12345', '17b070982014cfd9e44c01469845f1bcb395e3aa5569151c5af312d75659e74c', '[\"*\"]', NULL, NULL, '2023-07-21 07:42:50', '2023-07-21 07:42:50'),
(7, 'App\\Models\\Driver', 22, '12345', 'f3d09bad223127e52eb27cf0a7a3a152780e93591bfc1d2ff8f7659c08db13ca', '[\"*\"]', NULL, NULL, '2023-07-21 07:45:50', '2023-07-21 07:45:50'),
(8, 'App\\Models\\Driver', 22, '12345', '4a4fa950d68b5f44358fbe9afe9cf9152ab09ba904b739a87f890594f3c9e263', '[\"*\"]', NULL, NULL, '2023-07-21 07:48:08', '2023-07-21 07:48:08'),
(9, 'App\\Models\\Driver', 22, '12345', 'c5ce842c13351884143a26cbf3d083702d86780d30cf5afd97a3386020051070', '[\"*\"]', NULL, NULL, '2023-07-21 07:48:22', '2023-07-21 07:48:22'),
(10, 'App\\Models\\Driver', 22, '12345', '187f518296b7d2a37a1a69a3d44fa15857fee2252e049e79d5a27f8b0fbbf641', '[\"*\"]', NULL, NULL, '2023-07-21 07:51:21', '2023-07-21 07:51:21'),
(11, 'App\\Models\\Driver', 22, '12345', 'bf4336c3c85cbf48551fcb2a7a6dfcf0525eaeb953f3ebf7d8ceb98b187659b2', '[\"*\"]', NULL, NULL, '2023-07-21 07:52:46', '2023-07-21 07:52:46'),
(12, 'App\\Models\\Driver', 22, '12345', 'e1de46325160fa9bc769a451d704a362390633c438329344750cecce4713a622', '[\"*\"]', NULL, NULL, '2023-07-21 07:52:52', '2023-07-21 07:52:52'),
(13, 'App\\Models\\Driver', 22, '12345', 'adab45af84743aa0b93e91eb9cd2a46c6d81141a798acf3fb71bf6336aaf56a9', '[\"*\"]', NULL, NULL, '2023-07-21 07:53:35', '2023-07-21 07:53:35'),
(14, 'App\\Models\\Driver', 22, '12345', 'f95a2285fe4a4834726c4c3ade233488edc37e52443642c932282257e065ddc9', '[\"*\"]', NULL, NULL, '2023-07-21 07:55:24', '2023-07-21 07:55:24'),
(15, 'App\\Models\\Driver', 22, '12345', '9f171c769bff60148633b349b43fbfe46bcbf9827c58ce0dcc5fa3a6dd9fa9ba', '[\"*\"]', NULL, NULL, '2023-07-21 07:56:26', '2023-07-21 07:56:26'),
(16, 'App\\Models\\Driver', 22, '12345', '5df8fbba8a92adba0b3d5f4c7e579375e85ac01afae0c4bf3c01c9b8552999ac', '[\"*\"]', NULL, NULL, '2023-07-21 07:57:19', '2023-07-21 07:57:19'),
(17, 'App\\Models\\Driver', 22, '12345', '1c0c6d12d8256ad92cdab65b2a509bd5ce6108ca3f374f459a9b3dac438bdadb', '[\"*\"]', NULL, NULL, '2023-07-21 07:57:51', '2023-07-21 07:57:51'),
(18, 'App\\Models\\Driver', 22, '12345', '825f33ff7a67ae9e7076feb7bce848c580a4474bbebd24288d9004e5c9b8dd9a', '[\"*\"]', NULL, NULL, '2023-07-21 07:58:17', '2023-07-21 07:58:17'),
(19, 'App\\Models\\Driver', 22, '12345', 'a836ba5be75852af5dd3f732864ec5c71ccb08c2731db0d53276f7373755c7f3', '[\"*\"]', NULL, NULL, '2023-07-21 07:58:37', '2023-07-21 07:58:37'),
(20, 'App\\Models\\Driver', 22, '12345', '2f4b9cdefbca0c9057a0e3ddbe5cc8ba3e40d484379fdf1584910b06b0ee8978', '[\"*\"]', NULL, NULL, '2023-07-21 08:01:26', '2023-07-21 08:01:26'),
(21, 'App\\Models\\Driver', 22, '12345', '1890fd56775b50d632ab966acd3bf9b926c01d7fa35e215365c9a15eb95e5413', '[\"*\"]', NULL, NULL, '2023-07-21 08:06:44', '2023-07-21 08:06:44'),
(22, 'App\\Models\\Driver', 22, '12345', '80a29afeaccd8bb03b60c085d42d90116a3a539e835cd91915a7855631bb3c2e', '[\"*\"]', NULL, NULL, '2023-07-21 08:07:03', '2023-07-21 08:07:03'),
(23, 'App\\Models\\Driver', 22, '12345', '703cee8106afb581285f50c36c4a5497e70550844541463c8be385132cb1b5d7', '[\"*\"]', NULL, NULL, '2023-07-21 08:08:26', '2023-07-21 08:08:26'),
(24, 'App\\Models\\Driver', 22, '12345', '2ae0722269039b2e049cd1da2004c31bf00040d94dbf81227f1cd70adaf16fa5', '[\"*\"]', NULL, NULL, '2023-07-21 08:12:52', '2023-07-21 08:12:52'),
(25, 'App\\Models\\Driver', 22, '12345', 'a53db06054f008570d70b86e0bedb2f6df372e4e07283f58c3f72b39848d18c5', '[\"*\"]', NULL, NULL, '2023-07-21 13:30:45', '2023-07-21 13:30:45'),
(26, 'App\\Models\\Driver', 22, '12345', 'ad933bb95644d5dcc75fe40bec6837e9b1728ad050f4013e0c3a34e76b3fb323', '[\"*\"]', '2023-07-21 13:46:26', NULL, '2023-07-21 13:37:08', '2023-07-21 13:46:26'),
(27, 'App\\Models\\Driver', 22, '12345', '2ca4872bb199a4de0359422e1ccc1f959a5c8850f410354c25f16c7c00d6484c', '[\"*\"]', '2023-07-21 13:54:25', NULL, '2023-07-21 13:53:03', '2023-07-21 13:54:25'),
(28, 'App\\Models\\Driver', 22, '12345', 'e507473548ece71da527f951d3f529a74d37ec75e0bbb101a34a582c2d56acee', '[\"*\"]', NULL, NULL, '2023-07-21 13:54:34', '2023-07-21 13:54:34'),
(29, 'App\\Models\\Driver', 22, '12345', '125703fedbf719c4645aeb20aa5c5bbadce290171d810cdd751e474fa7a0127e', '[\"*\"]', '2023-07-21 13:59:36', NULL, '2023-07-21 13:55:31', '2023-07-21 13:59:36'),
(30, 'App\\Models\\Driver', 22, '12345', '8d4b5ac29db5446b4267d573283422eefad97c399f95fc9c62881e466dce6672', '[\"*\"]', NULL, NULL, '2023-07-21 14:01:27', '2023-07-21 14:01:27'),
(31, 'App\\Models\\Driver', 22, '12345', '768a4839ac88c754773451d81563fe5c74af3aad1b69a777d919499b7945e25f', '[\"*\"]', '2023-07-21 14:18:34', NULL, '2023-07-21 14:10:41', '2023-07-21 14:18:34'),
(32, 'App\\Models\\Driver', 22, '12345', '2f152bd0393099ee2d60716e6602f95a8370eb49fd4e17c0df317ae817bf84c4', '[\"*\"]', NULL, NULL, '2023-07-21 14:28:33', '2023-07-21 14:28:33'),
(33, 'App\\Models\\Driver', 22, '12345', 'a654b7bd7628e16be9d50200153e8e74cf2ceacdadec4d96e3b489ff2cdf6ea5', '[\"*\"]', NULL, NULL, '2023-07-21 14:33:53', '2023-07-21 14:33:53'),
(34, 'App\\Models\\Driver', 22, '12345', '54cb9082e77c69ab3fe2a159b4a824e4c4af8301811d9087a15d0b3310befd9a', '[\"*\"]', NULL, NULL, '2023-07-21 14:38:01', '2023-07-21 14:38:01'),
(39, 'App\\Models\\Driver', 22, '12345', '1941498e491dab4a69125d42b0350771ac61d4afcb2341fcde8ab047c85a9ff3', '[\"*\"]', NULL, NULL, '2023-07-21 17:03:26', '2023-07-21 17:03:26'),
(41, 'App\\Models\\Driver', 22, '12345', '8e319881402dce5e7c67edc4e81bd17420e8aa6defba8c73ce1916fcd8fc2b82', '[\"*\"]', NULL, NULL, '2023-07-21 17:12:18', '2023-07-21 17:12:18'),
(42, 'App\\Models\\Driver', 22, '12345', '301f097d0fcfdb5cf181a483b287c068b62cc8c81611ca7f888758fb1ff6c5fb', '[\"*\"]', NULL, NULL, '2023-07-21 17:13:42', '2023-07-21 17:13:42'),
(43, 'App\\Models\\Driver', 22, '12345', '04164c3a6d49a402cadb4d3aa66489f213dbe375fa1656908a946667e25357bd', '[\"*\"]', NULL, NULL, '2023-07-21 17:14:38', '2023-07-21 17:14:38'),
(48, 'App\\Models\\Driver', 22, '12345', '1e6cc84718dd2f405404b91027ee13ab49547b9da1a1625516fca93072e6dc1b', '[\"*\"]', '2023-07-22 09:01:20', NULL, '2023-07-22 09:01:14', '2023-07-22 09:01:20'),
(49, 'App\\Models\\CarOffice', 84, '12345', '0f812a6589193693e7200ac761d48b2b0af49f386e356ef0123703db6f066024', '[\"*\"]', NULL, NULL, '2023-07-22 09:50:41', '2023-07-22 09:50:41'),
(50, 'App\\Models\\CarOffice', 84, '12345', '1232185d133023ded53b7939ade2528a13670f3a20669b6e74d464ff67bb7d67', '[\"*\"]', NULL, NULL, '2023-07-22 09:51:27', '2023-07-22 09:51:27'),
(51, 'App\\Models\\CarOffice', 84, '12345', '8c84e4498dc53cde32a53dc689a663c475f87bffc9f092a119b3700fc6266ff3', '[\"*\"]', NULL, NULL, '2023-07-22 09:51:43', '2023-07-22 09:51:43'),
(52, 'App\\Models\\CarOffice', 84, '12345', 'c83bba357072ca36b327bdcb0b9361048e55e512f9e8ca07eafacb9147af109f', '[\"*\"]', NULL, NULL, '2023-07-22 09:53:14', '2023-07-22 09:53:14'),
(53, 'App\\Models\\CarOffice', 84, '12345', '8d1eec0e51830e5409b3adf03e23fdda7f05ba9b5514362dea9bf143e6c314e0', '[\"*\"]', NULL, NULL, '2023-07-22 09:53:41', '2023-07-22 09:53:41'),
(54, 'App\\Models\\CarOffice', 84, '12345', 'd79c62383b94c910ed9add3c40f7a59b53ddda5d0523407dc6b0586c83df4873', '[\"*\"]', NULL, NULL, '2023-07-22 09:54:26', '2023-07-22 09:54:26'),
(55, 'App\\Models\\CarOffice', 84, '12345', '232bbf3468b13749a1b7e93ca366dbd36f4847212a1b1980f695f2841bc4b700', '[\"*\"]', NULL, NULL, '2023-07-22 09:55:51', '2023-07-22 09:55:51'),
(56, 'App\\Models\\CarOffice', 84, '12345', '64e00d79dce62d17c2c6ea5c741e11fcbbc13696930f9053e738ae6bf783806f', '[\"*\"]', NULL, NULL, '2023-07-22 09:56:37', '2023-07-22 09:56:37'),
(57, 'App\\Models\\CarOffice', 84, '12345', '10451263649b7f4ec96e5244c5626ac9430d1c305dbef0ef9cd0476298a5b810', '[\"*\"]', NULL, NULL, '2023-07-22 09:57:38', '2023-07-22 09:57:38'),
(58, 'App\\Models\\CarOffice', 84, '12345', '71a89b02e5d71ca940db28e7c76367299d5098419b1d6864bb012131c4333358', '[\"*\"]', NULL, NULL, '2023-07-22 09:59:00', '2023-07-22 09:59:00'),
(59, 'App\\Models\\CarOffice', 84, '12345', '35062fdce4b3f337fd30d483697e2eeaf73e89d7b99377c1b249f63d97483737', '[\"*\"]', NULL, NULL, '2023-07-22 09:59:18', '2023-07-22 09:59:18'),
(60, 'App\\Models\\CarOffice', 84, '12345', '914c00038d816a562f9ce03f9263d956e912fcc2b82cfb581816b25da2250f0a', '[\"*\"]', NULL, NULL, '2023-07-22 09:59:46', '2023-07-22 09:59:46'),
(61, 'App\\Models\\CarOffice', 84, '12345', '01c13f62184cc81646b41b1f1b52b58a26cac3e4aa0a1e7c803522fca0fbd43b', '[\"*\"]', NULL, NULL, '2023-07-22 10:22:37', '2023-07-22 10:22:37'),
(62, 'App\\Models\\CarOffice', 84, '12345', 'ce3397e95d7d5fa15e3f7591c5a00643738a3c1aaa656c4a2b10be4c60df3191', '[\"*\"]', '2023-07-22 10:25:01', NULL, '2023-07-22 10:23:19', '2023-07-22 10:25:01'),
(65, 'App\\Models\\CarOffice', 95, 'PostmanRuntime/7.32.3', 'a7581be8df06b477cd59daf8efe3ad9a832a578c52d04495955c43b8579c9063', '[\"*\"]', NULL, NULL, '2023-07-22 11:14:56', '2023-07-22 11:14:56'),
(66, 'App\\Models\\CarOffice', 96, 'PostmanRuntime/7.32.3', 'a53e7ac1f5e3023c16633ac3d6ebdc5beb0fd0cac8ba54074a87df5930a90067', '[\"*\"]', NULL, NULL, '2023-07-22 11:25:02', '2023-07-22 11:25:02'),
(69, 'App\\Models\\CarOffice', 84, '12345', '952650c9fb06976551edd52d4f5867a5ee2966ad6e9fe9c8fef62d7536728979', '[\"*\"]', NULL, NULL, '2023-07-22 11:26:11', '2023-07-22 11:26:11'),
(70, 'App\\Models\\CarOffice', 84, '12345', '949a33962a9741ac3e80f666b11c7c65503635a27cdf951707d571d81b53e249', '[\"*\"]', '2023-07-23 05:39:39', NULL, '2023-07-22 11:39:50', '2023-07-23 05:39:39'),
(72, 'App\\Models\\CarOffice', 97, 'PostmanRuntime/7.32.3', 'c4cd04d3adaa75ee3c1e029c8ae02fd6c0ebb1c51a8e2d9c07a15b3d3a0e5554', '[\"*\"]', '2023-07-23 05:48:05', NULL, '2023-07-23 05:41:03', '2023-07-23 05:48:05'),
(73, 'App\\Models\\CarOffice', 97, '12345', '24d7a06a4b3020297209352249c1d5dbe27349c3b245a948cff1a9e5839a5c58', '[\"*\"]', '2023-07-23 06:04:12', NULL, '2023-07-23 05:48:58', '2023-07-23 06:04:12'),
(74, 'App\\Models\\CarOffice', 84, '12345', '338f7a41dbaa71739de775e9bb40af2bb82e94f5c671ad5571868586a2acfe53', '[\"*\"]', '2023-07-23 06:07:05', NULL, '2023-07-23 06:04:29', '2023-07-23 06:07:05'),
(75, 'App\\Models\\CarOffice', 97, '12345', '97b372e9e5e8b986331c38a51c7e9f09ae18d02ef93ba8f8bdcc0540119da695', '[\"*\"]', '2023-07-23 06:07:29', NULL, '2023-07-23 06:07:24', '2023-07-23 06:07:29'),
(76, 'App\\Models\\CarOffice', 84, '12345', '8948099ac6a5af82ad40f34f1658aa2a34981f9657ddc088d5d755fad34e5fbf', '[\"*\"]', '2023-07-24 07:12:09', NULL, '2023-07-23 06:08:27', '2023-07-24 07:12:09'),
(78, 'App\\Models\\CarOffice', 84, '12345', 'd3edf9e91b92d16c2404e3be89f050ee50d764528f450f25757868086fcd6974', '[\"*\"]', '2023-07-25 17:08:54', NULL, '2023-07-25 17:08:50', '2023-07-25 17:08:54'),
(79, 'App\\Models\\CarOffice', 84, '12345', 'e83d86e2fba02418e7ef6424a8cee5b9e474a5afdf7c5a849381c0c232f0a898', '[\"*\"]', '2023-07-26 07:16:40', NULL, '2023-07-26 06:04:50', '2023-07-26 07:16:40'),
(81, 'App\\Models\\Driver', 20, '12345', 'baf3dbe12c6b82e6d593b9cfc7876d368fa051f49d5cb2f9e3156d24aa3f4872', '[\"*\"]', NULL, NULL, '2023-08-06 05:14:58', '2023-08-06 05:14:58'),
(83, 'App\\Models\\Driver', 20, '12345', '1f2c07426036d2ad4726141db6bf6354b861b66d1f11c4fcc176a991b9b5ec34', '[\"*\"]', NULL, NULL, '2023-08-06 05:45:47', '2023-08-06 05:45:47'),
(84, 'App\\Models\\Driver', 20, '12345', 'aef91764f2058d903cf046bbbe7b2514edaad988d8a77a7f5c05fca61ffabf43', '[\"*\"]', '2023-08-06 07:18:59', NULL, '2023-08-06 05:45:54', '2023-08-06 07:18:59'),
(85, 'App\\Models\\Driver', 20, '12345', '45a42e6c1184cb6f17b0eb0317b6c85c544a3ed80336b218c1acf88dd0c7e97a', '[\"*\"]', '2023-08-06 07:19:16', NULL, '2023-08-06 07:19:08', '2023-08-06 07:19:16'),
(86, 'App\\Models\\Driver', 20, '12345', '5f689cd65d7652556bc0de87ac169949c46d058b56435fe07d2b75cb4780e8a1', '[\"*\"]', '2023-08-06 07:21:57', NULL, '2023-08-06 07:19:28', '2023-08-06 07:21:57'),
(87, 'App\\Models\\Driver', 20, '12345', '2e38985d29981dd6c87408eb4c354902f6e3a8ca21cbf9bea19668481a68464c', '[\"*\"]', '2023-08-06 07:24:17', NULL, '2023-08-06 07:22:22', '2023-08-06 07:24:17'),
(89, 'App\\Models\\Driver', 20, '12345', 'e30a3731a9856badc7d0e3afb7949d2c1174115c3c87c9db8d8b498ad2e46919', '[\"*\"]', NULL, NULL, '2023-08-06 07:25:03', '2023-08-06 07:25:03'),
(91, 'App\\Models\\Driver', 20, '12345', 'ea35e3b6cd4e7d8a6f0a9081de71ea156930febb630ab8c04f71a3fe630ba887', '[\"*\"]', '2023-08-06 07:25:37', NULL, '2023-08-06 07:25:20', '2023-08-06 07:25:37'),
(92, 'App\\Models\\Driver', 20, '12345', 'a3a757eb412f0342117650c351e217daa4f32868c9cbeb5b3f070e425a79b612', '[\"*\"]', '2023-08-06 07:26:10', NULL, '2023-08-06 07:25:49', '2023-08-06 07:26:10'),
(93, 'App\\Models\\Driver', 20, '12345', 'a558f7ca7c115aa4e7e54a1d36b8182f0ef4d279cc342f6bd0acd0ece3c46cee', '[\"*\"]', NULL, NULL, '2023-08-06 07:26:14', '2023-08-06 07:26:14'),
(94, 'App\\Models\\Driver', 20, '12345', '3d19eadd1a979e03a81b91e2ca6711a874124b39765ae98c2fb368bdec405e15', '[\"*\"]', NULL, NULL, '2023-08-06 15:06:38', '2023-08-06 15:06:38'),
(95, 'App\\Models\\Driver', 20, '12345', '270b079f00c3e8ce01a08433a82f24243bbed8e29ba330e1da25f19f9b274886', '[\"*\"]', NULL, NULL, '2023-08-06 15:09:30', '2023-08-06 15:09:30'),
(98, 'App\\Models\\Driver', 20, '12345', '3cc7857166cd48e41bd02fc890eedea2073c7fbe8632c9f6182c46a2ecd92061', '[\"*\"]', '2023-08-07 05:15:59', NULL, '2023-08-07 05:15:56', '2023-08-07 05:15:59'),
(99, 'App\\Models\\Driver', 20, '12345', '28090975454a07ce0ad09555a2c083e0d70233c256d2582b891e6e7428bd7ee0', '[\"*\"]', '2023-08-07 05:49:52', NULL, '2023-08-07 05:48:46', '2023-08-07 05:49:52'),
(100, 'App\\Models\\Driver', 20, '12345', '0d04584123b9304d12eaa203d0b20317daa1b6240520328bac30d3630aecb223', '[\"*\"]', '2023-08-07 06:48:52', NULL, '2023-08-07 06:48:07', '2023-08-07 06:48:52'),
(101, 'App\\Models\\Driver', 20, '12345', 'c4d1aa852048bcd570d0d71e67e7e69d9b6c6bb9583d2324e2e0b04efe7b9391', '[\"*\"]', NULL, NULL, '2023-08-07 06:50:02', '2023-08-07 06:50:02'),
(102, 'App\\Models\\Driver', 20, '12345', '2f9ab6b45949159f1f22b920d2d09770e2d334a7c36490004805bdb16952d9d2', '[\"*\"]', '2023-08-07 10:08:09', NULL, '2023-08-07 06:50:17', '2023-08-07 10:08:09'),
(103, 'App\\Models\\Driver', 20, '12345', 'b5e9c0806d45617e74e76e4b346d62b48bbce62a4ecc8b0e4ebffe9b399f7914', '[\"*\"]', '2023-08-08 07:45:16', NULL, '2023-08-08 05:56:43', '2023-08-08 07:45:16'),
(104, 'App\\Models\\Driver', 20, '12345', 'abb86c505e51b1e9bb2be9666498636f623c0770984a3751e4cb9f338d912c44', '[\"*\"]', '2023-08-08 09:21:24', NULL, '2023-08-08 07:45:40', '2023-08-08 09:21:24'),
(105, 'App\\Models\\Driver', 20, '12345', '9f2070fcc9352b4df8256c75c3c543b19a088e5a707834433d43c79cf3b0cbc9', '[\"*\"]', '2023-08-14 06:50:46', NULL, '2023-08-14 06:50:27', '2023-08-14 06:50:46'),
(106, 'App\\Models\\Driver', 27, '12345', '0bb8dced5eeee7d724c348856d7003906d4adf946d3b5059c8b4898613c2a5c3', '[\"*\"]', NULL, NULL, '2023-08-14 06:51:53', '2023-08-14 06:51:53'),
(107, 'App\\Models\\Driver', 20, '12345', 'be4fd3d97b7ca2abdcf0e394391e6128ea0f003fc7b67ae640490e0225cfdf97', '[\"*\"]', NULL, NULL, '2023-08-14 06:52:26', '2023-08-14 06:52:26'),
(108, 'App\\Models\\Driver', 27, '12345', 'a941a4f9cd94197790d1cb4f9cbd285f0f9341aa9c912e2f1abdae535f83d725', '[\"*\"]', '2023-08-14 06:52:36', NULL, '2023-08-14 06:52:33', '2023-08-14 06:52:36'),
(109, 'App\\Models\\Driver', 27, '12345', '710691ad72f343f19ee23005ffea86d1dbbc17a61eb5e7d5e263971ff7d50244', '[\"*\"]', '2023-08-14 07:35:56', NULL, '2023-08-14 07:35:31', '2023-08-14 07:35:56'),
(110, 'App\\Models\\Driver', 27, '12345', '7be39ccceae25953a57f01393e743c882305647c8a9e8de1f7b5af05fcda18e2', '[\"*\"]', NULL, NULL, '2023-08-14 07:37:16', '2023-08-14 07:37:16'),
(111, 'App\\Models\\Driver', 20, '12345', '75276f1fc9d9cfeb8a67f13c7d21d34cb61ccadf723ac53869b0938b08b51bbc', '[\"*\"]', '2023-08-14 07:38:04', NULL, '2023-08-14 07:37:33', '2023-08-14 07:38:04'),
(112, 'App\\Models\\Driver', 20, '12345', 'b8c70495ba7aa6405964e0af1a8729b642a959461293b7ce82895aa9ac5fb360', '[\"*\"]', '2023-08-14 07:38:16', NULL, '2023-08-14 07:38:08', '2023-08-14 07:38:16'),
(113, 'App\\Models\\Driver', 20, '12345', 'd8355fb7681bec549d61614b598ef12c49058ca440cd8fa69b386cc219f13018', '[\"*\"]', '2023-08-14 07:55:30', NULL, '2023-08-14 07:55:09', '2023-08-14 07:55:30'),
(114, 'App\\Models\\Driver', 20, '12345', '49f7843912a6794960ffe84522ef2b7a94ae4a9c5cb0a854c5ee49c42edfee67', '[\"*\"]', '2023-08-14 08:11:11', NULL, '2023-08-14 08:09:40', '2023-08-14 08:11:11'),
(115, 'App\\Models\\Driver', 20, '12345', 'd28c4132af7a88050800b1aa563ea1a35c0bb9af168886c87c7517050786ef06', '[\"*\"]', '2023-08-14 08:57:33', NULL, '2023-08-14 08:57:03', '2023-08-14 08:57:33'),
(116, 'App\\Models\\Driver', 20, '12345', 'ff825d9e0622104a5dc5f9bd58f2a9801095779808402e519b3069026e40d6b7', '[\"*\"]', '2023-08-14 09:08:11', NULL, '2023-08-14 09:04:28', '2023-08-14 09:08:11'),
(117, 'App\\Models\\Driver', 20, '12345', '6e5b53255b1aa52bf1c4e7959b238b643a94db0fccd5a8621816e2487b2910f8', '[\"*\"]', '2023-08-14 09:42:44', NULL, '2023-08-14 09:42:27', '2023-08-14 09:42:44'),
(118, 'App\\Models\\Driver', 20, '12345', '66a63ee64f554b56454a689602ed4cd8d0bf4badc17da9cac483b427a5931ab8', '[\"*\"]', NULL, NULL, '2023-08-14 09:43:00', '2023-08-14 09:43:00'),
(119, 'App\\Models\\Driver', 20, '12345', '8174ab1e26ec7c73a692fc1ed78f80853b56e306043a67b51808f61b0eb82d68', '[\"*\"]', NULL, NULL, '2023-08-15 05:01:41', '2023-08-15 05:01:41'),
(120, 'App\\Models\\Driver', 20, '12345', '061ee88c3c9c50f70629eced4e5bcdb7fc1c612d09b11ef01f623c9c81332273', '[\"*\"]', NULL, NULL, '2023-08-15 05:02:17', '2023-08-15 05:02:17'),
(121, 'App\\Models\\Driver', 20, '12345', 'bb8c284dd40d213a054b0231e623ba41d7b0db29bd3afb5ef226049f4eed4a89', '[\"*\"]', NULL, NULL, '2023-08-15 05:02:49', '2023-08-15 05:02:49'),
(122, 'App\\Models\\Driver', 20, '12345', '0fb10212a5afa32efb9cfbb699812da0fabf1f6302b5594b95e7624be4555e0e', '[\"*\"]', NULL, NULL, '2023-08-15 05:29:28', '2023-08-15 05:29:28'),
(123, 'App\\Models\\Driver', 20, '12345', '13c2375493f7dd2399a0c04d9fd48204507d0caf85c43fd0ba7628fa6829fafa', '[\"*\"]', '2023-08-15 19:56:39', NULL, '2023-08-15 05:34:39', '2023-08-15 19:56:39'),
(124, 'App\\Models\\Driver', 20, '12345', 'b6eb158562a1fd4c924f58528dde9c018d4fce619f60da24f820ed5e377373d2', '[\"*\"]', '2023-08-16 08:53:33', NULL, '2023-08-16 08:52:41', '2023-08-16 08:53:33'),
(125, 'App\\Models\\Driver', 20, '12345', 'fe370c3492e34513bd66fead318e517101802808adebea15afe08cca0e9858fa', '[\"*\"]', '2023-08-16 09:40:40', NULL, '2023-08-16 09:09:12', '2023-08-16 09:40:40'),
(126, 'App\\Models\\Driver', 20, '12345', '83a17bc3b1ff61a2c0a0249f850f1c7ede2164f55dee37c59fea6c892a4c48c6', '[\"*\"]', '2023-08-18 19:47:02', NULL, '2023-08-18 14:40:30', '2023-08-18 19:47:02'),
(127, 'App\\Models\\Driver', 20, '12345', '83815b776c158078151a79427a223425042833a70fdbab680f64eb1b7116c45d', '[\"*\"]', '2023-08-18 20:08:58', NULL, '2023-08-18 19:56:49', '2023-08-18 20:08:58'),
(128, 'App\\Models\\Driver', 20, '12345', '0b1c049b83166b3e3d99c3c4796ef200edd26550a2d89654824b84aacfdc480f', '[\"*\"]', '2023-08-18 20:34:44', NULL, '2023-08-18 20:09:19', '2023-08-18 20:34:44'),
(129, 'App\\Models\\Driver', 20, '12345', '38679c231cb836afb2280b93b558ae6e18635d34f5145fce18c3680501f142c9', '[\"*\"]', '2023-08-19 06:22:52', NULL, '2023-08-18 20:52:32', '2023-08-19 06:22:52'),
(131, 'App\\Models\\Driver', 20, '12345', '5de901b6c499433befc8d2c910561f73a3281279c5f2bd21fd5c0d7f2f97cadf', '[\"*\"]', '2023-08-19 20:02:22', NULL, '2023-08-19 19:48:58', '2023-08-19 20:02:22'),
(132, 'App\\Models\\Driver', 20, '12345', '2126eeefc3b44aa78b56e40a2b29f2cf722cbbde1fd4f887a564886e39256fa7', '[\"*\"]', '2023-08-20 07:47:26', NULL, '2023-08-20 07:46:43', '2023-08-20 07:47:26'),
(133, 'App\\Models\\Driver', 20, '12345', 'cb57413db20566fdf8bc6c8a7da2fd55cb443190eed36a622849784ade4ad386', '[\"*\"]', '2023-08-20 08:15:01', NULL, '2023-08-20 07:48:17', '2023-08-20 08:15:01'),
(134, 'App\\Models\\Driver', 20, '12345', '4c7b7e87c35d456396534918aab37e4618f1a00655ed64b6b823ab4662dd96f6', '[\"*\"]', '2023-08-20 10:04:55', NULL, '2023-08-20 10:03:28', '2023-08-20 10:04:55'),
(135, 'App\\Models\\Driver', 20, '12345', '154ef29c499efad375ce4470505280385a35e35f6db1a3baf54540e7f2bc053e', '[\"*\"]', '2023-08-20 10:54:17', NULL, '2023-08-20 10:53:24', '2023-08-20 10:54:17'),
(136, 'App\\Models\\Driver', 20, '12345', '9e526571baaa7f83896fc79a7809e1cd9446851454b900b82954e96f0e17045b', '[\"*\"]', '2023-08-21 08:29:16', NULL, '2023-08-21 08:13:42', '2023-08-21 08:29:16'),
(137, 'App\\Models\\Driver', 20, '12345', 'fc5ab98011597dcea3022d1d6ff7d16e3d7b0c8e36b842f9e10a0f7a9c0656ca', '[\"*\"]', '2023-08-21 08:54:58', NULL, '2023-08-21 08:54:50', '2023-08-21 08:54:58'),
(138, 'App\\Models\\Driver', 20, '12345', 'ab516d3a2f1b872b3752f292e02c3142dfbe3c29f768e527114df7ffdf740a18', '[\"*\"]', '2023-08-21 09:37:09', NULL, '2023-08-21 09:33:38', '2023-08-21 09:37:09'),
(139, 'App\\Models\\Driver', 20, '12345', '23c3e3393aaf119dd0b58d634267fa6872d3a54b45a2044d09a3a9275aa871d2', '[\"*\"]', '2023-08-21 09:58:20', NULL, '2023-08-21 09:53:13', '2023-08-21 09:58:20'),
(140, 'App\\Models\\Driver', 20, '12345', 'fae38769b5d0c445626e656752ca2593acfa7640be0dd8da52d1b837cd592f12', '[\"*\"]', '2023-08-21 10:28:31', NULL, '2023-08-21 10:07:49', '2023-08-21 10:28:31'),
(141, 'App\\Models\\Driver', 20, '12345', '6d8d2c9880b9126437da2d9a08b7a0326e3fb0d4fe6703fd30bae0210f3c0bbd', '[\"*\"]', NULL, NULL, '2023-08-21 10:29:08', '2023-08-21 10:29:08'),
(142, 'App\\Models\\Driver', 20, '12345', '45b4043fccb87bfbfb1cb265ae876a196d45e03cb4ffa9982a5b06c5d9d7cb9e', '[\"*\"]', '2023-08-21 10:31:34', NULL, '2023-08-21 10:30:13', '2023-08-21 10:31:34'),
(143, 'App\\Models\\Driver', 20, '12345', '410858620b02e032a1906ed986685326466af2b4ed248fc04253f0d3bb077568', '[\"*\"]', '2023-08-22 06:52:32', NULL, '2023-08-22 06:51:39', '2023-08-22 06:52:32'),
(144, 'App\\Models\\Driver', 20, '12345', '0d5d0445eaed7debd3bce9432974602169c0868fb9498abe2c50c14d565dcd6d', '[\"*\"]', '2023-08-22 11:02:30', NULL, '2023-08-22 10:56:28', '2023-08-22 11:02:30'),
(145, 'App\\Models\\Driver', 20, '12345', '091458e18a90510e303469d17f07e7cd0babc479030b28ba9151d5325cdbdd87', '[\"*\"]', '2023-08-22 16:21:35', NULL, '2023-08-22 16:21:26', '2023-08-22 16:21:35'),
(146, 'App\\Models\\Driver', 20, '12345', '50c0098d71940f994683da316f64c374abdcf956692bbf351f704d71dfd6aa09', '[\"*\"]', '2023-08-22 18:06:24', NULL, '2023-08-22 17:48:05', '2023-08-22 18:06:24'),
(147, 'App\\Models\\Driver', 20, '12345', 'e56edd3f70ecea862974421b2f6b27a37705939c487f3707a54fd8425aa45593', '[\"*\"]', '2023-08-23 07:27:00', NULL, '2023-08-23 05:41:25', '2023-08-23 07:27:00'),
(148, 'App\\Models\\Driver', 20, '12345', 'e700403b9c339fa2e6750486690433d8825d493bf44bea3c1a6b6e2285cc1218', '[\"*\"]', '2023-08-23 10:30:27', NULL, '2023-08-23 09:49:29', '2023-08-23 10:30:27'),
(149, 'App\\Models\\Driver', 20, '12345', '5ff68fcdbadbabd8cdba70c66ca3fe6e5d59ec550c07581f575fd93fe927dcb0', '[\"*\"]', '2023-08-25 18:47:02', NULL, '2023-08-24 09:29:07', '2023-08-25 18:47:02'),
(150, 'App\\Models\\Driver', 20, '12345', 'f7ee23f2a87e78c6e38f4aba4136f4f6eb60a17a1e3f43bcdc526e051ba6270c', '[\"*\"]', '2023-08-25 19:43:12', NULL, '2023-08-25 19:42:07', '2023-08-25 19:43:12'),
(151, 'App\\Models\\Driver', 20, '12345', '1de9c49eec0a051c25543b9633fe91b5acb296a52a35c1bcfc2d8bed5fc98a41', '[\"*\"]', '2023-08-26 16:04:23', NULL, '2023-08-26 16:02:59', '2023-08-26 16:04:23'),
(152, 'App\\Models\\Driver', 20, '12345', 'd9981cedd85e07b3c074df0bb0eff7740227801ab1cd70d9dee27e5f2f7ad993', '[\"*\"]', '2023-08-27 15:57:04', NULL, '2023-08-26 20:41:41', '2023-08-27 15:57:04'),
(153, 'App\\Models\\Driver', 20, '12345', '66354a7944330984beb6b5508fa6054eb962aac3468a9e430be25a974c5852fd', '[\"*\"]', '2023-08-28 20:25:16', NULL, '2023-08-28 19:24:33', '2023-08-28 20:25:16'),
(154, 'App\\Models\\Driver', 20, '12345', '46b5db46b6459db3ae80b480da74ddf622a76dc22f3367d14c7994b8ce1c80ca', '[\"*\"]', '2023-08-30 07:44:37', NULL, '2023-08-30 07:27:08', '2023-08-30 07:44:37'),
(155, 'App\\Models\\Driver', 20, '12345', '6e482f51f6e2e9f7ebfc2020999e46ed5c46b478a91b2f7c13c54e9f90b2a9c4', '[\"*\"]', '2023-08-30 08:35:34', NULL, '2023-08-30 08:23:22', '2023-08-30 08:35:34'),
(156, 'App\\Models\\Driver', 20, '12345', 'ecb5ad66f653ec622231f85b91bd21f41bc825fb6fbaf4552c09051d269a3422', '[\"*\"]', '2023-08-31 09:42:42', NULL, '2023-08-31 08:35:59', '2023-08-31 09:42:42'),
(157, 'App\\Models\\Customer', 121, '12345', '7012bbe8ecbbaa9c4e543e92b62f3ba37754d4a035bf6c7f46825d504cdc47bb', '[\"*\"]', NULL, NULL, '2023-09-02 07:44:57', '2023-09-02 07:44:57'),
(158, 'App\\Models\\Customer', 121, '12345', 'ae6415da6fdd1261181dd31eab1e9adf138ad4a72faaeb50c638465cdd9af695', '[\"*\"]', NULL, NULL, '2023-09-02 07:45:16', '2023-09-02 07:45:16'),
(159, 'App\\Models\\Customer', 121, '12345', 'e1d35bb0808f5e96125fbbfe649920450154a72ee08324448181c5d3d0eaca01', '[\"*\"]', NULL, NULL, '2023-09-02 07:46:15', '2023-09-02 07:46:15'),
(162, 'App\\Models\\Customer', 121, '12345', '65887c536ea4a24d9d1a39ba16e333ec7cde7e6e38380815c144471bc012191e', '[\"*\"]', '2023-09-02 08:14:57', NULL, '2023-09-02 08:14:37', '2023-09-02 08:14:57'),
(163, 'App\\Models\\Customer', 121, '12345', '17128eb9a118e54ffd06b4032afbc3c3759bc062527707c5ee3e16534e674c59', '[\"*\"]', '2023-09-02 08:15:15', NULL, '2023-09-02 08:15:04', '2023-09-02 08:15:15'),
(164, 'App\\Models\\Customer', 121, '12345', '4cb422b7a1e634640dbfb1bcc352a217b4d01edcbc21dec05b155fa6348926bb', '[\"*\"]', '2023-09-02 08:17:07', NULL, '2023-09-02 08:15:22', '2023-09-02 08:17:07'),
(165, 'App\\Models\\Customer', 121, '12345', '4b20b633afea84cd60b46486e80377c65fff76197a79c03efce93e628c17a3f6', '[\"*\"]', '2023-09-02 08:17:31', NULL, '2023-09-02 08:17:16', '2023-09-02 08:17:31'),
(166, 'App\\Models\\Customer', 121, '12345', '2c05dc35c363005aae45b675b503b037e4923d0160d5ff7962c229b8440fa734', '[\"*\"]', NULL, NULL, '2023-09-02 08:17:35', '2023-09-02 08:17:35'),
(167, 'App\\Models\\Customer', 123, '555', 'a8b4c0967eb561ab7ac504e05a655db38610aa547e0e1ca90e77c477a79a6c84', '[\"*\"]', NULL, NULL, '2023-09-02 08:28:27', '2023-09-02 08:28:27'),
(168, 'App\\Models\\Customer', 121, '12345', '9c66ef5f9eeeb893ff2af0c359c4a8224a7c79d67a93a0ba5aaff90c38632f8f', '[\"*\"]', NULL, NULL, '2023-09-02 08:31:47', '2023-09-02 08:31:47'),
(169, 'App\\Models\\Customer', 125, '555', '32e92d402fa9c913fe52795f5cc4cf1e747482819beca756ca25106b931bceb2', '[\"*\"]', NULL, NULL, '2023-09-02 08:33:48', '2023-09-02 08:33:48'),
(173, 'App\\Models\\Driver', 20, '12345', '0731b343f367ce8156ad615cb94799aca28e4a59b093132c461d7b9c7030fde7', '[\"*\"]', NULL, NULL, '2023-09-02 11:50:56', '2023-09-02 11:50:56'),
(176, 'App\\Models\\Customer', 121, '12345', '8a30d7e1c0ecf4b627d1aed76734c8add1d03d0a23b0d0465aa757d334bd95d9', '[\"*\"]', NULL, NULL, '2023-09-02 11:52:06', '2023-09-02 11:52:06'),
(178, 'App\\Models\\Customer', 121, 'MyAppToken', 'abd429b04bff0ac26445c11f44f24020cef8c807f1bb94c27f62112a2f2dc323', '[\"*\"]', NULL, NULL, '2023-09-04 07:07:09', '2023-09-04 07:07:09'),
(179, 'App\\Models\\Driver', 20, '12345', '29022b841d1aa99bc8cad079e503c3872f574c405a2f55eea708820a8676fd12', '[\"*\"]', '2023-09-04 10:10:33', NULL, '2023-09-04 10:10:23', '2023-09-04 10:10:33'),
(180, 'App\\Models\\Customer', 121, '12345', 'b863a9678b2dd725d8fe373af61f03c5dee905ad7b3c2c5147e82151dd0f0423', '[\"*\"]', '2023-09-04 10:42:20', NULL, '2023-09-04 10:20:13', '2023-09-04 10:42:20'),
(181, 'App\\Models\\Driver', 20, '12345', '61e51ab8256a3a38ec3b77ee67fb139874b9d5f8787412db6ada5d9d9183d52c', '[\"*\"]', '2023-09-04 11:13:44', NULL, '2023-09-04 10:43:22', '2023-09-04 11:13:44'),
(182, 'App\\Models\\Customer', 121, '12345', '51ef8201c31ce1a0be0944d423a98d8081d5c6d5dabab94fca7651603ac626bb', '[\"*\"]', '2023-09-04 11:16:55', NULL, '2023-09-04 11:14:07', '2023-09-04 11:16:55'),
(183, 'App\\Models\\Driver', 20, '12345', 'af27462ab69c5c67fde8d23ddacc0b08ab6eed88c99feb170ee8fd69121a7370', '[\"*\"]', '2023-09-04 11:18:30', NULL, '2023-09-04 11:17:27', '2023-09-04 11:18:30'),
(184, 'App\\Models\\Customer', 121, '12345', 'ceb39ac63263ba02ccd36ceff24848efad8323270d71dee1a03287f218100cc5', '[\"*\"]', '2023-09-04 11:51:12', NULL, '2023-09-04 11:30:34', '2023-09-04 11:51:12'),
(185, 'App\\Models\\Customer', 121, '12345', 'a040903a82a413a8865bcda38edf83ba24c5e9920dc080f9e8603cd61585a8d4', '[\"*\"]', '2023-09-05 09:30:42', NULL, '2023-09-05 09:29:09', '2023-09-05 09:30:42'),
(186, 'App\\Models\\Customer', 121, '12345', 'c3df1e6fe65e32fe00b8dc16b14c862e1c73a40059bb60a2fbac08f4984938ee', '[\"*\"]', '2023-09-05 09:52:50', NULL, '2023-09-05 09:38:35', '2023-09-05 09:52:50'),
(187, 'App\\Models\\Customer', 121, '12345', 'b6eee9ab4f440a2871216932e745e56ec41d9d71a232bc8c056a05a7a2455f59', '[\"*\"]', '2023-09-05 14:16:47', NULL, '2023-09-05 14:09:23', '2023-09-05 14:16:47'),
(188, 'App\\Models\\Customer', 121, '12345', '78eb62a5015ed9a331b122f47d9b7aa54b0d03fd657af2dc9853e0c0b7c030ce', '[\"*\"]', '2023-09-05 14:24:41', NULL, '2023-09-05 14:24:19', '2023-09-05 14:24:41'),
(189, 'App\\Models\\Driver', 20, '12345', '6dbea48c98c441fbbe79a4563cc24d593b221bc92a9263ff94944997ab11da2d', '[\"*\"]', '2023-09-05 14:37:55', NULL, '2023-09-05 14:26:02', '2023-09-05 14:37:55'),
(190, 'App\\Models\\Customer', 121, '12345', 'ec4c1a5f063a4ee7730d47d9f79b6182215707b13c2e4751de8f64d93900ab33', '[\"*\"]', '2023-09-05 14:43:13', NULL, '2023-09-05 14:38:10', '2023-09-05 14:43:13'),
(191, 'App\\Models\\Driver', 20, '12345', '55dd79ab7098d7201ced3750fdc0a3cd5da0fb39e587888fa607572c5e497472', '[\"*\"]', '2023-09-05 15:12:04', NULL, '2023-09-05 15:10:38', '2023-09-05 15:12:04'),
(192, 'App\\Models\\Customer', 121, '12345', '6759491ad005c104f860f0c9462ffbce3db33e995b46535a0b38ea0574865a83', '[\"*\"]', '2023-09-06 06:34:06', NULL, '2023-09-06 05:27:09', '2023-09-06 06:34:06'),
(193, 'App\\Models\\Customer', 121, '12345', '781781c9a399b7c9f2f7b36afc75f4af3bf94015ac43b0a0c7515460cba84446', '[\"*\"]', '2023-09-06 07:16:11', NULL, '2023-09-06 06:56:04', '2023-09-06 07:16:11'),
(194, 'App\\Models\\Driver', 20, '12345', '100f63ba5e85416474c5e9e896ad24c812ae0855d74a0b6f6d17641983bd5fbb', '[\"*\"]', '2023-09-06 07:37:03', NULL, '2023-09-06 07:31:18', '2023-09-06 07:37:03'),
(195, 'App\\Models\\Customer', 121, '12345', 'd4b37e74d5cf1f85f03f9a12cab3e348e261bd9eb00eeacb4331e58044b6ade5', '[\"*\"]', '2023-09-06 07:43:34', NULL, '2023-09-06 07:37:25', '2023-09-06 07:43:34'),
(196, 'App\\Models\\Driver', 20, '12345', 'e27564902121befae2edb26b78483314593fe8ac47da0b305ab956e276e2f2eb', '[\"*\"]', '2023-09-06 07:44:22', NULL, '2023-09-06 07:43:47', '2023-09-06 07:44:22'),
(197, 'App\\Models\\Customer', 121, '12345', '4fc281f5008741da90a8b3e5f195cdc8ee9aed66f05b826f7322b12b26b885b3', '[\"*\"]', '2023-09-06 07:45:57', NULL, '2023-09-06 07:45:54', '2023-09-06 07:45:57'),
(198, 'App\\Models\\Driver', 20, '12345', '3d017a34f6a41209297e521e0dc1882a6019828cc10cc9b56d0b8e82462db318', '[\"*\"]', '2023-09-06 07:47:08', NULL, '2023-09-06 07:46:28', '2023-09-06 07:47:08'),
(199, 'App\\Models\\Customer', 121, '12345', '6d73504b5be8e97e359c89adb9e49998ec1e0eb91c7ba9c2726f78210bc5e59d', '[\"*\"]', '2023-09-06 08:02:11', NULL, '2023-09-06 07:52:04', '2023-09-06 08:02:11'),
(200, 'App\\Models\\Driver', 20, '12345', '453f4eefda5399a119726fe2417b4ee87fc205d83ec95aacf486f6dd2cd3637c', '[\"*\"]', '2023-09-06 08:04:43', NULL, '2023-09-06 08:02:24', '2023-09-06 08:04:43'),
(201, 'App\\Models\\Driver', 20, '12345', 'a90c22b8370646bd4195ecb54de8dbe31cd555f9b65f470b51f7b023c5fdad98', '[\"*\"]', '2023-09-06 09:41:21', NULL, '2023-09-06 09:40:08', '2023-09-06 09:41:21'),
(202, 'App\\Models\\Customer', 121, '12345', 'd4c489f6c10ca5c974135e2e1a07e35849c5f92ae95c529052e3e037b371b7cd', '[\"*\"]', '2023-09-06 09:42:21', NULL, '2023-09-06 09:41:55', '2023-09-06 09:42:21'),
(203, 'App\\Models\\Driver', 20, '12345', 'def72e77842757686f2448ba062ae149e02c65ab9dd1e95ea650904c3aabfa36', '[\"*\"]', '2023-09-06 13:53:55', NULL, '2023-09-06 13:51:43', '2023-09-06 13:53:55'),
(204, 'App\\Models\\Driver', 20, '12345', '99acbf60b55b1a0fd272375f541a50f5d68f92fbabeeda1b110a14948f8d55cd', '[\"*\"]', '2023-09-07 08:16:40', NULL, '2023-09-07 08:11:57', '2023-09-07 08:16:40'),
(205, 'App\\Models\\Customer', 121, '12345', '551ab26f543da047bad94cf0a014dfe22308b4f6376f4719b932861e30b3283d', '[\"*\"]', '2023-09-07 08:47:55', NULL, '2023-09-07 08:24:52', '2023-09-07 08:47:55'),
(206, 'App\\Models\\Driver', 20, '12345', 'cdfa9aaf47495ceaf62625a8daf6cda57a80e769549be321fef4463f2789162f', '[\"*\"]', '2023-09-07 08:58:54', NULL, '2023-09-07 08:53:22', '2023-09-07 08:58:54'),
(207, 'App\\Models\\Customer', 121, '12345', 'c5d4b007c74df4b3b1083586ce9c8c6e6cbc696e0ed9ac5771ea19a0eaebd554', '[\"*\"]', '2023-09-07 09:00:36', NULL, '2023-09-07 08:59:11', '2023-09-07 09:00:36'),
(208, 'App\\Models\\Driver', 20, '12345', 'afbb22de4580d1f1004cd1bb3fddace531d68c78358bd662743a40ac275e7df7', '[\"*\"]', '2023-09-07 09:02:30', NULL, '2023-09-07 09:01:13', '2023-09-07 09:02:30'),
(209, 'App\\Models\\Customer', 121, '12345', 'cea238e8cf0ef72f389f6c11b961a72d6260df963ce880f3e61feda55c8d305b', '[\"*\"]', '2023-09-07 09:02:42', NULL, '2023-09-07 09:02:38', '2023-09-07 09:02:42'),
(210, 'App\\Models\\Driver', 20, '12345', '908494ea7c77ad8ccae8802e7d702fd4226dce289d459d0140842886cb6494eb', '[\"*\"]', '2023-09-07 09:18:00', NULL, '2023-09-07 09:02:50', '2023-09-07 09:18:00'),
(211, 'App\\Models\\Customer', 121, '12345', '9507ce7ecd8b91674ed3fccbacf1eaaa97071b46cc98ca596eeafaf8ee0537ad', '[\"*\"]', '2023-09-09 11:25:58', NULL, '2023-09-09 11:18:36', '2023-09-09 11:25:58'),
(212, 'App\\Models\\Driver', 20, '12345', 'a3b1961a01b65193e91412a8dc7afa03113d29461e9c45be5eccd8932d52b204', '[\"*\"]', '2023-09-09 11:26:50', NULL, '2023-09-09 11:26:07', '2023-09-09 11:26:50'),
(213, 'App\\Models\\Driver', 20, '12345', '5cbe7d457f77bae75117bb2517aa46889d5c6d4066ebc5e6a1f19eefb4e22053', '[\"*\"]', '2023-09-09 11:42:14', NULL, '2023-09-09 11:27:03', '2023-09-09 11:42:14'),
(214, 'App\\Models\\Customer', 121, '12345', '57fbea3c2bcaf4932afc2a41d020b794f4be4f26ce4638d20677884006e73dd9', '[\"*\"]', '2023-09-11 09:43:27', NULL, '2023-09-11 09:43:15', '2023-09-11 09:43:27'),
(215, 'App\\Models\\Customer', 121, '12345', '02e98996beb3eef95517f95beaddd4bc1efe32c29d678e2d248e3b5b42012d9c', '[\"*\"]', '2023-09-12 08:34:59', NULL, '2023-09-12 08:33:28', '2023-09-12 08:34:59'),
(216, 'App\\Models\\Driver', 20, '12345', '814c1c1ce7a04a1bab1a5b70b448f4b93e2a75d78393d20eda75173ad91e3e14', '[\"*\"]', '2023-09-13 07:55:35', NULL, '2023-09-13 07:00:57', '2023-09-13 07:55:35'),
(217, 'App\\Models\\Customer', 121, '12345', '9bb1688ef4b487c29844d7f8d3ec1c85cc15fd85ec9c883389b15b109cc3cbb3', '[\"*\"]', NULL, NULL, '2023-09-13 08:01:36', '2023-09-13 08:01:36'),
(218, 'App\\Models\\Customer', 121, '12345', 'bdd3bb5dce5f1028eadc255aa3503f4ad6fdba9db8342451e965b0700dc559be', '[\"*\"]', '2023-09-13 08:08:05', NULL, '2023-09-13 08:03:56', '2023-09-13 08:08:05'),
(219, 'App\\Models\\Driver', 20, '12345', '4ba99f877a3057021ab331418048b97e2d673298cbb8550ee6585b6c4b37c7ac', '[\"*\"]', '2023-09-13 08:14:56', NULL, '2023-09-13 08:13:09', '2023-09-13 08:14:56'),
(220, 'App\\Models\\Driver', 20, '12345', 'ba008d8787491c84137c24e775763effb9d97d4aee1eb0bcfa62719a5e193783', '[\"*\"]', '2023-09-13 08:18:58', NULL, '2023-09-13 08:15:17', '2023-09-13 08:18:58'),
(221, 'App\\Models\\Customer', 121, '12345', 'a825b9de95303d1dd5370dc1e894e02b005ecda06283817a0303940fb165704d', '[\"*\"]', '2023-09-13 08:19:31', NULL, '2023-09-13 08:19:17', '2023-09-13 08:19:31'),
(222, 'App\\Models\\Driver', 20, '12345', '527115ab53912cac5d6512d767dfe25171b3624b8a14b8f718cbc4db01e3eefc', '[\"*\"]', '2023-09-13 08:24:27', NULL, '2023-09-13 08:20:04', '2023-09-13 08:24:27'),
(223, 'App\\Models\\Customer', 121, '12345', 'b88bcb04edaaf7beddcac7f8ada5e724d14627a54bb4a385ac5416a6c2639ab1', '[\"*\"]', '2023-09-13 08:42:51', NULL, '2023-09-13 08:24:39', '2023-09-13 08:42:51'),
(224, 'App\\Models\\Driver', 20, '12345', 'eb6678a17fcda5d5f1ac92f68904af65d13cb5a3721f27f52c4d443050aeb972', '[\"*\"]', '2023-09-13 08:44:49', NULL, '2023-09-13 08:43:05', '2023-09-13 08:44:49'),
(225, 'App\\Models\\Driver', 20, '12345', 'f96a7bc20bdf534ae3e1ddbc15397279e0a5dde2c6a765e2bd67eba0894d276b', '[\"*\"]', '2023-09-13 09:08:55', NULL, '2023-09-13 09:06:17', '2023-09-13 09:08:55'),
(226, 'App\\Models\\Driver', 20, '12345', '62a3c18b237886910219cda3339b69c6a5454a612d58088090eb3484ad23c388', '[\"*\"]', '2023-09-13 09:50:26', NULL, '2023-09-13 09:49:25', '2023-09-13 09:50:26'),
(227, 'App\\Models\\Customer', 121, '12345', '9dbf2b515040951046599ac30b57d3b28af48862062c4134f29e323464e476e6', '[\"*\"]', '2023-09-13 10:57:10', NULL, '2023-09-13 09:50:44', '2023-09-13 10:57:10'),
(228, 'App\\Models\\Customer', 126, '555', 'ff37803f3b54a31a9baf73a0216c1a88dc4a78fbfbbb4c6e04003be9bfbdca66', '[\"*\"]', NULL, NULL, '2023-09-13 10:38:52', '2023-09-13 10:38:52'),
(229, 'App\\Models\\Customer', 128, '555', '161fd4822126bc7c29325d3159be9d56b5cb6941afae6624c16623d1418bbec4', '[\"*\"]', NULL, NULL, '2023-09-13 10:40:38', '2023-09-13 10:40:38'),
(230, 'App\\Models\\Customer', 129, '555', '37cb839744f26394196aa982f0a905979e199b8d0ced11e2a48d2b76de195ac6', '[\"*\"]', NULL, NULL, '2023-09-13 10:41:12', '2023-09-13 10:41:12'),
(231, 'App\\Models\\Driver', 20, '12345', 'd156a91ba69086a0358154d1b0216078dde264cb1fd568ae7ab7f52960d44705', '[\"*\"]', '2023-09-13 11:56:55', NULL, '2023-09-13 11:51:44', '2023-09-13 11:56:55'),
(232, 'App\\Models\\Customer', 121, '12345', 'b04bfbbad0521f6db35b4be66e96468ed1a9d891ded63aafa7a2b30b743d9df7', '[\"*\"]', '2023-09-14 06:30:45', NULL, '2023-09-14 06:30:33', '2023-09-14 06:30:45'),
(233, 'App\\Models\\Driver', 20, '12345', '7ddaba836f40a974abf5dc888d238d51942f48d902309b2e4a5de9c8bd6f8449', '[\"*\"]', '2023-09-14 06:47:14', NULL, '2023-09-14 06:31:08', '2023-09-14 06:47:14'),
(234, 'App\\Models\\Customer', 121, '12345', 'c7abf6c09fa9c9ebbe19dd234f4b548401c61967feee51c19121886081e485f7', '[\"*\"]', '2023-09-14 06:47:28', NULL, '2023-09-14 06:47:24', '2023-09-14 06:47:28'),
(235, 'App\\Models\\Driver', 20, '12345', '795150076b814dd9b5f78c03daecafc28e7019362e47dce2f1df9738224353ba', '[\"*\"]', '2023-09-14 06:53:27', NULL, '2023-09-14 06:47:36', '2023-09-14 06:53:27'),
(236, 'App\\Models\\Driver', 20, '12345', 'faf6f85fac140e7524c858827b0d8682c5fbc0647794c8451199ddd88cbb12f3', '[\"*\"]', '2023-09-14 07:19:41', NULL, '2023-09-14 07:17:56', '2023-09-14 07:19:41'),
(237, 'App\\Models\\Customer', 121, '12345', '0b796f6f72e7fd625e70a72885a76b3b6d817583e355c6c6731bbd8318328acf', '[\"*\"]', '2023-09-15 17:22:15', NULL, '2023-09-15 17:22:04', '2023-09-15 17:22:15'),
(238, 'App\\Models\\Driver', 20, '12345', '574c27b539c69831ee4342416b87dcaade5f8a02929062655b09223ae32d1c32', '[\"*\"]', '2023-09-16 10:45:48', NULL, '2023-09-16 08:26:00', '2023-09-16 10:45:48'),
(239, 'App\\Models\\Customer', 121, '12345', 'bde19dc315915b1193de70707919a7d6d89bf8301dc4e6bd7336e7a690a78cb6', '[\"*\"]', '2023-09-16 11:29:00', NULL, '2023-09-16 11:25:18', '2023-09-16 11:29:00'),
(240, 'App\\Models\\Driver', 20, '12345', '016f33841802d6c6dbc2dbe265462a6e4eecc53868e0ccaaf9bb6f04e9964d64', '[\"*\"]', '2023-09-16 11:32:44', NULL, '2023-09-16 11:29:38', '2023-09-16 11:32:44'),
(241, 'App\\Models\\Customer', 121, '12345', 'b65d545cb87ee7510eef6c46f61adb82d6847e381eab33e5b1c340df663bf994', '[\"*\"]', '2023-09-16 12:44:42', NULL, '2023-09-16 12:44:40', '2023-09-16 12:44:42'),
(242, 'App\\Models\\Driver', 20, '12345', 'dbca028c42a212ac7186ddf5aa1a7fe421dc216a86a019ed7dc8121e55e6014b', '[\"*\"]', '2023-09-16 13:11:58', NULL, '2023-09-16 13:07:39', '2023-09-16 13:11:58'),
(243, 'App\\Models\\Customer', 121, '12345', '07af59dfc439303868e5ac043e08e7162a7c2c03f7dfccfdc2f0287f9429384a', '[\"*\"]', '2023-09-16 13:12:16', NULL, '2023-09-16 13:12:13', '2023-09-16 13:12:16'),
(244, 'App\\Models\\Driver', 20, '12345', '3dc0fd8d0791756ff89bd66075db62a9495c178024190b2576adc9d1f623964d', '[\"*\"]', '2023-09-16 13:12:38', NULL, '2023-09-16 13:12:34', '2023-09-16 13:12:38');

-- --------------------------------------------------------

--
-- Table structure for table `reviews`
--

CREATE TABLE `reviews` (
  `id` bigint UNSIGNED NOT NULL,
  `order_id` bigint UNSIGNED DEFAULT NULL,
  `office_id` bigint UNSIGNED DEFAULT NULL,
  `driver_id` bigint UNSIGNED DEFAULT NULL,
  `customer_id` bigint UNSIGNED DEFAULT NULL,
  `rate` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `reviews`
--

INSERT INTO `reviews` (`id`, `order_id`, `office_id`, `driver_id`, `customer_id`, `rate`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 63, 84, 20, 121, 5, '2023-09-06 13:53:52', '2023-09-06 13:53:52', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin', '2023-08-02 10:09:58', '2023-08-02 10:09:58'),
(2, 'مدير', 'admin', '2023-08-03 18:16:22', '2023-08-03 18:16:22');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(7, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(27, 1),
(28, 1),
(29, 1),
(30, 1),
(6, 2),
(7, 2),
(8, 2),
(9, 2),
(10, 2),
(11, 2),
(15, 2),
(16, 2),
(17, 2),
(18, 2),
(19, 2),
(20, 2),
(21, 2),
(22, 2),
(23, 2),
(24, 2),
(25, 2),
(26, 2),
(27, 2),
(28, 2),
(29, 2);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `terms` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `privacy` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `terms`, `privacy`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'drivers', 'Vivamus ex felis, ullamcorper ac metus ac, finibus egestas nibh. Donec at mattis lacus. Duis cursus orci a convallis condimentum. Phasellus gravida felis leo.\n                Donec molestie ultricies dolor, nec feugiat tellus laoreet ac praesent eu quam.\n                Maecenas pharetra ligula sed consequat imperdiet. Integer rhoncus sed nisl vitae.\n                Donec commodo gravida risus, ac volutpat mauris tristique interdum.\n                Vestibulum consequat massa aliquet, porttitor sapien ut, gravida tortor. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.\n                Vivamus ex felis, ullamcorper ac metus ac, finibus egestas nibh. Donec at mattis lacus. Duis cursus orci a convallis condimentum. Phasellus gravida felis leo. Fusce mollis auctor tincidunt. Vestibulun consequat massa aliquet, porttitor sapien ut, gravida tortor.', '1- Type of Data we Collect..?\n                The customer is very important, the customer will be followed by the customer. I ask him what he should say, who places the highest good in pleasure. But let us grant this of course. He gives intervals and relaxes. Nor indeed am I ignorant that there is utility in history, and not merely pleasure. Two Kings: The Construction of the Internet. But wretched, if in a wicked and vicious life he overflows with pleasures. If anything, we can.\n                2- Disclosure of your personal Data\n                The customer is very important, the customer will be followed by the customer. I ask him what he should say, who places the highest good in pleasure. But let us grant this of course. He gives intervals and relaxes.\n\n                Nor indeed am I ignorant that there is utility in history, and not merely pleasure. Two Kings: The Construction of the Internet. But wretched, if in a wicked and vicious life he overflows with pleasures. If anything, we can.\n\n                I do not know how it is possible, if he is luxurious, to have limited desires. Therefore to every animal that which is placed in the appetite is that which is adapted to nature. But they seek the principle of duty better than Pyrrhus; Thus gravely and severely he separated pleasure from good. Certainly\n                3- Use of your Personal Data\n                For it is a consequence and arises after, as I said. Two Kings: The Construction of the Internet. For from the town, I believe, and: If I had known you were there, I would have come to you myself. It matters, however, in what way. The wounds which he inflicted on the state, he healed the same Should not it be thrown out with a smile rather than a prayer? They promise science, which it was not surprising that the country was dearer to the lover of wisdom. For they disagree with each other. Let us see what you said about friendship.', '2023-08-08 08:11:45', '2023-08-08 08:11:45', NULL),
(2, 'customers', 'Vivamus ex felis, ullamcorper ac metus ac, finibus egestas nibh. Donec at mattis lacus. Duis cursus orci a convallis condimentum. Phasellus gravida felis leo.\r\n                Donec molestie ultricies dolor, nec feugiat tellus laoreet ac praesent eu quam.\r\n                Maecenas pharetra ligula sed consequat imperdiet. Integer rhoncus sed nisl vitae.\r\n                Donec commodo gravida risus, ac volutpat mauris tristique interdum.\r\n                Vestibulum consequat massa aliquet, porttitor sapien ut, gravida tortor. Orci varius natoque penatibus et magnis dis parturient montes, nascetur ridiculus mus.\r\n                Vivamus ex felis, ullamcorper ac metus ac, finibus egestas nibh. Donec at mattis lacus. Duis cursus orci a convallis condimentum. Phasellus gravida felis leo. Fusce mollis auctor tincidunt. Vestibulun consequat massa aliquet, porttitor sapien ut, gravida tortor.', '1- Type of Data we Collect..?\r\n                The customer is very important, the customer will be followed by the customer. I ask him what he should say, who places the highest good in pleasure. But let us grant this of course. He gives intervals and relaxes. Nor indeed am I ignorant that there is utility in history, and not merely pleasure. Two Kings: The Construction of the Internet. But wretched, if in a wicked and vicious life he overflows with pleasures. If anything, we can.\r\n                2- Disclosure of your personal Data\r\n                The customer is very important, the customer will be followed by the customer. I ask him what he should say, who places the highest good in pleasure. But let us grant this of course. He gives intervals and relaxes.\r\n\r\n                Nor indeed am I ignorant that there is utility in history, and not merely pleasure. Two Kings: The Construction of the Internet. But wretched, if in a wicked and vicious life he overflows with pleasures. If anything, we can.\r\n\r\n                I do not know how it is possible, if he is luxurious, to have limited desires. Therefore to every animal that which is placed in the appetite is that which is adapted to nature. But they seek the principle of duty better than Pyrrhus; Thus gravely and severely he separated pleasure from good. Certainly\r\n                3- Use of your Personal Data\r\n                For it is a consequence and arises after, as I said. Two Kings: The Construction of the Internet. For from the town, I believe, and: If I had known you were there, I would have come to you myself. It matters, however, in what way. The wounds which he inflicted on the state, he healed the same Should not it be thrown out with a smile rather than a prayer? They promise science, which it was not surprising that the country was dearer to the lover of wisdom. For they disagree with each other. Let us see what you said about friendship.', '2023-08-08 08:11:45', '2023-08-08 08:11:45', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `websockets_statistics_entries`
--

CREATE TABLE `websockets_statistics_entries` (
  `id` int UNSIGNED NOT NULL,
  `app_id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `peak_connection_count` int NOT NULL,
  `websocket_message_count` int NOT NULL,
  `api_message_count` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admins_email_unique` (`email`),
  ADD KEY `admins_role_id_foreign` (`role_id`);

--
-- Indexes for table `cars`
--
ALTER TABLE `cars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `car_categories`
--
ALTER TABLE `car_categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `car_categories_car_id_foreign` (`car_id`);

--
-- Indexes for table `car_offices`
--
ALTER TABLE `car_offices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `car_offices_email_unique` (`email`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customers`
--
ALTER TABLE `customers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `customers_mobile_unique` (`mobile`),
  ADD KEY `customers_office_id_foreign` (`office_id`),
  ADD KEY `customers_wallet_id_foreign` (`wallet_id`);

--
-- Indexes for table `customers_wallets`
--
ALTER TABLE `customers_wallets`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customers_wallets_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `customer_addresses_city_id_foreign` (`city_id`),
  ADD KEY `customer_addresses_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `drivers`
--
ALTER TABLE `drivers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `drivers_mobile_unique` (`mobile`),
  ADD KEY `drivers_office_id_foreign` (`office_id`),
  ADD KEY `drivers_car_id_foreign` (`car_id`),
  ADD KEY `drivers_car_category_id_foreign` (`car_category_id`);

--
-- Indexes for table `driver_locations`
--
ALTER TABLE `driver_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `driver_locations_driver_id_foreign` (`driver_id`);

--
-- Indexes for table `driver_waitings`
--
ALTER TABLE `driver_waitings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `driver_waitings_order_id_foreign` (`order_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoices_user_id_foreign` (`user_id`),
  ADD KEY `invoices_order_id_foreign` (`order_id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `menus_key_unique` (`key`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `notifications_notifyable_type_notifyable_id_index` (`notifyable_type`,`notifyable_id`);

--
-- Indexes for table `office_settings`
--
ALTER TABLE `office_settings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `orders_office_id_foreign` (`office_id`),
  ADD KEY `orders_driver_id_foreign` (`driver_id`),
  ADD KEY `orders_customer_id_foreign` (`customer_id`),
  ADD KEY `orders_address_from_id_foreign` (`address_from_id`),
  ADD KEY `orders_address_to_id_foreign` (`address_to_id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`),
  ADD KEY `permissions_menu_id_foreign` (`menu_id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `reviews`
--
ALTER TABLE `reviews`
  ADD PRIMARY KEY (`id`),
  ADD KEY `reviews_order_id_foreign` (`order_id`),
  ADD KEY `reviews_office_id_foreign` (`office_id`),
  ADD KEY `reviews_driver_id_foreign` (`driver_id`),
  ADD KEY `reviews_customer_id_foreign` (`customer_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- Indexes for table `websockets_statistics_entries`
--
ALTER TABLE `websockets_statistics_entries`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `cars`
--
ALTER TABLE `cars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `car_categories`
--
ALTER TABLE `car_categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT for table `car_offices`
--
ALTER TABLE `car_offices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=104;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customers`
--
ALTER TABLE `customers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=131;

--
-- AUTO_INCREMENT for table `customers_wallets`
--
ALTER TABLE `customers_wallets`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=349;

--
-- AUTO_INCREMENT for table `drivers`
--
ALTER TABLE `drivers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `driver_locations`
--
ALTER TABLE `driver_locations`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=435;

--
-- AUTO_INCREMENT for table `driver_waitings`
--
ALTER TABLE `driver_waitings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=153;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=33;

--
-- AUTO_INCREMENT for table `office_settings`
--
ALTER TABLE `office_settings`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=245;

--
-- AUTO_INCREMENT for table `reviews`
--
ALTER TABLE `reviews`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `websockets_statistics_entries`
--
ALTER TABLE `websockets_statistics_entries`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `admins`
--
ALTER TABLE `admins`
  ADD CONSTRAINT `admins_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `car_categories`
--
ALTER TABLE `car_categories`
  ADD CONSTRAINT `car_categories_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers`
--
ALTER TABLE `customers`
  ADD CONSTRAINT `customers_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `car_offices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customers_wallet_id_foreign` FOREIGN KEY (`wallet_id`) REFERENCES `customers_wallets` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customers_wallets`
--
ALTER TABLE `customers_wallets`
  ADD CONSTRAINT `customers_wallets_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `customer_addresses`
--
ALTER TABLE `customer_addresses`
  ADD CONSTRAINT `customer_addresses_city_id_foreign` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `customer_addresses_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `drivers`
--
ALTER TABLE `drivers`
  ADD CONSTRAINT `drivers_car_category_id_foreign` FOREIGN KEY (`car_category_id`) REFERENCES `car_categories` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `drivers_car_id_foreign` FOREIGN KEY (`car_id`) REFERENCES `cars` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `drivers_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `car_offices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `driver_locations`
--
ALTER TABLE `driver_locations`
  ADD CONSTRAINT `driver_locations_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `driver_waitings`
--
ALTER TABLE `driver_waitings`
  ADD CONSTRAINT `driver_waitings_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `invoices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_address_from_id_foreign` FOREIGN KEY (`address_from_id`) REFERENCES `customer_addresses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_address_to_id_foreign` FOREIGN KEY (`address_to_id`) REFERENCES `customer_addresses` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `car_offices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `permissions`
--
ALTER TABLE `permissions`
  ADD CONSTRAINT `permissions_menu_id_foreign` FOREIGN KEY (`menu_id`) REFERENCES `menus` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reviews`
--
ALTER TABLE `reviews`
  ADD CONSTRAINT `reviews_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_office_id_foreign` FOREIGN KEY (`office_id`) REFERENCES `car_offices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `reviews_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
