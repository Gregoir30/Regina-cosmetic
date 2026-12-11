<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="regina.jpg" type="image/jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Liste des Produits</title>
    <style>
        /* Ajoutez vos styles CSS ici */
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 1200px;
            margin: 20px auto;
            padding: 20px;
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        .category-section {
            margin-bottom: 40px;
        }

        .category-title {
            font-size: 1.8rem;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 20px;
            border-bottom: 2px solid #007bff;
            padding-bottom: 5px;
        }

        .products-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .card {
            background-color: #fff;
            border: 1px solid #ddd;
            border-radius: 8px;
            overflow: hidden;
            transition: transform 0.3s ease;
        }

        .card:hover {
            transform: scale(1.05);
        }

        .card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-body {
            padding: 20px;
        }

        .card-title {
            font-size: 1.2rem;
            font-weight: bold;
            margin-bottom: 10px;
        }

        .card-text {
            margin-bottom: 15px;
        }

        .price {
            font-size: 1.1rem;
            font-weight: bold;
            color: #007bff;
            margin-bottom: 10px;
        }

        .numéro {
            font-size: 0.9rem;
            color: #6c757d;
        }

        .buy-button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .buy-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <?php
    require_once __DIR__ . '/../../includes/security.php';
    start_session();
    require "header.php"; // Inclure le header
    ?>

    <h1>Liste des Produits</h1>

    <!-- Contenu de la page -->
    <div class="container">
        <?php
        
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

        // Requête SQL pour récupérer les produits par catégorie
        $sql = "SELECT p.id AS id_produit, p.nom AS nom_produit, p.description, p.prix, p.image_url, c.nom AS nom_categorie
                FROM produits p
                INNER JOIN categories c ON p.categorie_id = c.id
                ORDER BY c.nom, p.nom";
        $result = $conn->query($sql);

        // Tableau pour stocker les produits par catégorie
        $produits_par_categorie = [];

        if ($result->num_rows > 0) {
            // Organiser les produits par catégorie
            while ($row = $result->fetch_assoc()) {
                $produits_par_categorie[$row["nom_categorie"]][] = $row;
            }

            // Afficher les produits par catégorie
            foreach ($produits_par_categorie as $categorie => $produits) {
                echo '<div class="category-section">';
                echo '<h2 class="category-title">' . e($categorie) . '</h2>';
                echo '<div class="products-container">';

                foreach ($produits as $produit) {
                    echo '<div class="card">';
                    echo '<img src="' . e($produit["image_url"]) . '" alt="' . e($produit["nom_produit"]) . '">';
                    echo '<div class="card-body">';
                    echo '<h3 class="card-title">' . e($produit["nom_produit"]) . '</h3>';
                    echo '<p class="card-text">' . e($produit["description"]) . '</p>';
                    echo '<p class="price">' . e($produit["prix"]) . ' €</p>';
                    echo '<p class="numéro">Produit ID: ' . e($produit["id_produit"]) . '</p>';

                    if (isset($_SESSION['user_id'])) {
                        echo '<form action="section3.php" method="post">';
                        echo '<input type="hidden" name="id_produit" value="' . e($produit["id_produit"]) . '">';
                        echo '<input type="hidden" name="quantite" value="1">';
                        echo '<button type="submit" class="buy-button" name="ajouter_panier"><i class="bi bi-cart-fill"></i> Ajouter au panier</button>';
                        echo '</form>';
                    } else {
                        echo '<p>Veuillez vous connecter pour effectuer un achat.</p>';
                    }

                    echo '</div>';
                    echo '</div>';
                }

                echo '</div>';
                echo '</div>';
            }
        } else {
            echo "Aucun produit trouvé.";
        }

        // Fermer la connexion à la base de données
        $conn->close();
        ?>
    </div>

    <?php require "footer.php"; // Inclure le footer ?>
</body>
</html>
