-- Adminer 6.1.2 MariaDB 13.0.2-MariaDB-ubu2604 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `builds`;
CREATE TABLE `builds` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `version` varchar(20) NOT NULL,
  `platform` varchar(20) NOT NULL,
  `changelog` text NOT NULL,
  `downloadUrl` varchar(255) NOT NULL,
  `releasedAt` date NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `builds` (`id`, `version`, `platform`, `changelog`, `downloadUrl`, `releasedAt`) VALUES
(2,	'0.4.4',	'windows',	'This is our new build',	'',	'2026-11-10'),
(3,	'1.2.',	'linux',	'Fixed crash',	'',	'2026-11-02');

DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `type` varchar(20) NOT NULL,
  `severity` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `buildId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `createdAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `buildId` (`buildId`),
  KEY `fk_reports_user` (`userId`),
  CONSTRAINT `1` FOREIGN KEY (`buildId`) REFERENCES `builds` (`id`),
  CONSTRAINT `fk_reports_user` FOREIGN KEY (`userId`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `reports` (`id`, `title`, `type`, `severity`, `status`, `description`, `buildId`, `userId`, `createdAt`) VALUES
(6,	'Game crashes when jumping',	'crash',	'high',	'confirmed',	'Gravity FIXX PLSS',	2,	2,	'2026-11-10 19:58:06'),
(7,	'LOL Game run like..',	'suggestion',	'medium',	'rejected',	'RLYY, I have best pc, better than NASA and its not running great at all',	3,	2,	'2026-11-10 19:58:48');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `passwordHash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `createdAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `users` (`id`, `username`, `email`, `passwordHash`, `role`, `createdAt`) VALUES
(2,	'tester',	'tester@example.com',	'$2y$12$/gSTdjw/K9yYvb30HFhJOOi7yYc9w7jEHhMOnoTc0thc2yA5wtqKa',	'tester',	'2026-12-01 19:40:40'),
(3,	'tester2',	'tester2@example.com',	'$2y$12$sXIc12BgxpZxgB6XL7Z0VOA7jkgALLMmbomIddx.T8k/dQ6vSug7O',	'tester',	'2026-12-01 19:41:13'),
(4,	'developer',	'developer@example.com',	'$2y$12$KMwGCq5d.znDsF7a4OdblO4RtRDIJVscj6Rlybi.9aOwOctAbqvGe',	'developer',	'2026-12-01 19:41:50'),
(5,	'admin',	'admin@example.com',	'$2y$12$beaRX41hZZwKuOWmLWFmxeybfwBSb3xb5b2tZkmdiCJ18OopTjSwC',	'admin',	'2026-12-01 19:42:41');

-- 2026-12-03 15:46:48 UTC