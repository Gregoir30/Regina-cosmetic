# Regina-cosmetic
Site e-commerce de vente de produits cosmétiques, de soins et d'accessoires de beauté
(PHP 8 sans framework, MySQL / MariaDB).

## Démarrage rapide

Prérequis : PHP 8.1 ou plus (extensions `pdo_mysql`, `fileinfo`, `mbstring`),
MySQL 8 ou MariaDB 10.5 démarré (par exemple avec WAMP), et
[Composer](https://getcomposer.org/).

```bash
git clone https://github.com/Gregoir30/Regina-cosmetic.git
cd Regina-cosmetic
composer setup     # configuration MySQL, création de la base, compte administrateur
composer start     # lance le site sur http://localhost:8000
```

`composer setup` pose quelques questions : appuyez sur Entrée pour garder les valeurs
proposées, adaptées à WAMP (`root` sans mot de passe, base `regina`). Il peut être
relancé sans risque : ce qui est déjà fait est sauté.
Si vous laissez le mot de passe de l'administrateur vide, il en génère un et l'affiche
une seule fois.

Sans Composer, les mêmes scripts se lancent avec PHP : `php bin/installer.php` puis
`php bin/serveur.php`.

### Commandes

| Commande | Rôle |
|---|---|
| `composer setup` | Installe ou met à jour : configuration, base, migrations, premier administrateur (`-- --defaut` : sans question) |
| `composer start` | Lance le site sur http://localhost:8000 (`composer start -- 8080` pour un autre port), Ctrl+C pour arrêter |
| `composer admin` | Crée un compte administrateur supplémentaire |
| `composer migrate` | Applique les migrations en attente (`composer migrate -- --status` : état) |
| `composer check` | Vérifie la syntaxe de tous les fichiers PHP |

### Avec WAMP (Apache)

Placez le projet dans `C:\wamp64\www\Regina-cosmetic`, activez le module
`rewrite_module` (icône WAMP > Apache > Modules), lancez `composer setup`, puis ouvrez
http://localhost/Regina-cosmetic/. Le `.htaccess` racine envoie tout vers `public/`.
Avec un hôte virtuel, faites pointer sa racine sur le dossier `public/`.

### Configuration

`composer setup` enregistre l'accès MySQL dans `config/config.local.php` (non versionné ;
modèle : `config/config.local.php.example`). Les variables d'environnement `DB_HOST`,
`DB_NAME`, `DB_USER` et `DB_PASS` ont priorité sur ce fichier, par exemple pour tester
sur une autre base :

```bash
DB_NAME=regina_test composer start          # bash
$env:DB_NAME='regina_test'; composer start  # PowerShell
```

Les informations de la boutique (nom, devise, adresse, téléphone, email, lien WhatsApp)
se règlent dans `config/config.php`, clé `boutique`, ou dans `config.local.php`.
Pour voir le détail des erreurs pendant le développement : `APP_DEBUG=1`
(ou `'debug' => true` dans `config.local.php`). Ne jamais l'activer en production.

## Fonctionnalités

- **Boutique** : accueil, catalogue filtrable par catégorie, fiche produit, recherche,
  panier (prix relus en base, stock respecté), commande finalisée sur WhatsApp,
  formulaire de contact.
- **Espace client** : inscription, connexion, changement de mot de passe, historique des
  commandes et messages de la boutique.
- **Administration** (`/admin`) : tableau de bord, produits (avec envoi d'images),
  commandes et statuts, clients, posts aux clients, messages de contact.

## Structure

```
public/              seul dossier servi par le serveur web
  index.php          point d'entrée unique (routage)
  .htaccess          réécriture Apache vers index.php
  asset/             css, js, images ; img/produits/ = images envoyées (non versionnées)
app/
  lib/               code partagé : routeur, gabarit (layout), db(), sécurité, flash,
                     catalogue, panier, commandes
  pages/boutique/    accueil, catalogue, produit, recherche, panier, commande, contact
  pages/compte/      connexion, inscription, déconnexion, compte, mot de passe
  pages/admin/       tableau de bord, produits, commandes, clients, posts, messages
config/              configuration et table des routes (routes.php)
database/            migrations et script migrate.php
bin/                 scripts en ligne de commande (installation, serveur, administrateur)
.htaccess            WAMP en sous-dossier : redirige tout vers public/
```

Seul `public/` est accessible depuis le navigateur : le code (`app/`), la configuration
et les migrations ne peuvent pas être appelés directement.
L'interface repose sur Bootstrap 5.3 et Bootstrap Icons (CDN avec contrôle d'intégrité),
chargés une seule fois par le gabarit commun `app/lib/layout.php`.

## Routes

Toutes les requêtes passent par `public/index.php` (contrôleur frontal), qui choisit la
page à exécuter d'après la table `config/routes.php`. Les adresses sont lisibles et
indépendantes des fichiers :

| Adresse | Page |
|---|---|
| `/`, `/catalogue`, `/produit/5`, `/recherche`, `/panier`, `/contact` | Boutique |
| `/connexion`, `/inscription`, `/compte`, `/compte/mot-de-passe` | Compte |
| `/admin`, `/admin/produits`, `/admin/commandes`, `/admin/clients`, `/admin/posts`, `/admin/messages` | Administration |

- Les liens se construisent avec le nom de la route : `route('produit', ['id' => 5])`.
- Les anciennes adresses en `.php` sont redirigées (301) vers les nouvelles.
- Une adresse inconnue affiche une page 404, une mauvaise méthode HTTP renvoie 405.

## Règles de sécurité du code

- Accès à la base uniquement via `db()` et des requêtes préparées.
- Toute donnée affichée passe par `e()`.
- Tout formulaire POST contient `<?= csrf_field() ?>` et son traitement appelle `csrf_check()`.
- Pages d'administration : `require_admin()` ; pages de compte : `require_login()`.
- Les actions qui modifient des données se font en POST (`require_post()`).
- Les erreurs techniques sont journalisées (`log_error()`), jamais affichées hors debug.

Le détail des conventions (ajout d'une page, UI/UX, accessibilité, commits) est dans
[CONTRIBUTING.md](CONTRIBUTING.md).

## Base de données

Le schéma est géré par des migrations versionnées dans `database/migrations/`,
appliquées par `composer setup` ou `composer migrate` :

| Fichier | Contenu |
|---|---|
| `001_create_schema.sql` | Tables (InnoDB, utf8mb4), clés étrangères, contraintes d'unicité |
| `002_seed_catalogue.sql` | Rôles, catégories et catalogue de produits |
| `003_import_base2.php` | Reprise des données de l'ancienne base `base2`, si elle existe (voir ci-dessous) |

Pour faire évoluer le schéma, **ajouter** un nouveau fichier numéroté
(ex. `004_ajout_colonne_x.sql`, ou `.php` pour un traitement impossible en SQL) : une
migration déjà appliquée n'est jamais rejouée et ne doit pas être modifiée.

### Reprendre les données de l'ancien site (base2)

L'ancienne base `base2` (tables MyISAM, sans contraintes) n'est pas compatible avec le
nouveau schéma : elle n'est jamais modifiée. Si elle se trouve sur le même serveur MySQL,
ses données sont copiées dans la nouvelle base (`regina` par défaut) lors de
`composer setup`, par la migration `003_import_base2.php`. Sauvegardez-la d'abord :

```bash
mysqldump -uroot base2 > sauvegarde_base2.sql
```

Pour une source portant un autre nom : `IMPORT_SOURCE_DB=ancienne_base composer setup`
(PowerShell : `$env:IMPORT_SOURCE_DB='ancienne_base'; composer setup`).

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
Si la configuration pointe encore vers `base2`, `migrate.php` s'arrête sans rien modifier
et indique la commande à utiliser.
