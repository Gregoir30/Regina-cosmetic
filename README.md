# Regina-cosmetic
Site e-commerce de vente de produits cosmétiques, de soins et d'accessoires de beauté
(PHP 8 sans framework, MySQL / MariaDB).

## Prérequis

- PHP 8.1 ou plus, avec l'extension `pdo_mysql`
- MySQL 8 ou MariaDB 10.5 ou plus (par exemple via WAMP)

## Installation

1. Cloner le dépôt dans le dossier web (WAMP : `C:\wamp64\www\Regina-cosmetic`)
   ou n'importe où si vous utilisez le serveur intégré de PHP.
2. Configurer la connexion si les valeurs par défaut (`localhost`, `root` sans mot de passe,
   base `base2`) ne conviennent pas :
   copier `config/config.local.php.example` en `config/config.local.php` et l'adapter,
   ou définir les variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Créer la base : `php database/migrate.php` (voir ci-dessous).
4. Créer un compte administrateur (voir ci-dessous).
5. Lancer le site :
   - WAMP : http://localhost/Regina-cosmetic/
   - ou serveur intégré : `php -S localhost:8000` à la racine du projet, puis
     http://localhost:8000/

Pour voir le détail des erreurs pendant le développement : `APP_DEBUG=1`
(ou `'debug' => true` dans `config.local.php`). Ne jamais l'activer en production.

## Fonctionnalités

- **Boutique** : accueil, catalogue filtrable par catégorie, fiche produit, recherche,
  panier (prix relus en base, stock respecté), commande finalisée sur WhatsApp,
  formulaire de contact.
- **Espace client** : inscription, connexion, historique des commandes et messages de
  la boutique.
- **Administration** (`site/frontend/admin.php`) : tableau de bord, produits (avec envoi
  d'images), commandes et statuts, clients, posts aux clients, messages de contact.

Les informations de la boutique (nom, devise, adresse, téléphone, email, lien WhatsApp)
se règlent dans `config/config.php`, clé `boutique`, ou dans `config.local.php`.

## Structure

```
config/             configuration (config.local.php non versionné)
database/           migrations SQL et script migrate.php
includes/           code partagé : gabarit (layout), db(), sécurité, flash, catalogue, panier, commandes
loginpage/          connexion, inscription, compte, gestion des clients (admin)
site/frontend/      pages publiques (accueil, catalogue, panier, contact), tableau de bord et posts admin
site/backend/       fiche produit, traitements (panier, commande, contact) et pages d'administration
asset/css, asset/js feuille de style et script uniques du site
asset/img/          logo, image par défaut ; produits/ = images envoyées (non versionnées)
```

L'interface repose sur Bootstrap 5.3 et Bootstrap Icons (CDN avec contrôle d'intégrité),
chargés une seule fois par le gabarit commun `includes/layout.php`.

## Base de données

Le schéma est géré par des migrations SQL versionnées dans `database/migrations/` :

| Fichier | Contenu |
|---|---|
| `001_create_schema.sql` | Tables (InnoDB, utf8mb4), clés étrangères, contraintes d'unicité |
| `002_seed_catalogue.sql` | Rôles, catégories et catalogue de produits |

### Créer / mettre à jour la base

Avec MySQL démarré (WAMP), depuis la racine du projet :

```bash
php database/migrate.php            # crée la base si besoin et applique les migrations en attente
php database/migrate.php --status   # affiche l'état des migrations
```

La connexion utilise `config/config.php` (par défaut `root` sans mot de passe sur la
base `base2`) ; surcharger avec les variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
ou un fichier `config/config.local.php`.

Pour faire évoluer le schéma, **ajouter** un nouveau fichier numéroté
(ex. `003_ajout_colonne_x.sql`) : une migration déjà appliquée n'est jamais rejouée
et ne doit pas être modifiée.

### Créer un administrateur

Aucun compte n'est fourni. Générer un hash de mot de passe :

```bash
php -r "echo password_hash('VOTRE_MOT_DE_PASSE', PASSWORD_DEFAULT), PHP_EOL;"
```

puis, avec le hash obtenu :

```sql
INSERT INTO administrateurs (nom, prenom, email, mot_de_passe)
VALUES ('Admin', 'Regina', 'admin@example.com', '<hash>');
```
