-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Hôte : 127.0.0.1
-- Généré le : ven. 05 avr. 2024 à 09:26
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
-- Base de données : `bojob`
--

-- --------------------------------------------------------

--
-- Structure de la table `candidature`
--

CREATE TABLE `candidature` (
  `ID_candidature` int(11) NOT NULL,
  `CV` text DEFAULT NULL,
  `lettre_motivation` text DEFAULT NULL,
  `date_candidature` date DEFAULT NULL,
  `etat` int(11) DEFAULT NULL,
  `ID_stage` int(11) NOT NULL,
  `ID_utilisateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `candidature`
--

INSERT INTO `candidature` (`ID_candidature`, `CV`, `lettre_motivation`, `date_candidature`, `etat`, `ID_stage`, `ID_utilisateur`) VALUES
(1, 'CV_JohnDoe.pdf', 'Lettre_Motivation_JohnDoe.pdf', '2022-05-15', 0, 1, 1),
(2, 'CV_JaneSmith.pdf', 'Lettre_Motivation_JaneSmith.pdf', '2022-06-01', 1, 2, 2),
(3, 'CV_TechGuru.pdf', 'Lettre_Motivation_TechGuru.pdf', '2022-07-01', 3, 2, 3),
(5, 'CV_OliviaWhite.pdf', 'Lettre_Motivation_OliviaWhite.pdf', '2022-09-01', 1, 5, 5),
(6, 'CV_SamJohnson.pdf', 'Lettre_Motivation_SamJohnson.pdf', '2022-10-01', 2, 6, 6),
(7, 'CV_EmmaGreenwood.pdf', 'Lettre_Motivation_EmmaGreenwood.pdf', '2022-11-15', 0, 7, 7),
(8, 'CV_RobertHarrison.pdf', 'Lettre_Motivation_RobertHarrison.pdf', '2023-01-01', 1, 8, 8),
(9, 'CV_AliceJohnson.pdf', 'Lettre_Motivation_AliceJohnson.pdf', '2023-02-01', 2, 9, 9),
(10, 'CV_CharlieBaker.pdf', 'Lettre_Motivation_CharlieBaker.pdf', '2023-03-15', 0, 10, 10),
(11, 'CV_test.pdf', '', NULL, 0, 8, 1),
(12, 'CV_test.pdf', '', NULL, 0, 8, 1),
(13, 'CV_test.pdf', '', NULL, 0, 8, 1);

-- --------------------------------------------------------

--
-- Structure de la table `competence`
--

CREATE TABLE `competence` (
  `ID_competence` int(11) NOT NULL,
  `competence` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `competence`
--

INSERT INTO `competence` (`ID_competence`, `competence`) VALUES
(1, 'Développement Web'),
(2, 'Analyse Financière'),
(3, 'Gestion de Projet'),
(4, 'Conception Mécanique'),
(5, 'Programmation Mobile'),
(6, 'Écologie et Environnement'),
(7, 'Ressources Humaines'),
(8, 'Intelligence Artificielle'),
(9, 'Cuisine Culinaire'),
(10, 'Service Client');

-- --------------------------------------------------------

--
-- Structure de la table `demande`
--

CREATE TABLE `demande` (
  `ID_stage` int(11) NOT NULL,
  `ID_competence` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `demande`
--

INSERT INTO `demande` (`ID_stage`, `ID_competence`) VALUES
(1, 1),
(2, 2),
(2, 9),
(3, 3),
(4, 1),
(4, 4),
(5, 8),
(6, 9),
(7, 10),
(8, 6),
(9, 7),
(10, 1),
(10, 5);

-- --------------------------------------------------------

--
-- Structure de la table `entreprise`
--

CREATE TABLE `entreprise` (
  `ID_entreprise` int(11) NOT NULL,
  `nom_entreprise` varchar(50) DEFAULT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `Web` varchar(50) DEFAULT NULL,
  `nb_collab` int(11) DEFAULT NULL,
  `date_creation` date DEFAULT NULL,
  `age_moyen` decimal(15,2) DEFAULT NULL,
  `CA` decimal(15,2) DEFAULT NULL,
  `etat` int(11) DEFAULT NULL,
  `description_` varchar(200) DEFAULT NULL,
  `chemin_logo` varchar(1000) DEFAULT NULL,
  `chemin_banniere` varchar(1000) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `entreprise`
--

INSERT INTO `entreprise` (`ID_entreprise`, `nom_entreprise`, `mail`, `Web`, `nb_collab`, `date_creation`, `age_moyen`, `CA`, `etat`, `description_`, `chemin_logo`, `chemin_banniere`) VALUES
(1, 'Acme Corp', 'acme@mail.com', 'www.acmecorp.com', 200, '0000-00-00', 35.20, 5000000.00, 1, 'Une entreprise innovante dans le domaine de la technologie.', 'https://ih1.redbubble.net/image.4682657530.4264/st,small,507x507-pad,600x600,f8f8f8.jpg', 'https://media.wired.com/photos/59327085a312645844994df3/191:100/w_1280,c_limit/ACME-Logo.png'),
(2, 'Finance Pro', 'financepro@mail.com', 'www.financepro.com', 120, '2010-05-20', 28.70, 3000000.00, 1, 'Une entreprise leader dans le secteur financier.', 'https://financepro.co.il/wp-content/uploads/2020/12/Finance-logo-1-1.png', 'https://img.squadhelp.com/story_images/visual_images/1698035052-FinancePro.png?class=show'),
(3, 'Eco Green Solutions', 'ecogreen@mail.com', 'www.ecogreensolutions.com', 50, '2015-08-12', 22.50, 800000.00, 1, 'Spécialisée dans les solutions écologiques et durables.', 'https://images-platform.99static.com/HOqllVnsYLFQyKC74CqwPTVVLK4=/500x500/top/smart/99designs-contests-attachments/12/12534/attachment_12534178', 'https://calevip.org/sites/default/files/2020-01/ECO%20Green%20Solutions_%20Logo.jpg'),
(4, 'Global Motors', 'globalmotors@mail.com', 'www.globalmotors.com', 300, '1995-03-03', 40.00, 10000000.00, 1, 'Fabricant mondial de véhicules de haute qualité.', NULL, NULL),
(5, 'Health Innovations', 'healthinnovations@mail.com', 'www.healthinnovations.com', 150, '2008-12-08', 32.10, 4000000.00, 1, 'Pionnier dans les technologies médicales avancées.', NULL, NULL),
(6, 'Tech Solutions Co.', 'techsolutions@mail.com', 'www.techsolutions.com', 80, '2013-09-25', 27.80, 2500000.00, 1, 'Fournisseur de solutions technologiques pour les entreprises.', NULL, NULL),
(7, 'Green Energy Ltd.', 'greenenergy@mail.com', 'www.greenenergy.com', 120, '2005-06-14', 30.50, 3500000.00, 1, 'Leader dans la production d énergie renouvelable.', NULL, NULL),
(8, 'InnoTech Labs', 'innotech@mail.com', 'www.innotechlabs.com', 40, '2018-03-02', 25.30, 1200000.00, 1, 'Centre de recherche et développement pour l innovation technologique.', NULL, NULL),
(9, 'Food Delights', 'fooddelights@mail.com', 'www.fooddelights.com', 69, '0000-00-00', 32.90, 1800000.00, 1, 'Cuisine de qualité supérieure avec des ingrédients locaux.', NULL, NULL),
(10, 'Sky High Airlines', 'skyhigh@mail.com', 'www.skyhighairlines.com', 200, '2007-07-07', 37.60, 6000000.00, 1, 'Compagnie aérienne offrant des vols internationaux.', NULL, NULL);

-- --------------------------------------------------------

--
-- Structure de la table `evaluation`
--

CREATE TABLE `evaluation` (
  `ID_evaluation` int(11) NOT NULL,
  `note` decimal(15,2) DEFAULT NULL,
  `ID_entreprise` int(11) NOT NULL,
  `ID_utilisateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `evaluation`
--

INSERT INTO `evaluation` (`ID_evaluation`, `note`, `ID_entreprise`, `ID_utilisateur`) VALUES
(1, 4.00, 1, 10),
(2, 2.50, 2, 9),
(3, 3.50, 3, 8),
(4, 4.50, 4, 7),
(5, 5.00, 5, 6),
(6, 4.00, 6, 5),
(8, 2.00, 8, 3),
(9, 0.00, 9, 2),
(10, 3.00, 10, 1);

-- --------------------------------------------------------

--
-- Structure de la table `favori`
--

CREATE TABLE `favori` (
  `ID_favori` int(11) NOT NULL,
  `ID_stage` int(11) NOT NULL,
  `ID_utilisateur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `favori`
--

INSERT INTO `favori` (`ID_favori`, `ID_stage`, `ID_utilisateur`) VALUES
(1, 1, 1),
(2, 2, 2),
(3, 3, 3),
(5, 5, 5),
(6, 6, 6),
(7, 7, 7),
(8, 8, 8),
(9, 9, 9),
(10, 10, 2),
(11, 4, 3),
(12, 6, 8);

-- --------------------------------------------------------

--
-- Structure de la table `gere`
--

CREATE TABLE `gere` (
  `ID_utilisateur` int(11) NOT NULL,
  `ID_promo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `gere`
--

INSERT INTO `gere` (`ID_utilisateur`, `ID_promo`) VALUES
(2, 1),
(3, 2),
(5, 3),
(6, 4),
(9, 5),
(11, 1),
(12, 2),
(14, 3),
(17, 4),
(18, 5);

-- --------------------------------------------------------

--
-- Structure de la table `lieu`
--

CREATE TABLE `lieu` (
  `ID_ville` int(11) NOT NULL,
  `ID_stage` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `lieu`
--

INSERT INTO `lieu` (`ID_ville`, `ID_stage`) VALUES
(1, 6),
(1, 7),
(3, 5),
(4, 8),
(9, 9),
(13, 1),
(13, 2),
(14, 1),
(15, 3),
(21, 8),
(25, 4),
(28, 10),
(30, 10);

-- --------------------------------------------------------

--
-- Structure de la table `localise`
--

CREATE TABLE `localise` (
  `ID_entreprise` int(11) NOT NULL,
  `ID_ville` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `localise`
--

INSERT INTO `localise` (`ID_entreprise`, `ID_ville`) VALUES
(1, 1),
(2, 2),
(3, 17),
(4, 12),
(5, 29),
(6, 5),
(7, 10),
(8, 22),
(9, 1),
(10, 6);

-- --------------------------------------------------------

--
-- Structure de la table `offre_stage`
--

CREATE TABLE `offre_stage` (
  `ID_stage` int(11) NOT NULL,
  `nom_stage` varchar(50) DEFAULT NULL,
  `place_etudiant` int(11) DEFAULT NULL,
  `date_debut` date DEFAULT NULL,
  `date_fin` date DEFAULT NULL,
  `salaire` decimal(15,2) DEFAULT NULL,
  `description_` varchar(200) DEFAULT NULL,
  `cehmin_banniere` varchar(100) DEFAULT NULL,
  `ID_entreprise` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `offre_stage`
--

INSERT INTO `offre_stage` (`ID_stage`, `nom_stage`, `place_etudiant`, `date_debut`, `date_fin`, `salaire`, `description_`, `cehmin_banniere`, `ID_entreprise`) VALUES
(1, 'Développeur Web', 1, '2022-03-01', '2022-08-01', 2000.00, 'Opportunité de stage pour développer des applications web.', 'banniere_stage_devweb.png', 1),
(2, 'Analyste Financier', 2, '2022-04-15', '2022-09-15', 2500.00, 'Stage en analyse financière pour les étudiants en finance.', 'banniere_stage_analyste.png', 2),
(3, 'Ingénieur en Environnement', 1, '2022-05-01', '2022-10-01', 1800.00, 'Opportunité de stage pour travailler sur des projets environnementaux.', 'banniere_stage_environnement.png', 3),
(4, 'Responsable des Ressources Humaines', 1, '2022-06-01', '2022-11-01', 2200.00, 'Stage en gestion des ressources humaines pour les futurs professionnels.', 'banniere_stage_rrh.png', 4),
(5, 'Concepteur de Véhicules', 2, '2022-07-01', '2023-01-01', 2800.00, 'Stage de conception de véhicules pour les passionnés d automobile.', 'banniere_stage_concepteur.png', 5),
(6, 'Développeur d Applications Mobiles', 1, '2022-08-01', '2023-02-01', 2100.00, 'Opportunité de stage pour développer des applications mobiles innovantes.', 'banniere_stage_devmobile.png', 6),
(7, 'Ingénieur en Énergie Renouvelable', 2, '2022-09-01', '2023-03-01', 2400.00, 'Stage axé sur les technologies d énergie renouvelable et le développement durable.', 'banniere_stage_energie.png', 7),
(8, 'Chercheur en Intelligence Artificielle', 1, '2022-10-01', '2023-04-01', 2600.00, 'Stage de recherche en intelligence artificielle pour les esprits innovants.', 'banniere_stage_ai.png', 8),
(9, 'Chef de Cuisine', 1, '2022-11-01', '2023-05-01', 1900.00, 'Stage dans une cuisine professionnelle pour les passionnés de gastronomie.', 'banniere_stage_chefcuisine.png', 9),
(10, 'Agent de Bord', 2, '2023-01-01', '2023-06-01', 2300.00, 'Stage pour découvrir les aspects opérationnels du secteur de l aviation.', 'banniere_stage_agentbord.png', 10);

-- --------------------------------------------------------

--
-- Structure de la table `possede`
--

CREATE TABLE `possede` (
  `ID_entreprise` int(11) NOT NULL,
  `ID_secteur` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `possede`
--

INSERT INTO `possede` (`ID_entreprise`, `ID_secteur`) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5),
(6, 6),
(7, 7),
(8, 8),
(9, 3),
(10, 1);

-- --------------------------------------------------------

--
-- Structure de la table `prend`
--

CREATE TABLE `prend` (
  `ID_stage` int(11) NOT NULL,
  `ID_promo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `prend`
--

INSERT INTO `prend` (`ID_stage`, `ID_promo`) VALUES
(1, 1),
(2, 2),
(2, 3),
(3, 4),
(4, 5),
(5, 2),
(5, 3),
(6, 4),
(7, 1),
(7, 5),
(8, 1),
(9, 5),
(10, 4);

-- --------------------------------------------------------

--
-- Structure de la table `promo`
--

CREATE TABLE `promo` (
  `ID_promo` int(11) NOT NULL,
  `promo` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `promo`
--

INSERT INTO `promo` (`ID_promo`, `promo`) VALUES
(1, 'A1 informatique'),
(2, 'A2 informatique'),
(3, 'A1 BTP'),
(4, 'A2 BTP'),
(5, 'A3 BTP');

-- --------------------------------------------------------

--
-- Structure de la table `secteur`
--

CREATE TABLE `secteur` (
  `ID_secteur` int(11) NOT NULL,
  `activite` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `secteur`
--

INSERT INTO `secteur` (`ID_secteur`, `activite`) VALUES
(1, 'Technologie'),
(2, 'Finance'),
(3, 'Cuisine'),
(4, 'Energie'),
(5, 'Mécanique'),
(6, 'Environnement'),
(7, 'Management'),
(8, 'Intelligence artificielle');

-- --------------------------------------------------------

--
-- Structure de la table `situe`
--

CREATE TABLE `situe` (
  `ID_ville` int(11) NOT NULL,
  `ID_promo` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `situe`
--

INSERT INTO `situe` (`ID_ville`, `ID_promo`) VALUES
(1, 1),
(2, 2),
(14, 3),
(22, 4),
(23, 5);

-- --------------------------------------------------------

--
-- Structure de la table `utilisateur`
--

CREATE TABLE `utilisateur` (
  `ID_utilisateur` int(11) NOT NULL,
  `login_` varchar(50) DEFAULT NULL,
  `Mot_de_passe` varchar(50) DEFAULT NULL,
  `prenom` varchar(50) DEFAULT NULL,
  `nom` varchar(50) DEFAULT NULL,
  `mail` varchar(50) DEFAULT NULL,
  `description_` varchar(200) DEFAULT NULL,
  `chemin_img` varchar(100) DEFAULT NULL,
  `type_utilisateur` int(11) DEFAULT NULL,
  `ID_promo` int(11) DEFAULT NULL,
  `age` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `utilisateur`
--

INSERT INTO `utilisateur` (`ID_utilisateur`, `login_`, `Mot_de_passe`, `prenom`, `nom`, `mail`, `description_`, `chemin_img`, `type_utilisateur`, `ID_promo`, `age`) VALUES
(1, 'john_doe', 'undefined', 'Doe', 'John', 'john.doe@mail.com', 'JOHN DOE', 'random', 0, 2, 25),
(2, 'jane_smith', 'pass123', 'Jane', 'Smith', 'jane.smith@mail.com', 'Étudiante en finance avec une passion pour l analyse des marchés.', 'jane_img.png', 1, NULL, 6),
(3, 'tech_guru', 'techpass', 'Tech', 'Guru', 'tech.guru@mail.com', 'Expert en technologies émergentes et innovation.', 'tech_img.png', 2, NULL, 753),
(5, 'finance_whiz', 'finance456', 'Olivia', 'White', 'olivia.white@mail.com', 'Spécialiste en finance d entreprise et analyse financière.', 'olivia_img.png', 1, NULL, 52),
(6, 'dev_ninja', 'ninjaPass', 'Sam', 'Johnson', 'sam.johnson@mail.com', 'Développeur passionné avec une expertise dans divers langages de programmation.', 'sam_img.png', 2, NULL, 64),
(7, 'eco_enthusiast', 'ecoPass', 'Emma', 'Greenwood', 'emma.greenwood@mail.com', 'Adoratrice de la nature et des pratiques écologiques.', 'emma_img.png', 0, 3, 78),
(8, 'hr_expert', 'hr567', 'Robert', 'Harrison', 'robert.harrison@mail.com', 'Professionnel des ressources humaines avec une expérience approfondie.', 'robert_img.png', 0, 4, NULL),
(9, 'ai_researcher', 'aiResearch123', 'Alice', 'Johnson', 'alice.johnson@mail.com', 'Chercheuse en intelligence artificielle avec un intérêt pour l éthique dans l IA.', 'alice_img.png', 2, NULL, NULL),
(10, 'culinary_artist', 'foodiePass', 'Charlie', 'Baker', 'charlie.baker@mail.com', 'Chef culinaire créatif passionné par l innovation gastronomique.', 'charlie_img.png', 0, 5, NULL),
(11, 'aviation_enthusiast', 'flyHigh', 'Pilot', 'Skyler', 'pilot.skyler@mail.com', 'Amateur d aviation rêvant de voler dans les cieux.', 'skyler_img.png', 1, NULL, NULL),
(12, 'lisa_anderson', 'passLisa', 'Lisa', 'Anderson', 'lisa.anderson@mail.com', 'Étudiante en sciences informatiques passionnée par l apprentissage automatique.', 'lisa_img.png', 2, NULL, NULL),
(13, 'mark_innovator', 'innovate123', 'Mark', 'Innovator', 'mark.innovator@mail.com', 'Entrepreneur innovant dans le domaine des technologies émergentes.', 'mark_img.png', 0, 1, NULL),
(14, 'eco_warrior', 'ecoWarrior22', 'Eva', 'Williams', 'eva.williams@mail.com', 'Défenseur de l environnement engagé dans des actions pour un monde plus vert.', 'eva_img.png', 1, NULL, NULL),
(15, 'finance_expert', 'financeExpert', 'Frank', 'Robinson', 'frank.robinson@mail.com', 'Expert en gestion financière et stratégies d investissement.', 'frank_img.png', 0, 2, NULL),
(16, 'dev_prodigy', 'codeMaster', 'Lucas', 'Parker', 'lucas.parker@mail.com', 'Prodige du développement logiciel depuis un jeune âge.', 'lucas_img.png', 0, 3, NULL),
(17, 'healthcare_innovator', 'healthInnovate', 'Hannah', 'Taylor', 'hannah.taylor@mail.com', 'Innovatrice dans le domaine des technologies de la santé.', 'hannah_img.png', 1, NULL, NULL),
(18, 'marketing_maven', 'maven456', 'Mia', 'Miller', 'mia.miller@mail.com', 'Experte en stratégies marketing créatives et efficaces.', 'mia_img.png', 2, NULL, NULL),
(19, 'cyber_security_pro', 'secureTech', 'Connor', 'Barnes', 'connor.barnes@mail.com', 'Professionnel de la sécurité informatique avec une expertise en cyberdéfense.', 'connor_img.png', 0, 4, NULL),
(20, 'creative_designer', 'designGenius', 'Grace', 'Cooper', 'grace.cooper@mail.com', 'Designer créatif avec une passion pour l innovation visuelle', 'grace_img.png', 0, 5, NULL),
(21, 'admin', 'admin', 'admin', 'admin', 'admin@admin.fr', 'admin', NULL, 2, NULL, NULL),
(22, 'random ta capte', 'test', 'test', 'test', 'test', 'test', 'test', 0, 2, 15),
(24, 'random ta capte', 'undefined', 'd', 'd', 'd@jeej.fr', 'd', 'random', 0, 2, 2);

-- --------------------------------------------------------

--
-- Structure de la table `ville`
--

CREATE TABLE `ville` (
  `ID_ville` int(11) NOT NULL,
  `nom_ville` varchar(50) DEFAULT NULL,
  `adresse` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Déchargement des données de la table `ville`
--

INSERT INTO `ville` (`ID_ville`, `nom_ville`, `adresse`) VALUES
(1, 'Paris', '1 Rue de la Ville'),
(2, 'Marseille', '2 Avenue de la Mer'),
(3, 'Lyon', '3 Place du Centre'),
(4, 'Toulouse', '4 Rue de la Libération'),
(5, 'Nice', '5 Boulevard des Fleurs'),
(6, 'Nantes', '6 Avenue de la Loire'),
(7, 'Strasbourg', '7 Rue de la Cathédrale'),
(8, 'Montpellier', '8 Place de la Comédie'),
(9, 'Bordeaux', '9 Rue du Vin'),
(10, 'Lille', '10 Boulevard de la République'),
(11, 'Rennes', '11 Place du Parlement'),
(12, 'Reims', '12 Rue des Vins'),
(13, 'Le Havre', '13 Quai de la Mer'),
(14, 'Saint-Étienne', '14 Rue des Montagnes'),
(15, 'Toulon', '15 Avenue des Plages'),
(16, 'Grenoble', '16 Place de la Libération'),
(17, 'Dijon', '17 Rue de la Moutarde'),
(18, 'Nîmes', '18 Avenue de l Arenas'),
(19, 'Angers', '19 Rue du Château'),
(20, 'Villeurbanne', '20 Boulevard des Étudiants'),
(21, 'Le Mans', '21 Place de la Course'),
(22, 'Aix-en-Provence', '22 Cours Mirabeau'),
(23, 'Brest', '23 Quai de la Liberté'),
(24, 'Limoges', '24 Rue des Arts'),
(25, 'Amiens', '25 Place Notre-Dame'),
(26, 'Perpignan', '26 Avenue des Palmiers'),
(27, 'Metz', '27 Rue de la Moselle'),
(28, 'Besançon', '28 Place du Marché'),
(29, 'Orléans', '29 Rue de la République'),
(30, 'Mulhouse', '30 Avenue des Tissus');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `candidature`
--
ALTER TABLE `candidature`
  ADD PRIMARY KEY (`ID_candidature`),
  ADD KEY `ID_stage` (`ID_stage`),
  ADD KEY `ID_utilisateur` (`ID_utilisateur`);

--
-- Index pour la table `competence`
--
ALTER TABLE `competence`
  ADD PRIMARY KEY (`ID_competence`);

--
-- Index pour la table `demande`
--
ALTER TABLE `demande`
  ADD PRIMARY KEY (`ID_stage`,`ID_competence`),
  ADD KEY `ID_competence` (`ID_competence`);

--
-- Index pour la table `entreprise`
--
ALTER TABLE `entreprise`
  ADD PRIMARY KEY (`ID_entreprise`);

--
-- Index pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD PRIMARY KEY (`ID_evaluation`),
  ADD KEY `ID_entreprise` (`ID_entreprise`),
  ADD KEY `ID_utilisateur` (`ID_utilisateur`);

--
-- Index pour la table `favori`
--
ALTER TABLE `favori`
  ADD PRIMARY KEY (`ID_favori`),
  ADD KEY `ID_stage` (`ID_stage`),
  ADD KEY `ID_utilisateur` (`ID_utilisateur`);

--
-- Index pour la table `gere`
--
ALTER TABLE `gere`
  ADD PRIMARY KEY (`ID_utilisateur`,`ID_promo`),
  ADD KEY `ID_promo` (`ID_promo`);

--
-- Index pour la table `lieu`
--
ALTER TABLE `lieu`
  ADD PRIMARY KEY (`ID_ville`,`ID_stage`),
  ADD KEY `ID_stage` (`ID_stage`);

--
-- Index pour la table `localise`
--
ALTER TABLE `localise`
  ADD PRIMARY KEY (`ID_entreprise`,`ID_ville`),
  ADD KEY `ID_ville` (`ID_ville`);

--
-- Index pour la table `offre_stage`
--
ALTER TABLE `offre_stage`
  ADD PRIMARY KEY (`ID_stage`),
  ADD KEY `ID_entreprise` (`ID_entreprise`);

--
-- Index pour la table `possede`
--
ALTER TABLE `possede`
  ADD PRIMARY KEY (`ID_entreprise`,`ID_secteur`),
  ADD KEY `ID_secteur` (`ID_secteur`);

--
-- Index pour la table `prend`
--
ALTER TABLE `prend`
  ADD PRIMARY KEY (`ID_stage`,`ID_promo`),
  ADD KEY `ID_competence` (`ID_promo`);

--
-- Index pour la table `promo`
--
ALTER TABLE `promo`
  ADD PRIMARY KEY (`ID_promo`);

--
-- Index pour la table `secteur`
--
ALTER TABLE `secteur`
  ADD PRIMARY KEY (`ID_secteur`);

--
-- Index pour la table `situe`
--
ALTER TABLE `situe`
  ADD PRIMARY KEY (`ID_ville`,`ID_promo`),
  ADD KEY `ID_promo` (`ID_promo`);

--
-- Index pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD PRIMARY KEY (`ID_utilisateur`),
  ADD KEY `ID_promo` (`ID_promo`);

--
-- Index pour la table `ville`
--
ALTER TABLE `ville`
  ADD PRIMARY KEY (`ID_ville`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `candidature`
--
ALTER TABLE `candidature`
  MODIFY `ID_candidature` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `competence`
--
ALTER TABLE `competence`
  MODIFY `ID_competence` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `demande`
--
ALTER TABLE `demande`
  MODIFY `ID_stage` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `entreprise`
--
ALTER TABLE `entreprise`
  MODIFY `ID_entreprise` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `evaluation`
--
ALTER TABLE `evaluation`
  MODIFY `ID_evaluation` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT pour la table `favori`
--
ALTER TABLE `favori`
  MODIFY `ID_favori` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT pour la table `offre_stage`
--
ALTER TABLE `offre_stage`
  MODIFY `ID_stage` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT pour la table `promo`
--
ALTER TABLE `promo`
  MODIFY `ID_promo` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT pour la table `secteur`
--
ALTER TABLE `secteur`
  MODIFY `ID_secteur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  MODIFY `ID_utilisateur` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT pour la table `ville`
--
ALTER TABLE `ville`
  MODIFY `ID_ville` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `candidature`
--
ALTER TABLE `candidature`
  ADD CONSTRAINT `candidature_ibfk_1` FOREIGN KEY (`ID_stage`) REFERENCES `offre_stage` (`ID_stage`) ON DELETE CASCADE,
  ADD CONSTRAINT `candidature_ibfk_2` FOREIGN KEY (`ID_utilisateur`) REFERENCES `utilisateur` (`ID_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `demande`
--
ALTER TABLE `demande`
  ADD CONSTRAINT `demande_ibfk_1` FOREIGN KEY (`ID_stage`) REFERENCES `offre_stage` (`ID_stage`) ON DELETE CASCADE,
  ADD CONSTRAINT `demande_ibfk_2` FOREIGN KEY (`ID_competence`) REFERENCES `competence` (`ID_competence`) ON DELETE CASCADE;

--
-- Contraintes pour la table `evaluation`
--
ALTER TABLE `evaluation`
  ADD CONSTRAINT `evaluation_ibfk_1` FOREIGN KEY (`ID_entreprise`) REFERENCES `entreprise` (`ID_entreprise`) ON DELETE CASCADE,
  ADD CONSTRAINT `evaluation_ibfk_2` FOREIGN KEY (`ID_utilisateur`) REFERENCES `utilisateur` (`ID_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `favori`
--
ALTER TABLE `favori`
  ADD CONSTRAINT `favori_ibfk_1` FOREIGN KEY (`ID_stage`) REFERENCES `offre_stage` (`ID_stage`) ON DELETE CASCADE,
  ADD CONSTRAINT `favori_ibfk_2` FOREIGN KEY (`ID_utilisateur`) REFERENCES `utilisateur` (`ID_utilisateur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `gere`
--
ALTER TABLE `gere`
  ADD CONSTRAINT `gere_ibfk_1` FOREIGN KEY (`ID_utilisateur`) REFERENCES `utilisateur` (`ID_utilisateur`) ON DELETE CASCADE,
  ADD CONSTRAINT `gere_ibfk_2` FOREIGN KEY (`ID_promo`) REFERENCES `promo` (`ID_promo`) ON DELETE CASCADE;

--
-- Contraintes pour la table `lieu`
--
ALTER TABLE `lieu`
  ADD CONSTRAINT `lieu_ibfk_1` FOREIGN KEY (`ID_ville`) REFERENCES `ville` (`ID_ville`) ON DELETE CASCADE,
  ADD CONSTRAINT `lieu_ibfk_2` FOREIGN KEY (`ID_stage`) REFERENCES `offre_stage` (`ID_stage`) ON DELETE CASCADE;

--
-- Contraintes pour la table `localise`
--
ALTER TABLE `localise`
  ADD CONSTRAINT `localise_ibfk_1` FOREIGN KEY (`ID_entreprise`) REFERENCES `entreprise` (`ID_entreprise`) ON DELETE CASCADE,
  ADD CONSTRAINT `localise_ibfk_2` FOREIGN KEY (`ID_ville`) REFERENCES `ville` (`ID_ville`) ON DELETE CASCADE;

--
-- Contraintes pour la table `offre_stage`
--
ALTER TABLE `offre_stage`
  ADD CONSTRAINT `offre_stage_ibfk_1` FOREIGN KEY (`ID_entreprise`) REFERENCES `entreprise` (`ID_entreprise`) ON DELETE CASCADE;

--
-- Contraintes pour la table `possede`
--
ALTER TABLE `possede`
  ADD CONSTRAINT `possede_ibfk_1` FOREIGN KEY (`ID_entreprise`) REFERENCES `entreprise` (`ID_entreprise`) ON DELETE CASCADE,
  ADD CONSTRAINT `possede_ibfk_2` FOREIGN KEY (`ID_secteur`) REFERENCES `secteur` (`ID_secteur`) ON DELETE CASCADE;

--
-- Contraintes pour la table `prend`
--
ALTER TABLE `prend`
  ADD CONSTRAINT `prend_ibfk_1` FOREIGN KEY (`ID_stage`) REFERENCES `offre_stage` (`ID_stage`) ON DELETE CASCADE,
  ADD CONSTRAINT `prend_ibfk_2` FOREIGN KEY (`ID_promo`) REFERENCES `competence` (`ID_competence`) ON DELETE CASCADE;

--
-- Contraintes pour la table `situe`
--
ALTER TABLE `situe`
  ADD CONSTRAINT `situe_ibfk_1` FOREIGN KEY (`ID_ville`) REFERENCES `ville` (`ID_ville`) ON DELETE CASCADE,
  ADD CONSTRAINT `situe_ibfk_2` FOREIGN KEY (`ID_promo`) REFERENCES `promo` (`ID_promo`) ON DELETE CASCADE;

--
-- Contraintes pour la table `utilisateur`
--
ALTER TABLE `utilisateur`
  ADD CONSTRAINT `utilisateur_ibfk_1` FOREIGN KEY (`ID_promo`) REFERENCES `promo` (`ID_promo`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
