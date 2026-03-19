-- phpMyAdmin SQL Dump
-- version 4.5.4.1
-- http://www.phpmyadmin.net
--
-- Client :  localhost
-- Généré le :  Jeu 19 Mars 2026 à 14:36
-- Version du serveur :  5.7.11
-- Version de PHP :  7.0.3

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données :  `forum`
--

-- --------------------------------------------------------

--
-- Structure de la table `article`
--

CREATE TABLE `article` (
  `idArt` int(11) NOT NULL,
  `titreArt` varchar(300) NOT NULL,
  `dateArt` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `contenuArt` varchar(1024) NOT NULL,
  `idMemb` varchar(50) NOT NULL,
  `idRub` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `article`
--

INSERT INTO `article` (`idArt`, `titreArt`, `dateArt`, `contenuArt`, `idMemb`, `idRub`) VALUES
(1, 'Problème réseau', '2025-01-31 10:45:45', 'Comment régler un problème réseau', 'nabil71@gmail.com', 2),
(15, 'Les bases de l\'anglais', '2025-03-21 07:28:52', 'niveau A1', 'alexis71@gmail.com', 3),
(17, 'Mathematique pour informatique', '2025-03-21 07:29:56', 'Apprendre les mathémathique pour l\'informatique', 'alexis71@gmail.com', 4),
(18, 'test SIO', '2025-03-21 08:36:36', 'test test', 'alexis71@gmail.com', 5),
(19, 'test SIO 2', '2025-03-21 10:38:31', 'testtt sio 2', 'alexis71@gmail.com', 6),
(28, 'Cisco Packet Tracer', '2025-03-28 10:27:18', 'cisco', 'nabil71@gmail.com', 2),
(37, 'ggg', '2025-04-18 09:01:05', 'ggggg', 'alexis71@gmail.com', 1);

-- --------------------------------------------------------

--
-- Structure de la table `categorie`
--

CREATE TABLE `categorie` (
  `idCat` int(11) NOT NULL,
  `nomCat` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `categorie`
--

INSERT INTO `categorie` (`idCat`, `nomCat`) VALUES
(1, 'Matières technologiques'),
(2, 'Matières générales'),
(3, 'Les Niveaux');

-- --------------------------------------------------------

--
-- Structure de la table `membre`
--

CREATE TABLE `membre` (
  `idMemb` varchar(50) NOT NULL,
  `nomMemb` varchar(50) NOT NULL,
  `prenomMemb` varchar(50) NOT NULL,
  `dateIns` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `mdpMemb` varchar(20) NOT NULL,
  `typeMemb` int(1) NOT NULL DEFAULT '2'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `membre`
--

INSERT INTO `membre` (`idMemb`, `nomMemb`, `prenomMemb`, `dateIns`, `mdpMemb`, `typeMemb`) VALUES
('alexis71@gmail.com', 'Alexis71', 'Alexis', '2025-01-31 00:00:00', 'alexis123', 0),
('nabil71@gmail.com', 'Nabil71', 'Nabil', '2025-01-31 00:00:00', 'nabil123', 1),
('tg@gmail.com', 'tg', 'tg', '2025-04-18 00:00:00', 'tg', 2);

-- --------------------------------------------------------

--
-- Structure de la table `reponse`
--

CREATE TABLE `reponse` (
  `idRep` int(11) NOT NULL,
  `idMemb` varchar(50) NOT NULL,
  `idArt` int(11) NOT NULL,
  `daterRep` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `contenuRep` varchar(1024) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `reponse`
--

INSERT INTO `reponse` (`idRep`, `idMemb`, `idArt`, `daterRep`, `contenuRep`) VALUES
(1, 'alexis71@gmail.com', 1, '2025-01-31 10:47:19', 'Redémarrer le routeur et vérifier les câbles.'),
(10, 'alexis71@gmail.com', 15, '2025-03-28 07:24:57', 'test');

-- --------------------------------------------------------

--
-- Structure de la table `rubrique`
--

CREATE TABLE `rubrique` (
  `idRub` int(11) NOT NULL,
  `nomRub` varchar(100) NOT NULL,
  `descRub` varchar(300) NOT NULL,
  `idCat` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Contenu de la table `rubrique`
--

INSERT INTO `rubrique` (`idRub`, `nomRub`, `descRub`, `idCat`) VALUES
(1, 'B1 - Support et mise à disposition des services informatiques', 'Ce bloc initie les étudiants à l\'informatique d\'entreprise et les aide à choisir entre SISR et SLAM en fin de semestre.', 1),
(2, 'B2 SISR - Administration des systèmes et des réseaux.', 'Ce bloc forme à la conception, l’installation et l’administration d’une infrastructure réseau, tout en consolidant la résolution d’incidents et la rédaction de documents techniques.', 1),
(3, 'Anglais', 'La maitrise de la langue vivante anglaise constitue une compétence fondamentale pour l\'exercice du futur métier dans le secteur informatique', 2),
(4, 'Mathématiques', 'La maîtrise des mathématiques constitue une compétence fondamentale pour l\'exercice du futur métier dans le domaine des sciences et des technologies.', 2),
(5, 'SIO 1', 'Discutez de sujets variés dans une ambiance conviviale. Partagez vos idées, questions et découvertes !', 3),
(6, 'SIO 2', 'Un espace pour échanger, s’informer et débattre autour de vos centres d’intérêt. Tout le monde est le bienvenu !', 3);

--
-- Index pour les tables exportées
--

--
-- Index pour la table `article`
--
ALTER TABLE `article`
  ADD PRIMARY KEY (`idArt`),
  ADD KEY `FK_ARTICLE_MEMBRE` (`idMemb`),
  ADD KEY `FK_ARTICLE_RUBRIQUE` (`idRub`);

--
-- Index pour la table `categorie`
--
ALTER TABLE `categorie`
  ADD PRIMARY KEY (`idCat`);

--
-- Index pour la table `membre`
--
ALTER TABLE `membre`
  ADD PRIMARY KEY (`idMemb`);

--
-- Index pour la table `reponse`
--
ALTER TABLE `reponse`
  ADD PRIMARY KEY (`idRep`),
  ADD KEY `FK_REPONSE_MEMBRE` (`idMemb`),
  ADD KEY `FK_REPONSE_ARTICLE` (`idArt`);

--
-- Index pour la table `rubrique`
--
ALTER TABLE `rubrique`
  ADD PRIMARY KEY (`idRub`),
  ADD KEY `FK_RUBRIQUE_CATEGORIE` (`idCat`);

--
-- AUTO_INCREMENT pour les tables exportées
--

--
-- AUTO_INCREMENT pour la table `article`
--
ALTER TABLE `article`
  MODIFY `idArt` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;
--
-- AUTO_INCREMENT pour la table `categorie`
--
ALTER TABLE `categorie`
  MODIFY `idCat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;
--
-- AUTO_INCREMENT pour la table `reponse`
--
ALTER TABLE `reponse`
  MODIFY `idRep` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;
--
-- AUTO_INCREMENT pour la table `rubrique`
--
ALTER TABLE `rubrique`
  MODIFY `idRub` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;
--
-- Contraintes pour les tables exportées
--

--
-- Contraintes pour la table `article`
--
ALTER TABLE `article`
  ADD CONSTRAINT `FK_ARTICLE_MEMBRE` FOREIGN KEY (`idMemb`) REFERENCES `membre` (`idMemb`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_ARTICLE_RUBRIQUE` FOREIGN KEY (`idRub`) REFERENCES `rubrique` (`idRub`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `reponse`
--
ALTER TABLE `reponse`
  ADD CONSTRAINT `FK_REPONSE_ARTICLE` FOREIGN KEY (`idArt`) REFERENCES `article` (`idArt`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `FK_REPONSE_MEMBRE` FOREIGN KEY (`idMemb`) REFERENCES `membre` (`idMemb`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Contraintes pour la table `rubrique`
--
ALTER TABLE `rubrique`
  ADD CONSTRAINT `FK_RUBRIQUE_CATEGORIE` FOREIGN KEY (`idCat`) REFERENCES `categorie` (`idCat`) ON DELETE CASCADE ON UPDATE CASCADE;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
