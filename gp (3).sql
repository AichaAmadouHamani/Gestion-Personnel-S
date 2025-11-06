-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 19 août 2025 à 01:12
-- Version du serveur : 5.7.36
-- Version de PHP : 7.4.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `gp`
--

-- --------------------------------------------------------

--
-- Structure de la table `agents`
--

DROP TABLE IF EXISTS `agents`;
CREATE TABLE IF NOT EXISTS `agents` (
  `id_agents` int(10) NOT NULL AUTO_INCREMENT,
  `Codecategorie` int(50) NOT NULL,
  `IDservice` int(50) NOT NULL,
  `Matriculeagent` varchar(50) NOT NULL,
  `Nom` varchar(15) NOT NULL,
  `Prenom` varchar(30) NOT NULL,
  `DateNaissance` date NOT NULL,
  `LieuNaissance` varchar(30) NOT NULL,
  `Nationalte` varchar(30) NOT NULL,
  `Civilite` varchar(15) NOT NULL,
  `Sexe` varchar(12) NOT NULL,
  `NombreEnfants` int(2) NOT NULL,
  `DateEmbouche` date NOT NULL,
  `Adresse` varchar(50) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Telephone` int(20) NOT NULL,
  `Fonction` varchar(50) NOT NULL,
  `Division` varchar(50) NOT NULL,
  `Section` varchar(50) NOT NULL,
  `DateObtentionEchelons` date NOT NULL,
  `mdp` int(50) NOT NULL,
  PRIMARY KEY (`id_agents`),
  KEY `pkIDservice` (`IDservice`),
  KEY `fkcodecategorie` (`Codecategorie`)
) ENGINE=MyISAM AUTO_INCREMENT=2012 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `agents`
--

INSERT INTO `agents` (`id_agents`, `Codecategorie`, `IDservice`, `Matriculeagent`, `Nom`, `Prenom`, `DateNaissance`, `LieuNaissance`, `Nationalte`, `Civilite`, `Sexe`, `NombreEnfants`, `DateEmbouche`, `Adresse`, `Email`, `Telephone`, `Fonction`, `Division`, `Section`, `DateObtentionEchelons`, `mdp`) VALUES
(1, 1, 1, 'AM1', 'Aisha', 'Amadou Hamani', '1999-03-31', 'NY', 'Nigerien', 'Celibataire', 'feminin', 0, '2023-10-01', 'Goudel', 'amadouhamaniaicha0004@gmail.com', 8000000, 'Informaticien', 'D1', 'S1', '2022-06-02', 123456);

-- --------------------------------------------------------

--
-- Structure de la table `catégorie`
--

DROP TABLE IF EXISTS `catégorie`;
CREATE TABLE IF NOT EXISTS `catégorie` (
  `Codecatégorie` int(50) NOT NULL,
  `Libellé` varchar(50) NOT NULL,
  PRIMARY KEY (`Codecatégorie`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `conges`
--

DROP TABLE IF EXISTS `conges`;
CREATE TABLE IF NOT EXISTS `conges` (
  `Numeroconges` int(100) NOT NULL AUTO_INCREMENT,
  `id_agents` int(10) NOT NULL,
  `Libelle` varchar(50) NOT NULL,
  `DateDepart` date NOT NULL,
  `DateDernierRetout` date NOT NULL,
  `DateRetour` date NOT NULL,
  `NombreJoursAutorise` int(2) NOT NULL,
  PRIMARY KEY (`Numeroconges`),
  KEY `fkid_agents` (`id_agents`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `conges`
--

INSERT INTO `conges` (`Numeroconges`, `id_agents`, `Libelle`, `DateDepart`, `DateDernierRetout`, `DateRetour`, `NombreJoursAutorise`) VALUES
(1, 1000, 'Annuel', '2023-04-01', '2021-03-01', '2023-05-01', 30),
(2, 2000, 'Formation', '2023-07-21', '2023-07-20', '2023-07-07', 12),
(3, 3, 'Annuel', '2023-09-08', '2023-09-01', '2023-09-23', 15),
(4, 66, 'Annuel', '2023-09-30', '2023-09-20', '2023-09-10', 10),
(5, 997, 'Formation', '2023-10-10', '2023-10-01', '2023-10-20', 10);

-- --------------------------------------------------------

--
-- Structure de la table `demande_absences`
--

DROP TABLE IF EXISTS `demande_absences`;
CREATE TABLE IF NOT EXISTS `demande_absences` (
  `Numerodemande` int(100) NOT NULL AUTO_INCREMENT,
  `Numerotype_permission` int(100) NOT NULL,
  `id_agents` int(10) NOT NULL,
  `Nature` varchar(100) NOT NULL,
  `Date` date NOT NULL,
  `Acceptée/Refusée` varchar(3) NOT NULL,
  PRIMARY KEY (`Numerodemande`),
  KEY `fkid_agents` (`id_agents`),
  KEY `fkNumerotyp_permission` (`Numerotype_permission`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `diplome`
--

DROP TABLE IF EXISTS `diplome`;
CREATE TABLE IF NOT EXISTS `diplome` (
  `Numérodiplome` int(100) NOT NULL AUTO_INCREMENT,
  `Matriculeagent` int(10) NOT NULL,
  `Nom` varchar(50) NOT NULL,
  `DateObtention` date NOT NULL,
  PRIMARY KEY (`Numérodiplome`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `département`
--

DROP TABLE IF EXISTS `département`;
CREATE TABLE IF NOT EXISTS `département` (
  `IDdépartement` int(10) NOT NULL,
  `Libellé` varchar(50) NOT NULL,
  PRIMARY KEY (`IDdépartement`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `echélons`
--

DROP TABLE IF EXISTS `echélons`;
CREATE TABLE IF NOT EXISTS `echélons` (
  `CodeEchelons` int(10) NOT NULL,
  `Codecatégorie` int(10) NOT NULL,
  `Libellé` int(50) NOT NULL,
  PRIMARY KEY (`CodeEchelons`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `formation`
--

DROP TABLE IF EXISTS `formation`;
CREATE TABLE IF NOT EXISTS `formation` (
  `Numéroformation` int(100) NOT NULL,
  `Libéllé` varchar(100) NOT NULL,
  `Période` date NOT NULL,
  PRIMARY KEY (`Numéroformation`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `habiter`
--

DROP TABLE IF EXISTS `habiter`;
CREATE TABLE IF NOT EXISTS `habiter` (
  `Matricleagent` int(10) NOT NULL,
  `Codeechélons` int(10) NOT NULL,
  `DateObtention` int(11) NOT NULL,
  PRIMARY KEY (`Matricleagent`,`Codeechélons`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `recrutement`
--

DROP TABLE IF EXISTS `recrutement`;
CREATE TABLE IF NOT EXISTS `recrutement` (
  `Numero` int(10) NOT NULL AUTO_INCREMENT,
  `Nom` varchar(30) NOT NULL,
  `Prenom` varchar(30) NOT NULL,
  `Genre` varchar(8) NOT NULL,
  `Poste` varchar(30) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Telephone` int(10) NOT NULL,
  `Niveauetude` varchar(30) NOT NULL,
  `CV` varchar(20) NOT NULL,
  `LettreMotivation` varchar(20) NOT NULL,
  PRIMARY KEY (`Numero`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `recrutement`
--

INSERT INTO `recrutement` (`Numero`, `Nom`, `Prenom`, `Genre`, `Poste`, `Email`, `Telephone`, `Niveauetude`, `CV`, `LettreMotivation`) VALUES
(1, 'Rawda', 'Momo', 'Feminin', 'Secretaire', 'rawda@gmail.com', 0, 'Licence', 'aichatoucv.docx', 'aichatoucv.docx'),
(2, 'Ina', 'Aicha', 'Feminin', 'Gestionnaire', 'ina@11', 0, 'Master2', 'AAH - Copie.pdf', 'AAH - Copie.pdf'),
(3, 'Imane', 'Abdou', 'Feminin', 'Gestionnaire', 'imane@gmail.com', 0, 'Master1', 'AAH - Copie.pdf', 'aichoucv.pdf'),
(4, 'aichatou', 'Ali', 'Masculin', 'Comptable', 'amadouhamaniaicha004@gmail.com', 8000009, 'Licence', '1.docx', '1.docx');

-- --------------------------------------------------------

--
-- Structure de la table `service`
--

DROP TABLE IF EXISTS `service`;
CREATE TABLE IF NOT EXISTS `service` (
  `IDservice` int(10) NOT NULL,
  `IDdepartement` int(10) NOT NULL,
  `Libellé` varchar(50) NOT NULL,
  PRIMARY KEY (`IDservice`),
  KEY `fkIDdepartement` (`IDdepartement`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `suivre`
--

DROP TABLE IF EXISTS `suivre`;
CREATE TABLE IF NOT EXISTS `suivre` (
  `Matriculeagent` int(10) NOT NULL,
  `Numéroformation` int(100) NOT NULL,
  `DateDébut` date NOT NULL,
  `DateFin` date NOT NULL,
  `DiplomeObtenu` varchar(100) NOT NULL,
  `AdresseOrganisme` varchar(50) NOT NULL,
  PRIMARY KEY (`Matriculeagent`,`Numéroformation`)
) ENGINE=MyISAM DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Structure de la table `typepermission`
--

DROP TABLE IF EXISTS `typepermission`;
CREATE TABLE IF NOT EXISTS `typepermission` (
  `Numérotype_permission` int(100) NOT NULL AUTO_INCREMENT,
  `NombreJoursAutorise` int(2) NOT NULL,
  `DateDepart` date NOT NULL,
  `DateRetour` date NOT NULL,
  `Motif` varchar(100) NOT NULL,
  `Nature` varchar(30) NOT NULL,
  PRIMARY KEY (`Numérotype_permission`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `typepermission`
--

INSERT INTO `typepermission` (`Numérotype_permission`, `NombreJoursAutorise`, `DateDepart`, `DateRetour`, `Motif`, `Nature`) VALUES
(1, 2, '2023-09-01', '2023-09-03', 'Malade', 'conventionnel'),
(2, 2, '2023-09-14', '2023-09-16', 'Mariage', 'Conventionnelle'),
(3, 15, '2023-09-01', '2023-09-16', 'Mariage', 'Exceptionconventionnelle'),
(4, 8, '2023-10-07', '2023-10-15', 'Dece', 'Exceptionconventionnelle');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id_users` int(10) NOT NULL AUTO_INCREMENT,
  `Nom` varchar(50) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Mdp` int(30) NOT NULL,
  `Roles` varchar(50) NOT NULL,
  PRIMARY KEY (`id_users`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=latin1;

--
-- Déchargement des données de la table `utilisateurs`
--

INSERT INTO `utilisateurs` (`id_users`, `Nom`, `Email`, `Mdp`, `Roles`) VALUES
(1, 'Ina', 'amadouhamaniaicha0004@gmail.com', 123456, 'Admin'),
(4, 'Rawda', 'rawda0004@gmail.com', 123, 'user'),
(5, 'Ina', 'ina004@gmail.com', 1234, 'utilisateur'),
(6, 'Rama', 'rama111@gmail.com', 0, 'user');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
