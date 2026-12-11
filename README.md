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

## Structure

```
config/             configuration (config.local.php non versionné)
database/           migrations SQL et script migrate.php
includes/           code partagé : bootstrap (url, redirect), db(), sécurité, commandes
loginpage/          connexion, inscription, compte, gestion des utilisateurs (admin)
site/frontend/      pages publiques (accueil, catalogue, panier, contact) et tableau de bord admin
site/backend/       traitements et pages d'administration (produits, commandes, posts)
asset/              images
```

## Règles de sécurité du code

- Accès à la base uniquement via `db()` et des requêtes préparées.
- Toute donnée affichée passe par `e()`.
- Tout formulaire POST contient `<?= csrf_field() ?>` et son traitement appelle `csrf_check()`.
- Pages d'administration : `require_admin()` ; pages de compte : `require_login()`.
- Les actions qui modifient des données se font en POST (`require_post()`).
- Les erreurs techniques sont journalisées (`log_error()`), jamais affichées hors debug.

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
