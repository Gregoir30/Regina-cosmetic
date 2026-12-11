-- =============================================================================
-- Migration 001 : création du schéma de la base Regina Cosmetic
-- Moteur InnoDB (transactions + clés étrangères), jeu de caractères utf8mb4.
-- =============================================================================

-- Rôles (1 = utilisateur, 2 = administrateur)
CREATE TABLE roles (
    id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(50)  NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_roles_nom (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Clients
CREATE TABLE utilisateurs (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom              VARCHAR(100) NOT NULL,
    prenom           VARCHAR(100) NOT NULL,
    email            VARCHAR(255) NOT NULL,
    mot_de_passe     VARCHAR(255) NOT NULL COMMENT 'Hash password_hash()',
    date_inscription TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    role_id          INT UNSIGNED NOT NULL DEFAULT 1,
    PRIMARY KEY (id),
    UNIQUE KEY uq_utilisateurs_email (email),
    KEY idx_utilisateurs_role (role_id),
    CONSTRAINT fk_utilisateurs_role FOREIGN KEY (role_id) REFERENCES roles (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Administrateurs
CREATE TABLE administrateurs (
    id               INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom              VARCHAR(100) NOT NULL,
    prenom           VARCHAR(100) NOT NULL,
    email            VARCHAR(255) NOT NULL,
    mot_de_passe     VARCHAR(255) NOT NULL COMMENT 'Hash password_hash()',
    date_inscription TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    role_id          INT UNSIGNED NOT NULL DEFAULT 2,
    PRIMARY KEY (id),
    UNIQUE KEY uq_administrateurs_email (email),
    KEY idx_administrateurs_role (role_id),
    CONSTRAINT fk_administrateurs_role FOREIGN KEY (role_id) REFERENCES roles (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Catégories de produits
CREATE TABLE categories (
    id  INT UNSIGNED NOT NULL AUTO_INCREMENT,
    nom VARCHAR(100) NOT NULL,
    PRIMARY KEY (id),
    UNIQUE KEY uq_categories_nom (nom)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Produits
CREATE TABLE produits (
    id           INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    nom          VARCHAR(255)  NOT NULL,
    description  TEXT          NULL,
    prix         DECIMAL(10,2) NOT NULL,
    categorie_id INT UNSIGNED  NULL,
    image_url    VARCHAR(255)  NULL,
    stock        INT UNSIGNED  NOT NULL DEFAULT 0,
    PRIMARY KEY (id),
    KEY idx_produits_categorie (categorie_id),
    KEY idx_produits_nom (nom),
    CONSTRAINT fk_produits_categorie FOREIGN KEY (categorie_id)
        REFERENCES categories (id) ON DELETE SET NULL,
    CONSTRAINT chk_produits_prix CHECK (prix >= 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Commandes (l'historique est conservé si le client est supprimé)
CREATE TABLE commandes (
    id             INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    utilisateur_id INT UNSIGNED  NULL,
    montant_total  DECIMAL(10,2) NOT NULL DEFAULT 0,
    statut         ENUM('en attente','traitee','expediee','livree','annulee') NOT NULL DEFAULT 'en attente',
    date_commande  TIMESTAMP     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_commandes_utilisateur (utilisateur_id),
    KEY idx_commandes_date (date_commande),
    CONSTRAINT fk_commandes_utilisateur FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateurs (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Lignes de commande (prix figé au moment de l'achat)
CREATE TABLE details_commande (
    id            INT UNSIGNED  NOT NULL AUTO_INCREMENT,
    commande_id   INT UNSIGNED  NOT NULL,
    produit_id    INT UNSIGNED  NULL,
    quantite      INT UNSIGNED  NOT NULL,
    prix_unitaire DECIMAL(10,2) NOT NULL,
    sous_total    DECIMAL(10,2) NOT NULL,
    PRIMARY KEY (id),
    KEY idx_details_commande (commande_id),
    KEY idx_details_produit (produit_id),
    CONSTRAINT fk_details_commande FOREIGN KEY (commande_id)
        REFERENCES commandes (id) ON DELETE CASCADE,
    CONSTRAINT fk_details_produit FOREIGN KEY (produit_id)
        REFERENCES produits (id) ON DELETE SET NULL,
    CONSTRAINT chk_details_quantite CHECK (quantite > 0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Avis clients
CREATE TABLE avis_clients (
    id             INT UNSIGNED     NOT NULL AUTO_INCREMENT,
    produit_id     INT UNSIGNED     NOT NULL,
    utilisateur_id INT UNSIGNED     NOT NULL,
    note           TINYINT UNSIGNED NOT NULL,
    commentaire    TEXT             NULL,
    date_avis      TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    UNIQUE KEY uq_avis_produit_utilisateur (produit_id, utilisateur_id),
    KEY idx_avis_utilisateur (utilisateur_id),
    CONSTRAINT fk_avis_produit FOREIGN KEY (produit_id)
        REFERENCES produits (id) ON DELETE CASCADE,
    CONSTRAINT fk_avis_utilisateur FOREIGN KEY (utilisateur_id)
        REFERENCES utilisateurs (id) ON DELETE CASCADE,
    CONSTRAINT chk_avis_note CHECK (note BETWEEN 1 AND 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Messages du formulaire de contact
CREATE TABLE messages (
    id           INT UNSIGNED NOT NULL AUTO_INCREMENT,
    name         VARCHAR(255) NOT NULL,
    email        VARCHAR(255) NOT NULL,
    message      TEXT         NOT NULL,
    date_created TIMESTAMP    NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_messages_date (date_created)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Posts envoyés par un administrateur à un utilisateur
CREATE TABLE poste (
    id                INT UNSIGNED NOT NULL AUTO_INCREMENT,
    titre             VARCHAR(255) NOT NULL,
    contenu           TEXT         NOT NULL,
    id_utilisateur    INT UNSIGNED NULL,
    id_administrateur INT UNSIGNED NULL,
    date_poste        DATETIME     NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id),
    KEY idx_poste_utilisateur (id_utilisateur),
    KEY idx_poste_administrateur (id_administrateur),
    CONSTRAINT fk_poste_utilisateur FOREIGN KEY (id_utilisateur)
        REFERENCES utilisateurs (id) ON DELETE CASCADE,
    CONSTRAINT fk_poste_administrateur FOREIGN KEY (id_administrateur)
        REFERENCES administrateurs (id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
