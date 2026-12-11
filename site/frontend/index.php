<?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start() ;
    }

    // Vérifiez si l'ID de l'utilisateur est défini dans la session
    if (isset($_SESSION['user_id'])) {
       $user_id = $_SESSION['user_id'];
        // Utilisez $user_id comme nécessaire pour afficher les informations de l'utilisateur connecté ou pour d'autres opérations
    } else {
        // Redirigez l'utilisateur vers la page de login si l'ID de l'utilisateur n'est pas défini dans la session
        header("Location: /loginpage/login.php");
        exit();
    }
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="shortcut icon" href="regina.jpg" type="image/jpg">

    <link rel="stylesheet" href="../../loginpage/styles.css">
    <link rel="stylesheet" href="../../loginpage/bootstrap.css">

    <script src="script.js"></script>
    <link rel="stylesheet" href="../loginpage/bootstrap.css">
    <style>
        /* Ajoutez vos styles CSS ici */
        /* Styles pour la page Liste des Produits */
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
            position: relative; /* Position relative pour l'icône */
            overflow: hidden; /* Masquer l'icône dépassant du bouton */
        }

        .buy-button:hover {
            background-color: #0056b3;
        }

        .buy-button::after {
            content: '\2713'; /* Icône de checkmark Unicode */
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(255, 255, 255, 0.3);
            font-size: 24px;
            line-height: 40px; /* Centrage vertical */
            text-align: center; /* Centrage horizontal */
            transition: opacity 0.3s ease;
            opacity: 0; /* Masqué par défaut */
        }

        .buy-button:hover::after {
            opacity: 1; /* Afficher l'icône au survol */
        }

        /* Style pour l'icône de panier */
        .buy-button i {
            margin-right: 5px;
        }
    </style>
    <title>Regina</title>
</head>
<header>
    <?php
    require "header.php";
    ?>
</header>
<body>
<body>
   <section>
   <div class="container">
   <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
        }

        section {
            position: relative;
            background-image: url('https://th.bing.com/th/id/R.ab77d3d041937c4e5ab1cbb05d191302?rik=ZRUwZDBZbq0Mlg&pid=ImgRaw&r=0');
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: #fff;
            padding: 60px 20px;
            text-align: center;
        }

        section .container {
            background: rgba(0, 0, 0, 0.6); /* Fond semi-transparent pour améliorer la lisibilité du texte */
            padding: 30px;
            border-radius: 10px;
            display: inline-block;
        }

        h1 {
            font-size: 2.5rem;
            margin-bottom: 20px;
        }

        p {
            font-size: 1.2rem;
            margin-bottom: 20px;
        }

        .btn-primary {
            background-color: gold;
            color: black;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: goldenrod;
            text-decoration: none;
        }
    </style>
            <h1>Bienvenue chez Regina Cosmétics</h1>
            <p>Découvrez notre large gamme de produits cosmétiques de qualité pour sublimer votre beauté naturelle.</p>
            <p>Parcourez notre catalogue pour trouver les produits adaptés à vos besoins et à votre style.</p>
            <a href="section1.php" class="btn btn-primary">Voir le catalogue</a>
        </div>
   </section>
   <section>
   <!-- <h1>Liste des Produits</h1> -->

<!-- Contenu de la page -->
<div class="products-container">
    <?php

    // // Connexion à la base de données
    // $servername = "localhost";
    // $username = "root";
    // $password = "";
    // $dbname = "base2";

    // $conn = new mysqli($servername, $username, $password, $dbname);

    // // Vérifier la connexion
    // if ($conn->connect_error) {
    //     die("La connexion a échoué : " . $conn->connect_error);
    // }

    // // Requête SQL pour récupérer les produits
    // $sql = "SELECT p.id AS id_produit, p.nom AS nom_produit, p.description, p.prix, p.image_url, c.nom AS nom_categorie
    //         FROM produits p
    //         INNER JOIN categories c ON p.categorie_id = c.id
    //         ORDER BY p.id ASC, c.nom, p.nom";
    //         $result = $conn->query($sql);

    // // Vérifier s'il y a des produits à afficher
    // if ($result->num_rows > 0) {
    //     // Afficher les produits sous forme de cartes
    //     while($row = $result->fetch_assoc()) {
    //         // Code PHP existant pour afficher les détails du produit dans une carte
    //         echo '<form action="section3.php" method="post">';
    //         echo '<div class="card">';
    //         echo '<div class="card-body">';
    //         echo '<h2 class="card-title">' . $row["nom_produit"] . '</h2>';
    //         echo '<p class="card-text">' . $row["description"] . '</p>';
    //         echo '<p class="price">' . $row["prix"] . ' €</p>';
    //         echo '<p class="numéro">' . $row["id_produit"] . '</p>';
            
    //         echo '<input type="hidden" name="id_produit" value="' . $row["id_produit"] . '">';
    //         echo '<input type="hidden" name="quantite" value="1">';
    //         echo '<button type="submit" class="buy-button" name="ajouter_panier"><i class="bi bi-cart-fill"></i> Ajouter au panier</button>';
    //         echo '</form>';
    //         echo '</div>';

    //         // Ajouter un conteneur pour l'image aléatoire
    //         echo '<div class="random-image-container">';
    //         echo '<img src="" alt="Image aléatoire" id="randomImage">';
    //         echo '</div>';

    //         echo '</div>';
    //     }
    // } else {
    //     echo "Aucun produit trouvé.";
    // }

    // // Fermer la connexion à la base de données
    // $conn->close();
    ?>
</div>

<!-- Script JavaScript pour charger une image aléatoire -->
<script>
    fetch("https://source.unsplash.com/random")
    .then(response => response.url)
    .then(url => {
        document.querySelectorAll('.random-image-container img').forEach(img => {
            img.src = url;
        });
    })
    .catch(error => console.error("Erreur lors du chargement de l'image aléatoire:", error));
</script>
   </section>
    <!-- <button type="button" onclick="window.location.href='../loginpage/mycount.php'">Mon compte</button>
    <button type="button" onclick="window.location.href='../loginpage/logout.php'">Déconnexion</button> -->
    <!-- <button type="button" onclick="window.location.href='admin.php'">Admin</button> -->
</body>
<footer>
    <?php
    require "footer.php";
    ?>
</footer>
</html>
