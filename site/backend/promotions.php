<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();
?>
<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Affichage des Postes</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <style>
        .post-card {
            border: 1px solid #ddd;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
            margin-bottom: 20px;
            background-color: #fff;
        }
        .post-card-header {
            background-color: #f8f9fa;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        .post-card-body {
            padding: 15px;
        }
        .post-card-footer {
            background-color: #f8f9fa;
            padding: 10px;
            border-top: 1px solid #ddd;
            text-align: right;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "base2";
    $user_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

    try {
        // Connexion à la base de données avec PDO
        $pdo = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        $sql = "SELECT titre, contenu, date_poste FROM poste WHERE id_utilisateur = :user_id";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':user_id', $user_id, PDO::PARAM_INT);
        $stmt->execute();
        $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

        if ($posts) {
            foreach ($posts as $post) {
                echo '<div class="post-card">';
                echo '<div class="post-card-header">';
                echo '<h5>' . htmlspecialchars($post['titre'], ENT_QUOTES, 'UTF-8') . '</h5>';
                echo '</div>';
                echo '<div class="post-card-body">';
                echo '<p>' . htmlspecialchars($post['contenu'], ENT_QUOTES, 'UTF-8') . '</p>';
                echo '</div>';
                echo '<div class="post-card-footer">';
                echo '<small>' . htmlspecialchars($post['date_poste'], ENT_QUOTES, 'UTF-8') . '</small>';
                echo '</div>';
                echo '</div>';
            }
        } else {
            echo '<div class="alert alert-info">Aucun poste trouvé pour cet utilisateur.</div>';
        }
    } catch (PDOException $e) {
        echo "Erreur : " . $e->getMessage();
    }
    ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
</body>
</html>
