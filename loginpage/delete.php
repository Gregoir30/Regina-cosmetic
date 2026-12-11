<?php
require_once __DIR__ . '/../includes/security.php';
require_admin();
require_post();
csrf_check();

if (isset($_POST['id']) && ctype_digit((string) $_POST['id'])) {
    $id_utilisateur = (int) $_POST['id'];

    // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "base2";

    try {
        $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Requête pour supprimer l'utilisateur
        $sql = "DELETE FROM utilisateurs WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            $message = "Utilisateur supprimé avec succès.";
        } else {
            $message = "Aucun utilisateur trouvé avec cet ID.";
        }
    } catch (PDOException $e) {
        error_log('[Regina] suppression utilisateur : ' . $e->getMessage());
        $message = "Erreur lors de la suppression de l'utilisateur.";
    }
} else {
    $message = "ID d'utilisateur non spécifié.";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suppression d'utilisateur</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        body {
            padding: 20px;
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
        }
        .message {
            padding: 15px;
            border-radius: 5px;
            margin-bottom: 20px;
            font-size: 16px;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
        }
        .error {
            background-color: #f8d7da;
            color: #721c24;
        }
        button {
            margin: 5px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="message <?php echo isset($stmt) && $stmt->rowCount() > 0 ? 'success' : 'error'; ?>">
            <?= e($message) ?>
        </div>
        <button type="button" class="btn btn-secondary" onclick="window.history.back();">Retour</button>
        <button type="button" class="btn btn-primary" onclick="window.location.href='view.php'">Voir les utilisateurs</button>
    </div>
</body>
</html>
