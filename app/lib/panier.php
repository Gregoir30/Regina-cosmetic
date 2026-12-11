<?php
/**
 * Panier stocké en session : $_SESSION['panier'][idProduit] = ['quantite' => n].
 * Les noms et prix sont toujours relus en base à l'affichage.
 */

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/security.php';

const PANIER_QTE_MAX = 99;

function panier_ajouter(int $idProduit, int $quantite): bool
{
    start_session();
    $stmt = db()->prepare('SELECT stock FROM produits WHERE id = ?');
    $stmt->execute([$idProduit]);
    $stock = $stmt->fetchColumn();
    if ($stock === false || $quantite < 1) {
        return false;
    }
    $actuelle = (int) ($_SESSION['panier'][$idProduit]['quantite'] ?? 0);
    $_SESSION['panier'][$idProduit] = ['quantite' => min($actuelle + $quantite, PANIER_QTE_MAX, max((int) $stock, 1))];
    return true;
}

function panier_modifier(int $idProduit, int $quantite): void
{
    start_session();
    if (!isset($_SESSION['panier'][$idProduit])) {
        return;
    }
    if ($quantite < 1) {
        unset($_SESSION['panier'][$idProduit]);
    } else {
        $_SESSION['panier'][$idProduit]['quantite'] = min($quantite, PANIER_QTE_MAX);
    }
}

function panier_supprimer(int $idProduit): void
{
    start_session();
    unset($_SESSION['panier'][$idProduit]);
}

/**
 * Lignes du panier avec les données à jour (les produits supprimés entre-temps
 * sont retirés) et total.
 *
 * @return array{lignes: array, total: float, articles: int}
 */
function panier_contenu(): array
{
    start_session();
    $panier = $_SESSION['panier'] ?? [];
    if (!$panier) {
        return ['lignes' => [], 'total' => 0.0, 'articles' => 0];
    }
    $ids = array_map('intval', array_keys($panier));
    $marqueurs = implode(',', array_fill(0, count($ids), '?'));
    $stmt = db()->prepare("SELECT id, nom, prix, image_url, stock FROM produits WHERE id IN ($marqueurs)");
    $stmt->execute($ids);

    $lignes = [];
    $total = 0.0;
    $articles = 0;
    $trouves = [];
    foreach ($stmt->fetchAll() as $p) {
        $q = (int) $panier[$p['id']]['quantite'];
        $sousTotal = round((float) $p['prix'] * $q, 2);
        $lignes[] = $p + ['quantite' => $q, 'sous_total' => $sousTotal];
        $total += $sousTotal;
        $articles += $q;
        $trouves[] = (int) $p['id'];
    }
    // Nettoie les produits qui n'existent plus
    foreach (array_diff($ids, $trouves) as $absent) {
        unset($_SESSION['panier'][$absent]);
    }
    return ['lignes' => $lignes, 'total' => round($total, 2), 'articles' => $articles];
}

/**
 * Adresse de retour sûre : une URL interne au site (produite par route()), jamais un
 * autre domaine ; sinon $defaut.
 */
function chemin_retour(?string $retour, string $defaut): string
{
    $retour = (string) $retour;
    if (str_starts_with($retour, url(''))
        && !str_starts_with($retour, '//')
        && !str_contains($retour, '..')
        && preg_match('#^/[A-Za-z0-9_\-/.~%?=&+]*$#', $retour)) {
        return $retour;
    }
    return $defaut;
}
