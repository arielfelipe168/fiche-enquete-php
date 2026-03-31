-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 01, 2026 at 01:40 AM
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
-- Database: `madeb_enquete`
--

-- --------------------------------------------------------

--
-- Table structure for table `enquete_madeb`
--

CREATE TABLE `enquete_madeb` (
  `id` int(11) NOT NULL,
  `repondant` varchar(100) DEFAULT NULL,
  `paroisse_id` int(11) DEFAULT NULL,
  `poste` varchar(100) DEFAULT NULL,
  `a_cahier_sec` varchar(10) DEFAULT NULL,
  `outil_remplacement_sec` varchar(100) DEFAULT NULL,
  `anciennete_sec` varchar(50) DEFAULT NULL,
  `elements_notes` text DEFAULT NULL,
  `frequence_maj_sec` varchar(50) DEFAULT NULL,
  `bien_conserve_sec` varchar(20) DEFAULT NULL,
  `formation_sec` varchar(10) DEFAULT NULL,
  `problemes_sec` text DEFAULT NULL,
  `temps_recherche` varchar(50) DEFAULT NULL,
  `perte_trace` varchar(10) DEFAULT NULL,
  `complication_passation` text DEFAULT NULL,
  `a_cahier_tres` varchar(10) DEFAULT NULL,
  `outil_remplacement_tres` varchar(100) DEFAULT NULL,
  `qui_remplit_tres` varchar(50) DEFAULT NULL,
  `infos_consignees` text DEFAULT NULL,
  `frequence_maj_tres` varchar(50) DEFAULT NULL,
  `verification_aumonier` varchar(20) DEFAULT NULL,
  `consultation_libre` varchar(10) DEFAULT NULL,
  `difficultes_tres` text DEFAULT NULL,
  `avantages_cahier` text DEFAULT NULL,
  `solde_correspond` varchar(10) DEFAULT NULL,
  `justification_depenses` text DEFAULT NULL,
  `transparence_note` int(11) DEFAULT NULL,
  `trop_complexe` varchar(20) DEFAULT NULL,
  `meilleure_planification` varchar(20) DEFAULT NULL,
  `manque_formation_frein` varchar(20) DEFAULT NULL,
  `date_reponse` timestamp NOT NULL DEFAULT current_timestamp(),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `enquete_madeb`
--

INSERT INTO `enquete_madeb` (`id`, `repondant`, `paroisse_id`, `poste`, `a_cahier_sec`, `outil_remplacement_sec`, `anciennete_sec`, `elements_notes`, `frequence_maj_sec`, `bien_conserve_sec`, `formation_sec`, `problemes_sec`, `temps_recherche`, `perte_trace`, `complication_passation`, `a_cahier_tres`, `outil_remplacement_tres`, `qui_remplit_tres`, `infos_consignees`, `frequence_maj_tres`, `verification_aumonier`, `consultation_libre`, `difficultes_tres`, `avantages_cahier`, `solde_correspond`, `justification_depenses`, `transparence_note`, `trop_complexe`, `meilleure_planification`, `manque_formation_frein`, `date_reponse`, `created_at`) VALUES
(1, 'SOUROU Déo-Gratias', 5, 'Responsable paroissial', 'Oui', 'Rien', '1-2 ans', 'Réunions, Activités, Correspondances, Membres', 'Après chaque réunion', 'Oui', 'Oui', 'Problème de gestion', '2', 'Non', 'Oui ', 'Oui', 'Rien', 'Le trésorier', 'Recettes, Dépenses', 'Chaque activité', 'Oui', 'Oui', 'Non', 'Très bien', 'Oui', 'Comme ça', 5, 'Oui', 'Oui', 'Oui', '2026-03-13 22:14:57', '2026-03-13 22:14:57'),
(2, 'KOUAKANOU Jean', 1, 'Responsable paroissial', 'Non', 'Feuille de route', 'Moins d’un an', 'Activités', 'Rarement', 'Non', 'Non', 'Pas juste', '5', 'Non', 'Non', 'Non', 'Feuille', 'Un autre membre', 'Recettes, Dépenses', 'Rarement', 'Parfois', 'Non', 'Lol', 'Juste', 'Oui', 'Rare', 3, 'Un peu', 'Non', 'Un peu', '2026-03-13 22:35:55', '2026-03-13 22:35:55');

-- --------------------------------------------------------

--
-- Table structure for table `paroisses`
--

CREATE TABLE `paroisses` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `paroisses`
--

INSERT INTO `paroisses` (`id`, `nom`) VALUES
(1, 'Sainte Anne Attakè'),
(2, 'Saint Pierre et Saint Paul de Kandevié'),
(3, 'Saint Antoine de Padoue de Gbodjè'),
(4, 'Saint Michel de Djègan-Daho'),
(5, 'Saint Martin de Tours de Hounsa'),
(6, 'Saint Benoît de Koutongbé'),
(7, 'Saint François-Xavier de Dangbéklounon');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `enquete_madeb`
--
ALTER TABLE `enquete_madeb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `paroisses`
--
ALTER TABLE `paroisses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `enquete_madeb`
--
ALTER TABLE `enquete_madeb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `paroisses`
--
ALTER TABLE `paroisses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
