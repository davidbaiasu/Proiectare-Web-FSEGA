-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Gazdă: 127.0.0.1:3306
-- Timp de generare: dec. 01, 2026 la 03:32 PM
-- Versiune server: 8.4.7
-- Versiune PHP: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Bază de date: `magazin2`
--

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `admins`
--

DROP TABLE IF EXISTS `admins`;
CREATE TABLE IF NOT EXISTS `admins` (
  `id_admin` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_admin`)
) ENGINE=MyISAM AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `admins`
--

INSERT INTO `admins` (`id_admin`, `username`, `password`) VALUES
(1, 'Mihai', '$2y$10$qdMCpeS762pz/.6459yYKOQUP.aeCnKfwaVrsUjN6oSIPiDSJQti.');

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `products`
--

DROP TABLE IF EXISTS `products`;
CREATE TABLE IF NOT EXISTS `products` (
  `id_product` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `descriere` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(6,2) NOT NULL,
  `quantity` int NOT NULL,
  `category` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_product`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `products`
--

INSERT INTO `products` (`id_product`, `name`, `image`, `descriere`, `price`, `quantity`, `category`) VALUES
(1, 'The Conjuring', 'conjuring.jpg', 'Film horror bazat pe cazurile familiei Warren.', 29.99, 10, 'horror'),
(2, 'The Ring', 'ring.jpg', 'O caseta video blestemata.', 24.50, 5, 'horror'),
(3, 'The Mask', 'mask.jpg', 'Comedie cu Jim Carrey.', 19.99, 8, 'comedy'),
(4, 'Home Alone', 'homealone.jpg', 'Un copil uitat acasa de Craciun.', 22.00, 12, 'comedy'),
(5, 'Die Hard', 'diehard.jpg', 'Actiune intr-un zgarie-nori.', 27.99, 7, 'action'),
(6, 'John Wick', 'johnwick.jpg', 'Un fost asasin se intoarce.', 34.99, 9, 'action'),
(7, 'The Lord of The Rings', 'lotr.jpg', 'Povestea urmareste calatoria lui Frodo spre Mordor cu scopul de a distruge inelul lui Sauron.', 50.00, 6, 'action');

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `tbl_cart`
--

DROP TABLE IF EXISTS `tbl_cart`;
CREATE TABLE IF NOT EXISTS `tbl_cart` (
  `id` int NOT NULL AUTO_INCREMENT,
  `product_id` int NOT NULL,
  `quantity` int NOT NULL,
  `id_member` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `tbl_cart`
--

INSERT INTO `tbl_cart` (`id`, `product_id`, `quantity`, `id_member`) VALUES
(1, 1, 5, 1),
(2, 6, 4, 1),
(3, 4, 1, 1),
(6, 6, 1, 3);

-- --------------------------------------------------------

--
-- Structură tabel pentru tabel `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=MyISAM AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Eliminarea datelor din tabel `users`
--

INSERT INTO `users` (`id_user`, `username`, `password`) VALUES
(1, 'Andreea', '$2y$10$nV3urk1UdEHNtw08Vve7Cuis0SEYO0m2RFK5EIsrH4a46cLj3bumy'),
(2, 'Marius', '$2y$10$B0xusqw7anHbxPpyuCIIduzJEsoNR3xR2NQ/iy.emReo3ySsJgJWi'),
(3, 'Catalin', '$2y$10$kvilHku2m8HxGFE81z5go.5Yfrfe6h3dgy7mRjX6SCizHUu2wg2X.');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
