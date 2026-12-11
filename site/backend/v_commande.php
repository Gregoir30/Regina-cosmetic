<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();
// Connexion à la base de données
$servername = "localhost"; // Nom du serveur MySQL
$username = "root"; // Nom d'utilisateur MySQL
$password = ""; // Mot de passe MySQL
$database = "base2"; // Nom de la base de données

// Connexion à la base de données MySQL
$conn = mysqli_connect($servername, $username, $password, $database);

// Vérifier la connexion
if (!$conn) {
    die("La connexion a échoué : " . mysqli_connect_error());
}

// Requête SQL pour récupérer toutes les commandes
$sql = "SELECT * FROM commandes";
$result = mysqli_query($conn, $sql);

// Vérifier si des résultats ont été trouvés
if (mysqli_num_rows($result) > 0) {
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
    while ($row = mysqli_fetch_assoc($result)) {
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

// Fermer la connexion à la base de données
mysqli_close($conn);
?>
