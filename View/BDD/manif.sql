-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : mar. 03 fév. 2026 à 13:47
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
-- Base de données : `manif`
--

-- --------------------------------------------------------

--
-- Structure de la table `activite`
--

CREATE TABLE `activite` (
  `id` int(11) NOT NULL,
  `titre` text NOT NULL,
  `description` text NOT NULL,
  `heure` time NOT NULL,
  `date` date NOT NULL DEFAULT current_timestamp(),
  `responsable` int(11) DEFAULT 1,
  `max_participants` int(11) DEFAULT NULL,
  `participants` int(11) DEFAULT 0,
  `horaire` varchar(255) DEFAULT NULL,
  `id_responsable` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `activite`
--

INSERT INTO `activite` (`id`, `titre`, `description`, `heure`, `date`, `responsable`, `max_participants`, `participants`, `horaire`, `id_responsable`) VALUES
(1, 'Atelier Cuisine Méditerranéenne', 'Découvrez les secrets de la cuisine méditerranéenne avec notre chef professionnel. Au programme : préparation de mezze, tajine et pâtisseries orientales.', '14:00:00', '2026-02-15', 0, 20, 15, NULL, 1),
(2, 'Yoga Matinal en Plein Air', 'Séance de yoga pour tous niveaux dans le parc municipal. Apportez votre tapis et profitez d\'un moment de détente et de bien-être.', '08:00:00', '2026-02-18', 0, 30, 22, NULL, 2),
(3, 'Conférence : Intelligence Artificielle et Société', 'Intervention du Dr. Martin Rousseau sur les enjeux éthiques et sociaux de l\'IA. Débat et questions-réponses avec le public.', '18:30:00', '2026-02-20', 0, 100, 78, NULL, 3),
(4, 'Initiation à la Photographie Numérique', 'Apprenez les bases de la photographie : composition, exposition, lumière. Sortie pratique dans le quartier historique.', '10:00:00', '2026-02-22', 0, 15, 12, NULL, 4),
(5, 'Tournoi de Tennis de Table', 'Compétition amicale ouverte à tous les niveaux. Inscription sur place. Lots à gagner pour les trois premiers.', '15:00:00', '2026-02-25', 0, 32, 28, NULL, 5),
(6, 'Atelier d\'Écriture Créative', 'Libérez votre créativité à travers des exercices d\'écriture ludiques et inspirants. Animé par l\'auteure Sophie Lefebvre.', '16:00:00', '2026-02-27', 0, 12, 10, NULL, 6),
(7, 'Soirée Karaoké Rétro', 'Chantez vos tubes préférés des années 80, 90 et 2000 dans une ambiance conviviale. Système son professionnel et catalogue de plus de 5000 chansons.', '20:00:00', '2026-02-28', 0, 50, 38, NULL, 7),
(8, 'Cours de Danse Salsa', 'Initiation à la salsa cubaine avec notre professeur diplômé. Pas besoin de partenaire, venez seul(e) ou accompagné(e).', '19:00:00', '2026-03-01', 0, 40, 35, NULL, 8),
(9, 'Randonnée Découverte de la Forêt', 'Parcours de 12 km à travers la forêt domaniale avec un guide naturaliste. Observation de la faune et de la flore locales.', '09:00:00', '2026-03-05', 0, 25, 20, NULL, 9),
(10, 'Atelier Poterie pour Débutants', 'Découvrez le tournage et le modelage de l\'argile. Repartez avec votre création. Matériel fourni.', '14:30:00', '2026-03-08', 0, 10, 8, NULL, 10),
(11, 'Projection-Débat : Documentaire Environnement', 'Visionnage du documentaire \"Notre Planète Demain\" suivi d\'un échange avec l\'association EcoAction locale.', '20:30:00', '2026-03-10', 0, 80, 65, NULL, 11),
(12, 'Cours de Cuisine Végétarienne', 'Apprenez à cuisiner des plats végétariens savoureux et équilibrés. Dégustation en fin de cours.', '17:00:00', '2026-03-12', 0, 16, 14, NULL, 1);

-- --------------------------------------------------------

--
-- Structure de la table `inscription`
--

CREATE TABLE `inscription` (
  `id` int(11) NOT NULL,
  `participant_id` int(11) NOT NULL,
  `activite_id` int(11) NOT NULL,
  `etat` varchar(255) DEFAULT 'en attente'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `inscription`
--

INSERT INTO `inscription` (`id`, `participant_id`, `activite_id`, `etat`) VALUES
(1, 1, 1, 'confirmée'),
(2, 2, 1, 'confirmée'),
(3, 3, 2, 'confirmée'),
(4, 4, 2, 'confirmée'),
(5, 5, 3, 'confirmée'),
(6, 6, 3, 'en attente'),
(7, 7, 4, 'confirmée'),
(8, 8, 5, 'confirmée'),
(9, 9, 5, 'confirmée'),
(10, 10, 6, 'confirmée'),
(11, 11, 7, 'confirmée'),
(12, 12, 7, 'confirmée'),
(13, 13, 8, 'confirmée'),
(14, 14, 8, 'en attente'),
(15, 15, 9, 'confirmée'),
(16, 16, 10, 'confirmée'),
(17, 17, 11, 'confirmée'),
(18, 18, 12, 'confirmée'),
(19, 1, 7, 'confirmée'),
(20, 2, 8, 'confirmée'),
(21, 3, 1, 'annulée'),
(22, 4, 3, 'confirmée'),
(23, 5, 5, 'confirmée'),
(24, 6, 6, 'confirmée'),
(25, 7, 9, 'confirmée');

-- --------------------------------------------------------

--
-- Structure de la table `membre`
--

CREATE TABLE `membre` (
  `id` int(11) NOT NULL,
  `pseudo` text NOT NULL,
  `mdp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `membre`
--

INSERT INTO `membre` (`id`, `pseudo`, `mdp`) VALUES
(1, 'admin', 'admin123'),
(2, 'resp_activites', 'resp2026'),
(3, 'coord_evenements', 'coord2026');

-- --------------------------------------------------------

--
-- Structure de la table `participant`
--

CREATE TABLE `participant` (
  `id` int(11) NOT NULL,
  `nom` text NOT NULL,
  `prenom` text NOT NULL,
  `role` text NOT NULL,
  `mail` text NOT NULL,
  `mdp` text NOT NULL,
  `telephone` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `participant`
--

INSERT INTO `participant` (`id`, `nom`, `prenom`, `role`, `mail`, `mdp`, `telephone`) VALUES
(1, 'MARTIN', 'Sophie', 'participant', 'sophie.martin@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 601234567),
(2, 'BERNARD', 'Lucas', 'participant', 'lucas.bernard@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 602345678),
(3, 'DUBOIS', 'Emma', 'participant', 'emma.dubois@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 603456789),
(4, 'THOMAS', 'Léo', 'participant', 'leo.thomas@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 604567890),
(5, 'PETIT', 'Camille', 'participant', 'camille.petit@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 605678901),
(6, 'ROBERT', 'Antoine', 'participant', 'antoine.robert@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 606789012),
(7, 'RICHARD', 'Chloé', 'participant', 'chloe.richard@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 607890123),
(8, 'DURAND', 'Hugo', 'participant', 'hugo.durand@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 608901234),
(9, 'MOREAU', 'Léa', 'participant', 'lea.moreau@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 609012345),
(10, 'LAURENT', 'Nathan', 'participant', 'nathan.laurent@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 610123456),
(11, 'SIMON', 'Manon', 'participant', 'manon.simon@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 611234567),
(12, 'MICHEL', 'Tom', 'participant', 'tom.michel@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 612345678),
(13, 'LEFEVRE', 'Sarah', 'participant', 'sarah.lefevre@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 613456789),
(14, 'LEROY', 'Jules', 'participant', 'jules.leroy@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 614567890),
(15, 'GARCIA', 'Inès', 'participant', 'ines.garcia@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 615678901),
(16, 'DAVID', 'Mathis', 'participant', 'mathis.david@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 616789012),
(17, 'BERTRAND', 'Louise', 'participant', 'louise.bertrand@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 617890123),
(18, 'ROUX', 'Noah', 'participant', 'noah.roux@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 618901234),
(19, 'VINCENT', 'Alice', 'participant', 'alice.vincent@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 619012345),
(20, 'FOURNIER', 'Gabriel', 'participant', 'gabriel.fournier@email.fr', '5baa61e4c9b93f3f0682250b6cf8331b7ee68fd8', 620123456);

-- --------------------------------------------------------

--
-- Structure de la table `participation`
--

CREATE TABLE `participation` (
  `id` int(11) NOT NULL,
  `participant_id` int(11) NOT NULL,
  `activite_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `participation`
--

INSERT INTO `participation` (`id`, `participant_id`, `activite_id`) VALUES
(1, 1, 1),
(2, 2, 1),
(3, 3, 2),
(4, 4, 2),
(5, 5, 3),
(6, 7, 4),
(7, 8, 5),
(8, 9, 5),
(9, 10, 6),
(10, 11, 7),
(11, 12, 7),
(12, 13, 8),
(13, 15, 9),
(14, 16, 10),
(15, 17, 11),
(16, 18, 12),
(17, 1, 7),
(18, 2, 8),
(19, 4, 3),
(20, 5, 5);

-- --------------------------------------------------------

--
-- Structure de la table `responsable`
--

CREATE TABLE `responsable` (
  `id` int(11) NOT NULL,
  `nom` text NOT NULL,
  `prenom` text NOT NULL,
  `role` text NOT NULL,
  `mdp` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Déchargement des données de la table `responsable`
--

INSERT INTO `responsable` (`id`, `nom`, `prenom`, `role`, `mdp`) VALUES
(1, 'ROUSSEAU', 'Marie', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(2, 'BONNET', 'Pierre', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(3, 'GIRARD', 'Christine', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(4, 'ANDRE', 'François', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(5, 'MERCIER', 'Isabelle', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(6, 'BLANC', 'Stéphane', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(7, 'GUERIN', 'Nathalie', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(8, 'BOYER', 'Julien', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(9, 'GARNIER', 'Sylvie', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(10, 'CHEVALIER', 'Marc', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964'),
(11, 'FRANCOIS', 'Valérie', 'responsable_activite', '8cb2237d0679ca88db6464eac60da96345513964');

-- --------------------------------------------------------

--
-- Structure de la table `role`
--

CREATE TABLE `role` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `role_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `activite`
--
ALTER TABLE `activite`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `inscription`
--
ALTER TABLE `inscription`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participant_id` (`participant_id`),
  ADD KEY `activite_id` (`activite_id`);

--
-- Index pour la table `participant`
--
ALTER TABLE `participant`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `participation`
--
ALTER TABLE `participation`
  ADD PRIMARY KEY (`id`),
  ADD KEY `participant_id` (`participant_id`),
  ADD KEY `activite_id` (`activite_id`);

--
-- Index pour la table `responsable`
--
ALTER TABLE `responsable`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `role`
--
ALTER TABLE `role`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `activite`
--
ALTER TABLE `activite`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `inscription`
--
ALTER TABLE `inscription`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT pour la table `participant`
--
ALTER TABLE `participant`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `participation`
--
ALTER TABLE `participation`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `responsable`
--
ALTER TABLE `responsable`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT pour la table `role`
--
ALTER TABLE `role`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `inscription`
--
ALTER TABLE `inscription`
  ADD CONSTRAINT `inscription_ibfk_1` FOREIGN KEY (`participant_id`) REFERENCES `participant` (`id`),
  ADD CONSTRAINT `inscription_ibfk_2` FOREIGN KEY (`activite_id`) REFERENCES `activite` (`id`);

--
-- Contraintes pour la table `participation`
--
ALTER TABLE `participation`
  ADD CONSTRAINT `participation_ibfk_1` FOREIGN KEY (`participant_id`) REFERENCES `participant` (`id`),
  ADD CONSTRAINT `participation_ibfk_2` FOREIGN KEY (`activite_id`) REFERENCES `activite` (`id`);

--
-- Contraintes pour la table `role`
--
ALTER TABLE `role`
  ADD CONSTRAINT `role_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `participant` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
