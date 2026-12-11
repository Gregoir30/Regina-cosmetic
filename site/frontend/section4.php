<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../loginpage/bootstrap.css">
    <title>Recherche de produits</title>
    <style>
        /* Style basique pour le formulaire de recherche et les résultats */
        #searchResults {
            border: 1px solid #ccc;
            max-width: 600px;
            margin-top: 10px;
        }
        .product {
            padding: 10px;
            border-bottom: 1px solid #ccc;
        }
        .product:last-child {
            border-bottom: none;
        }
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
        <link rel="shortcut icon" href="regina.jpg" type="image/jpg">

</head>
<body>
<?php require "header.php"; ?>
    <div class="container">
        <h1>Recherche de produits</h1>
        <div class="search-bar">
            <input type="text" id="searchInput" placeholder="Rechercher un produit...">
        </div>
        <div id="searchResults" class="products-container"></div>
    </div>

    <script>
    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, c => ({'&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'}[c]));
    }

    document.getElementById('searchInput').addEventListener('input', function() {
        let query = this.value;
        if (query.length > 0) {
            fetch('recherche.php?query=' + encodeURIComponent(query))
                .then(response => response.json())
                .then(data => {
                    let resultsContainer = document.getElementById('searchResults');
                    resultsContainer.innerHTML = '';
                    data.forEach(product => {
                        let productElement = document.createElement('div');
                        productElement.className = 'card';
                        // Les données sont échappées avant insertion dans le HTML
                        productElement.innerHTML = `
                            <form action="section3.php" method="post">
                                <div class="card-body">
                                    <h5 class="card-title">${escapeHtml(product.nom)}</h5>
                                    <p class="card-text">${escapeHtml(product.description)}</p>
                                    <p class="price">Prix : ${escapeHtml(product.prix)} €</p>
                                    <p class="numéro">Numéro : ${escapeHtml(product.id)}</p>
                                    <input type="hidden" name="id_produit" value="${escapeHtml(product.id)}">
                                    <input type="hidden" name="quantite" value="1">
                                    <button type="submit" name="ajouter_panier" class="buy-button"><i class="fas fa-shopping-cart"></i> Acheter</button>
                                </div>
                            </form>`;
                        resultsContainer.appendChild(productElement);
                    });
                });
        } else {
            document.getElementById('searchResults').innerHTML = '';
        }
    });
</script>

    <?php include_once 'footer.php'; ?>
</body>
</html>
