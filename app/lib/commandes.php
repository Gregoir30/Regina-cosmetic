<?php
/**
 * Gestion des commandes.
 */

require_once __DIR__ . '/db.php';

/**
 * Enregistre une commande à partir du panier de session.
 *
 * Les prix sont relus en base (le panier ne sert qu'aux identifiants et
 * quantités) ; commande et lignes sont écrites dans une même transaction.
 *
 * @param array<int|string, array{quantite:int}> $panier
 * @return int identifiant de la commande créée
 * @throws RuntimeException si le panier est vide ou ne contient aucun produit valide
 */
function creer_commande(int $utilisateurId, array $panier): int
{
    $quantites = [];
    foreach ($panier as $idProduit => $ligne) {
        $id = (int) $idProduit;
        $quantite = (int) ($ligne['quantite'] ?? 0);
        if ($id > 0 && $quantite > 0) {
            $quantites[$id] = $quantite;
        }
    }
    if (!$quantites) {
        throw new RuntimeException('Panier vide.');
    }

    $pdo = db();
    $marqueurs = implode(',', array_fill(0, count($quantites), '?'));
    $stmt = $pdo->prepare("SELECT id, prix FROM produits WHERE id IN ($marqueurs)");
    $stmt->execute(array_keys($quantites));
    $prix = $stmt->fetchAll(PDO::FETCH_KEY_PAIR);
    if (!$prix) {
        throw new RuntimeException('Aucun produit du panier n\'existe encore.');
    }

    $pdo->beginTransaction();
    try {
        $pdo->prepare('INSERT INTO commandes (utilisateur_id, montant_total) VALUES (?, 0)')
            ->execute([$utilisateurId]);
        $commandeId = (int) $pdo->lastInsertId();

        $ligne = $pdo->prepare('INSERT INTO details_commande
            (commande_id, produit_id, quantite, prix_unitaire, sous_total) VALUES (?, ?, ?, ?, ?)');
        $total = 0.0;
        foreach ($prix as $id => $prixUnitaire) {
            $sousTotal = round($prixUnitaire * $quantites[$id], 2);
            $total += $sousTotal;
            $ligne->execute([$commandeId, $id, $quantites[$id], $prixUnitaire, $sousTotal]);
        }

        $pdo->prepare('UPDATE commandes SET montant_total = ? WHERE id = ?')
            ->execute([round($total, 2), $commandeId]);
        $pdo->commit();
        return $commandeId;
    } catch (Throwable $e) {
        $pdo->rollBack();
        throw $e;
    }
}

/**
 * Commandes d'un utilisateur, les plus récentes d'abord, avec le détail des
 * articles sous forme de texte (« 2 × Crème, 1 × Savon »).
 */
function commandes_utilisateur(int $utilisateurId): array
{
    $stmt = db()->prepare("SELECT c.id, c.date_commande, c.montant_total, c.statut,
            GROUP_CONCAT(CONCAT(d.quantite, ' × ', COALESCE(p.nom, 'produit supprimé'))
                         ORDER BY d.id SEPARATOR ', ') AS details
        FROM commandes c
        LEFT JOIN details_commande d ON d.commande_id = c.id
        LEFT JOIN produits p ON p.id = d.produit_id
        WHERE c.utilisateur_id = ?
        GROUP BY c.id, c.date_commande, c.montant_total, c.statut
        ORDER BY c.date_commande DESC, c.id DESC");
    $stmt->execute([$utilisateurId]);
    return $stmt->fetchAll();
}
