-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 14 août 2026 à 17:45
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
-- Base de données : `oeuvre`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateur`
--

CREATE TABLE `administrateur` (
  `ID_ADMINISTRATEUR` varchar(250) NOT NULL,
  `OEUVRE_LITTTERAIRE` varchar(250) NOT NULL,
  `ID_BIBLIOTECAIRE` varchar(250) NOT NULL,
  `NOM` char(250) DEFAULT NULL,
  `PRENOM` char(250) DEFAULT NULL,
  `ADDDRESSE_MAIL` varchar(250) DEFAULT NULL,
  `MOT_DE_PASSE` varchar(250) DEFAULT NULL,
  `CODE_ADMINISTRATEUR` decimal(8,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `auteur`
--

CREATE TABLE `auteur` (
  `ID_AUTEUR` varchar(250) NOT NULL,
  `NOM` varchar(250) NOT NULL,
  `PRENOM` varchar(250) DEFAULT NULL,
  `NATIONALITE` varchar(100) DEFAULT NULL,
  `DATE_NAISSANCE` int(11) DEFAULT NULL,
  `DATE_DECES` int(11) DEFAULT NULL,
  `BIOGRAPHIE` text DEFAULT NULL,
  `IMAGE_AUTEUR` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `bibliotecaire`
--

CREATE TABLE `bibliotecaire` (
  `ID_BIBLIOTECAIRE` varchar(250) NOT NULL,
  `NOM` char(250) DEFAULT NULL,
  `PRENOM` char(250) DEFAULT NULL,
  `ADDRESSE_MAIL` varchar(250) DEFAULT NULL,
  `MOT_DE_PASSE` varchar(250) DEFAULT NULL,
  `CODE_BIBLIOTHECAIRE` decimal(8,0) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `ID_CATEGORIE` varchar(250) NOT NULL,
  `NOM_CATEGORIE` char(250) DEFAULT NULL,
  `DESCEIPTION_CATEGORIE` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `consulter`
--

CREATE TABLE `consulter` (
  `ID_VISITEUR_` varchar(250) NOT NULL,
  `OEUVRE_LITTTERAIRE` varchar(250) NOT NULL,
  `EST_ANONYME` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `oeuvre_literaire`
--

CREATE TABLE `oeuvre_literaire` (
  `OEUVRE_LITTTERAIRE` varchar(250) NOT NULL,
  `ID_CATEGORIE` varchar(250) NOT NULL,
  `ID_BIBLIOTECAIRE` varchar(250) NOT NULL,
  `ID_QR_CODE` varchar(250) NOT NULL,
  `QR__ID_QR_CODE` varchar(250) NOT NULL,
  `TITRE_OEUVRE` char(250) DEFAULT NULL,
  `AUTEUR_OEUVRE` char(250) DEFAULT NULL,
  `DATE_DE_PUBLICATION` bigint(20) DEFAULT NULL,
  `RESUME` text DEFAULT NULL,
  `DESCRIPTION` varchar(250) DEFAULT NULL,
  `IMAGE_OEUVRE` longblob DEFAULT NULL,
  `QR_CODE` longblob DEFAULT NULL,
  `ID_AUTEUR` varchar(250) DEFAULT NULL,
  `FICHIER_AUDIO` varchar(500) DEFAULT NULL,
  `LANGUE` varchar(10) DEFAULT 'fr',
  `DATE_MODIFICATION` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `qr_code`
--

CREATE TABLE `qr_code` (
  `ID_QR_CODE` varchar(250) NOT NULL,
  `OEUVRE_LITTTERAIRE` varchar(250) NOT NULL,
  `OEU_OEUVRE_LITTTERAIRE` varchar(250) NOT NULL,
  `CODE_QR` longblob DEFAULT NULL,
  `DATE_GENERATION` bigint(20) DEFAULT NULL,
  `STATUE_QR_CODE` text DEFAULT NULL,
  `LIEN__URL` varchar(250) DEFAULT NULL,
  `DATE_MODIFICATION` bigint(20) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Structure de la table `visiteur`
--

CREATE TABLE `visiteur` (
  `ID_VISITEUR_` varchar(250) NOT NULL,
  `NOM` char(250) DEFAULT NULL,
  `PRENOM` char(250) DEFAULT NULL,
  `ADDRESSE_MAIL` varchar(250) DEFAULT NULL,
  `MOT_DE_PASSE` varchar(250) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `visiteur`
--

INSERT INTO `visiteur` (`ID_VISITEUR_`, `NOM`, `PRENOM`, `ADDRESSE_MAIL`, `MOT_DE_PASSE`) VALUES
('VIS_6a7ddf17cc94d1.52076496', 'manfouo', 'rayan', 'rayanmanfouo7@gmail.com', '$2y$10$vD18C1sA/9PwWl.xRP7.l.WvkLEcfHgpa7Puv104ILMjLulmg1LNy');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `administrateur`
--
ALTER TABLE `administrateur`
  ADD PRIMARY KEY (`ID_ADMINISTRATEUR`);

--
-- Index pour la table `auteur`
--
ALTER TABLE `auteur`
  ADD PRIMARY KEY (`ID_AUTEUR`);

--
-- Index pour la table `bibliotecaire`
--
ALTER TABLE `bibliotecaire`
  ADD PRIMARY KEY (`ID_BIBLIOTECAIRE`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`ID_CATEGORIE`);

--
-- Index pour la table `consulter`
--
ALTER TABLE `consulter`
  ADD PRIMARY KEY (`ID_VISITEUR_`,`OEUVRE_LITTTERAIRE`);

--
-- Index pour la table `oeuvre_literaire`
--
ALTER TABLE `oeuvre_literaire`
  ADD PRIMARY KEY (`OEUVRE_LITTTERAIRE`),
  ADD KEY `FK_OEUVRE_AUTEUR` (`ID_AUTEUR`);

--
-- Index pour la table `qr_code`
--
ALTER TABLE `qr_code`
  ADD PRIMARY KEY (`ID_QR_CODE`);

--
-- Index pour la table `visiteur`
--
ALTER TABLE `visiteur`
  ADD PRIMARY KEY (`ID_VISITEUR_`);

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `oeuvre_literaire`
--
ALTER TABLE `oeuvre_literaire`
  ADD CONSTRAINT `FK_OEUVRE_AUTEUR` FOREIGN KEY (`ID_AUTEUR`) REFERENCES `auteur` (`ID_AUTEUR`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
