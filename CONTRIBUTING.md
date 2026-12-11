# Contribuer à Regina Cosmétics

Ce guide décrit l'organisation du code et les règles à suivre pour qu'une page
nouvelle ou modifiée reste sûre, cohérente et facile à maintenir.

## Flux de travail

- Une branche par sujet (`feat/…`, `fix/…`), jamais de travail direct sur `main`.
- Des commits courts et ciblés, messages au format
  [Conventional Commits](https://www.conventionalcommits.org/fr/) en français :
  `feat(ui): …`, `fix(sql): …`, `refactor: …`, `docs: …`, `chore: …`.
- Avant chaque commit : `php -l` sur les fichiers modifiés et un passage dans le
  navigateur (en client, en administrateur et sans être connecté si la page est concernée).
- Ne jamais committer de secrets ni de données personnelles : `config/config.local.php`,
  dumps de base, exports clients, images envoyées (`asset/img/produits/`) sont ignorés.

## Organisation

| Dossier | Rôle |
|---|---|
| `index.php`, `config/routes.php` | Point d'entrée unique et table des routes |
| `includes/router.php` | `route()` (adresse d'une route), recherche de la route d'une requête |
| `includes/bootstrap.php` | Constantes, configuration, `url()` (fichiers de `asset/`), `redirect()` |
| `includes/db.php` | `db()` : connexion PDO unique |
| `includes/security.php` | Session, `e()`, CSRF, `require_login()` / `require_admin()` / `require_post()`, `log_error()` |
| `includes/flash.php` | Messages flash : `flash()`, `redirect_with()` |
| `includes/view.php` | Affichage : `prix()`, `date_fr()`, `produit_image()`, `statut_commande()`, `boutique()` |
| `includes/layout.php` | Gabarit : `layout_start()` / `layout_end()`, `page_header()`, `etat_vide()`, `bouton_supprimer()` |
| `includes/catalogue.php`, `panier.php`, `commandes.php` | Logique métier réutilisable |
| `asset/css/app.css`, `asset/js/app.js` | La seule feuille de style et le seul script du site |
| `database/migrations/` | Schéma de la base, une migration par évolution |

## Ajouter une page

1. Écrire le script (voir le squelette ci-dessous), par exemple `site/backend/promotions.php`.
2. Déclarer sa route dans `config/routes.php` :
   `'admin.promotions' => ['GET|POST', '/admin/promotions', 'site/backend/promotions.php'],`
   Un paramètre de chemin s'écrit `{id}` (entier) et arrive dans `$_GET['id']`.
3. Faire tous les liens et redirections avec `route('admin.promotions')`, jamais avec le
   nom du fichier.

## Squelette d'une page

```php
<?php
// Administration : description courte de la page
require_once __DIR__ . '/../../includes/layout.php';
require_admin();                       // ou require_login(), ou rien pour une page publique

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // … valider, enregistrer avec db()->prepare(…)->execute([…]) …
    redirect_with(route('admin.ma_page'), 'success', 'Enregistré.');   // PRG
}

$lignes = db()->query('SELECT …')->fetchAll();

layout_start('Titre de la page', ['variante' => 'admin', 'actif' => 'produits']);
page_header('Titre de la page', 'Sous-titre facultatif');
?>
<!-- contenu : composants Bootstrap 5, chaque valeur passée par e() -->
<?php layout_end();
```

Variantes du gabarit : `site` (boutique, par défaut), `admin` (barre latérale),
`auth` (carte centrée pour la connexion et l'inscription).

## Règles

### Sécurité
- **Base de données** : uniquement `db()` et des requêtes préparées. Aucune variable
  dans une chaîne SQL ; une liste (`IN (…)`) se construit avec des `?`.
- **Affichage** : toute donnée (base, requête, session) passe par `e()`, y compris dans
  les attributs. Pour du texte multiligne : `nl2br(e($texte))`.
- **Formulaires POST** : `<?= csrf_field() ?>` dans le formulaire, `csrf_check()` dans
  le traitement.
- **Accès** : `require_admin()` sur toute page ou action d'administration,
  `require_login()` sur les pages de compte. Une action qui modifie des données se fait
  en POST (`require_post()`), jamais via un lien.
- **Liens et redirections** : toujours `route('nom', [...])` ; `url()` ne sert qu'aux
  fichiers de `asset/`. Une adresse de retour fournie par l'utilisateur passe par
  `chemin_retour()` (adresses internes uniquement).
- **Fichiers envoyés** : vérifier le type réel (`finfo`), la taille, et renommer
  (voir `edit_admin_product.php`).
- **Erreurs** : `log_error($e)` ; jamais de `$e->getMessage()` affiché à l'utilisateur.

### UI / UX
- Tout passe par le gabarit commun : pas de `<!DOCTYPE>`, de CDN ni de `<style>` dans
  une page. Les styles vont dans `asset/css/app.css`, avec les variables `--regina-*`.
- Après un POST, rediriger avec un message flash (Post/Redirect/Get) au lieu d'afficher
  un message ou d'utiliser `alert()`.
- Formulaires : un `<label>` par champ, types HTML adaptés (`email`, `number`…),
  `required`, classe `needs-validation`, erreurs affichées sous le champ
  (`is-invalid` + `invalid-feedback`) et saisie conservée.
- Suppression : `bouton_supprimer()` (formulaire POST + confirmation dans une fenêtre
  modale).
- Listes : prévoir l'état vide avec `etat_vide()` et une action pour en sortir.
- Montants avec `prix()`, dates avec `date_fr()` : jamais de devise écrite en dur.

### Accessibilité
- Images : `alt` descriptif, ou `alt=""` si l'image est décorative.
- Boutons qui ne contiennent qu'une icône : `aria-label` ; icônes : `aria-hidden="true"`.
- Un seul `<h1>` par page, puis des niveaux de titres dans l'ordre.
- Tableaux : `<th scope="col">` ; navigation : `aria-current="page"` sur l'élément actif.
- Ne pas retirer le contour de focus ; vérifier la page au clavier et sur mobile.

## Base de données

Ne jamais modifier une migration déjà appliquée : ajouter un fichier
`database/migrations/NNN_description.sql`, puis lancer `php database/migrate.php`.
