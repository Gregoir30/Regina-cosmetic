<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Regina Cosmétics</title>
    <!-- Liens vers les fichiers CSS -->
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    <style>
        /* Styles généraux */
        header {
            font-family: 'Arial', sans-serif;
            margin: 0;
            padding: 0;
            background-image: url('https://th.bing.com/th/id/R.ab77d3d041937c4e5ab1cbb05d191302?rik=ZRUwZDBZbq0Mlg&pid=ImgRaw&r=0');
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        form {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin-top: 50px;
        }

        .form-control {
            width: 100%;
            max-width: 400px;
            padding: 10px;
            border-radius: 5px;
            border: 1px solid #ccc;
            margin-bottom: 15px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 5px;
            border: none;
            background-color: #007bff;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .btn:hover {
            background-color: #0056b3;
        }

        .navbar {
            background-color: #fff;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #333;
        }

        .nav-link {
            color: #333;
            margin-right: 15px;
            transition: color 0.3s ease;
        }

        .nav-link:hover {
            color: #007bff;
        }

        .navbar-toggler-icon {
            background-color: #333;
        }

        nav div ul li a.active,
        nav div ul li a:hover {
            color: #007bff;
        }
    </style>
</head>
<body>
<header>
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#">Regina Cosmétics</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="index.php"><i class="fas fa-home"></i> Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="section2.php"><i class="fas fa-list-alt"></i> Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="section3.php"><i class="fas fa-shopping-cart"></i> Panier</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="../../loginpage/mycount.php"><i class="fas fa-user"></i> Mon Compte</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="section5.php"><i class="fas fa-envelope"></i> Contact</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="section4.php"><i class="fas fa-search"></i> Rechercher</a>
                    </li>
                    <?php 
                    // session_start();
                    if (isset($_SESSION['role_id']) && $_SESSION['role_id'] == 2): ?>
                        <li class="nav-item">
                            <a class="nav-link" href="./admin.php" target="_blank"><i class="fas fa-user-shield"></i> Admin</a>
                        </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>
</header>

<!-- Contenu principal commenté -->
<!--
<div class="container">
    <h1>Bienvenue chez Regina Cosmétics</h1>
    <form>
        <input type="text" class="form-control" placeholder="Nom" aria-label="Nom">
        <input type="email" class="form-control" placeholder="Email" aria-label="Email">
        <input type="password" class="form-control" placeholder="Mot de passe" aria-label="Mot de passe">
        <button type="submit" class="btn">S'inscrire</button>
    </form>
</div>
-->

<script>
    document.addEventListener("DOMContentLoaded", function() {
        // Récupérer l'URL de la page actuelle
        const currentPath = window.location.pathname.split("/").pop();

        // Sélectionner tous les liens dans la navigation
        const navLinks = document.querySelectorAll('.navbar ul li a');

        // Parcourir les liens pour trouver celui qui correspond à la page actuelle
        navLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href === currentPath) {
                link.classList.add('active'); // Ajouter la classe active
            } else {
                link.classList.remove('active'); // Retirer la classe active des autres liens
            }
        });
    });
</script>


<!-- Scripts JS -->
<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
