<?php
/**
 * Lecture du catalogue (catégories et produits).
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/view.php';

function categories(): array
{
    return db()->query('SELECT id, nom FROM categories ORDER BY nom')->fetchAll();
}

/**
 * Produits, éventuellement filtrés par catégorie et/ou texte recherché
 * (nom, description ou nom de catégorie).
 */
function produits(?int $categorieId = null, string $recherche = '', ?int $limite = null): array
{
    $sql = 'SELECT p.id, p.nom, p.description, p.prix, p.image_url, p.stock,
                   p.categorie_id, c.nom AS categorie
            FROM produits p
            LEFT JOIN categories c ON c.id = p.categorie_id
            WHERE 1 = 1';
    $params = [];
    if ($categorieId) {
        $sql .= ' AND p.categorie_id = :cat';
        $params[':cat'] = $categorieId;
    }
    $recherche = trim($recherche);
    if ($recherche !== '') {
        $like = '%' . addcslashes($recherche, '%_\\') . '%';
        $sql .= ' AND (p.nom LIKE :q1 OR p.description LIKE :q2 OR c.nom LIKE :q3)';
        $params += [':q1' => $like, ':q2' => $like, ':q3' => $like];
    }
    $sql .= ' ORDER BY c.nom, p.nom';
    if ($limite) {
        $sql .= ' LIMIT ' . (int) $limite;
    }
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function produit(int $id): ?array
{
    $stmt = db()->prepare('SELECT p.*, c.nom AS categorie FROM produits p
        LEFT JOIN categories c ON c.id = p.categorie_id WHERE p.id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch() ?: null;
}

/**
 * Carte produit (grille du catalogue, de la recherche et de l'accueil).
 * $retour : page où revenir après l'ajout au panier.
 */
function carte_produit(array $p, string $retour): string
{
    $fiche = e(url('site/backend/view_product.php?id=' . (int) $p['id']));
    $enStock = (int) $p['stock'] > 0;
    $html = '<div class="col"><article class="card product-card h-100">'
        . '<a href="' . $fiche . '"><img src="' . e(produit_image($p['image_url'])) . '" class="card-img-top" alt="' . e($p['nom']) . '" loading="lazy" width="400" height="300"></a>'
        . '<div class="card-body d-flex flex-column">'
        . ($p['categorie'] ? '<p class="small text-body-secondary mb-1">' . e($p['categorie']) . '</p>' : '')
        . '<h2 class="card-title"><a class="stretched-link-none text-reset text-decoration-none" href="' . $fiche . '">' . e($p['nom']) . '</a></h2>'
        . '<p class="card-text small text-body-secondary flex-grow-1">' . e($p['description']) . '</p>'
        . '<div class="d-flex align-items-center justify-content-between gap-2 mt-2">'
        . '<span class="price">' . e(prix($p['prix'])) . '</span>';
    if ($enStock) {
        $html .= '<form action="' . e(url('site/backend/panier.php')) . '" method="post">'
            . csrf_field()
            . '<input type="hidden" name="action" value="ajouter">'
            . '<input type="hidden" name="id_produit" value="' . (int) $p['id'] . '">'
            . '<input type="hidden" name="quantite" value="1">'
            . '<input type="hidden" name="retour" value="' . e($retour) . '">'
            . '<button type="submit" class="btn btn-primary btn-sm" aria-label="Ajouter ' . e($p['nom']) . ' au panier">'
            . '<i class="bi bi-bag-plus" aria-hidden="true"></i> Ajouter</button></form>';
    } else {
        $html .= '<span class="badge text-bg-secondary">Rupture de stock</span>';
    }
    return $html . '</div></div></article></div>';
}
