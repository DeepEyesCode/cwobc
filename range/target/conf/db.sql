-- Riverside Public Library - database bootstrap.
-- Seeds two schemas: `administrator` (staff console) and `bookstore` (catalog).
-- Loaded once by the container entrypoint on first boot.

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";

-- ---------- Staff console ----------
CREATE DATABASE IF NOT EXISTS `administrator`;
USE `administrator`;

CREATE TABLE IF NOT EXISTS `users` (
  `id` INT(30) NOT NULL AUTO_INCREMENT,
  `username` VARCHAR(32) NOT NULL,
  `password` VARCHAR(32) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- Staff login. Password is raw MD5 by design (Objective 4 crack target):
-- 8a24367a1f46c141048752f2d5bbd14b is MD5("P@ssw0rd!").
INSERT IGNORE INTO `users` (`id`, `username`, `password`) VALUES
  (1, 'admin', '8a24367a1f46c141048752f2d5bbd14b');

CREATE TABLE IF NOT EXISTS `flag` (
  `id` INT(30) NOT NULL AUTO_INCREMENT,
  `flag` VARCHAR(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

INSERT IGNORE INTO `flag` (`id`, `flag`) VALUES
  (1, '__FLAG3__');

-- ---------- Public catalog ----------
CREATE DATABASE IF NOT EXISTS `bookstore`;
USE `bookstore`;

CREATE TABLE IF NOT EXISTS `books` (
  `id` INT AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `author` VARCHAR(255) NOT NULL,
  `image` VARCHAR(255) DEFAULT NULL,
  `description` TEXT DEFAULT NULL
);

-- Public-domain titles; descriptions written for this range.
INSERT IGNORE INTO `books` (`title`, `author`, `image`, `description`) VALUES
  ('Moby-Dick', 'Herman Melville', 'moby_dick.svg', 'A sailor signs aboard a whaler and is pulled into Captain Ahab''s obsessive hunt for a white whale.'),
  ('Pride and Prejudice', 'Jane Austen', 'pride_and_prejudice.svg', 'Elizabeth Bennet matches wits with the proud Mr. Darcy across the drawing rooms of Regency England.'),
  ('Frankenstein', 'Mary Shelley', 'frankenstein.svg', 'A young scientist assembles a living creature from dead matter, then abandons it to the world.');
