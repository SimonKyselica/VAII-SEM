-- Adminer 6.3.2 MariaDB 13.1.2-MariaDB-ubu2604 dump

SET NAMES utf8;
SET time_zone = '+00:00';
SET foreign_key_checks = 0;
SET sql_mode = 'NO_AUTO_VALUE_ON_ZERO';

SET NAMES utf8mb4;

DROP TABLE IF EXISTS `answers`;
CREATE TABLE `answers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `submissionId` int(11) NOT NULL,
  `questionId` int(11) NOT NULL,
  `value` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `submission_question` (`submissionId`,`questionId`),
  KEY `fk_answers_question` (`questionId`),
  CONSTRAINT `fk_answers_question` FOREIGN KEY (`questionId`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_answers_submission` FOREIGN KEY (`submissionId`) REFERENCES `submissions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `answers` (`id`, `submissionId`, `questionId`, `value`) VALUES
(1,	1,	13,	'nothin'),
(2,	2,	15,	'4'),
(3,	2,	16,	'much');

DROP TABLE IF EXISTS `builds`;
CREATE TABLE `builds` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `projectId` int(11) NOT NULL,
  `questionnaireId` int(11) DEFAULT NULL,
  `version` varchar(20) NOT NULL,
  `platform` varchar(20) NOT NULL,
  `changelog` text NOT NULL,
  `downloadUrl` varchar(255) NOT NULL,
  `releasedAt` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_builds_project` (`projectId`),
  KEY `fk_builds_questionnaire` (`questionnaireId`),
  CONSTRAINT `fk_builds_project` FOREIGN KEY (`projectId`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_builds_questionnaire` FOREIGN KEY (`questionnaireId`) REFERENCES `questionnaires` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `builds` (`id`, `projectId`, `questionnaireId`, `version`, `platform`, `changelog`, `downloadUrl`, `releasedAt`) VALUES
(2,	1,	NULL,	'0.4.4',	'windows',	'This is our new build',	'',	'2026-11-10'),
(3,	1,	NULL,	'1.2.',	'linux',	'Fixed crash',	'',	'2026-11-02'),
(4,	1,	NULL,	'0.5.2',	'windows',	'Well, yeah',	'https://colab.research.google.com',	'2026-12-18'),
(5,	2,	4,	'0.2.0',	'windows',	'First playable version with three caves.',	'https://example.com/deep-signal-0.2.0.zip',	'2026-12-05'),
(6,	2,	5,	'0.3.1',	'windows',	'New cave with currents, louder sonar, checkpoints.',	'https://example.com/deep-signal-0.3.1.zip',	'2026-12-15'),
(7,	3,	NULL,	'0.6.0',	'macos',	'Added the third planet and a gamepad layout.',	'https://example.com/paper-comets-0.6.0.zip',	'2026-12-08'),
(8,	3,	NULL,	'0.6.2',	'linux',	'Fixed the score counter, smoother camera.',	'https://example.com/paper-comets-0.6.2.zip',	'2026-12-16'),
(9,	4,	NULL,	'1.0.0-beta',	'windows',	'Whole first campaign, saving and loading.',	'https://example.com/rust-and-rails-1.0.0-beta.zip',	'2026-12-12');

DROP TABLE IF EXISTS `comments`;
CREATE TABLE `comments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `reportId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `text` text NOT NULL,
  `createdAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_comments_report` (`reportId`),
  KEY `fk_comments_user` (`userId`),
  CONSTRAINT `fk_comments_report` FOREIGN KEY (`reportId`) REFERENCES `reports` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_comments_user` FOREIGN KEY (`userId`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `comments` (`id`, `reportId`, `userId`, `text`, `createdAt`) VALUES
(1,	15,	2,	'Koment',	'2026-12-22 12:06:48'),
(2,	9,	4,	'Developer comment',	'2026-12-22 12:07:42'),
(3,	9,	2,	'Tester comment',	'2026-12-22 12:08:12'),
(7,	9,	2,	'tester comment AJAX',	'2026-12-22 16:04:09');

DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `userId` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `genre` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `coverImage` varchar(100) NOT NULL,
  `createdAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_projects_user` (`userId`),
  CONSTRAINT `fk_projects_user` FOREIGN KEY (`userId`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `projects` (`id`, `userId`, `name`, `genre`, `description`, `coverImage`, `createdAt`) VALUES
(1,	4,	'Lantern Woods',	'adventure',	'A quiet adventure about a lamplighter who keeps the forest paths lit.',	'e52e06c7ee7c8e38a4429040b4f986f5.png',	'2026-12-18 12:00:29'),
(2,	4,	'Deep Signal',	'puzzle',	'You pilot a small yellow submarine and find your way only by sonar. Every ping shows the cave around you, but it also wakes up whatever lives there.',	'b96322583ebf835d6d80b559d8d43789.png',	'2026-12-19 21:00:29'),
(3,	6,	'Paper Comets',	'action',	'Fold a paper ship, throw it into orbit and dodge the comets. One run takes about three minutes, so you can always try once more.',	'122399f7452afd71d0ec2418b0ad1e4e.png',	'2026-12-19 21:00:29'),
(4,	6,	'Rust and Rails',	'strategy',	'Build a railway across a rusty desert. Plan the tracks, repair old engines and deliver water before the towns run dry.',	'd05ee556fa31d21c7cd74f979feb167c.png',	'2026-12-19 21:00:29');

DROP TABLE IF EXISTS `project_testers`;
CREATE TABLE `project_testers` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `projectId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `joinedAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `project_user` (`projectId`,`userId`),
  KEY `fk_project_testers_user` (`userId`),
  CONSTRAINT `fk_project_testers_project` FOREIGN KEY (`projectId`) REFERENCES `projects` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_project_testers_user` FOREIGN KEY (`userId`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `project_testers` (`id`, `projectId`, `userId`, `joinedAt`) VALUES
(1,	1,	2,	'2026-12-18 12:00:30'),
(2,	2,	2,	'2026-12-19 21:00:29'),
(3,	2,	3,	'2026-12-19 21:00:29'),
(4,	3,	3,	'2026-12-19 21:00:29'),
(5,	4,	2,	'2026-12-19 21:00:29'),
(6,	3,	2,	'2026-12-23 10:40:48');

DROP TABLE IF EXISTS `questionnaires`;
CREATE TABLE `questionnaires` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `projectId` int(11) NOT NULL,
  `title` varchar(100) NOT NULL,
  `createdAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_questionnaires_project` (`projectId`),
  CONSTRAINT `fk_questionnaires_project` FOREIGN KEY (`projectId`) REFERENCES `projects` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `questionnaires` (`id`, `projectId`, `title`, `createdAt`) VALUES
(2,	2,	'What di you like about our game',	'2026-12-23 10:43:00'),
(4,	2,	'What do you like',	'2026-12-23 10:58:49'),
(5,	2,	'grbbb',	'2026-12-23 14:28:38');

DROP TABLE IF EXISTS `questions`;
CREATE TABLE `questions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `questionnaireId` int(11) NOT NULL,
  `text` varchar(255) NOT NULL,
  `type` varchar(20) NOT NULL,
  `required` tinyint(1) NOT NULL DEFAULT 0,
  `position` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_questions_questionnaire` (`questionnaireId`),
  CONSTRAINT `fk_questions_questionnaire` FOREIGN KEY (`questionnaireId`) REFERENCES `questionnaires` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `questions` (`id`, `questionnaireId`, `text`, `type`, `required`, `position`) VALUES
(13,	2,	'what',	'short',	0,	0),
(15,	4,	'Much?',	'scale',	0,	0),
(16,	4,	'How',	'short',	0,	1),
(17,	5,	'ghghgh',	'short',	1,	0),
(18,	5,	'grgrgr',	'long',	0,	1);

DROP TABLE IF EXISTS `reports`;
CREATE TABLE `reports` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `title` varchar(200) NOT NULL,
  `type` varchar(20) NOT NULL,
  `severity` varchar(20) NOT NULL,
  `status` varchar(20) NOT NULL,
  `description` text NOT NULL,
  `steps` text NOT NULL DEFAULT '',
  `buildId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `createdAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `buildId` (`buildId`),
  KEY `fk_reports_user` (`userId`),
  CONSTRAINT `1` FOREIGN KEY (`buildId`) REFERENCES `builds` (`id`),
  CONSTRAINT `fk_reports_user` FOREIGN KEY (`userId`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `reports` (`id`, `title`, `type`, `severity`, `status`, `description`, `steps`, `buildId`, `userId`, `createdAt`) VALUES
(6,	'Game crashes when jumping',	'crash',	'high',	'confirmed',	'Gravity FIXX PLSS',	'',	2,	2,	'2026-11-10 19:58:06'),
(7,	'LOL Game run like..',	'suggestion',	'medium',	'rejected',	'RLYY, I have best pc, better than NASA and its not running great at all',	'',	3,	2,	'2026-11-10 19:58:48'),
(8,	'Sonar sound keeps playing after pause',	'bug',	'medium',	'confirmed',	'1. Send a ping.\n2. Press Esc at once.\nThe sound repeats until the game is resumed.',	'',	6,	2,	'2026-12-19 21:00:29'),
(9,	'Crash when leaving the second cave',	'crash',	'critical',	'fixed',	'The game closes without a message about a second after the exit opens. It happened three times out of five.',	'',	5,	3,	'2026-12-19 21:00:29'),
(10,	'Show depth on the dashboard',	'suggestion',	'low',	'new',	'A small number next to the battery would help to find the way back.',	'',	6,	3,	'2026-12-19 21:00:29'),
(11,	'Ship flies through the planet ring',	'bug',	'high',	'in_progress',	'When the ship is thrown straight down, it passes through the ring and does not lose a life.',	'',	7,	3,	'2026-12-19 21:00:29'),
(12,	'Colours of comets are hard to tell apart',	'suggestion',	'medium',	'new',	'Red and orange comets look the same to me. Different shapes would help.',	'',	8,	3,	'2026-12-19 21:00:29'),
(13,	'Train stops before the last station.',	'bug',	'high',	'new',	'In the third mission the train stops one tile before the station and the delivery is not counted.',	'',	9,	2,	'2026-12-19 21:00:29'),
(14,	'Add a faster game speed',	'suggestion',	'low',	'rejected',	'Waiting for long deliveries takes a while, 4x speed would be great.',	'',	9,	2,	'2026-12-19 21:00:29'),
(15,	'Game crashes when walking into tavern',	'crash',	'critical',	'new',	'When i walk into tavern in city, my game crahses',	'1. Walk to tavern door\r\n2. Open them\r\n3. Step inside\r\n4. Crash :(',	9,	2,	'2026-12-22 11:31:24');

DROP TABLE IF EXISTS `submissions`;
CREATE TABLE `submissions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `buildId` int(11) NOT NULL,
  `questionnaireId` int(11) NOT NULL,
  `userId` int(11) NOT NULL,
  `createdAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `build_questionnaire_user` (`buildId`,`questionnaireId`,`userId`),
  KEY `fk_submissions_user` (`userId`),
  KEY `fk_submissions_questionnaire` (`questionnaireId`),
  CONSTRAINT `fk_submissions_build` FOREIGN KEY (`buildId`) REFERENCES `builds` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_submissions_questionnaire` FOREIGN KEY (`questionnaireId`) REFERENCES `questionnaires` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_submissions_user` FOREIGN KEY (`userId`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `submissions` (`id`, `buildId`, `questionnaireId`, `userId`, `createdAt`) VALUES
(1,	6,	2,	2,	'2026-12-23 10:43:41'),
(2,	5,	4,	2,	'2026-12-23 10:59:43');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `passwordHash` varchar(255) NOT NULL,
  `role` varchar(20) NOT NULL,
  `blocked` tinyint(1) NOT NULL DEFAULT 0,
  `createdAt` datetime NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

INSERT INTO `users` (`id`, `username`, `email`, `passwordHash`, `role`, `blocked`, `createdAt`) VALUES
(2,	'tester',	'tester@example.com',	'$2y$12$/gSTdjw/K9yYvb30HFhJOOi7yYc9w7jEHhMOnoTc0thc2yA5wtqKa',	'tester',	0,	'2026-12-01 19:40:40'),
(3,	'tester2',	'tester2@example.com',	'$2y$12$sXIc12BgxpZxgB6XL7Z0VOA7jkgALLMmbomIddx.T8k/dQ6vSug7O',	'tester',	0,	'2026-12-01 19:41:13'),
(4,	'developer',	'developer@example.com',	'$2y$12$KMwGCq5d.znDsF7a4OdblO4RtRDIJVscj6Rlybi.9aOwOctAbqvGe',	'developer',	0,	'2026-12-01 19:41:50'),
(5,	'admin',	'admin@example.com',	'$2y$12$beaRX41hZZwKuOWmLWFmxeybfwBSb3xb5b2tZkmdiCJ18OopTjSwC',	'admin',	0,	'2026-12-01 19:42:41'),
(6,	'developer2',	'developer2@example.com',	'$2y$12$fDAlLFZC4oGmNG750WaRxuKhdxAiWwkh687cKbpGQSy9imx.acN4K',	'developer',	0,	'2026-12-19 21:00:28');

-- 2026-12-23 19:48:56 UTC