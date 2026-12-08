-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Hôte : localhost:3306
-- Généré le : mar. 28 juil. 2026 à 15:16
-- Version du serveur : 8.4.3
-- Version de PHP : 8.3.16

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de données : `sophis_officiel`
--

-- --------------------------------------------------------

--
-- Structure de la table `about_sections`
--

CREATE TABLE `about_sections` (
  `id` bigint UNSIGNED NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `contenu` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ordre` int UNSIGNED NOT NULL DEFAULT '0',
  `statut` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `about_sections`
--

INSERT INTO `about_sections` (`id`, `titre`, `contenu`, `image`, `ordre`, `statut`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Notre histoire', 'SOPHIS Officiel est né d’une conviction simple : un vêtement réussi ne se contente pas d’habiller. Il révèle une allure, raconte une origine et accompagne les moments qui deviennent des souvenirs.', NULL, 1, 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(2, 'Notre vision', 'Faire rayonner une mode africaine libre, précise et profondément actuelle.', NULL, 2, 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `awards`
--

CREATE TABLE `awards` (
  `id` bigint UNSIGNED NOT NULL,
  `titre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `evenement` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `annee` smallint UNSIGNED NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `awards`
--

INSERT INTO `awards` (`id`, `titre`, `evenement`, `annee`, `description`, `image`, `statut`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Vainqueur Zaady’s Fashion Day 2026', 'Zaady’s Fashion Day', 2026, 'Une distinction qui récompense la créativité, la précision et la vision contemporaine de SOPHIS Officiel.', NULL, 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `libelle` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `categories`
--

INSERT INTO `categories` (`id`, `libelle`, `slug`, `statut`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Homme', 'homme', 1, '2026-07-06 18:58:26', '2026-07-06 18:58:26', NULL),
(2, 'Femme', 'femme', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(3, 'Couple', 'couple', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(4, 'Mariage', 'mariage', 0, '2026-07-06 18:58:27', '2026-07-07 09:00:48', NULL),
(5, 'Cérémonie', 'ceremonie', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(6, 'Tenue traditionnelle', 'traditionnelle', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(7, 'Collection spéciale', 'collection-speciale', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `commandes`
--

CREATE TABLE `commandes` (
  `id` bigint UNSIGNED NOT NULL,
  `modeles_id` bigint UNSIGNED DEFAULT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `prenoms` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `categorie` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `taille` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `quantite` int UNSIGNED NOT NULL DEFAULT '1',
  `couleur` varchar(80) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `urgence` tinyint(1) NOT NULL DEFAULT '0',
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'nouvelle',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint UNSIGNED NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `telephone` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sujet` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'non_lu',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_07_06_000001_create_categories_table', 1),
(5, '2026_07_06_000002_create_modeles_table', 1),
(6, '2026_07_06_000003_create_modele_images_table', 1),
(7, '2026_07_06_000004_create_commandes_table', 1),
(8, '2026_07_06_000005_create_contacts_table', 1),
(9, '2026_07_06_000006_create_temoignages_table', 1),
(10, '2026_07_06_000007_create_settings_table', 1),
(11, '2026_07_06_000008_create_about_sections_table', 1),
(12, '2026_07_06_000009_create_awards_table', 1),
(13, '2026_07_06_000010_add_is_admin_to_users_table', 1);

-- --------------------------------------------------------

--
-- Structure de la table `modeles`
--

CREATE TABLE `modeles` (
  `id` bigint UNSIGNED NOT NULL,
  `categories_id` bigint UNSIGNED NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `prix` decimal(12,2) DEFAULT NULL,
  `image_principale` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `delai_confection` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `matieres` text COLLATE utf8mb4_unicode_ci,
  `statut` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `modeles`
--

INSERT INTO `modeles` (`id`, `categories_id`, `nom`, `slug`, `description`, `prix`, `image_principale`, `delai_confection`, `matieres`, `statut`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 7, 'Résonance Urbaine', 'aurea', 'Collection capsule de prêt-à-porter inspirée du mouvement, des lignes et de l’énergie d’Abidjan.', 285000.00, '/images/instagram/resonance-urbaine.webp', '3 à 4 semaines', 'Bazin riche, soie, broderies dorées', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(2, 7, 'Collection Vitraux', 'alliance', 'Une collection graphique et colorée où la géométrie devient une signature de style.', 425000.00, '/images/instagram/vitraux-collection.webp', '4 à 5 semaines', 'Laine froide, coton tissé, passementerie', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(3, 2, 'Pièce maîtresse Vitraux', 'celeste', 'La pièce manifeste de Vitraux, entre couleur, construction géométrique et allure avant-gardiste.', NULL, '/images/instagram/vitraux-piece-maitresse.webp', '6 à 8 semaines', 'Mikado de soie, tulle, perles', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(4, 7, 'La Fin du Monde', 'heritage', 'Une vision éditoriale puissante : quand le ciel s’assombrit, le style s’élève.', 225000.00, '/images/instagram/la-fin-du-monde.jpg', '3 à 4 semaines', 'Laine froide, coton tissé artisanal', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(5, 1, 'Charismatique', 'eclat-abidjan', 'Une silhouette masculine forte et théâtrale, pensée pour imposer sa présence.', 320000.00, '/images/instagram/charismatique.jpg', '4 semaines', 'Bazin, soie sauvage, perles', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(6, 1, 'Pantalon SIM', 'nocturne-26', 'Pièce maîtresse de Résonance Urbaine : volume architectural, denim bleu nuit et détails upcyclés.', NULL, '/images/instagram/pantalon-sim.webp', '5 à 6 semaines', 'Velours, coton tissé, fil métallisé', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `modele_images`
--

CREATE TABLE `modele_images` (
  `id` bigint UNSIGNED NOT NULL,
  `modeles_id` bigint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `statut` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `modele_images`
--

INSERT INTO `modele_images` (`id`, `modeles_id`, `image`, `statut`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 1, '/images/instagram/resonance-urbaine.webp', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(2, 2, '/images/instagram/vitraux-collection.webp', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(3, 3, '/images/instagram/vitraux-piece-maitresse.webp', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(4, 4, '/images/instagram/la-fin-du-monde.jpg', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(5, 5, '/images/instagram/charismatique.jpg', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(6, 6, '/images/instagram/pantalon-sim.webp', 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Structure de la table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('5n6fQuSL37kPKZxg4dFDQMGR8jEPeF8MWFEmOLpY', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI1ZkdhdGplWDJLSEo0YTlYQXp5MkQ5elNUd3N4bzBPSWRGMTNDZ21lIiwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjEsIl9wcmV2aW91cyI6eyJ1cmwiOiJodHRwczpcL1wvc29waGlzLW9mZmljaWVsLnRlc3RcL2FkbWluXC9jYXRlZ29yaWVzIiwicm91dGUiOiJhZG1pbi5jYXRlZ29yaWVzLmluZGV4In0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=', 1783511245),
('MaaO5E80C1NBaspTji0wz08652i7NGVFFVNSz3yb', NULL, '127.0.0.1', 'curl/8.20.0', 'eyJfdG9rZW4iOiJvWGhpNUtuMnNpdFlCN0JUS3pGdHVqRFc3c2tBNEo3R1pGUkpiR1NLIiwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119fQ==', 1783413752),
('qnBPNVjRuojvwLI4xvipvlOGcyhhNuTYAO3D1qxc', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJOWUxxU2hFOTdsWmVDRTJsWkN0WFE3dGZ0d0lDYld1TDZvdkc3eEJoIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9zb3BoaXMtb2ZmaWNpZWwudGVzdFwvY29sbGVjdGlvbnNcL2FsbGlhbmNlIiwicm91dGUiOm51bGx9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX19', 1783511243),
('SO2zzX8jOAh6OOgsPJIFkbmsRwQlBfyegSyiWWIt', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiI5UFV1UzB5cjg3bU5meWJCTTlqelVWbkJWYXk3WVJKdVFUNnpTM1BRIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cL3NvcGhpcy1vZmZpY2llbC50ZXN0XC9hZG1pblwvY2F0ZWdvcmllcyIsInJvdXRlIjoiYWRtaW4uY2F0ZWdvcmllcy5pbmRleCJ9LCJfZmxhc2giOnsib2xkIjpbXSwibmV3IjpbXX0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoxfQ==', 1783414682),
('StJe4a9eWIZ8p4EJGXNttZ5W8RRHNORMGkpYqxHd', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/149.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJTQVphcUFZRXA4VGlMeUVVdmltUU53S0lnUUFCT2h6V2pLbUYyTWdhIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHBzOlwvXC9zb3BoaXMtb2ZmaWNpZWwudGVzdFwvYWRtaW5cL2NhdGVnb3JpZXMiLCJyb3V0ZSI6ImFkbWluLmNhdGVnb3JpZXMuaW5kZXgifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI6MX0=', 1783414849);

-- --------------------------------------------------------

--
-- Structure de la table `settings`
--

CREATE TABLE `settings` (
  `id` bigint UNSIGNED NOT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `type`, `created_at`, `updated_at`) VALUES
(1, 'site_name', 'SOPHIS Officiel', 'text', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(2, 'slogan', 'L’élégance sur mesure, entre créativité et identité africaine', 'text', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(3, 'short_description', 'Des silhouettes sur mesure où l’héritage africain rencontre l’audace contemporaine.', 'textarea', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(4, 'whatsapp', '2250700000000', 'text', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(5, 'contact_email', 'contact@sophisofficiel.ci', 'email', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(6, 'address', 'Abidjan, Côte d’Ivoire', 'text', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(7, 'instagram', 'https://www.instagram.com/sophisofficiel', 'url', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(8, 'zaady_instagram', 'https://www.instagram.com/zaadyfashionday', 'url', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(9, 'about_text', 'SOPHIS Officiel imagine une mode qui parle avant les mots, entre précision du modélisme, richesse des matières et vision ivoirienne du style.', 'textarea', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(10, 'victory_text', 'Une victoire qui célèbre une vision : faire rayonner le savoir-faire ivoirien avec une mode exigeante, libre et tournée vers demain.', 'textarea', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(11, 'hero_image', '/images/instagram/la-fin-du-monde.jpg', 'image', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(12, 'logo', NULL, 'image', '2026-07-06 18:58:27', '2026-07-06 18:58:27'),
(13, 'favicon', NULL, 'image', '2026-07-06 18:58:27', '2026-07-06 18:58:27');

-- --------------------------------------------------------

--
-- Structure de la table `temoignages`
--

CREATE TABLE `temoignages` (
  `id` bigint UNSIGNED NOT NULL,
  `nom` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fonction` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `photo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `statut` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `temoignages`
--

INSERT INTO `temoignages` (`id`, `nom`, `fonction`, `message`, `photo`, `statut`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Aïcha K.', 'Mariée, Abidjan', 'Une écoute rare et une coupe qui tombe parfaitement. Je me suis sentie unique du premier essayage au grand jour.', NULL, 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL),
(2, 'Yann M.', 'Entrepreneur', 'SOPHIS a transformé mon idée en une tenue forte, précise, qui me ressemble vraiment.', NULL, 1, '2026-07-06 18:58:27', '2026-07-06 18:58:27', NULL);

-- --------------------------------------------------------

--
-- Structure de la table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_admin` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Déchargement des données de la table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `is_admin`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Administrateur SOPHIS', 'admin@sophisofficiel.com', '2026-07-06 18:58:27', '$2y$12$Y1M7.48Y1fEt.VhfUZbp5evikZJgSHYyd46ZKSk5vV1wdUgkihIg2', 1, 'DmYOIi1oGoa22wv4Y1K64jUhaqFGKVCj8S1bYbAHTOurbRQcg6WC9TCEIO2q', '2026-07-06 18:58:27', '2026-07-06 18:58:27');

--
-- Index pour les tables déchargées
--

--
-- Index pour la table `about_sections`
--
ALTER TABLE `about_sections`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `awards`
--
ALTER TABLE `awards`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Index pour la table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Index pour la table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Index pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `commandes_modeles_id_foreign` (`modeles_id`);

--
-- Index pour la table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Index pour la table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Index pour la table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `modeles`
--
ALTER TABLE `modeles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `modeles_slug_unique` (`slug`),
  ADD KEY `modeles_categories_id_foreign` (`categories_id`);

--
-- Index pour la table `modele_images`
--
ALTER TABLE `modele_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `modele_images_modeles_id_foreign` (`modeles_id`);

--
-- Index pour la table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Index pour la table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Index pour la table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `settings_key_unique` (`key`);

--
-- Index pour la table `temoignages`
--
ALTER TABLE `temoignages`
  ADD PRIMARY KEY (`id`);

--
-- Index pour la table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT pour les tables déchargées
--

--
-- AUTO_INCREMENT pour la table `about_sections`
--
ALTER TABLE `about_sections`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `awards`
--
ALTER TABLE `awards`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT pour la table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT pour la table `commandes`
--
ALTER TABLE `commandes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT pour la table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `modeles`
--
ALTER TABLE `modeles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `modele_images`
--
ALTER TABLE `modele_images`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT pour la table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT pour la table `temoignages`
--
ALTER TABLE `temoignages`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT pour la table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Contraintes pour les tables déchargées
--

--
-- Contraintes pour la table `commandes`
--
ALTER TABLE `commandes`
  ADD CONSTRAINT `commandes_modeles_id_foreign` FOREIGN KEY (`modeles_id`) REFERENCES `modeles` (`id`) ON DELETE SET NULL;

--
-- Contraintes pour la table `modeles`
--
ALTER TABLE `modeles`
  ADD CONSTRAINT `modeles_categories_id_foreign` FOREIGN KEY (`categories_id`) REFERENCES `categories` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Contraintes pour la table `modele_images`
--
ALTER TABLE `modele_images`
  ADD CONSTRAINT `modele_images_modeles_id_foreign` FOREIGN KEY (`modeles_id`) REFERENCES `modeles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
