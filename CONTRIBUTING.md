# Contribuer Ã  Regina CosmÃ©tics

Ce guide dÃ©crit l'organisation du code et les rÃ¨gles Ã  suivre pour qu'une page
nouvelle ou modifiÃ©e reste sÃ»re, cohÃ©rente et facile Ã  maintenir.

## Flux de travail

- Une branche par sujet (`feat/â€¦`, `fix/â€¦`), jamais de travail direct sur `main`.
- Des commits courts et ciblÃ©s, messages au format
  [Conventional Commits](https://www.conventionalcommits.org/fr/) en franÃ§ais :
  `feat(ui): â€¦`, `fix(sql): â€¦`, `refactor: â€¦`, `docs: â€¦`, `chore: â€¦`.
- Avant chaque commit : `php -l` sur les fichiers modifiÃ©s et un passage dans le
  navigateur (en client, en administrateur et sans Ãªtre connectÃ© si la page est concernÃ©e).
- Ne jamais committer de secrets ni de donnÃ©es personnelles : `config/config.local.php`,
  dumps de base, exports clients, images envoyÃ©es (`asset/img/produits/`) sont ignorÃ©s.

## Organisation

| Dossier | RÃ´le |
|---|---|
| `includes/bootstrap.php` | Constantes, configuration, `url()`, `redirect()` |
| `includes/db.php` | `db()` : connexion PDO unique |
| `includes/security.php` | Session, `e()`, CSRF, `require_login()` / `require_admin()` / `require_post()`, `log_error()` |
| `includes/flash.php` | Messages flash : `flash()`, `redirect_with()` |
| `includes/view.php` | Affichage : `prix()`, `date_fr()`, `produit_image()`, `statut_commande()`, `boutique()` |
| `includes/layout.php` | Gabarit : `layout_start()` / `layout_end()`, `page_header()`, `etat_vide()`, `bouton_supprimer()` |
| `includes/catalogue.php`, `panier.php`, `commandes.php` | Logique mÃ©tier rÃ©utilisable |
| `asset/css/app.css`, `asset/js/app.js` | La seule feuille de style et le seul script du site |
| `database/migrations/` | SchÃ©ma de la base, une migration par Ã©volution |

## Squelette d'une page

```php
<?php
// Administration : description courte de la page
require_once __DIR__ . '/../../includes/layout.php';
require_admin();                       // ou require_login(), ou rien pour une page publique

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // â€¦ valider, enregistrer avec db()->prepare(â€¦)->execute([â€¦]) â€¦
    redirect_with('site/backend/ma_page.php', 'success', 'EnregistrÃ©.');   // PRG
}

$lignes = db()->query('SELECT â€¦')->fetchAll();

layout_start('Titre de la page', ['variante' => 'admin', 'actif' => 'produits']);
page_header('Titre de la page', 'Sous-titre facultatif');
?>
<!-- contenu : composants Bootstrap 5, chaque valeur passÃ©e par e() -->
<?php layout_end();
```

Variantes du gabarit : `site` (boutique, par dÃ©faut), `admin` (barre latÃ©rale),
`auth` (carte centrÃ©e pour la connexion et l'inscription).

## RÃ¨gles

### SÃ©curitÃ©
- **Base de donnÃ©es** : uniquement `db()` et des requÃªtes prÃ©parÃ©es. Aucune variable
  dans une chaÃ®ne SQL ; une liste (`IN (â€¦)`) se construit avec des `?`.
- **Affichage** : toute donnÃ©e (base, requÃªte, session) passe par `e()`, y compris dans
  les attributs. Pour du texte multiligne : `nl2br(e($texte))`.
- **Formulaires POST** : `<?= csrf_field() ?>` dans le formulaire, `csrf_check()` dans
  le traitement.
- **AccÃ¨s** : `require_admin()` sur toute page ou action d'administration,
  `require_login()` sur les pages de compte. Une action qui modifie des donnÃ©es se fait
  en POST (`require_post()`), jamais via un lien.
- **Redirections** : toujours vers un chemin interne (`redirect()`, `chemin_retour()`
  pour une adresse fournie par l'utilisateur).
- **Fichiers envoyÃ©s** : vÃ©rifier le type rÃ©el (`finfo`), la taille, et renommer
  (voir `edit_admin_product.php`).
- **Erreurs** : `log_error($e)` ; jamais de `$e->getMessage()` affichÃ© Ã  l'utilisateur.

### UI / UX
- Tout passe par le gabarit commun : pas de `<!DOCTYPE>`, de CDN ni de `<style>` dans
  une page. Les styles vont dans `asset/css/app.css`, avec les variables `--regina-*`.
- AprÃ¨s un POST, rediriger avec un message flash (Post/Redirect/Get) au lieu d'afficher
  un message ou d'utiliser `alert()`.
- Formulaires : un `<label>` par champ, types HTML adaptÃ©s (`email`, `number`â€¦),
  `required`, classe `needs-validation`, erreurs affichÃ©es sous le champ
  (`is-invalid` + `invalid-feedback`) et saisie conservÃ©e.
- Suppression : `bouton_supprimer()` (formulaire POST + confirmation dans une fenÃªtre
  modale).
- Listes : prÃ©voir l'Ã©tat vide avec `etat_vide()` et une action pour en sortir.
- Montants avec `prix()`, dates avec `date_fr()` : jamais de devise Ã©crite en dur.

### AccessibilitÃ©
- Images : `alt` descriptif, ou `alt=""` si l'image est dÃ©corative.
- Boutons qui ne contiennent qu'une icÃ´ne : `aria-label` ; icÃ´nes : `aria-hidden="true"`.
- Un seul `<h1>` par page, puis des niveaux de titres dans l'ordre.
- Tableaux : `<th scope="col">` ; navigation : `aria-current="page"` sur l'Ã©lÃ©ment actif.
- Ne pas retirer le contour de focus ; vÃ©rifier la page au clavier et sur mobile.

## Base de donnÃ©es

Ne jamais modifier une migration dÃ©jÃ  appliquÃ©e : ajouter un fichier
`database/migrations/NNN_description.sql`, puis lancer `php database/migrate.php`.
