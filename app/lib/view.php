<?php
/**
 * Helpers d'affichage partagés par les pages.
 */

require_once __DIR__ . '/security.php';

/**
 * Information de la boutique (voir config['boutique']).
 */
function boutique(string $cle): string
{
    return (string) (app_config()['boutique'][$cle] ?? '');
}

/**
 * Prix formaté selon l'usage français, avec la devise de la boutique : « 22,99 € ».
 */
function prix($montant): string
{
    return number_format((float) $montant, 2, ',', "\u{202F}") . "\u{00A0}" . boutique('devise');
}

/**
 * Date lisible : « 11/12/2026 à 00:52 ».
 */
function date_fr(?string $date, bool $heure = true): string
{
    if (!$date) {
        return '';
    }
    $ts = strtotime($date);
    return $ts === false ? $date : date($heure ? 'd/m/Y \à H:i' : 'd/m/Y', $ts);
}

/**
 * URL d'image de produit : adresse absolue, fichier présent dans
 * asset/img/produits/, ou image par défaut si le fichier n'existe pas.
 */
function produit_image(?string $imageUrl): string
{
    $imageUrl = trim((string) $imageUrl);
    if (preg_match('#^https?://#i', $imageUrl)) {
        return $imageUrl;
    }
    $fichier = basename($imageUrl);
    if ($fichier !== '' && is_file(PUBLIC_ROOT . '/asset/img/produits/' . $fichier)) {
        return url('asset/img/produits/' . $fichier);
    }
    return url('asset/img/produit-placeholder.svg');
}

/**
 * Nombre d'articles dans le panier de session.
 */
function panier_compte(): int
{
    start_session();
    return array_sum(array_map(fn ($l) => (int) ($l['quantite'] ?? 0), $_SESSION['panier'] ?? []));
}

/**
 * Libellé et couleur Bootstrap d'un statut de commande.
 */
function statut_commande(string $statut): string
{
    $styles = [
        'en attente' => ['warning', 'En attente'],
        'traitee'    => ['info', 'Traitée'],
        'expediee'   => ['primary', 'Expédiée'],
        'livree'     => ['success', 'Livrée'],
        'annulee'    => ['secondary', 'Annulée'],
    ];
    [$couleur, $libelle] = $styles[$statut] ?? ['secondary', $statut];
    return '<span class="badge text-bg-' . $couleur . '">' . e($libelle) . '</span>';
}
