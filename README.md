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
   base `regina`) ne conviennent pas :
   copier `config/config.local.php.example` en `config/config.local.php` et l'adapter,
   ou définir les variables d'environnement `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`.
3. Créer la base : `php database/migrate.php` (voir ci-dessous).
4. Créer un compte administrateur (voir ci-dessous).
5. Lancer le site :
   - WAMP : http://localhost/Regina-cosmetic/ (le module Apache `rewrite_module` doit être
     activé : icône WAMP > Apache > Modules ; le fichier `.htaccess` fait le reste)
   - ou serveur intégré, à la racine du projet : `php -S localhost:8000 index.php`, puis
     http://localhost:8000/ (sans `index.php` à la fin de la commande, les routes ne
     fonctionnent pas)

Pour voir le détail des erreurs pendant le développement : `APP_DEBUG=1`
(ou `'debug' => true` dans `config.local.php`). Ne jamais l'activer en production.

## Fonctionnalités

- **Boutique** : accueil, catalogue filtrable par catégorie, fiche produit, recherche,
  panier (prix relus en base, stock respecté), commande finalisée sur WhatsApp,
  formulaire de contact.
- **Espace client** : inscription, connexion, changement de mot de passe, historique des
  commandes et messages de la boutique.
- **Administration** (`site/frontend/admin.php`) : tableau de bord, produits (avec envoi
  d'images), commandes et statuts, clients, posts aux clients, messages de contact.

Les informations de la boutique (nom, devise, adresse, téléphone, email, lien WhatsApp)
se règlent dans `config/config.php`, clé `boutique`, ou dans `config.local.php`.

## Routes

Toutes les requêtes passent par `index.php` (contrôleur frontal), qui choisit le script à
exécuter d'après la table `config/routes.php`. Les adresses sont lisibles et
indépendantes des fichiers :

| Adresse | Page |
|---|---|
| `/`, `/catalogue`, `/produit/5`, `/recherche`, `/panier`, `/contact` | Boutique |
| `/connexion`, `/inscription`, `/compte`, `/compte/mot-de-passe` | Compte |
| `/admin`, `/admin/produits`, `/admin/commandes`, `/admin/clients`, `/admin/posts`, `/admin/messages` | Administration |

- Les liens se construisent avec le nom de la route : `route('produit', ['id' => 5])`.
- Les anciennes adresses en `.php` sont redirigées (301) vers les nouvelles.
- Les dossiers internes (`includes/`, `config/`, `database/`…) ne sont pas accessibles
  depuis le navigateur ; seuls les fichiers de `asset/` sont servis tels quels.
- Une adresse inconnue affiche une page 404, une mauvaise méthode HTTP renvoie 405.

## Structure

```
index.php           point d'entrée unique (routage) ; .htaccess pour Apache
config/             configuration (config.local.php non versionné) et table des routes
database/           migrations SQL et script migrate.php
includes/           code partagé : routeur, gabarit (layout), db(), sécurité, flash, catalogue, panier, commandes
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
| `003_import_base2.php` | Reprise des données de l'ancienne base `base2`, si elle existe (voir ci-dessous) |

### Créer / mettre à jour la base

Avec MySQL démarré (WAMP), depuis la racine du projet :

```bash
php database/migrate.php            # crée la base si besoin et applique les migrations en attente
php database/migrate.php --status   # affiche l'état des migrations
```

La connexion utilise `config/config.php` (par défaut `root` sans mot de passe sur la
base `regina`) ; surcharger avec les variables `DB_HOST`, `DB_NAME`, `DB_USER`, `DB_PASS`
ou un fichier `config/config.local.php`.

Pour faire évoluer le schéma, **ajouter** un nouveau fichier numéroté
(ex. `004_ajout_colonne_x.sql`, ou `.php` pour un traitement impossible en SQL) : une migration déjà appliquée n'est jamais rejouée
et ne doit pas être modifiée.

### Reprendre les données de l'ancien site (base2)

L'ancienne base `base2` (tables MyISAM, sans contraintes) n'est pas compatible avec le
nouveau schéma : elle n'est jamais modifiée. Les données sont copiées dans une nouvelle
base (`regina` par défaut) par la migration `003_import_base2.php` :

```bash
# Sauvegarder d'abord l'ancienne base
mysqldump -uroot base2 > sauvegarde_base2.sql

# Créer la nouvelle base et y importer base2 (source modifiable avec IMPORT_SOURCE_DB)
php database/migrate.php
```

Sous PowerShell, pour une autre source : `$env:IMPORT_SOURCE_DB='ancienne_base'; php database/migrate.php`.

L'import :
- conserve les identifiants (produits, comptes, commandes, posts…) et remplace le
  catalogue d'exemple par celui de `base2` ;
- hache les mots de passe stockés en clair (ces comptes doivent changer de mot de passe) ;
- fusionne les comptes en double (même email) avec le plus ancien ;
- calcule le montant des commandes et ignore les lignes orphelines ;
- s'exécute dans une transaction et refuse une base cible qui contient déjà des comptes
  ou des commandes ;
- affiche un compte rendu (nombre de lignes, points à vérifier).

Sans base `base2` sur le serveur, la migration n'importe rien (nouvelle installation).
Si `config.local.php` pointe encore vers `base2`, `migrate.php` s'arrête sans rien modifier
et indique la commande à utiliser.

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
