<?php
require "db_connect.php";
// Démarrer la session pour récupérer les informations de l'utilisateur connecté
session_start();

// Vérifier si l'utilisateur est connecté
if (!isset($_SESSION['email'])) {
    header("Location: login.php"); // Rediriger vers la page de connexion si l'utilisateur n'est pas connecté
    exit();
}

// Récupérer l'adresse email de l'utilisateur connecté depuis la session
$email = $_SESSION['email'];

try {
    // Connexion à la base de données avec PDO
    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Requête SQL pour récupérer les informations de l'utilisateur connecté
    $sql = "SELECT * FROM utilisateurs WHERE email = :email";
    $stmt = $db->prepare($sql);
    $stmt->bindParam(':email', $email, PDO::PARAM_STR);
    $stmt->execute();

    // Vérifier s'il y a un utilisateur correspondant
    if ($stmt->rowCount() > 0) {
        // Récupérer les données de l'utilisateur
        $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
    } else {
        echo "Utilisateur non trouvé.";
        exit(); // Arrêter l'exécution du script si l'utilisateur n'est pas trouvé
    }
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
    exit(); // Arrêter l'exécution du script en cas d'erreur de connexion à la base de données
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mon compte</title>
    <!-- Inclure votre fichier CSS externe pour les styles -->
    <link rel="stylesheet" href="styles.css">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa;
            margin: 0;
            padding: 0;
        }

        .container {
            max-width: 600px;
            margin: 50px auto;
            padding: 20px;
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        h1 {
            color: #333;
            text-align: center;
            margin-bottom: 20px;
        }

        .user-info {
            list-style: none;
            padding: 0;
        }

        .user-info li {
            margin-bottom: 10px;
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }

        .user-info li:last-child {
            border-bottom: none;
        }

        .user-info strong {
            display: inline-block;
            width: 150px;
        }

        .avatar {
            display: block;
            margin: 0 auto 20px;
            width: 100px;
            height: 100px;
            border-radius: 50%;
            overflow: hidden;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .logout-button {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
            text-align: center;
        }

        .logout-button:hover {
            background-color: #0056b3;
        }

        .order-history {
            margin-top: 20px;
        }

        .order-history h2 {
            color: #333;
            margin-bottom: 10px;
        }

        .order-history ul {
            list-style: none;
            padding: 0;
        }

        .order-history li {
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 5px;
            margin-bottom: 10px;
        }

        .order-history li:last-child {
            margin-bottom: 0;
        }

        .order-info {
            display: flex;
            justify-content: space-between;
        }

        .order-info span {
            display: block;
        }
    </style>
</head>


<body>
<button class="btn-retour" onclick="window.history.back();"> Retour</button>

    <div class="container">
        <h1>Mon compte</h1>
        <!-- Afficher l'avatar de l'utilisateur -->
        <div class="avatar">
            <img src="../img.jpg" alt="Avatar">
        </div>
        <!-- Afficher les informations de l'utilisateur -->
        <ul class="user-info">
            <li><strong>Nom :</strong> <?php echo $utilisateur['nom']; ?></li>
            <li><strong>Prénom :</strong> <?php echo $utilisateur['prenom']; ?></li>
            <li><strong>Adresse Email :</strong> <?php echo $utilisateur['email']; ?></li>
            <!-- Ajouter d'autres informations si nécessaire -->
        </ul>
        <!-- Bouton de déconnexion -->
        <form action="logout.php" method="post">
            <button type="submit" class="logout-button">Se déconnecter</button>
        </form>
        <!-- Afficher l'historique des commandes -->
        <div class="order-history">
            <h2>Historique des commandes</h2>
            
            <ul>
                <?php
                // Requête SQL pour récupérer l'historique des commandes de l'utilisateur connecté
                $sql = "SELECT * FROM commandes WHERE utilisateur_id = :id ORDER BY date_commande DESC";
                $stmt = $db->prepare($sql);
                $stmt->bindParam(':id', $email, PDO::PARAM_STR);
                $stmt->execute();

                // Vérifier s'il y a des commandes correspondantes
                if ($stmt->rowCount() > 0) {
                    // Récupérer et afficher les commandes de l'utilisateur
                    while ($commande = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<li>';
                        echo '<div class="order-info">';
                        echo '<span><strong>Numéro de commande :</strong> ' . $commande['numero_commande'] . '</span>';
                        echo '<span><strong>Date :</strong> ' . $commande['date_commande'] . '</span>';
                        echo '</div>';
                        echo '<div class="order-details">';
                        echo '<strong>Détails :</strong> ' . $commande['details'];
                        echo '</div>';
                        echo '</li>';
                    }
                } else {
                    echo '<li>Aucune commande trouvée.</li>';
                }
                ?>
            </ul>
        </div>
    </div>
    <details>
        <summary>Mes postes</summary>
        <div class="posts">
            <?php
             $sql = 'SELECT * FROM poste WHERE id_receiver = ?';
             $stmt = $pdo->prepare($sql);
             $stmt->execute([$idReceiver]);
 
             // Récupérer les résultats
             $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);
 
             // Vérifier s'il y a des posts
             if ($posts) {
                 foreach ($posts as $post) {
                     echo '<div class="post">';
                     echo '<h2>' . htmlspecialchars($post['titre']) . '</h2>';
                     echo '<p class="date">Posté le ' . htmlspecialchars($post['date_poste']) . '</p>';
 
                     // Vérifier et afficher les informations supplémentaires
                     $nomAdministrateurs = isset($post['nom_adiministrateurs']) ? htmlspecialchars($post['nom_adiministrateurs']) : 'Administrateur inconnu';
                     $nomUtilisateurs = isset($post['nom_utilisateurs']) ? htmlspecialchars($post['nom_utilisateurs']) : 'Utilisateur inconnu';
 
                     echo '<p class="sender">De ' . $nomAdministrateurs . '</p>';
                     echo '<p class="receiver">à ' . $nomUtilisateurs . '</p>';
                     echo '<p>' . nl2br(htmlspecialchars($post['contenu'])) . '</p>';
                     echo '</div>';
                 }
             } else {
                 echo '<p>Aucun post trouvé.</p>';
             }
 
         
            ?>
        </div>
    </details>
</body>
</html>
