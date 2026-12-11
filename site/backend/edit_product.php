<?php
// Assurez-vous que session_start() est appelé avant tout autre contenu
session_start();

// Vérifier si l'ID du produit est défini dans l'URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("ID du produit manquant.");
}

$idProduit = $_GET['id'];

// Vérifier si le produit existe dans le panier
if (!isset($_SESSION['panier'][$idProduit])) {
    die("Produit introuvable dans le panier.");
}

// Gérer la soumission du formulaire pour mettre à jour ou supprimer le produit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['modifier_quantite']) && isset($_POST['quantite']) && !empty($_POST['quantite'])) {
        $nouvelleQuantite = intval($_POST['quantite']);
        if ($nouvelleQuantite > 0) {
            $_SESSION['panier'][$idProduit]['quantite'] = $nouvelleQuantite;
        } else {
            unset($_SESSION['panier'][$idProduit]);
        }
        header("Location: ../frontend/section3.php");
        exit;
    } elseif (isset($_POST['supprimer_produit'])) {
        unset($_SESSION['panier'][$idProduit]);
        header("Location: ../frontend/section3.php");
        exit;
    }
}

// Récupérer les détails du produit à partir du panier
$produit = $_SESSION['panier'][$idProduit];
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier le produit</title>
    <link rel="stylesheet" href="../../loginpage/bootstrap.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 20px;
            background-color: #f0f0f0;
        }

        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
        }

        .form-group input[type="number"],
        .form-group input[type="submit"],
        .form-group button {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .form-group input[type="submit"],
        .form-group button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        .form-group input[type="submit"]:hover,
        .form-group button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Modifier le produit</h1>
        <form action="edit_product.php?id=<?php echo htmlspecialchars($idProduit); ?>" method="post">
            <div class="form-group">
                <label for="quantite">Quantité:</label>
                <input type="number" name="quantite" id="quantite" value="<?php echo htmlspecialchars($produit['quantite']); ?>" min="1" required>
            </div>
            <div class="form-group">
                <input type="submit" name="modifier_quantite" value="Modifier la quantité">
            </div>
            <div class="form-group">
                <button type="submit" name="supprimer_produit">Supprimer le produit</button>
            </div>
        </form>
        <button class="btn-retour" onclick="window.history.back();" style="background-color:red; color:white;">Retour</button>
    </div>
</body>
</html>
