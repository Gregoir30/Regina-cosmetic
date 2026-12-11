<?php
session_start();

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "base2";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérifier la connexion
if ($conn->connect_error) {
    die("La connexion a échoué : " . $conn->connect_error);
}

// Récupérer l'ID du produit depuis l'URL
if (isset($_GET['id'])) {
    $idProduit = intval($_GET['id']);

    // Requête pour récupérer les informations du produit
    $sql = "SELECT * FROM produits WHERE id = $idProduit";
    $result = $conn->query($sql);

    if ($result->num_rows > 0) {
        // Récupérer les données du produit
        $produit = $result->fetch_assoc();
    } else {
        echo "Produit non trouvé.";
        exit;
    }
} else {
    echo "ID de produit manquant dans l'URL.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../loginpage/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="shortcut icon" href="regina.jpg" type="image/jpg">
    <title>Regina - Détails du produit</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
            
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin-top: 50px;
        }

        h1 {
            color: #333;
            margin-bottom: 20px;
        }

        .product-details {
            margin-top: 20px;
        }

        .product-details label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        .product-details p {
            margin-top: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
    <button class="btn-retour" onclick="window.history.back();" style="background-color:red; color:white;margin-right: 10px;">X</button>
    <h1>Détails du produit</h1>

        <div class="product-details">
            <label>Nom :</label>
            <p><?php echo htmlspecialchars($produit['nom']); ?></p>

            <label>Description :</label>
            <p><?php echo htmlspecialchars($produit['description']); ?></p>

            <label>Prix :</label>
            <p><?php echo htmlspecialchars($produit['prix']); ?> FCFA</p>

            <label>Quantité en stock :</label>
            <p><?php echo htmlspecialchars($produit['stock']); ?></p>
        </div>
    </div>
</body>
</html>

<?php
$conn->close();
?>
