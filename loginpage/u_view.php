<?php
require_once __DIR__ . '/../includes/security.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Détails Utilisateur</title>
    <!-- Intégration de Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css">
    <style>
        .container {
            border: 1px solid black;
            border-radius: 12px;
            box-shadow: 12px 25px 11px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin-top: 20px;
            position: relative;
            width: 700px;
            height: 300px;
            box-shadow: 12px 25px 11px rgba(0, 0, 0, 0.1);
        }
        .card-header {
            background-color: #007bff;
            color: #fff;
            border-radius: 10px 10px 0 0;
            padding: 10px;
        }
        .btn-close {
            position: absolute;
            top: 10px;
            right: 10px;
            border: 1px solid red;
            background-color: red;
        }
    </style>
</head>
<body>
    <div class="container mt-4">
        <?php
        require_once 'db_connect.php';

        if (isset($_GET['id'])) {
            $user_id = $_GET['id'];
            $sql = "SELECT * FROM utilisateurs WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':id', $user_id);
            $stmt->execute();

            if ($stmt->rowCount() > 0) {
                $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
                ?>
                <div class="card">
                    <div class="card-header">
                        Détails de l'Utilisateur <?php echo $utilisateur['id']; ?>
                        <a href='../site/frontend/admin.php' class='btn-close' aria-label='Fermer'><i class='bi bi-x'></i></a>
                    </div>
                    <div class="card-body">
                        <p class="card-title">Nom: <?php echo $utilisateur['nom']; ?></p>
                        <p class="card-text">Prénom: <?php echo $utilisateur['prenom']; ?></p>
                        <p class="card-text">Email: <?php echo $utilisateur['email']; ?></p>
                        <p class="card-text">Date d'inscription: <?php echo $utilisateur['date_inscription']; ?></p>
                    </div>
                </div>
                <?php
            } else {
                echo "Utilisateur non trouvé.";
            }
        } else {
            echo "ID de l'utilisateur non spécifié.";
        }
        ?>
    </div>
    <!-- Intégration de Bootstrap JS (optionnel si non utilisé) -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
