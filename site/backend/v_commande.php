<?php
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();

// Requête SQL pour récupérer toutes les commandes
$sql = "SELECT c.id, c.date_commande, c.montant_total, c.statut,
        COALESCE(CONCAT(u.prenom, ' ', u.nom), 'Client supprimé') AS client,
        GROUP_CONCAT(COALESCE(p.nom, 'produit supprimé') ORDER BY d.id SEPARATOR ', ') AS produit,
        COALESCE(SUM(d.quantite), 0) AS quantite
    FROM commandes c
    LEFT JOIN utilisateurs u ON u.id = c.utilisateur_id
    LEFT JOIN details_commande d ON d.commande_id = c.id
    LEFT JOIN produits p ON p.id = d.produit_id
    GROUP BY c.id, c.date_commande, c.montant_total, c.statut, u.prenom, u.nom
    ORDER BY c.date_commande DESC, c.id DESC";
$rows = db()->query($sql)->fetchAll();

// Vérifier si des résultats ont été trouvés
if ($rows) {
    // Affichage des résultats dans un tableau HTML
    echo "<table border='1'>
    <tr>
    <th>ID</th>
    <th>Date de Commande</th>
    <th>Client</th>
    <th>Produit</th>
    <th>Quantité</th>
    <th>Total</th>
    <th>Statut</th>
    </tr>";

    // Parcourir les lignes de résultats
    foreach ($rows as $row) {
        echo "<tr>";
        echo "<td>" . e($row["id"]) . "</td>";
        echo "<td>" . e($row["date_commande"]) . "</td>";
        echo "<td>" . e($row["client"]) . "</td>";
        echo "<td>" . e($row["produit"]) . "</td>";
        echo "<td>" . e($row["quantite"]) . "</td>";
        echo "<td>" . e($row["montant_total"]) . " FCFA</td>";
        echo "<td>" . e($row["statut"]) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Aucune commande trouvée.";
}

?>
