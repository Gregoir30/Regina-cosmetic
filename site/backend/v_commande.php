<?php
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();

// Requête SQL pour récupérer toutes les commandes
$sql = "SELECT * FROM commandes";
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
    </tr>";

    // Parcourir les lignes de résultats
    foreach ($rows as $row) {
        echo "<tr>";
        echo "<td>" . e($row["id"]) . "</td>";
        echo "<td>" . e($row["date_commande"]) . "</td>";
        echo "<td>" . e($row["client"]) . "</td>";
        echo "<td>" . e($row["produit"]) . "</td>";
        echo "<td>" . e($row["quantite"]) . "</td>";
        echo "</tr>";
    }

    echo "</table>";
} else {
    echo "Aucune commande trouvée.";
}

?>
