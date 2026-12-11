<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de la Recherche</title>
    <style>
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

        .search-bar {
            text-align: center;
            margin-bottom: 20px;
        }

        .search-bar input {
            padding: 10px;
            width: 80%;
            max-width: 600px;
            border: 1px solid #ddd;
            border-radius: 5px;
            font-size: 16px;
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
            position: relative;
            overflow: hidden;
        }

        .buy-button:hover {
            background-color: #0056b3;
        }

        .buy-button::after {
            content: '\2713';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.3);
            font-size: 24px;
            line-height: 40px;
            text-align: center;
            transition: opacity 0.3s ease;
            opacity: 0;
        }

        .buy-button:hover::after {
            opacity: 1;
        }

        .buy-button i {
            margin-right: 5px;
        }
    </style>
</head>
<body>
    <header>
        <?php require "../frontend/header.php"; ?>
    </header>
    <div class="container">
        <h1>Résultats de la Recherche</h1>
        <button type="button"><a href="../frontend/index2.php">Retour</a></button>
        <div class="search-bar">
            <input type="text" id="searchInput" onkeyup="filterFunction()" placeholder="Rechercher des produits...">
        </div>
        <div class="products-container">
            <?php
            session_start();

            if (!isset($_SESSION['user_id'])) {
                echo "<p>Veuillez vous connecter pour effectuer une recherche.</p>";
                exit();
            }

            if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["search"])) {
                $servername = "localhost";
                $username = "root";
                $password = "";
                $dbname = "base2";

                $conn = new mysqli($servername, $username, $password, $dbname);

                if ($conn->connect_error) {
                    die("La connexion a échoué : " . $conn->connect_error);
                }

                $search = mysqli_real_escape_string($conn, $_POST["search"]);
                $sql = "SELECT * FROM produits 
                        WHERE nom LIKE '%$search%' 
                        OR description LIKE '%$search%' 
                        OR categorie_id IN (SELECT id FROM categories WHERE nom LIKE '%$search%')";
                $result = $conn->query($sql);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<div class='card'>";
                        echo "<img src='path/to/image.jpg' alt='Image produit'>";
                        echo "<div class='card-body'>";
                        echo "<h3 class='card-title'>" . $row["nom"] . "</h3>";
                        echo "<p class='card-text'>" . $row["description"] . "</p>";
                        echo "<p class='numéro'>Catégorie : " . $row["categorie_id"] . "</p>";
                        echo "<p class='price'>Prix : " . $row["prix"] . " €</p>";
                        if (isset($_SESSION['user_id'])) {
                            echo '<form action="section3.php" method="post">';
                            echo '<input type="hidden" name="id_produit" value="' . $row["id_produit"] . '">';
                            echo '<input type="hidden" name="quantite" value="1">';
                            echo '<button type="submit" class="buy-button" name="ajouter_panier"><i class="bi bi-cart-fill"></i> Ajouter au panier</button>';
                            echo '</form>';
                        } else {
                            echo '<p>Veuillez vous connecter pour effectuer un achat.</p>';
                        }
                        echo "</div></div>";
                    }
                } else {
                    echo "<p>Aucun résultat trouvé.</p>";
                }

                $conn->close();
            } else {
                header("Location: ../index.php");
                exit();
            }
            ?>
        </div>
    </div>
    <script>
        function filterFunction() {
            var input, filter, productsContainer, cards, card, i, title, txtValue;
            input = document.getElementById('searchInput');
            filter = input.value.toUpperCase();
            productsContainer = document.getElementsByClassName('products-container')[0];
            cards = productsContainer.getElementsByClassName('card');

            for (i = 0; i < cards.length; i++) {
                card = cards[i];
                title = card.getElementsByClassName('card-title')[0];
                txtValue = title.textContent || title.innerText;
                if (txtValue.toUpperCase().indexOf(filter) > -1) {
                    card.style.display = "";
                } else {
                    card.style.display = "none";
                }
            }
        }
    </script>
</body>
</html>
