<?php
/**
 * Gabarit commun des pages.
 *
 * Utilisation dans une page :
 *
 *     require_once __DIR__ . '/../../lib/layout.php';
 *     layout_start('Titre de la page', ['actif' => 'catalogue']);
 *     ... contenu ...
 *     layout_end();
 *
 * Options de layout_start() :
 *   - variante : 'site' (défaut), 'admin' (barre latérale) ou 'auth' (carte centrée)
 *   - actif    : clé du lien de navigation à mettre en évidence
 *   - description : balise meta description
 */

require_once __DIR__ . '/security.php';
require_once __DIR__ . '/flash.php';
require_once __DIR__ . '/view.php';
require_once __DIR__ . '/db.php';

/** Options de la page en cours (lues par layout_end()). */
$GLOBALS['__layout'] = [];

function layout_start(string $titre, array $options = []): void
{
    start_session();
    $o = $options + ['variante' => 'site', 'actif' => '', 'description' => ''];
    $GLOBALS['__layout'] = $o;

    $titreComplet = $titre === '' ? boutique('nom') : $titre . ' · ' . boutique('nom');
    $description = $o['description'] !== ''
        ? $o['description']
        : 'Produits cosmétiques, soins et accessoires de beauté à Lomé.';
    ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="<?= e($description) ?>">
    <title><?= e($titreComplet) ?></title>
    <link rel="icon" href="<?= e(url('asset/img/logo.jpg')) ?>" type="image/jpeg">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@600;700&family=Inter:wght@400;500;600&display=swap">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" integrity="sha384-XGjxtQfXaH2tnPFa9x+ruJTuLE3Aa6LhHSWRr1XeTyhezb4abCG4ccI5AkVDxqC+" crossorigin="anonymous">
    <link rel="stylesheet" href="<?= e(url('asset/css/app.css')) ?>?v=<?= (int) @filemtime(PUBLIC_ROOT . '/asset/css/app.css') ?>">
</head>
<body class="layout-<?= e($o['variante']) ?>">
<a class="visually-hidden-focusable skip-link" href="#contenu">Aller au contenu</a>
<?php
    if ($o['variante'] === 'admin') {
        layout_admin_navbar();
        echo '<div class="admin-shell">';
        layout_admin_sidebar($o['actif']);
        echo '<main id="contenu" class="admin-main" tabindex="-1">';
    } elseif ($o['variante'] === 'auth') {
        echo '<main id="contenu" class="auth-main" tabindex="-1"><div class="auth-card card shadow-sm">';
        echo '<div class="card-body p-4 p-md-5">';
        echo '<a href="' . e(route('accueil')) . '" class="d-flex flex-column align-items-center text-decoration-none mb-4">'
            . '<img src="' . e(url('asset/img/logo.jpg')) . '" alt="" width="72" height="72" class="rounded-circle mb-2">'
            . '<span class="brand-name">' . e(boutique('nom')) . '</span></a>';
    } else {
        layout_site_navbar($o['actif']);
        echo '<main id="contenu" class="site-main" tabindex="-1"><div class="container">';
    }
    echo flash_render();
}

function layout_end(): void
{
    $o = $GLOBALS['__layout'];
    if ($o['variante'] === 'admin') {
        echo '</main></div>';
    } elseif ($o['variante'] === 'auth') {
        echo '</div></div></main>';
    } else {
        echo '</div></main>';
        layout_site_footer();
    }
    ?>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
<script src="<?= e(url('asset/js/app.js')) ?>?v=<?= (int) @filemtime(PUBLIC_ROOT . '/asset/js/app.js') ?>"></script>
</body>
</html>
<?php
}

/**
 * Lien de navigation avec état actif accessible (aria-current).
 */
function nav_link(string $cle, string $actif, string $lien, string $icone, string $libelle, string $classe = 'nav-link'): string
{
    $estActif = $cle === $actif;
    return '<a class="' . $classe . ($estActif ? ' active' : '') . '" href="' . e($lien) . '"'
        . ($estActif ? ' aria-current="page"' : '') . '>'
        . '<i class="bi ' . $icone . '" aria-hidden="true"></i> ' . e($libelle) . '</a>';
}

function layout_site_navbar(string $actif): void
{
    $nbPanier = panier_compte();
    $recherche = (string) ($_GET['q'] ?? '');
    ?>
<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg bg-white border-bottom" aria-label="Navigation principale">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= e(route('accueil')) ?>">
                <img src="<?= e(url('asset/img/logo.jpg')) ?>" alt="" width="40" height="40" class="rounded-circle">
                <span class="brand-name"><?= e(boutique('nom')) ?></span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#nav-principale"
                    aria-controls="nav-principale" aria-expanded="false" aria-label="Ouvrir le menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="nav-principale">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                    <li class="nav-item"><?= nav_link('accueil', $actif, route('accueil'), 'bi-house', 'Accueil') ?></li>
                    <li class="nav-item"><?= nav_link('catalogue', $actif, route('catalogue'), 'bi-grid', 'Catalogue') ?></li>
                    <li class="nav-item"><?= nav_link('contact', $actif, route('contact'), 'bi-envelope', 'Contact') ?></li>
                </ul>
                <form class="d-flex my-2 my-lg-0 me-lg-3" role="search" action="<?= e(route('recherche')) ?>" method="get">
                    <label for="recherche-nav" class="visually-hidden">Rechercher un produit</label>
                    <input id="recherche-nav" class="form-control form-control-sm" type="search" name="q"
                           value="<?= e($recherche) ?>" placeholder="Rechercher un produit">
                    <button class="btn btn-sm btn-outline-primary ms-1" type="submit" aria-label="Lancer la recherche">
                        <i class="bi bi-search" aria-hidden="true"></i>
                    </button>
                </form>
                <ul class="navbar-nav align-items-lg-center">
                    <li class="nav-item">
                        <a class="nav-link<?= $actif === 'panier' ? ' active' : '' ?>" href="<?= e(route('panier')) ?>"<?= $actif === 'panier' ? ' aria-current="page"' : '' ?>>
                            <i class="bi bi-bag" aria-hidden="true"></i> Panier
                            <?php if ($nbPanier > 0): ?>
                                <span class="badge rounded-pill bg-primary"><?= $nbPanier ?><span class="visually-hidden"> article(s)</span></span>
                            <?php endif; ?>
                        </a>
                    </li>
                    <?php if (is_logged_in()): ?>
                        <li class="nav-item dropdown">
                            <a class="nav-link dropdown-toggle<?= $actif === 'compte' ? ' active' : '' ?>" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle" aria-hidden="true"></i> <?= e($_SESSION['prenom'] ?? 'Mon compte') ?>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                <li><a class="dropdown-item" href="<?= e(route('compte')) ?>"><i class="bi bi-person" aria-hidden="true"></i> Mon compte</a></li>
                                <li><a class="dropdown-item" href="<?= e(route('compte.mot_de_passe')) ?>"><i class="bi bi-key" aria-hidden="true"></i> Mot de passe</a></li>
                                <?php if (is_admin()): ?>
                                    <li><a class="dropdown-item" href="<?= e(route('admin')) ?>"><i class="bi bi-speedometer2" aria-hidden="true"></i> Administration</a></li>
                                <?php endif; ?>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="<?= e(route('deconnexion')) ?>"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Se déconnecter</a></li>
                            </ul>
                        </li>
                    <?php else: ?>
                        <li class="nav-item"><?= nav_link('connexion', $actif, route('connexion'), 'bi-box-arrow-in-right', 'Connexion') ?></li>
                        <li class="nav-item ms-lg-2"><a class="btn btn-primary btn-sm" href="<?= e(route('inscription')) ?>">Créer un compte</a></li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>
<?php
}

function layout_site_footer(): void
{
    try {
        $categories = db()->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
    } catch (PDOException $e) {
        log_error($e);
        $categories = [];
    }
    ?>
<footer class="site-footer mt-5">
    <div class="container py-5">
        <div class="row g-4">
            <div class="col-md-4">
                <p class="brand-name h4 mb-3"><?= e(boutique('nom')) ?></p>
                <p class="mb-0">Des soins, du maquillage et des parfums sélectionnés pour sublimer votre beauté naturelle, livrés à Lomé et ses environs.</p>
            </div>
            <div class="col-6 col-md-4">
                <h2 class="h6 text-uppercase">Nos produits</h2>
                <ul class="list-unstyled mb-0">
                    <?php foreach ($categories as $c): ?>
                        <li><a href="<?= e(route('catalogue', ['categorie' => (int) $c['id']])) ?>"><?= e($c['nom']) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
            <div class="col-6 col-md-4">
                <h2 class="h6 text-uppercase">Nous contacter</h2>
                <address class="mb-0">
                    <i class="bi bi-geo-alt" aria-hidden="true"></i> <?= e(boutique('adresse')) ?><br>
                    <i class="bi bi-telephone" aria-hidden="true"></i>
                    <a href="tel:<?= e(preg_replace('/\s+/', '', boutique('telephone'))) ?>"><?= e(boutique('telephone')) ?></a><br>
                    <i class="bi bi-envelope" aria-hidden="true"></i>
                    <a href="mailto:<?= e(boutique('email')) ?>"><?= e(boutique('email')) ?></a><br>
                    <i class="bi bi-whatsapp" aria-hidden="true"></i>
                    <a href="<?= e(boutique('whatsapp')) ?>" rel="noopener" target="_blank">Écrire sur WhatsApp</a>
                </address>
            </div>
        </div>
        <hr class="my-4">
        <p class="small mb-0 text-center">© <?= date('Y') ?> <?= e(boutique('nom')) ?>. Tous droits réservés.</p>
    </div>
</footer>
<?php
}

function layout_admin_navbar(): void
{
    ?>
<header class="admin-header navbar navbar-dark sticky-top flex-md-nowrap p-0">
    <a class="navbar-brand col-md-3 col-lg-2 me-0 px-3 d-flex align-items-center gap-2" href="<?= e(route('admin')) ?>">
        <img src="<?= e(url('asset/img/logo.jpg')) ?>" alt="" width="32" height="32" class="rounded-circle">
        <span>Administration</span>
    </a>
    <button class="navbar-toggler d-md-none collapsed me-2" type="button" data-bs-toggle="collapse" data-bs-target="#admin-sidebar"
            aria-controls="admin-sidebar" aria-expanded="false" aria-label="Ouvrir le menu d'administration">
        <span class="navbar-toggler-icon"></span>
    </button>
    <div class="d-none d-md-flex align-items-center gap-3 px-3 text-white-50 small">
        <span><i class="bi bi-person-badge" aria-hidden="true"></i> <?= e(trim(($_SESSION['prenom'] ?? '') . ' ' . ($_SESSION['nom'] ?? ''))) ?></span>
        <a class="link-light" href="<?= e(route('compte.mot_de_passe')) ?>"><i class="bi bi-key" aria-hidden="true"></i> Mot de passe</a>
        <a class="link-light" href="<?= e(route('deconnexion')) ?>"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Déconnexion</a>
    </div>
</header>
<?php
}

function layout_admin_sidebar(string $actif): void
{
    $liens = [
        ['dashboard', route('admin'), 'bi-speedometer2', 'Tableau de bord'],
        ['produits', route('admin.produits'), 'bi-box-seam', 'Produits'],
        ['commandes', route('admin.commandes'), 'bi-receipt', 'Commandes'],
        ['clients', route('admin.clients'), 'bi-people', 'Clients'],
        ['posts', route('admin.posts'), 'bi-megaphone', 'Posts'],
        ['messages', route('admin.messages'), 'bi-envelope', 'Messages'],
    ];
    ?>
<nav id="admin-sidebar" class="admin-sidebar collapse d-md-block" aria-label="Navigation d'administration">
    <ul class="nav flex-column py-3">
        <?php foreach ($liens as [$cle, $lien, $icone, $libelle]): ?>
            <li class="nav-item"><?= nav_link($cle, $actif, $lien, $icone, $libelle) ?></li>
        <?php endforeach; ?>
    </ul>
    <hr class="mx-3">
    <ul class="nav flex-column pb-3">
        <li class="nav-item"><?= nav_link('', $actif, route('accueil'), 'bi-shop', 'Voir la boutique') ?></li>
        <li class="nav-item d-md-none"><?= nav_link('', $actif, route('deconnexion'), 'bi-box-arrow-right', 'Déconnexion') ?></li>
    </ul>
</nav>
<?php
}

/**
 * En-tête de page standard : titre, sous-titre et actions éventuelles (HTML).
 */
function page_header(string $titre, string $sousTitre = '', string $actionsHtml = ''): void
{
    echo '<div class="page-header d-flex flex-wrap align-items-end justify-content-between gap-3 mb-4">'
        . '<div><h1 class="h2 mb-1">' . e($titre) . '</h1>'
        . ($sousTitre !== '' ? '<p class="text-body-secondary mb-0">' . e($sousTitre) . '</p>' : '')
        . '</div>'
        . ($actionsHtml !== '' ? '<div class="d-flex gap-2">' . $actionsHtml . '</div>' : '')
        . '</div>';
}

/**
 * Bloc « état vide » : icône, message et action facultative (HTML).
 */
function etat_vide(string $icone, string $message, string $actionHtml = ''): string
{
    return '<div class="empty-state text-center py-5">'
        . '<i class="bi ' . e($icone) . ' display-5 d-block mb-3" aria-hidden="true"></i>'
        . '<p class="lead mb-3">' . e($message) . '</p>' . $actionHtml . '</div>';
}

/**
 * Bouton de suppression : formulaire POST + CSRF, confirmation via app.js.
 */
function bouton_supprimer(string $action, int $id, string $confirmation, string $libelle = 'Supprimer', bool $icone = true): string
{
    return '<form action="' . e($action) . '" method="post" class="d-inline" data-confirm="' . e($confirmation) . '">'
        . csrf_field()
        . '<input type="hidden" name="id" value="' . $id . '">'
        . '<button type="submit" class="btn btn-sm btn-outline-danger"' . ($icone ? ' aria-label="' . e($libelle) . '" title="' . e($libelle) . '"' : '') . '>'
        . ($icone ? '<i class="bi bi-trash" aria-hidden="true"></i>' : e($libelle))
        . '</button></form>';
}
