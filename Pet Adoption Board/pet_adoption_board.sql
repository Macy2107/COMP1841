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
                        `id` int(11) NOT NULL,
                        `user_id` int(11) DEFAULT NULL,
                        `species_id` int(11) NOT NULL,
                        `name` varchar(100) NOT NULL,
                        `gender` enum('male','female','unknown') NOT NULL DEFAULT 'unknown',
                        `age` varchar(25) DEFAULT NULL,
                        `story` text DEFAULT NULL,
                        `status` enum('available','pending','adopted') NOT NULL DEFAULT 'available' COMMENT 'shown as alert badge',
                        `created_at` date NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pets`
--

INSERT INTO `pets` (`id`, `user_id`, `species_id`, `name`, `gender`, `age`, `story`, `status`, `created_at`) VALUES
                                                                                                                 (7, 2, 8, 'Mika', 'female', '2 months', 'Hello, I\'m Mika !', 'available', '2026-11-24'),
                                                                                                                 (8, 3, 3, 'Lucia', 'female', '2 years old', 'Hello, I\'m Lucia !', 'available', '2026-11-24'),
                                                                                                                 (9, 4, 4, 'Brownie', 'male', '5 months', 'Hi, I\'m Brownie !', 'available', '2026-11-24'),
                                                                                                                 (10, 5, 5, 'Chiki', 'male', '7 months', 'Hello, this is Chiki !', 'available', '2026-11-26'),
                                                                                                                 (11, 6, 6, 'Lana', 'female', '12 years old', 'Hi, I\'m Lana !', 'available', '2026-11-26'),
                                                                                                                 (12, 2, 2, 'Coal', 'male', '1 years old', 'Hi ! I\'m Coal', 'available', '2026-11-26'),
                                                                                                                 (14, 9, 7, 'Happie', 'female', '4 years old', 'Hi, I\'m Happie !', 'available', '2026-11-28'),
                                                                                                                 (15, 7, 10, 'Ratatouille', 'male', '3 years old', 'Hi, I\'m Ratatouillee !', 'available', '2026-11-29'),
                                                                                                                 (16, 7, 12, 'Yoyo', 'male', '3 years old', 'Hi, I\'m YoYo', 'available', '2026-11-30');

-- --------------------------------------------------------

--
-- Table structure for table `pet_images`
--

CREATE TABLE `pet_images` (
                              `id` int(11) NOT NULL,
                              `pet_id` int(11) NOT NULL,
                              `file_path` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pet_images`
--

INSERT INTO `pet_images` (`id`, `pet_id`, `file_path`) VALUES
                                                           (11, 8, 'https://hips.hearstapps.com/hmg-prod/images/dog-puppy-on-garden-royalty-free-image-1586966191.jpg?crop=1xw:0.74975xh;0,0.190xh&resize=1200:*'),
                                                           (20, 11, 'https://img.freepik.com/free-photo/turtle-eats-grass-lawn-blooming-dandelion-spring-aegean-coast-wild-animals-ecosystem-cities_166373-3681.jpg?t=st=1719918722~exp=1719922322~hmac=af9f6f34bb94620ca287af114e9b0df86eb51c056c8a9858d9e8ef3387c70851&w=1480'),
                                                           (21, 10, 'https://a-z-animals.com/media/2024/06/shutterstock-2325589455-huge-licensed-scaled.jpg'),
                                                           (22, 12, 'https://i.pinimg.com/originals/59/ce/c0/59cec064482b884d4724e4a4e64aeaad.jpg'),
                                                           (27, 9, 'https://www.planetpet.com.au/uploads/do-guinea-pigs-sleep.jpg'),
                                                           (41, 7, 'https://www.thesprucepets.com/thmb/Ul60c6Bbjaf6C0ptw-qT6gdSvlA=/1936x1549/filters:no_upscale():max_bytes(150000):strip_icc()/103304021-56a2bcfc3df78cf772796214.jpg'),
                                                           (57, 15, 'https://pet-health-content-media.chewy.com/wp-content/uploads/2025/04/16220232/202504202408pet-mice-handling.jpg'),
                                                           (59, 14, 'https://media.tenor.com/owsPz6f26FcAAAAM/happy-cat-silly-cat.gif'),
                                                           (61, 16, 'https://i.pinimg.com/originals/c4/29/ce/c429ce81fe7041df624125569c1cab33.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `species`
--

CREATE TABLE `species` (
                           `species_id` int(11) NOT NULL,
                           `species_type` varchar(50) NOT NULL COMMENT 'Dog, Cat, Rabbit...'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `species`
--

INSERT INTO `species` (`species_id`, `species_type`) VALUES
                                                         (2, 'Hamster'),
                                                         (3, 'Dog (Labrador)'),
                                                         (4, 'Guinea Pig'),
                                                         (5, 'Quokka'),
                                                         (6, 'turtle'),
                                                         (7, 'Cat'),
                                                         (8, 'Hamster'),
                                                         (9, 'Other'),
                                                         (10, 'Mouse'),
                                                         (12, 'Hamster Bear');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
                         `user_id` int(11) NOT NULL,
                         `full_name` varchar(100) NOT NULL,
                         `email` varchar(255) NOT NULL,
                         `address` varchar(255) DEFAULT NULL,
                         `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `full_name`, `email`, `address`, `created_at`) VALUES
                                                                                   (2, 'First', 'first@gre.ac.uk', 'London', '2026-11-26 08:34:38'),
                                                                                   (3, 'Second', 'second@gre.ac.uk', 'Wall Street, USA', '2026-11-26 08:34:38'),
                                                                                   (4, 'Third', 'third@gre.ac.uk', 'Canada', '2026-11-26 08:34:38'),
                                                                                   (5, 'Fourth', 'fourth@gre.ac.uk', 'Amazon forest', '2026-11-26 08:34:38'),
                                                                                   (6, 'Fifth', 'fifth@gre.ac.uk', 'North Amazon', '2026-11-26 08:34:38'),
                                                                                   (7, 'Lexie Luana', 'macy.buihuynh@gmail.com', 'Vietnam', '2026-11-30 02:12:01'),
                                                                                   (8, 'Macy', 'bm6493l@gre.ac.uk', 'London', '2026-11-30 02:14:07'),
                                                                                   (9, 'Sixth', 'sixth@gre.ac.uk', 'Korea', '2026-11-30 02:15:55');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `pets`
--
ALTER TABLE `pets`
    ADD PRIMARY KEY (`id`),
    ADD KEY `pets_index_0` (`user_id`),
    ADD KEY `pets_index_1` (`species_id`),
    ADD KEY `pets_index_2` (`status`);

--
-- Indexes for table `pet_images`
--
ALTER TABLE `pet_images`
    ADD PRIMARY KEY (`id`),
    ADD UNIQUE KEY `pet_id` (`pet_id`);

--
-- Indexes for table `species`
--
ALTER TABLE `species`
    ADD PRIMARY KEY (`species_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
    ADD PRIMARY KEY (`user_id`),
    ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `pets`
--
ALTER TABLE `pets`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `pet_images`
--
ALTER TABLE `pet_images`
    MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `species`
--
ALTER TABLE `species`
    MODIFY `species_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
    MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `pets`
--
ALTER TABLE `pets`
    ADD CONSTRAINT `fk_pets_species` FOREIGN KEY (`species_id`) REFERENCES `species` (`species_id`),
    ADD CONSTRAINT `pets_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Constraints for table `pet_images`
--
ALTER TABLE `pet_images`
    ADD CONSTRAINT `fk_pet_images_pet` FOREIGN KEY (`pet_id`) REFERENCES `pets` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
