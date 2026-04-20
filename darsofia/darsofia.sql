-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 08, 2026 at 02:51 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `darsofia`
--

-- --------------------------------------------------------

--
-- Table structure for table `carrelage`
--

CREATE TABLE `carrelage` (
  `id` int(11) NOT NULL,
  `reference` varchar(50) NOT NULL,
  `nom` varchar(100) DEFAULT NULL,
  `marque` varchar(50) NOT NULL,
  `prix` float NOT NULL,
  `stock` float DEFAULT NULL,
  `description` text NOT NULL,
  `statut` enum('actif','inactif') DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `largeur` int(11) NOT NULL,
  `longeur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `carrelage`
--

INSERT INTO `carrelage` (`id`, `reference`, `nom`, `marque`, `prix`, `stock`, `description`, `statut`, `photo`, `created_at`, `largeur`, `longeur`) VALUES
(6, 'cdcs14521cd1za', 'grissondo', 'bisazza', 120, 1000, 'gridqsbcikd leznfcorbvconosnc chc', 'actif', 'carrelage2.jpg', '2026-01-05 20:07:19', 15, 10),
(7, 'ds4fF7vvr', 'beigou', 'palita', 170, 1000, 'klnfezlivbnsdmc, vzj vl', 'actif', 'carelage1.jpg', '2026-01-05 20:08:32', 12, 14),
(8, '111mp6', 'khanfoussa', '3li', 2500, 10000000000000, 'zlij mlih man 9arn 12', 'actif', 'profil.png', '2026-01-07 09:01:16', 12, 12);

-- --------------------------------------------------------

--
-- Table structure for table `client`
--

CREATE TABLE `client` (
  `id` int(11) NOT NULL,
  `type` enum('particulier','entreprise') NOT NULL,
  `nm_rs` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` int(10) NOT NULL,
  `ville` varchar(50) NOT NULL,
  `adresse` varchar(255) NOT NULL,
  `mdp` varchar(255) DEFAULT NULL,
  `photo` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `client`
--

INSERT INTO `client` (`id`, `type`, `nm_rs`, `email`, `phone`, `ville`, `adresse`, `mdp`, `photo`, `created_at`) VALUES
(14, 'particulier', 'Moncef Abdelmoula', 'vev@b', 664030467, 'casablanca', 'emsi roudani', NULL, NULL, '2026-01-07 08:56:09'),
(15, 'particulier', 'Moncef Abdelmoula', 'moncefabdelmoula05@gmail.com', 664030467, 'casablanca', 'Maarif', '$2y$10$0MSR7I08DvS0cjowoS5ZJORvNNFIZQH781e.IvYDtnlv8YDI3rugS', NULL, '2026-01-07 09:40:44');

-- --------------------------------------------------------

--
-- Table structure for table `commmande`
--

CREATE TABLE `commmande` (
  `id` int(11) NOT NULL,
  `devis_id` int(11) NOT NULL,
  `date_commande` datetime NOT NULL,
  `statut` enum('en cours','livré','annulé') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `commmande`
--

INSERT INTO `commmande` (`id`, `devis_id`, `date_commande`, `statut`) VALUES
(31, 43, '2026-01-05 15:41:23', 'en cours'),
(33, 45, '2026-01-06 08:46:24', 'en cours'),
(34, 46, '2026-01-06 09:28:50', 'en cours'),
(35, 48, '2026-01-06 09:36:34', 'en cours'),
(36, 59, '2026-01-07 20:41:22', 'en cours'),
(37, 62, '2026-01-07 20:41:46', 'en cours');

-- --------------------------------------------------------

--
-- Table structure for table `devis`
--

CREATE TABLE `devis` (
  `id` int(11) NOT NULL,
  `client_id` int(11) NOT NULL,
  `date_creation` date NOT NULL,
  `date_echeance` date NOT NULL,
  `total_ht` decimal(10,0) NOT NULL,
  `total_ttc` decimal(10,0) NOT NULL,
  `remise` decimal(5,0) DEFAULT NULL,
  `tva` decimal(5,0) NOT NULL DEFAULT 0,
  `statut` enum('brouillon','validé','refusé','envoyé') NOT NULL,
  `mode_paiment` enum('espèces','carte','virment','cheque') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `devis`
--

INSERT INTO `devis` (`id`, `client_id`, `date_creation`, `date_echeance`, `total_ht`, `total_ttc`, `remise`, `tva`, `statut`, `mode_paiment`) VALUES
(41, 2, '2026-01-05', '2026-01-05', 0, 0, 0, 20, 'brouillon', ''),
(42, 2, '2026-01-05', '2026-01-05', 0, 0, 0, 20, 'validé', ''),
(43, 2, '2026-01-05', '2026-01-05', 0, 0, 0, 25, 'validé', ''),
(44, 10, '2026-01-05', '2026-01-05', 0, 0, 0, 25, 'validé', ''),
(45, 13, '2026-01-06', '2026-01-06', 0, 0, 0, 20, 'validé', ''),
(46, 13, '2026-01-06', '2026-01-06', 1870, 2244, 0, 20, 'validé', ''),
(47, 13, '2026-01-06', '2026-01-06', 120, 144, 0, 20, 'validé', ''),
(48, 13, '2026-01-06', '2026-01-06', 18870, 22644, 0, 20, 'validé', ''),
(52, 15, '2026-01-07', '0000-00-00', 0, 0, 0, 20, '', 'espèces'),
(53, 15, '2026-01-07', '0000-00-00', 0, 0, 0, 20, '', 'espèces'),
(54, 15, '2026-01-07', '2026-02-06', 120, 144, 0, 20, '', ''),
(55, 15, '2026-01-07', '2026-02-06', 120, 144, 0, 20, '', ''),
(56, 15, '2026-01-07', '2026-02-06', 120, 144, 0, 20, '', ''),
(57, 15, '2026-01-07', '2026-02-06', 120, 144, 0, 20, '', ''),
(58, 15, '2026-01-07', '2026-02-06', 480, 576, 0, 20, '', ''),
(59, 15, '2026-01-07', '2026-02-06', 170, 204, 0, 20, 'validé', ''),
(60, 15, '2026-01-07', '2026-02-06', 170, 204, 0, 20, 'validé', ''),
(61, 15, '2026-01-07', '2026-02-06', 170, 204, 0, 20, 'validé', ''),
(62, 15, '2026-01-07', '2026-02-06', 290, 348, 0, 20, 'validé', ''),
(63, 15, '2026-01-07', '2026-02-06', 290, 348, 0, 20, 'validé', ''),
(64, 15, '2026-01-07', '2026-02-06', 120, 144, 0, 20, 'envoyé', ''),
(65, 15, '2026-01-07', '2026-02-06', 290, 348, 0, 20, 'envoyé', ''),
(66, 15, '2026-01-07', '2026-02-06', 460, 552, 0, 20, 'envoyé', ''),
(67, 15, '2026-01-07', '2026-02-06', 580, 696, 0, 20, 'envoyé', ''),
(68, 15, '2026-01-07', '2026-02-06', 750, 900, 0, 20, 'envoyé', ''),
(69, 15, '2026-01-07', '2026-02-06', 990, 1188, 0, 20, 'envoyé', ''),
(70, 15, '2026-01-07', '2026-02-06', 990, 1188, 0, 20, 'envoyé', ''),
(71, 15, '2026-01-07', '2026-02-06', 990, 1188, 0, 20, 'envoyé', ''),
(72, 15, '2026-01-07', '2026-02-06', 990, 1188, 0, 20, 'envoyé', ''),
(73, 15, '2026-01-07', '2026-02-06', 990, 1188, 0, 20, 'envoyé', ''),
(74, 15, '2026-01-07', '2026-02-06', 990, 1188, 0, 20, 'envoyé', '');

-- --------------------------------------------------------

--
-- Table structure for table `divis_produit`
--

CREATE TABLE `divis_produit` (
  `id` int(11) NOT NULL,
  `devis_id` int(11) NOT NULL,
  `carrelage_id` int(11) NOT NULL,
  `quantite` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `divis_produit`
--

INSERT INTO `divis_produit` (`id`, `devis_id`, `carrelage_id`, `quantite`) VALUES
(39, 41, 2, 1),
(40, 42, 2, 1),
(41, 43, 3, 1),
(42, 44, 2, 1),
(43, 45, 7, 10),
(44, 45, 6, 10),
(45, 46, 7, 11),
(47, 47, 6, 1),
(48, 48, 7, 111),
(49, 52, 7, 1),
(50, 52, 8, 1),
(51, 53, 6, 1),
(52, 53, 7, 1),
(53, 53, 8, 1),
(54, 54, 6, 1),
(55, 55, 6, 1),
(56, 56, 6, 1),
(57, 57, 6, 1),
(58, 58, 6, 4),
(66, 63, 6, 1),
(67, 63, 7, 1),
(68, 61, 7, 1),
(73, 60, 7, 1),
(76, 59, 7, 1),
(77, 62, 6, 1),
(78, 62, 7, 1),
(79, 64, 6, 1),
(80, 65, 6, 1),
(81, 65, 7, 1),
(82, 66, 6, 1),
(83, 66, 7, 2),
(84, 67, 6, 2),
(85, 67, 7, 2),
(86, 68, 6, 2),
(87, 68, 7, 3),
(88, 69, 6, 4),
(89, 69, 7, 3),
(90, 70, 6, 4),
(91, 70, 7, 3),
(92, 71, 6, 4),
(93, 71, 7, 3),
(94, 72, 6, 4),
(95, 72, 7, 3),
(96, 73, 6, 4),
(97, 73, 7, 3),
(98, 74, 6, 4),
(99, 74, 7, 3);

-- --------------------------------------------------------

--
-- Table structure for table `facture`
--

CREATE TABLE `facture` (
  `id` int(11) NOT NULL,
  `commande_id` int(11) NOT NULL,
  `date_facture` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `statut` enum('payé','impayé') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `facture`
--

INSERT INTO `facture` (`id`, `commande_id`, `date_facture`, `statut`) VALUES
(13, 31, '0000-00-00 00:00:00', 'impayé'),
(15, 33, '0000-00-00 00:00:00', 'impayé'),
(16, 34, '0000-00-00 00:00:00', 'impayé'),
(17, 35, '2026-01-06 08:36:34', 'impayé'),
(18, 36, '2026-01-07 19:41:22', 'impayé'),
(19, 37, '2026-01-07 19:41:46', 'impayé');

-- --------------------------------------------------------

--
-- Table structure for table `visiteurs`
--

CREATE TABLE `visiteurs` (
  `id` int(11) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `visites` int(11) DEFAULT 1,
  `entry_url` varchar(255) DEFAULT NULL,
  `came_from_url` varchar(255) DEFAULT NULL,
  `first_visit` datetime DEFAULT NULL,
  `last_visit` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visiteurs`
--

INSERT INTO `visiteurs` (`id`, `ip`, `visites`, `entry_url`, `came_from_url`, `first_visit`, `last_visit`) VALUES
(1, '::1', 51, 'http://localhost:3000/Acceuille.php', 'Accès direct', '2026-01-07 09:54:00', '2026-01-07 21:17:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `carrelage`
--
ALTER TABLE `carrelage`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ref_unique` (`reference`);

--
-- Indexes for table `client`
--
ALTER TABLE `client`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email_unique` (`email`);

--
-- Indexes for table `commmande`
--
ALTER TABLE `commmande`
  ADD PRIMARY KEY (`id`),
  ADD KEY `devis_index` (`devis_id`);

--
-- Indexes for table `devis`
--
ALTER TABLE `devis`
  ADD PRIMARY KEY (`id`),
  ADD KEY `client_index` (`client_id`);

--
-- Indexes for table `divis_produit`
--
ALTER TABLE `divis_produit`
  ADD PRIMARY KEY (`id`),
  ADD KEY `devis_index` (`devis_id`),
  ADD KEY `carrelage_index` (`carrelage_id`);

--
-- Indexes for table `facture`
--
ALTER TABLE `facture`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `commande_unique` (`commande_id`);

--
-- Indexes for table `visiteurs`
--
ALTER TABLE `visiteurs`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `carrelage`
--
ALTER TABLE `carrelage`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `client`
--
ALTER TABLE `client`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `commmande`
--
ALTER TABLE `commmande`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `devis`
--
ALTER TABLE `devis`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=75;

--
-- AUTO_INCREMENT for table `divis_produit`
--
ALTER TABLE `divis_produit`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=100;

--
-- AUTO_INCREMENT for table `facture`
--
ALTER TABLE `facture`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `visiteurs`
--
ALTER TABLE `visiteurs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
