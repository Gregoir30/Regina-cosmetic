<?php require_once __DIR__ . '/../../includes/security.php'; start_session(); ?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contactez-nous - Regina Cosmétics</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="../../loginpage/bootstrap.css">

    <link rel="shortcut icon" href="regina.jpg" type="image/jpg">

    <style>
        /* Styles spécifiques à la page */
        .container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            /*background-color: #fff;*/
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        label {
            font-weight: bold;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        textarea {
            resize: vertical;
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
    </style>
</head>
<?php
    require "header.php";
    ?>
<body>
    <div class="container">
        <h1>Contactez-nous</h1>
        <!-- Votre formulaire ici -->
        <form action="../backend/messages.php" method="POST">
            <?= csrf_field() ?>
            <div class="form-group">
                <label for="name">Nom :</label>
                <input type="text" id="name" name="name" required>
            </div>
            <div class="form-group">
                <label for="email">Email :</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="form-group">
                <label for="message">Message :</label>
                <textarea id="message" name="message" rows="6" required></textarea>
            </div>
            <button type="submit" class="btn">Envoyer</button>
        </form>
    </div>


    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
    <?php
    // Vérifier si le paramètre 'success' est présent dans l'URL et égal à 'true'
    if (isset($_GET['success']) && $_GET['success'] == 'true') {
        // Afficher l'alerte de confirmation en JavaScript
        echo '<script>alert("Votre message a été envoyé avec succès!");</script>';
    }
    ?>
</body>
<?php
require "footer.php"
?>
</html>
