<?php
session_start();

// Vérifier si l'utilisateur est connecté en tant qu'administrateur
if (!isset($_SESSION['email'])) {
    header("Location: ../../loginpage/admin_login.php");
    exit;
}

// Inclure le fichier de connexion à la base de données
include_once '../../loginpage/db_connect.php';

// Récupérer le contenu spécifique des autres pages
$pageContent = '';
if (isset($_GET['page'])) {
    $pageName = $_GET['page'];
    $fileName = 'pages/' . $pageName . '.php';
    if (file_exists($fileName)) {
        ob_start();
        include $fileName;
        $pageContent = ob_get_clean();
    } else {
        $pageContent = '<div class="alert alert-danger">Page non trouvée.</div>';
    }
}


// ?>
<?php
// Traiter la déconnexion
if (isset($_GET['logout'])) {
    // Détruire toutes les données de session
    session_destroy();

    // Rediriger vers la page "index2.php"
    header("Location: index.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Page d'administration</title>
    <!-- Inclure vos fichiers CSS, scripts JavaScript, etc. -->

    <!-- Lien vers Bootstrap CSS -->
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

    <!-- Lien vers FontAwesome pour les icônes -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

    <!-- Votre feuille de style personnalisée -->
    <link rel="stylesheet" href="../../styles.css">

    <!-- Inclure jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        /* Style pour masquer les sections par défaut */
        .hidden {
            display: none;
        }
    </style>
     <style>
        

        .logout-button {
            background-color: #dc3545;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        .logout-button:hover {
            background-color: #c82333;
        }

        .btn-retour {
            display: inline-block;
            padding: 10px 20px;
            font-size: 16px;
            color: #fff;
            background-color: #007bff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-retour:hover {
            background-color: #0056b3;
        }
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
            width: 300px;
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
    </style>

    <script>
        $(document).ready(function () {
            // Fonction pour masquer toutes les sections sauf celle spécifiée par l'ID
            function masquerToutesSectionsSauf(id) {
                $('.section').not(id).addClass('hidden');
                $(id).removeClass('hidden');
            }

            // Masquer toutes les sections sauf celle de l'accueil par défaut
            masquerToutesSectionsSauf('#accueil');

            // Gestion du clic sur les liens de navigation
            $('.nav-link').click(function (e) {
                e.preventDefault(); // Empêcher le comportement par défaut du lien

                // Récupérer l'ID de la section cible à partir de l'attribut href
                var targetId = $(this).attr('href');

                // Masquer toutes les sections sauf celle spécifiée par le lien cliqué
                masquerToutesSectionsSauf(targetId);
            });
        });
    </script>
 
</head>

<body>
    <!-- Barre de navigation pour l'administration -->
    <nav class="navbar navbar-expand-lg navbar-light">
        <div class="container">
            <a class="navbar-brand" href="#">Administration</a>
            <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navbarSupportedContent">
                <ul class="navbar-nav mr-auto">
                    <li class="nav-item active">
                        <a class="nav-link" href="#accueil">Accueil</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#product">Produits</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#commande">Commandes</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#utilisateur">Utilisateurs</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#parametre">Paramètres</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#poste">Postes</a>
                    </li>
                </ul>
                <ul class="navbar-nav ml-auto">
                <ul class="navbar-nav ml-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="?logout=true">Déconnexion</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Contenu de la page d'administration -->
    <div class="container mt-4">
        <!-- Accueil par défaut -->
        <section id="accueil" class="section section-accueil">
            <h1>Bienvenue dans l'espace d'administration</h1>
            <p>Vous avez accès à toutes les fonctionnalités pour gérer le site.</p>
            <button class="btn-retour" onclick="window.history.back();"> Retour</button>

        </section>

        <!-- Autres sections -->
        <section id="product" class="section section-product hidden">
            <?php require_once '../backend/products.php'; ?>
        </section>
        <section id="utilisateur" class="section section-utilisateur hidden">
            <?php require "../../loginpage/view.php"; ?>
        </section>
        <section id="commande" class="section section-commande hidden">
            <?php require_once "../backend/v_commande.php"; ?>
        </section>
        <section id="poste" class="section section-commande hidden">
            <?php require_once "./post.php"; ?>
        </section>
        <section id="parametre" class="section section-parametre hidden">
            <h5>Paramètre</h5>
            <?php require_once "../backend/settings.php"; ?>
        </section>
         
    </div>

    <!-- Pied de page -->
    <footer class="footer mt-auto py-3 bg-light">
        <div class="container">
            <span class="text-muted">© 2024 Regina Cosmetics. &copy; Tous droits réservés.</span>
        </div>
    </footer>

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
    <!-- Scripts JavaScript -->
    <!-- jQuery (nécessaire pour Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Popper.js (nécessaire pour Bootstrap) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.14.7/umd/popper.min.js"></script>
    <!-- Bootstrap JS -->
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <!-- FontAwesome JS (nécessaire pour les icônes) -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/js/all.min.js"></script>
</body>

</html>
