-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1:3306
-- Généré le : mar. 12 nov. 2024 à 20:49
-- Version du serveur : 8.2.0
-- Version de PHP : 8.2.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `base2`
--

-- --------------------------------------------------------

--
-- Structure de la table `administrateurs`
--

DROP TABLE IF EXISTS `administrateurs`;
CREATE TABLE IF NOT EXISTS `administrateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_inscription` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role_id` int DEFAULT '2',
  PRIMARY KEY (`id`),
  KEY `fk_role` (`role_id`)
) ENGINE=MyISAM AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


-- --------------------------------------------------------

--
-- Structure de la table `avis_clients`
--

DROP TABLE IF EXISTS `avis_clients`;
CREATE TABLE IF NOT EXISTS `avis_clients` (
  `id` int NOT NULL AUTO_INCREMENT,
  `produit_id` int DEFAULT NULL,
  `utilisateur_id` int DEFAULT NULL,
  `note` int DEFAULT NULL,
  `commentaire` text,
  `date_avis` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `produit_id` (`produit_id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

DROP TABLE IF EXISTS `categories`;
CREATE TABLE IF NOT EXISTS `categories` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `nom`) VALUES
(1, 'Soins du Visage'),
(2, 'Produits Capillaires'),
(3, 'Maquillage'),
(4, 'Parfums'),
(5, 'Soins du Corps'),
(6, 'Soins des Ongles');

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

DROP TABLE IF EXISTS `commandes`;
CREATE TABLE IF NOT EXISTS `commandes` (
  `id` int NOT NULL AUTO_INCREMENT,
  `utilisateur_id` int DEFAULT NULL,
  `date_commande` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `statut` enum('en attente','traitee','expediee','livree','annulee') DEFAULT 'en attente',
  PRIMARY KEY (`id`),
  KEY `utilisateur_id` (`utilisateur_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `details_commande`
--

DROP TABLE IF EXISTS `details_commande`;
CREATE TABLE IF NOT EXISTS `details_commande` (
  `id` int NOT NULL AUTO_INCREMENT,
  `commande_id` int DEFAULT NULL,
  `produit_id` int DEFAULT NULL,
  `quantite` int DEFAULT NULL,
  `prix_unitaire` decimal(10,2) DEFAULT NULL,
  `sous_total` decimal(10,2) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `commande_id` (`commande_id`),
  KEY `produit_id` (`produit_id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Structure de la table `messages`
--

DROP TABLE IF EXISTS `messages`;
CREATE TABLE IF NOT EXISTS `messages` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `message` text NOT NULL,
  `date_created` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


-- --------------------------------------------------------

--
-- Structure de la table `poste`
--

DROP TABLE IF EXISTS `poste`;
CREATE TABLE IF NOT EXISTS `poste` (
  `id` int NOT NULL AUTO_INCREMENT,
  `titre` varchar(255) DEFAULT NULL,
  `contenu` text,
  `id_utilisateur` int DEFAULT NULL,
  `id_administrateur` int DEFAULT NULL,
  `date_poste` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `id_utilisateur` (`id_utilisateur`),
  KEY `id_administrateur` (`id_administrateur`)
) ENGINE=MyISAM AUTO_INCREMENT=88 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;


-- --------------------------------------------------------

--
-- Structure de la table `produits`
--

DROP TABLE IF EXISTS `produits`;
CREATE TABLE IF NOT EXISTS `produits` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `description` text,
  `prix` decimal(10,2) NOT NULL,
  `categorie_id` int DEFAULT NULL,
  `image_url` varchar(255) DEFAULT NULL,
  `stock` int DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categorie_id` (`categorie_id`)
) ENGINE=MyISAM AUTO_INCREMENT=46 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `produits`
--

INSERT INTO `produits` (`id`, `nom`, `description`, `prix`, `categorie_id`, `image_url`, `stock`) VALUES
(28, 'Palette de fards à paupières', 'Palette de 12 couleurs pour les yeux', 22.99, 3, 'url_image_palette_fards.jpg', 20),
(6, 'Huile capillaire nourrissante à l\'argan', 'Huile pour nourrir et hydrater les cheveux', 18.99, 1, 'url_image_huile_argan.jpg', 35),
(7, 'Fond de teint liquide SPF 20', 'Fond de teint longue tenue avec protection solaire', 27.99, 3, 'url_image_fond_teint_spf20.jpg', 30),
(10, 'Parfum floral pour femmes', 'Parfum léger et floral pour femmes', 39.99, 4, 'url_image_parfum_floral.jpg', 15),
(12, 'Parfum fruité pour enfants', 'Parfum doux et fruité pour enfants', 29.99, 4, 'url_image_parfum_enfants.jpg', 10),
(13, 'Gel douche hydratant à la noix de coco', 'Gel douche nourrissant et parfumé', 9.99, 5, 'url_image_gel_douche_noix_coco.jpg', 50),
(14, 'Lotion pour le corps à l\'huile d\'amande douce', 'Lotion hydratante et apaisante pour le corps', 14.99, 5, 'url_image_lotion_corps_huile_amande.jpg', 30),
(15, 'Gommage corporel exfoliant au sucre', 'Gommage doux pour une peau lisse et éclatante', 12.99, 5, 'url_image_gommage_corporel.jpg', 35),
(26, 'Crème hydratante visage', 'Crème hydratante pour tous types de peau', 15.99, 1, 'url_image_creme_hydratante.jpg', 25),
(17, 'Kit de soins des cuticules', 'Kit complet pour des cuticules soignées', 10.99, 6, 'url_image_kit_cuticules.jpg', 40),
(18, 'Lime à ongles professionnelle', 'Lime à ongles pour une manucure parfaite', 4.99, 6, 'url_image_lime_ongles.jpg', 80),
(19, 'Masque', 'soins de visage', 15.25, 1, 'image.gpg', NULL),
(27, 'Shampoing revitalisant', 'Shampoing pour cheveux abîmés', 13.49, 2, 'url_image_shampoing_revitalisant.jpg', 40),
(29, 'Déodorant naturel', 'Déodorant sans aluminium', 9.99, 5, 'url_image_deodorant_naturel.jpg', 30),
(30, 'Vernis à ongles rouge vif', 'Vernis à ongles avec finition brillante', 7.49, 6, 'url_image_vernis_rouge.jpg', 50),
(31, 'Crème solaire SPF 50', 'Crème solaire haute protection', 19.99, 1, 'url_image_creme_solaire.jpg', 15),
(32, 'Sérum réparateur cheveux', 'Sérum pour cheveux abîmés', 14.99, 2, 'url_image_serum_cheveux.jpg', 35),
(33, 'Blush rose', 'Blush poudre pour les joues', 12.49, 3, 'url_image_blush_rose.jpg', 25),
(34, 'Gel hydratant corps', 'Gel hydratant pour peau sèche', 11.99, 5, 'url_image_gel_corps.jpg', 40),
(35, 'Huile pour ongles', 'Huile nourrissante pour ongles', 8.99, 6, 'url_image_huile_ongles.jpg', 45),
(36, 'Eau micellaire', 'Eau micellaire pour démaquillage', 10.99, 1, 'url_image_eau_micellaire.jpg', 50),
(37, 'Après-shampoing démêlant', 'Après-shampoing pour cheveux lisses', 12.49, 2, 'url_image_apres_shampoing.jpg', 30),
(38, 'Crayon à lèvres nude', 'Crayon à lèvres longue tenue', 6.99, 3, 'url_image_crayon_levres.jpg', 60),
(39, 'Savon exfoliant', 'Savon avec micro-billes exfoliantes', 7.99, 5, 'url_image_savon_exfoliant.jpg', 50),
(40, 'Lime à ongles en verre', 'Lime à ongles durable en verre', 5.99, 6, 'url_image_lime_verre.jpg', 70),
(41, 'Masque hydratant', 'Masque hydratant pour le visage', 14.99, 1, 'url_image_masque_hydratant.jpg', 20),
(42, 'Spray volumateur cheveux', 'Spray pour volume des cheveux', 13.99, 2, 'url_image_spray_volumateur.jpg', 25),
(43, 'Eyeliner liquide', 'Eyeliner noir intense', 11.49, 3, 'url_image_eyeliner.jpg', 40),
(44, 'Lotion tonique', 'Lotion tonique rafraîchissante', 9.49, 5, 'url_image_lotion_tonique.jpg', 30),
(45, 'Base de vernis', 'Base de vernis pour protection des ongles', 7.49, 6, 'url_image_base_vernis.jpg', 55);

-- --------------------------------------------------------

--
-- Structure de la table `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Déchargement des données de la table `roles`
--

INSERT INTO `roles` (`id`, `nom`) VALUES
(1, 'utilisateur'),
(2, 'administrateur'),
(3, 'utilisateur'),
(4, 'administrateur');

-- --------------------------------------------------------

--
-- Structure de la table `utilisateurs`
--

DROP TABLE IF EXISTS `utilisateurs`;
CREATE TABLE IF NOT EXISTS `utilisateurs` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nom` varchar(255) NOT NULL,
  `prenom` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mot_de_passe` varchar(255) NOT NULL,
  `date_inscription` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `role_id` int DEFAULT '1',
  PRIMARY KEY (`id`),
  KEY `fk_role` (`role_id`)
) ENGINE=MyISAM AUTO_INCREMENT=45 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
