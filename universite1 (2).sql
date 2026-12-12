-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : sam. 12 déc. 2026 à 03:03
-- Version du serveur : 10.4.32-MariaDB
-- Version de PHP : 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `universite1`
--

-- --------------------------------------------------------

--
-- Structure de la table `cours`
--

CREATE TABLE `cours` (
  `id` int(11) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `code` varchar(20) NOT NULL,
  `credits` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `cours`
--

INSERT INTO `cours` (`id`, `nom`, `code`, `credits`) VALUES
(1, 'Web dynamique et bases de données', '219', 6),
(2, 'UE L101 - Usages et impacts du numérique', 'L101', 0),
(3, 'UE L102 - Introduction à la création de contenus', 'L102', 0),
(4, 'UE L103 - Ordinateurs et périphériques, systèmes d’exploitation', 'L103', 0),
(5, 'UE L104 - Introduction à la création de sites web', 'L104', 0),
(6, 'UE L105 - Anglais Niveau 1', 'L105', 0),
(7, 'UE L106 - Solutions d’hébergement', 'L106', 0),
(8, 'UE L107 - Algorithmique', 'L107', 0),
(9, 'UE L108 - Connaissance de l’entreprise', 'L108', 0),
(10, 'UE L109 - Administration des CMS', 'L109', 0),
(11, 'UE L110 - Veille et e-réputation', 'L110', 0),
(12, 'UE L111 - Découverte du milieu professionnel', 'L111', 0),
(13, 'UE L112 - Technologies XML', 'L112', 0),
(14, 'UE L113 - Introduction aux bases de données', 'L113', 0),
(15, 'UE L114 - Introduction au JavaScript', 'L114', 0),
(16, 'UE L115 - Qualité d’un site web', 'L115', 0),
(17, 'UE L116 - Ergonomie des interfaces et contenus visuels', 'L116', 0),
(18, 'UE L117 - Usages avancés d’un CMS', 'L117', 0),
(19, 'UE L201 - Intégration web', 'L201', 0),
(20, 'Espace de promotion LP1 MI et DEUST 1 - 2026-2027', 'PROMO26', 0);

-- --------------------------------------------------------

--
-- Structure de la table `enseignants`
--

CREATE TABLE `enseignants` (
  `id` int(11) NOT NULL,
  `identifiant` varchar(255) NOT NULL,
  `motdepasse` varchar(255) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'utilisateur'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;

--
-- Déchargement des données de la table `enseignants`
--

INSERT INTO `enseignants` (`id`, `identifiant`, `motdepasse`, `role`) VALUES
(1, 'isabelle02', '$2y$10$nCnM7JPntB91HgA7OxB4uOp.wZF1f5vCe0pOe1xhRQSCRVN1CuLRO', 'administrateur'),
(2, 'laurent01', '$2y$10$EU9zdMLU5JdvQ.sFEYqI3ucE98MEuciiYjO/fmXaC0B5ehiiXm/3q', 'administrateur'),
(3, 'frederique02', '$2y$10$MbRfIMhRsuJuolC5MAGjZ.dukLJwopdnS/RppjFfNQqTQO6pMMoOi', 'administrateur'),
(4, 'charlotte03', '$2y$10$VtALaf.9K5Ar/.S9ruGPbuNXt6LwnYRdHND1mh1PMdcTqljRWFHnm', 'administrateur'),
(5, 'lucas01', '$2y$10$9Jl0iyCt9YImsAS8XnU9bOI6m4IaO7Z2npIG6KUwxikjGZtWP3x72', 'utilisateur'),
(6, 'emma02', '$2y$10$uObqR47eHTKPPp/uXIhle.or7uoVeAVNBZe2EHDbhQjafeETttD0K', 'utilisateur'),
(7, 'lea03', '$2y$10$voPLLq7cWk6SIRa.Wi.H2..dPJ1eryRmHtikwe.CdY6/Ran/tPk7G', 'utilisateur'),
(8, 'hugo04', '$2y$10$txmzRt047DFUpNiBdHZlzuX1InmB1ABCUInDV46Vpf4Epjtxd/IMa', 'utilisateur'),
(9, 'chloe05', '$2y$10$Phd3wVq4b.JbMvXEKiYk/.twRAk2XK.tbnD8BDbqM.aZSBVhZolli', 'utilisateur'),
(10, 'nathan06', '$2y$10$NxfYryj3GEugrGhkJ5LBge/egt2Hinu4GWCcoi8SWtVZ/rrEEMBKu', 'utilisateur'),
(11, 'jade07', '$2y$10$PMfM7QbD5CjLK1MDxSB6Zus/afzV.rNqCvwyShTBgpTeherbqQpNG', 'utilisateur'),
(12, 'louis08', '$2y$10$tFTWJLbqG/B0tSF9V2VQbusatMNdkzvHDzk3LvLTtNxz.eFfJB7YS', 'utilisateur'),
(13, 'ines09', '$2y$10$pnUnI5zUGuQ1.CpMdgmJcustrFV16lqi4pCghc1GLJUW5SnJQ9Yna', 'utilisateur'),
(14, 'noah10', '$2y$10$FcaZGdgs0N5Qh439V4HmjeE45rx7JQ3jJleu7Wnn1TPJtmSlmyO0e', 'utilisateur'),
(15, 'camille11', '$2y$10$8v1Y7DNuE68.1yngwvWe1ukCQ05o8bJA0nX.XoqlANFZtO/Ki0gRK', 'utilisateur'),
(16, 'mathis12', '$2y$10$lkZWz36jnKVnkxmkbT63vuqWZuYehqNfsrBYfhOemegVuXr/6OlOy', 'utilisateur'),
(17, 'zoe13', '$2y$10$FqHxvJc3FI.CzwgEr6U8jukugLXV1suCVHC3B8ZzOZoSHdfVHZWd2', 'utilisateur'),
(18, 'adam14', '$2y$10$y.lEr94mxTn75Z08Qs4YpufNoCpbJPPvvMTWDFKux4kWBV681Zb8W', 'utilisateur'),
(19, 'lina15', '$2y$10$w7PFL2TK0hBvQzR3rGq/hOeW20NNyx1THApF1TmAqGIy.M/mJ9NlK', 'utilisateur'),
(20, 'tom16', '$2y$10$CSnYCYJkaRWPCkdvqDd/BOolpB.3DWK1DO/R/z/rnl.XdOvPdQad.', 'utilisateur');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `cours`
--
ALTER TABLE `cours`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `enseignants`
--
ALTER TABLE `enseignants`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `identifiant` (`identifiant`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `cours`
--
ALTER TABLE `cours`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `enseignants`
--
ALTER TABLE `enseignants`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
