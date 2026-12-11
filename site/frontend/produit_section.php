<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="regina.jpg" type="image/jpg">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Liste des Produits</title>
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

        .category-menu {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            margin-bottom: 20px;
        }

        .category-menu button {
            /* background-color: #007bff; */
            background-color: #f7ef8a;
            color: black;
            border: none;
            padding: 10px 20px;
            margin: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            border-radius: 5px;
        }

        .category-menu button:hover,
        .category-menu button.active {
            /* background-color: #0056b3; */
            background-color: #926f34;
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
    session_start(); // Démarrer la session
    require "header.php"; // Inclure le header
    ?>

    <h1>Liste des Produits</h1>

    <div class="category-menu">
        <!-- Les boutons de catégorie seront générés ici par JavaScript -->
    </div>

    <div class="container">
        <div class="products-container" id="products-container">
            <!-- Les produits seront affichés ici par JavaScript -->
        </div>
    </div>

    <?php require "footer.php"; // Inclure le footer ?>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const categories = [];
            const products = {};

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

            if ($result->num_rows > 0) {
                // Organiser les produits par catégorie
                while ($row = $result->fetch_assoc()) {
                    // json_encode + JSON_HEX_* : aucune donnée ne peut fermer la balise <script>
                    $cat = json_encode($row["nom_categorie"], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);
                    echo "if (!products[$cat]) { products[$cat] = []; categories.push($cat); }";
                    echo "products[$cat].push(" . json_encode($row, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP) . ");";
                }
            }

            // Fermer la connexion à la base de données
            $conn->close();
            ?>

            const categoryMenu = document.querySelector('.category-menu');
            const productsContainer = document.getElementById('products-container');

            // Générer les boutons de catégorie
            categories.forEach(category => {
                const button = document.createElement('button');
                button.textContent = category;
                button.addEventListener('click', () => {
                    displayProducts(category);
                    document.querySelectorAll('.category-menu button').forEach(btn => btn.classList.remove('active'));
                    button.classList.add('active');
                });
                categoryMenu.appendChild(button);
            });

            // Afficher les produits pour une catégorie donnée
            function displayProducts(category) {
                productsContainer.innerHTML = '';
                products[category].forEach(product => {
                    const card = document.createElement('div');
                    card.classList.add('card');

                    const img = document.createElement('img');
                    img.src = product.image_url;
                    img.alt = product.nom_produit;
                    card.appendChild(img);

                    const cardBody = document.createElement('div');
                    cardBody.classList.add('card-body');

                    const cardTitle = document.createElement('h3');
                    cardTitle.classList.add('card-title');
                    cardTitle.textContent = product.nom_produit;
                    cardBody.appendChild(cardTitle);

                    const cardText = document.createElement('p');
                    cardText.classList.add('card-text');
                    cardText.textContent = product.description;
                    cardBody.appendChild(cardText);

                    const price = document.createElement('p');
                    price.classList.add('price');
                    price.textContent = product.prix + ' €';
                    cardBody.appendChild(price);

                    const numéro = document.createElement('p');
                    numéro.classList.add('numéro');
                    numéro.textContent = 'Produit ID: ' + product.id_produit;
                    cardBody.appendChild(numéro);

                    if (<?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>) {
                        const form = document.createElement('form');
                        form.action = 'section3.php';
                        form.method = 'post';

                        const hiddenId = document.createElement('input');
                        hiddenId.type = 'hidden';
                        hiddenId.name = 'id_produit';
                        hiddenId.value = product.id_produit;
                        form.appendChild(hiddenId);

                        const hiddenQuantity = document.createElement('input');
                        hiddenQuantity.type = 'hidden';
                        hiddenQuantity.name = 'quantite';
                        hiddenQuantity.value = '1';
                        form.appendChild(hiddenQuantity);

                        const button = document.createElement('button');
                        button.type = 'submit';
                        button.classList.add('buy-button');
                        button.name = 'ajouter_panier';
                        button.innerHTML = '<i class="bi bi-cart-fill"></i> Ajouter au panier';
                        form.appendChild(button);

                        cardBody.appendChild(form);
                    } else {
                        const message = document.createElement('p');
                        message.textContent = 'Veuillez vous connecter pour effectuer un achat.';
                        cardBody.appendChild(message);
                    }

                    card.appendChild(cardBody);
                    productsContainer.appendChild(card);
                });
            }

            // Afficher les produits de la première catégorie par défaut
            if (categories.length > 0) {
                displayProducts(categories[0]);
                document.querySelectorAll('.category-menu button')[0].classList.add('active');
            }
        });
    </script>
</body>
</html>
