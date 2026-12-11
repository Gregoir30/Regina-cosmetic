<?php
require_once __DIR__ . '/../../includes/security.php';
require_login();

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "base2";

try {
    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Gestion des actions (validation, modification, suppression)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['valider_commande'])) {
        if (!empty($_SESSION['panier'])) {
            try {
                $montant_total = 0;
                foreach ($_SESSION['panier'] as $produit) {
                    $montant_total += $produit['prix'] * $produit['quantite'];
                }

                $stmt = $db->prepare("INSERT INTO commandes (utilisateur_id, montant_total, date_commande) VALUES (:utilisateur_id, :montant_total, NOW())");
                $stmt->bindParam(':utilisateur_id', $_SESSION['utilisateur_id']);
                $stmt->bindParam(':montant_total', $montant_total);
                $stmt->execute();

                unset($_SESSION['panier']);
                header("Location: https://wa.me/message/KSKZCGZPXVSPN1");
                exit;
            } catch (PDOException $e) {
                header("Location: ../frontend/section3.php?erreur=1");
                exit;
            }
        } else {
            header("Location: ../frontend/section3.php?erreur=2");
            exit;
        }
    } elseif (isset($_POST['modifier_produit']) && isset($_POST['quantite']) && isset($_POST['id'])) {
        $quantite = intval($_POST['quantite']);
        $idProduit = $_POST['id'];
        if ($quantite > 0) {
            $_SESSION['panier'][$idProduit]['quantite'] = $quantite;
        } else {
            unset($_SESSION['panier'][$idProduit]);
        }
    } elseif (isset($_POST['supprimer_produit']) && isset($_POST['id'])) {
        $idProduit = $_POST['id'];
        unset($_SESSION['panier'][$idProduit]);
    }
}

// Récupérer les commandes pour affichage
$commandes = [];
try {
    $sql = "SELECT * FROM commandes";
    $stmt = $db->prepare($sql);
    $stmt->execute();
    if ($stmt->rowCount() > 0) {
        $commandes = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du Panier</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .btn-retour {
            background-color: red;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Gestion du Panier</h1>

    <?php if (!empty($_SESSION['panier'])): ?>
        <h2>Votre Panier</h2>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Quantité</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['panier'] as $key => $produit): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                        <td><?php echo htmlspecialchars($produit['quantite']); ?></td>
                        <td><?php echo htmlspecialchars($produit['prix']); ?> FCFA</td>
                        <td>
                            <form method="post" style="display:inline;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?php echo $key; ?>">
                                <input type="number" name="quantite" value="<?php echo htmlspecialchars($produit['quantite']); ?>" min="0">
                                <button type="submit" name="modifier_produit">Modifier</button>
                            </form>
                            <form method="post" style="display:inline;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?php echo $key; ?>">
                                <button type="submit" name="supprimer_produit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post">
            <?= csrf_field() ?>
            <button type="submit" name="valider_commande">Valider la commande</button>
        </form>
    <?php else: ?>
        <p>Votre panier est vide.</p>
    <?php endif; ?>

    <h2>Liste des Commandes</h2>
    <?php if (!empty($commandes)): ?>
        <table>
            <thead>
                <tr>
                    <th>ID Commande</th>
                    <th>ID Utilisateur</th>
                    <th>Date Commande</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($commande['id']); ?></td>
                        <td><?php echo htmlspecialchars($commande['utilisateur_id']); ?></td>
                        <td><?php echo htmlspecialchars($commande['date_commande']); ?></td>
                        <td><?php echo htmlspecialchars($commande['montant_total']); ?> FCFA</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune commande trouvée.</p>
    <?php endif; ?>

    <button class="btn-retour" onclick="window.history.back();">X</button>
</body>
</html>
