-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : lun. 14 déc. 2026 à 15:30
-- Version du serveur : 8.4.7
-- Version de PHP : 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `rke_campus_git`
--

-- --------------------------------------------------------

--
-- Structure de la table `activite`
--

DROP TABLE IF EXISTS `activite`;
CREATE TABLE IF NOT EXISTS `activite` (
  `id_activite` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(150) COLLATE utf8mb3_bin NOT NULL,
  `description` text COLLATE utf8mb3_bin NOT NULL,
  `date` datetime NOT NULL,
  `lieu` varchar(255) COLLATE utf8mb3_bin DEFAULT NULL,
  `capacite` int NOT NULL,
  `ref_categorie` int NOT NULL,
  `ref_etat` int NOT NULL,
  `ref_compte` int NOT NULL,
  PRIMARY KEY (`id_activite`),
  KEY `fk_activite_categorie` (`ref_categorie`),
  KEY `fk_activite_etat` (`ref_etat`),
  KEY `fk_activite_compte` (`ref_compte`)
) ENGINE=MyISAM AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Déchargement des données de la table `activite`
--

INSERT INTO `activite` (`id_activite`, `titre`, `description`, `date`, `lieu`, `capacite`, `ref_categorie`, `ref_etat`, `ref_compte`) VALUES
(1, 'Atelier réparation', 'Diagnostiquez une panne simple.', '2026-12-08 14:00:00', 'Salle B12', 12, 2, 1, 3),
(2, 'Découverte jeux videos', 'Créez un niveau jouable en équipe.', '2026-12-11 16:30:00', 'Salle informatique', 16, 2, 1, 3),
(3, 'Rencontre avec des anciens', 'Échangez sur les métiers après le BTS.', '2026-12-16 17:00:00', 'Auditorium', 30, 2, 1, 3),
(4, 'Tournoi du campus', 'Activité passée pour tester le filtre de dates.', '2026-11-29 15:00:00', 'Gymnase', 24, 2, 2, 3),
(15, 'Tournoi Futsal inter-classes', 'Affrontez les autres promos lors d\'un tournoi de futsal amical en équipes de 5 contre 5. Échauffement à 17h30, début des matchs à 18h.', '2027-03-11 16:29:00', 'Gymnase municipal', 30, 2, 1, 2),
(11, 'azdza', 'azdad', '2026-12-10 15:48:00', 'azdda', 12, 2, 1, 2),
(16, 'Soirée Jeux de société & Loup-Garou', 'Venez décompresser après les cours autour de parties de Loup-Garou de Thiercelieux, Uno, Blanc-Manger Coco et Codenames. Boissons et snacks offerts sur place.', '2027-04-09 17:30:00', 'Foyer des étudiants', 25, 8, 1, 2);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

DROP TABLE IF EXISTS `categorie`;
CREATE TABLE IF NOT EXISTS `categorie` (
  `id_categorie` int NOT NULL AUTO_INCREMENT,
  `libelle` varchar(100) COLLATE utf8mb3_bin NOT NULL,
  PRIMARY KEY (`id_categorie`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Déchargement des données de la table `categorie`
--

INSERT INTO `categorie` (`id_categorie`, `libelle`) VALUES
(2, 'Sport & Tournois'),
(3, 'Soirées & Fêtes'),
(4, 'Sorties culturelles'),
(5, 'Conférences & Métiers'),
(6, 'Ateliers & Entraide'),
(7, 'Jeux vidéo & E-sport'),
(8, 'Jeux de société'),
(9, 'Cinéma & Séries'),
(10, 'Resto & Pause déj'),
(11, 'Bénévolat & Associatif');

-- --------------------------------------------------------

--
-- Structure de la table `compte`
--

DROP TABLE IF EXISTS `compte`;
CREATE TABLE IF NOT EXISTS `compte` (
  `id_compte` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) COLLATE utf8mb3_bin NOT NULL,
  `prenom` varchar(100) COLLATE utf8mb3_bin NOT NULL,
  `email` varchar(255) COLLATE utf8mb3_bin NOT NULL,
  `mdp` varchar(255) COLLATE utf8mb3_bin NOT NULL,
  PRIMARY KEY (`id_compte`),
  UNIQUE KEY `email` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Déchargement des données de la table `compte`
--

INSERT INTO `compte` (`id_compte`, `nom`, `prenom`, `email`, `mdp`) VALUES
(2, 'Kaouane', 'Reda', 'reda@test.com', '$2y$10$yHuYzYZg/xmfiqSxc2tLge592OhvIS9XvOwb0wOk5vQKPCX2DM9te'),
(3, 'Semery', 'Dionys', 'Dionys@test.com', '$2y$10$ijBBJh4.OMWZvhLgweBk6.Tia3FBQHZ7tBFnHVcX7vkW51lg6bV8.'),
(8, 'Bonjour', 'Journuit', 'cava@test.com', '$2y$10$dM43rtLDya9QUaMNvpM99emds14Xt5GeEvWbDCtTSKZZ.Wo6PeI5O');

-- --------------------------------------------------------

--
-- Structure de la table `etat`
--

DROP TABLE IF EXISTS `etat`;
CREATE TABLE IF NOT EXISTS `etat` (
  `id_etat` int NOT NULL AUTO_INCREMENT,
  `Status` varchar(50) COLLATE utf8mb3_bin NOT NULL,
  PRIMARY KEY (`id_etat`)
) ENGINE=MyISAM AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;

--
-- Déchargement des données de la table `etat`
--

INSERT INTO `etat` (`id_etat`, `Status`) VALUES
(1, 'True'),
(2, 'False');

-- --------------------------------------------------------

--
-- Structure de la table `inscription`
--

DROP TABLE IF EXISTS `inscription`;
CREATE TABLE IF NOT EXISTS `inscription` (
  `ref_compte` int NOT NULL,
  `ref_activite` int NOT NULL,
  `Date_inscription` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`ref_compte`,`ref_activite`),
  KEY `fk_inscription_activite` (`ref_activite`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_bin;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
