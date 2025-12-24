-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Waktu pembuatan: 24 Des 2025 pada 18.49
-- Versi server: 10.4.32-MariaDB
-- Versi PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `septika`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `recipient_name` varchar(100) NOT NULL,
  `phone_number` varchar(20) NOT NULL,
  `province` varchar(100) NOT NULL,
  `city` varchar(100) NOT NULL,
  `postal_code` varchar(10) NOT NULL,
  `district` varchar(100) NOT NULL,
  `full_address` text NOT NULL,
  `note` text DEFAULT NULL,
  `is_default` tinyint(1) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `recipient_name`, `phone_number`, `province`, `city`, `postal_code`, `district`, `full_address`, `note`, `is_default`, `created_at`) VALUES
(1, 3, 'Mollie Knox', '+1 (652) 596-5007', 'Occaecat provident ', 'Tempore tempor ea d', 'Quia ut so', 'Illo sint adipisci a', 'Fugiat et aut quos q', 'Quibusdam aliquip qu', 1, '2025-12-20 05:14:35');

-- --------------------------------------------------------

--
-- Struktur dari tabel `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `snap_token` varchar(255) DEFAULT NULL,
  `midtrans_id` varchar(255) DEFAULT NULL,
  `total_amount` decimal(10,0) NOT NULL,
  `status` enum('pending','paid','printed','packed','shipped','completed','cancelled') DEFAULT 'pending',
  `shipping_name` varchar(100) NOT NULL,
  `shipping_phone` varchar(20) NOT NULL,
  `shipping_address` text NOT NULL,
  `payment_method` varchar(50) DEFAULT 'manual',
  `payment_type` varchar(50) DEFAULT NULL,
  `payment_time` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `invoice_number`, `snap_token`, `midtrans_id`, `total_amount`, `status`, `shipping_name`, `shipping_phone`, `shipping_address`, `payment_method`, `payment_type`, `payment_time`, `created_at`) VALUES
(1, 3, 'INV-1766207675-882', NULL, NULL, 15000, 'printed', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut soluta eveni (Note: Quibusdam aliquip qu)', 'manual', NULL, NULL, '2025-12-20 05:14:35'),
(2, 3, 'INV-1766218333-349', NULL, NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so (Note: Quibusdam aliquip qu)', 'manual', NULL, NULL, '2025-12-20 08:12:13'),
(3, 3, 'INV-1766245827-409', NULL, NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so (Note: Quibusdam aliquip qu)', 'manual', NULL, NULL, '2025-12-20 15:50:27'),
(4, 3, 'INV-1766246207-740', NULL, NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so (Note: Quibusdam aliquip qu)', 'manual', NULL, NULL, '2025-12-20 15:56:47'),
(5, 3, 'INV-1766246561-983', NULL, NULL, 15000, 'packed', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so (Note: Quibusdam aliquip qu)', 'manual', NULL, NULL, '2025-12-20 16:02:41'),
(6, 3, 'INV-1766247570-152', NULL, NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so (Note: Quibusdam aliquip qu)', 'manual', NULL, NULL, '2025-12-20 16:19:30'),
(7, 3, 'INV-1766248214-327', NULL, NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu] [Catatan Pesanan: Test]', 'manual', NULL, NULL, '2025-12-20 16:30:14'),
(8, 3, 'SPTK251221001', NULL, NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-20 17:00:37'),
(9, 3, 'SPTK251221002', NULL, NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-20 17:13:01'),
(10, 3, 'SPTK251222001', NULL, NULL, 15000, 'printed', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 10:13:35'),
(11, 3, 'SPTK251222002', '0d2c7a82-7469-442b-a76d-38c6974bfc18', NULL, 30000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 11:02:26'),
(12, 3, 'SPTK251222003', '6aba6e50-9e0a-4d6a-a3c3-2b0117827c0d', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 11:50:47'),
(13, 3, 'SPTK251222004', '04b46677-5cb2-4bf2-b555-777007ca4a8b', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 11:56:48'),
(14, 3, 'SPTK251222005', '0afbf7d4-d271-46e4-b3e0-7dd9bea11e1f', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 12:01:15'),
(15, 3, 'SPTK251222006', '87b3667a-a683-4ed2-b4f2-0ecef3cf49e2', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:03:32'),
(16, 3, 'SPTK251222007', '163ac598-f7fe-4169-ab7b-ea925fe72593', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:05:04'),
(17, 3, 'SPTK251222008', '2ec3ac3c-936e-4c70-8f5c-b18acdf11f02', NULL, 60000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:05:05'),
(18, 3, 'SPTK251222009', 'c7f46e67-4c70-408d-92d6-ffc5498d75d8', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:09:43'),
(19, 3, 'SPTK251222010', 'f0653cd5-69f8-44c2-a865-535bf012187d', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:17:29'),
(20, 3, 'SPTK251222011', '46c75924-4c23-46af-9f4f-c8eccb23191e', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:24:32'),
(21, 3, 'SPTK251222012', '245d03c0-8b32-450d-90a6-e26194a779a1', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:31:13'),
(22, 3, 'SPTK251222013', '05ddbe25-16d8-431a-9b26-5cef19b365a1', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:37:01'),
(23, 3, 'SPTK251222014', '1e8119fb-1a8e-4e43-8169-b2754fff9d2c', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 13:48:29'),
(24, 3, 'SPTK251222015', 'b336fb40-3e0b-4bcf-b51b-4381ff3e1f1c', NULL, 35000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-22 14:01:33'),
(25, 3, 'SPTK251223001', NULL, NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 02:44:53'),
(26, 3, 'SPTK251223002', '231f4a9f-08e9-41f3-b9fa-22812263cb50', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 02:45:04'),
(27, 3, 'SPTK251223003', '567def15-4d39-4fa8-ba42-04c83e00b973', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 03:21:43'),
(28, 3, 'SPTK251223004', '022bf523-8d08-4ecc-8069-1505f8987827', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 03:28:04'),
(29, 3, 'SPTK251223005', 'a50cdbdc-37c5-4596-8178-3d3e56357c3f', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 03:28:48'),
(30, 3, 'SPTK251223006', 'bb4dc34a-4443-491a-9aaa-38dff151fd2a', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 03:34:43'),
(31, 3, 'SPTK251223007', '34e32cbd-4528-4795-beda-4234e764d3d6', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 04:00:23'),
(32, 3, 'SPTK251223008', '7fb5c85c-5b61-4442-b22d-51030918f9c4', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 04:01:10'),
(33, 3, 'SPTK251223009', '0686e345-2601-4ed2-9a65-26528a4a92ed', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 04:05:04'),
(34, 3, 'SPTK251223010', '10bcc363-c44b-4a6d-a570-1f8e844dd28d', NULL, 15000, 'pending', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-23 04:09:21'),
(35, 3, 'SPTK251223011', '74d3b94b-3b6e-42cb-986c-6426a20512ee', 'sim-1766463895', 15000, 'packed', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', 'simulator_manual', '2025-12-23 05:24:55', '2025-12-23 04:18:30'),
(36, 3, 'SPTK251224001', 'a85f1208-4349-49c0-ab2f-db507ea74936', NULL, 15000, 'packed', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', NULL, NULL, '2025-12-24 04:59:54'),
(37, 3, 'SPTK251224002', 'ee310bd0-4c88-471d-a1df-8d9486a9bd4d', 'A120251224133502SRbyiKH3WjID', 15000, 'packed', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', 'dana', '2025-12-24 20:35:03', '2025-12-24 13:34:50'),
(38, 3, 'SPTK251224003', '6262c22c-3dc8-4251-81a9-79cbac7d1423', 'A120251224133549F092CoguVwID', 15000, 'packed', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu]', 'manual', 'dana', '2025-12-24 20:35:48', '2025-12-24 13:35:28'),
(39, 3, 'SPTK251225001', 'a80baf96-2055-4663-9553-5e52fce016aa', '7e459dc2-65f1-4098-84b5-42aafa765b6a', 185000, 'printed', 'Mollie Knox', '+1 (652) 596-5007', 'Fugiat et aut quos q, Kec. Illo sint adipisci a, Tempore tempor ea d, Occaecat provident  Quia ut so [Patokan: Quibusdam aliquip qu] [Catatan Pesanan: Tolong packing rapi]', 'manual', 'shopeepay', '2025-12-25 00:30:38', '2025-12-24 17:30:19');

-- --------------------------------------------------------

--
-- Struktur dari tabel `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_price` decimal(10,0) NOT NULL,
  `qty` int(11) NOT NULL,
  `custom_note` text DEFAULT NULL,
  `custom_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_price`, `qty`, `custom_note`, `custom_image`) VALUES
(1, 1, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(2, 2, 5, 'Botol Minum Mixue Tumbler 700ml', 15000, 1, '', ''),
(3, 3, 5, 'Botol Minum Mixue Tumbler 700ml', 15000, 1, '', ''),
(4, 4, 5, 'Botol Minum Mixue Tumbler 700ml', 15000, 1, '', ''),
(5, 5, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(6, 6, 5, 'Botol Minum Mixue Tumbler 700ml', 15000, 1, 'Test', 'fc81c806c2aab4e0dbcccd1e215c7889.webp'),
(7, 7, 5, 'Botol Minum Mixue Tumbler 700ml', 15000, 1, '', ''),
(8, 8, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(9, 9, 5, 'Botol Minum Mixue Tumbler 700ml', 15000, 1, '', ''),
(10, 10, 5, 'Botol Minum Mixue Tumbler 700ml', 15000, 1, '', ''),
(11, 11, 5, 'Botol Minum Mixue Tumbler 700ml', 15000, 1, '', ''),
(12, 11, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(13, 12, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(14, 13, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(15, 14, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(16, 15, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(17, 16, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(18, 17, 4, 'Pastel Macaron Soap', 15000, 4, '', ''),
(19, 18, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(20, 19, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(21, 20, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(22, 21, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(23, 22, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(24, 23, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(25, 24, 3, 'Soft Pink Tote Canvas', 35000, 1, '', ''),
(26, 25, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(27, 26, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(28, 27, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(29, 28, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(30, 29, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(31, 30, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(32, 31, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(33, 32, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(34, 33, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(35, 34, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(36, 35, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(37, 36, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(38, 37, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(39, 38, 4, 'Pastel Macaron Soap', 15000, 1, '', ''),
(40, 39, 5, 'Botol Minum Mixue Tumbler 700ml (+ Box, + Packing Kayu (1 pack))', 18500, 10, '', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `name` varchar(255) NOT NULL,
  `price` decimal(10,0) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `is_custom` tinyint(1) DEFAULT 0,
  `is_preorder` tinyint(1) DEFAULT 0,
  `po_days` int(11) DEFAULT 12,
  `is_active` tinyint(1) DEFAULT 1,
  `category` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `has_box` tinyint(1) DEFAULT 0,
  `box_price` decimal(10,2) DEFAULT 0.00,
  `box_image` varchar(255) DEFAULT NULL,
  `has_wood_packing` tinyint(1) DEFAULT 0,
  `wood_price` decimal(10,2) DEFAULT 0.00,
  `wood_capacity` int(11) DEFAULT 10,
  `wood_image` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `products`
--

INSERT INTO `products` (`id`, `name`, `price`, `description`, `image`, `is_custom`, `is_preorder`, `po_days`, `is_active`, `category`, `created_at`, `has_box`, `box_price`, `box_image`, `has_wood_packing`, `wood_price`, `wood_capacity`, `wood_image`) VALUES
(1, 'Dove Kaca Tumbler', 85000, 'Tumbler stainless steel dengan finishing rose gold matte. Tahan panas 12 jam.', 'http://localhost/septika/uploads/products/6a9f4bdb06049a6f4d304beb3afc172e.webp', 1, 0, 12, 1, 'Drinkware', '2025-12-19 05:42:50', 0, 0.00, NULL, 0, 0.00, 10, NULL),
(2, 'Scented Candle Wedding', 45000, 'Lilin aromaterapi dengan wangi vanilla & rose. Cocok untuk souvenir pernikahan.', 'https://images.unsplash.com/photo-1603006905003-be475563bc59?auto=format&fit=crop&w=500&q=80', 0, 0, 12, 1, 'Home', '2025-12-19 05:42:50', 0, 0.00, NULL, 0, 0.00, 10, NULL),
(3, 'Soft Pink Tote Canvas', 35000, 'Tote bag bahan kanvas tebal warna soft pink. Ukuran 30x40cm.', 'https://images.unsplash.com/photo-1544816155-12df9643f363?auto=format&fit=crop&w=500&q=80', 1, 0, 12, 1, 'Bags', '2025-12-19 05:42:50', 0, 0.00, NULL, 0, 0.00, 10, NULL),
(4, 'Pastel Macaron Soap', 15000, 'Sabun handmade bentuk macaron warna-warni pastel. Wangi buah segar.', 'https://images.unsplash.com/photo-1600857062241-98e5dba7f214?auto=format&fit=crop&w=500&q=80', 0, 0, 12, 1, 'Bodycare', '2025-12-19 05:42:50', 0, 0.00, NULL, 0, 0.00, 10, NULL),
(5, 'Botol Minum Mixue Tumbler 700ml', 15000, 'Botol Minum Mixue Tumbler 700ml', 'https://uncompiled-thriftless-semaj.ngrok-free.dev/septika/uploads/products/f8f91762fb56321751588c10a940a85b.webp', 1, 1, 12, 1, 'Tumbler', '2025-12-20 05:50:54', 1, 2000.00, 'https://uncompiled-thriftless-semaj.ngrok-free.dev/septika/uploads/products/extras/7e45114bf94a146ce1cfb7dd69a600ed.webp', 1, 15000.00, 10, 'https://uncompiled-thriftless-semaj.ngrok-free.dev/septika/uploads/products/extras/202fbda0d94452f7c9e430ea9f4d1de5.webp');

-- --------------------------------------------------------

--
-- Struktur dari tabel `settings`
--

CREATE TABLE `settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(50) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `settings`
--

INSERT INTO `settings` (`id`, `setting_key`, `setting_value`, `created_at`) VALUES
(1, 'site_name', 'Souvenir Aesthetic', '2025-12-19 05:58:17'),
(2, 'site_tagline', 'Kenangan Indah Dalam Genggaman', '2025-12-19 05:58:17'),
(3, 'site_logo_text', 'SeptikaShop', '2025-12-19 05:58:17'),
(4, 'contact_email', 'hi@souveniraesthetic.com', '2025-12-19 05:58:17'),
(5, 'contact_phone', '+62 812 3456 7890', '2025-12-19 05:58:17'),
(6, 'address', 'Jl. Mawar Merah No. 123, Jakarta Selatan', '2025-12-19 05:58:17'),
(7, 'wa_template', 'Halo Admin, saya ingin bertanya mengenai pesanan {invoice}.', '2025-12-24 17:40:43'),
(8, 'wa_btn_label', 'Hubungi Admin', '2025-12-24 17:40:43'),
(9, 'site_favicon', 'https://uncompiled-thriftless-semaj.ngrok-free.dev/septika/uploads/settings/948a190707efa6245c0c4a0f5918149c.webp', '2025-12-24 17:40:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'admin', '2025-12-19 05:58:17'),
(2, 'shir', '$2y$10$LwFlbn2qqvpPbxLiiAvTyutZ4yUMtz2MAb616xcq0q1cFTK9tvyLu', 'admin', '2025-12-19 16:09:04'),
(3, 'user', '$2y$10$Eijo1p7DYgnmeARdhvXk2eGcMycA0A6q4ztVKe63XAY1yHac11Laq', 'user', '2025-12-20 05:14:05');

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indeks untuk tabel `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indeks untuk tabel `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT untuk tabel `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT untuk tabel `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=41;

--
-- AUTO_INCREMENT untuk tabel `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
