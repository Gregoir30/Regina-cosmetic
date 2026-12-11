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

// Initialisation des variables pour le message de succès ou d'erreur
$message = '';
$success = false;

// Traitement du formulaire de mise à jour
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    csrf_check();
    // Vérifie que tous les champs requis sont présents
    if (isset($_POST['id']) && is_numeric($_POST['id']) &&
        isset($_POST['nom']) && !empty($_POST['nom']) &&
        isset($_POST['description']) && !empty($_POST['description']) &&
        isset($_POST['prix']) && is_numeric($_POST['prix']) &&
        isset($_POST['categorie']) && !empty($_POST['categorie']) &&
        isset($_POST['stock']) && is_numeric($_POST['stock']) &&
        isset($_POST['image_url']) && !empty($_POST['image_url'])) {

        $id_produit = $_POST['id'];
        $nom = $_POST['nom'];
        $description = $_POST['description'];
        $prix = $_POST['prix'];
        $categorie_id = $_POST['categorie']; // Utilisation de categorie_id
        $stock = $_POST['stock'];
        $image_url = $_POST['image_url'];

        try {
            // Préparation de la requête SQL de mise à jour
            $sql = "UPDATE produits SET 
                        nom = :nom,
                        description = :description,
                        prix = :prix,
                        categorie_id = :categorie_id, 
                        stock = :stock,
                        image_url = :image_url 
                    WHERE id = :id";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
            $stmt->bindParam(':prix', $prix, PDO::PARAM_STR);
            $stmt->bindParam(':categorie_id', $categorie_id, PDO::PARAM_INT); // Mise à jour pour categorie_id
            $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);
            $stmt->bindParam(':image_url', $image_url, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id_produit, PDO::PARAM_INT);

            // Exécution de la requête
            if ($stmt->execute()) {
                $message = 'Le produit a été mis à jour avec succès.';
                $success = true;
                header('location:../frontend/admin.php');
                exit(); // Assurez-vous d'arrêter le script après la redirection
            } else {
                $message = 'Une erreur est survenue lors de la mise à jour du produit.';
            }
        } catch (PDOException $e) {
            $message = "Erreur de connexion à la base de données: " . $e->getMessage();
        }
    } else {
        $message = 'Veuillez remplir tous les champs correctement.';
    }
}

// Récupération des informations du produit pour l'affichage du formulaire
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
    <title>Modifier le produit</title>
    <style>
        /* Style global pour le corps de la page */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
            color: #333;
        }

        /* Style pour le conteneur du formulaire */
        .container {
            width: 80%;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        /* Style pour les titres */
        h1, h2 {
            color: #007bff;
            margin-bottom: 20px;
        }

        /* Style pour les labels du formulaire */
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: bold;
        }

        /* Style pour les champs de formulaire */
        input[type="text"], input[type="number"], input[type="url"], textarea, select {
            width: 100%;
            padding: 10px;
            margin-bottom: 20px;
            border: 1px solid #ddd;
            border-radius: 4px;
            box-sizing: border-box;
        }

        /* Style pour les boutons de formulaire */
        input[type="submit"] {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            font-size: 16px;
        }

        /* Style pour les boutons de formulaire au survol */
        input[type="submit"]:hover {
            background-color: #0056b3;
        }

        /* Style pour les messages de succès ou d'erreur */
        p {
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        p span {
            display: block;
            padding: 10px;
            border-radius: 4px;
        }

        p span[style*='color:green;'] {
            background-color: #d4edda;
            color: #155724;
        }

        p span[style*='color:red;'] {
            background-color: #f8d7da;
            color: #721c24;
        }

        /* Style pour les zones de texte */
        textarea {
            height: 150px;
            resize: vertical;
        }
    </style>
</head>
<body>
    <div class="container">
        <?php if ($message): ?>
            <p><?php echo $success ? "<span style='color:green;'>$message</span>" : "<span style='color:red;'>$message</span>"; ?></p>
        <?php endif; ?>

        <form action="" method="post">
            <?= csrf_field() ?>
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($produit['id']); ?>">
            <label for="nom">Nom du produit:</label>
            <input type="text" id="nom" name="nom" value="<?php echo htmlspecialchars($produit['nom']); ?>" required><br>
            <label for="description">Description:</label>
            <textarea id="description" name="description" required><?php echo htmlspecialchars($produit['description']); ?></textarea><br>
            <label for="prix">Prix:</label>
            <input type="number" id="prix" name="prix" step="0.01" value="<?php echo htmlspecialchars($produit['prix']); ?>" required><br>
            <label for="categorie">Catégorie:</label>
            <select name="categorie" id="categorie" required>
                <option value="">Sélectionnez une catégorie</option>
                <?php
                $sql = "SELECT * FROM categories";
                $stmt = $conn->query($sql);
                if ($stmt->rowCount() > 0) {
                    while ($categorie = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $selected = $categorie['id'] == $produit['categorie_id'] ? 'selected' : ''; // Assurez-vous de faire correspondre avec le nom de la colonne correcte
                        echo '<option value="'.$categorie['id'].'" '.$selected.'>'.htmlspecialchars($categorie['nom']).'</option>';
                    }
                } else {
                    echo '<option value="">Aucune catégorie disponible</option>';
                }
                ?>
            </select><br>
            <label for="stock">Stock:</label>
            <input type="number" id="stock" name="stock" value="<?php echo htmlspecialchars($produit['stock']); ?>" required><br>
            <label for="image_url">URL de l'image:</label>
            <input type="text" id="image_url" name="image_url" value="<?php echo htmlspecialchars($produit['image_url']); ?>" required><br>
            <input type="submit" value="Mettre à jour">
        </form>
    </div>
</body>
</html>
