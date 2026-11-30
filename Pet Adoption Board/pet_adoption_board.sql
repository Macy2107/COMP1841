-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 30, 2026 at 11:16 AM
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
-- Database: `pet_adoption_board`
--

-- --------------------------------------------------------

--
-- Table structure for table `pets`
--

CREATE TABLE `pets` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `user_id` int NOT NULL,
  `species_id` int NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` ENUM ('male', 'female', 'unknown') NOT NULL DEFAULT 'unknown',
  `age_months` int,
  `story` text,
  `is_vaccinated` boolean NOT NULL DEFAULT false,
  `is_neutered` boolean NOT NULL DEFAULT false,
  `status` ENUM ('available', 'pending', 'adopted') NOT NULL DEFAULT 'available' COMMENT 'shown as alert badge',
  `created_at` timestamp NOT NULL DEFAULT (CURRENT_TIMESTAMP),
  `updated_at` timestamp NOT NULL DEFAULT (CURRENT_TIMESTAMP)
);

CREATE TABLE `pet_images` (
  `id` int PRIMARY KEY AUTO_INCREMENT,
  `pet_id` int UNIQUE NOT NULL,
  `file_path` varchar(255) NOT NULL
);

CREATE INDEX `pets_index_0` ON `pets` (`user_id`);

CREATE INDEX `pets_index_1` ON `pets` (`species_id`);

CREATE INDEX `pets_index_2` ON `pets` (`status`);

ALTER TABLE `pets` ADD FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

ALTER TABLE `pets` ADD FOREIGN KEY (`species_id`) REFERENCES `species` (`species_id`) ON DELETE RESTRICT;

ALTER TABLE `pets` ADD FOREIGN KEY (`id`) REFERENCES `pet_images` (`pet_id`) ON DELETE CASCADE;
