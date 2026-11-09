# -- Exported from db.diagram.io --
CREATE TABLE `users` (
  `user_id` int PRIMARY KEY AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(255) UNIQUE NOT NULL,
  `contact` varchar(20) NOT NULL,
  `address` varchar(255),
  `created_at` timestamp NOT NULL DEFAULT (CURRENT_TIMESTAMP)
);

CREATE TABLE `species` (
  `species_id` int PRIMARY KEY AUTO_INCREMENT,
  `species_type` varchar(50) UNIQUE NOT NULL COMMENT 'Dog, Cat, Rabbit...'
);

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
