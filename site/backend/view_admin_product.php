<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "base2";

try {
    // Connexion à la base de données avec PDO
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données: " . $e->getMessage());
}

// Vérifie si l'ID du produit est passé en paramètre
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id_produit = $_GET['id'];

    try {
        // Préparation et exécution de la requête SQL pour récupérer les informations du produit
        $sql = "SELECT * FROM produits WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id_produit, PDO::PARAM_INT);
        $stmt->execute();

        // Récupère les données du produit
        $produit = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$produit) {
            die("Produit introuvable.");
        }
    } catch (PDOException $e) {
        die("Erreur de connexion à la base de données: " . $e->getMessage());
    }
} else {
    die("ID de produit invalide.");
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Détails du produit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            color: #333;
        }

        .container {
            width: 80%;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #007bff;
            margin-bottom: 20px;
        }

        .product-details {
            margin-bottom: 20px;
        }

        .product-details label {
            font-weight: bold;
            display: block;
            margin-bottom: 5px;
        }

        .product-details p {
            margin: 0;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            background-color: #fafafa;
        }

        .product-image img {
            max-width: 100%;
            height: auto;
            border-radius: 4px;
        }

        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
        }

        .back-link:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Détails du produit</h1>

        <div class="product-details">
            <div class="product-image">
                <?php if (!empty($produit['image_url'])): ?>
                    <img src="<?php echo htmlspecialchars($produit['image_url']); ?>" alt="<?php echo htmlspecialchars($produit['nom']); ?>">
                <?php else: ?>
                    <p>Aucune image disponible.</p>
                <?php endif; ?>
            </div>
            <label for="nom">Nom du produit:</label>
            <p><?php echo htmlspecialchars($produit['nom']); ?></p>

            <label for="description">Description:</label>
            <p><?php echo htmlspecialchars($produit['description']); ?></p>

            <label for="prix">Prix:</label>
            <p><?php echo htmlspecialchars($produit['prix']); ?> €</p>

            <label for="categorie">Catégorie:</label>
            <?php
            try {
                // Récupération du nom de la catégorie
                $sql = "SELECT nom FROM categories WHERE id = :categorie_id";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':categorie_id', $produit['categorie_id'], PDO::PARAM_INT);
                $stmt->execute();
                $categorie = $stmt->fetch(PDO::FETCH_ASSOC);
                $categorie_nom = $categorie ? htmlspecialchars($categorie['nom']) : 'Catégorie inconnue';
            } catch (PDOException $e) {
                $categorie_nom = 'Erreur lors de la récupération de la catégorie';
            }
            ?>
            <p><?php echo $categorie_nom; ?></p>

            <label for="stock">Stock:</label>
            <p><?php echo htmlspecialchars($produit['stock']); ?> unités</p>
        </div>

        <a href="../frontend/admin.php" class="back-link">Retour à la liste des produits</a>
    </div>
</body>
</html>
