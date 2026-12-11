<?php
// Assurez-vous que session_start() est appelé avant tout autre contenu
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

// Gérer l'ajout au panier si le formulaire est soumis
if (isset($_POST['ajouter_panier'])) {
    // Vérifier si les données sont définies et non vides
    if (isset($_POST['id_produit']) && isset($_POST['quantite']) && !empty($_POST['id_produit']) && !empty($_POST['quantite'])) {
        $idProduit = $_POST['id_produit'];
        $quantite = $_POST['quantite'];

        // Fonction pour ajouter un produit au panier
        function ajouterAuPanier($idProduit, $quantite, $conn) {
            // Récupérer les détails du produit depuis la base de données
            $sql = "SELECT nom, prix FROM produits WHERE id = $idProduit";
            $result = $conn->query($sql);

            if ($result->num_rows > 0) {
                // Récupérer les données du produit
                $row = $result->fetch_assoc();
                $produit = [
                    'nom' => $row['nom'],
                    'prix' => $row['prix'],
                    'quantite' => $quantite
                ];

                // Ajouter le produit au panier
                $_SESSION['panier'][$idProduit] = $produit;

                // Rediriger vers la page du panier
                header("Location: section3.php");
                exit;
            } else {
                // Le produit n'a pas été trouvé
                echo "Le produit n'a pas été trouvé.";
            }
        }

        ajouterAuPanier($idProduit, $quantite, $conn);
    } else {
        // Gérer le cas où les données sont manquantes ou vides
        echo "Veuillez remplir tous les champs du formulaire.";
    }
}

// Supprimer un produit du panier
if (isset($_GET['action']) && $_GET['action'] == 'supprimer' && isset($_GET['id_produit'])) {
    $idProduit = $_GET['id_produit'];

    if (isset($_SESSION['panier'][$idProduit])) {
        unset($_SESSION['panier'][$idProduit]);
    }

    // Rediriger vers la page du panier
    header("Location: section3.php");
    exit;
}

// Modifier la quantité d'un produit dans le panier
if (isset($_GET['action']) && $_GET['action'] == 'modifier' && isset($_GET['id_produit'])) {
    $idProduit = $_GET['id_produit'];

    if (isset($_SESSION['panier'][$idProduit])) {
        // Exemple pour la modification de la quantité : afficher un formulaire pour changer la quantité
        // ...
    }
}

// Voir les détails d'un produit dans le panier
if (isset($_GET['action']) && $_GET['action'] == 'voir' && isset($_GET['id_produit'])) {
    $idProduit = $_GET['id_produit'];

    if (isset($_SESSION['panier'][$idProduit])) {
        // Exemple pour voir les détails du produit : afficher les détails dans une modal ou une nouvelle page
        // ...
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- Feuille de style Bootstrap -->
    <link rel="stylesheet" href="../../loginpage/bootstrap.css">

    <!-- Feuille de style Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <link rel="shortcut icon" href="regina.jpg" type="image/jpg">
    <title>Regina</title>
    <style>
        /* Styles généraux */
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f0f0f0;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }

        h1 {
            color: #333;
        }

        /* Styles pour le panier */
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px;
        }

        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        /* Styles pour le formulaire */
        form {
            margin-top: 20px;
        }

        form label {
            display: block;
            margin-bottom: 5px;
        }

        form input[type="text"],
        form input[type="number"],
        form input[type="submit"],
        form button {
            padding: 8px 12px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form input[type="submit"],
        form button {
            background-color: #007bff;
            color: #fff;
            border: none;
            cursor: pointer;
        }

        form input[type="submit"]:hover,
        form button:hover {
            background-color: #0056b3;
        }

        /* Style pour les cartes de produits */
        .card {
            border: 1px solid #ccc;
            padding: 10px;
            margin: 10px;
            width: 300px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .card img {
            max-width: 100%;
            height: auto;
        }

        .card-title {
            font-size: 18px;
            font-weight: bold;
            margin: 10px 0;
        }

        .card-text {
            font-size: 14px;
            margin: 10px 0;
        }

        .price {
            font-size: 16px;
            font-weight: bold;
            color: #007bff; /* Couleur du prix */
            margin: 10px 0;
        }

        .buy-button {
            background-color: #007bff; /* Couleur du bouton */
            color: #fff; /* Couleur du texte du bouton */
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .buy-button:hover {
            background-color: #0056b3; /* Couleur du bouton au survol */
        }

        /* Style de base du bouton */
        .input-submit {
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 10px 20px;
            cursor: pointer;
            position: relative;
            overflow: hidden;
        }

        /* Style de l'effet d'animation */
        .input-submit::before {
            content: "";
            position: absolute;
            top: 50%;
            left: 50%;
            width: 300%;
            height: 300%;
            background-color: rgba(255, 255, 255, 0.2);
            transition: transform 0.5s ease;
            border-radius: 50%;
            z-index: 0;
            transform: translate(-50%, -50%) scale(0);
        }

        /* Style du texte du bouton */
        .input-submit span {
            position: relative;
            z-index: 1;
        }

        /* Animation lors du survol */
        .input-submit:hover::before {
            transform: translate(-50%, -50%) scale(1);
        }
    </style>
            <!-- CSS pour le style des boutons et la responsivité -->
            <style>
            .btn {
                display: inline-block;
                padding: 10px;
                font-size: 1em;
                border-radius: 5px;
                text-align: center;
                transition: background-color 0.3s ease, transform 0.3s ease;
                color: white;
                text-decoration: none;
            }
            .edit {
                color: #17B81F;
            }
            .edit:hover {
                color: #0F750F;
                transform: scale(1.05);
            }
            .view {
                color: #007bff;
            }
            .view:hover {
                color: #0056b3;
                transform: scale(1.05);
            }
            .delete {
                color: #dc3545;
            }
            .delete:hover {
                color: #c82333;
                transform: scale(1.05);
            }
            .m-1 {
                margin: 5px;
            }
        
            /* Responsivité */
            @media (max-width: 768px) {
                .btn {
                    font-size: 0.9em;
                    padding: 8px;
                }
            }
            @media (max-width: 480px) {
                .btn {
                    width: 100%;
                    margin-bottom: 5px;
                }
                .btn i {
                    margin-right: 8px;
                }
            }
        </style>
</head>
<body>
    <?php require "header.php"; ?>
    <h1>Panier</h1>

    <!-- Affichage du panier -->
    <?php
    if (isset($_SESSION['panier'])) {
        $panier = $_SESSION['panier'];
        $total = 0;

        echo '<table>';
        echo '<tr><th>Nom du produit</th><th>Quantité</th><th>Prix unitaire</th><th>Action</th></tr>';
        
        $total = 0;
        foreach ($panier as $key => $produit) {
            echo '<tr>';
            echo '<td>' . htmlspecialchars($produit['nom']) . '</td>';
            echo '<td>' . htmlspecialchars($produit['quantite']) . '</td>';
            echo '<td>' . htmlspecialchars($produit['prix']) . ' FCFA</td>';
            echo '<td>';
            echo '<a href="../backend/view_product.php?id=' . urlencode($key) . '" class="view" title="Voir le produit"><i class="fas fa-eye"></i></a>';
            echo '<a href="../backend/edit_product.php?id=' . urlencode($key) . '" class="edit" title="Modifier le produit"><i class="fas fa-edit"></i></a>';
            echo '<a href="../backend/delete_product.php?id=' . urlencode($key) . '" class="delete" title="Supprimer le produit" onclick="return confirm(\'Êtes-vous sûr de vouloir supprimer ce produit ?\');"><i class="fas fa-trash-alt"></i></a>';
            echo '</td>';
            echo '</tr>';
        
            // Calcul du total
            $total += $produit['prix'] * $produit['quantite'];
        }
        
        

        
        
        
        echo '<tr><td colspan="3">Total</td><td>' . htmlspecialchars($total) . ' FCFA</td></tr>';
        echo '</table>';
    } else {
        echo '<p>Le panier est vide.</p>';
    }
    ?>

    <!-- Formulaire d'ajout de produit -->
    <h2>Ajouter un produit au panier</h2>
    <form method="post" action="section3.php">
        <label for="id_produit">ID du produit :</label>
        <input type="text" id="id_produit" name="id_produit" required>

        <label for="quantite">Quantité :</label>
        <input type="number" id="quantite" name="quantite" min="1" required>

        <input type="submit" name="ajouter_panier" value="Ajouter au panier">
    </form>

    <!-- Formulaire de commande -->
    <h2>Commander</h2>
    <form method="post" action="../backend/commande.php">
        <input type="checkbox" id="confirmer_commande" name="confirmer_commande" required>
        <label for="confirmer_commande">Je confirme ma commande</label>
        <br>
        <input type="submit" value="Passer la commande">
    </form>
</body>
</html>
