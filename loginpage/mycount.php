<?php
require_once __DIR__ . '/../includes/security.php';
require_once __DIR__ . '/../includes/commandes.php';
// Page réservée aux utilisateurs connectés
require_login();

$userId = (int) $_SESSION['user_id'];
$estAdmin = is_admin();

// Informations du compte connecté (table selon le type de compte)
$table = $estAdmin ? 'administrateurs' : 'utilisateurs';
$stmt = db()->prepare("SELECT id, nom, prenom, email, date_inscription FROM $table WHERE id = ?");
$stmt->execute([$userId]);
$utilisateur = $stmt->fetch();
if (!$utilisateur) {
    // Compte supprimé entre-temps : on ferme la session
    redirect('loginpage/logout.php');
}

// Historique des commandes et posts reçus (comptes clients uniquement)
$commandes = $estAdmin ? [] : commandes_utilisateur($userId);
$posts = [];
if (!$estAdmin) {
    $stmt = db()->prepare("SELECT p.titre, p.contenu, p.date_poste,
            CONCAT(a.prenom, ' ', a.nom) AS expediteur
        FROM poste p
        LEFT JOIN administrateurs a ON a.id = p.id_administrateur
        WHERE p.id_utilisateur = ?
        ORDER BY p.date_poste DESC");
    $stmt->execute([$userId]);
    $posts = $stmt->fetchAll();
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
            <li><strong>Nom :</strong> <?= e($utilisateur['nom']) ?></li>
            <li><strong>Prénom :</strong> <?= e($utilisateur['prenom']) ?></li>
            <li><strong>Adresse Email :</strong> <?= e($utilisateur['email']) ?></li>
            <!-- Ajouter d'autres informations si nécessaire -->
        </ul>
        <!-- Bouton de déconnexion -->
        <form action="logout.php" method="post">
            <?= csrf_field() ?>
            <button type="submit" class="logout-button">Se déconnecter</button>
        </form>
        <!-- Afficher l'historique des commandes -->
        <div class="order-history">
            <h2>Historique des commandes</h2>
            
            <ul>
                <?php if ($commandes): ?>
                    <?php foreach ($commandes as $commande): ?>
                        <li>
                            <div class="order-info">
                                <span><strong>Numéro de commande :</strong> <?= e($commande['id']) ?></span>
                                <span><strong>Date :</strong> <?= e($commande['date_commande']) ?></span>
                                <span><strong>Statut :</strong> <?= e($commande['statut']) ?></span>
                                <span><strong>Total :</strong> <?= e($commande['montant_total']) ?> FCFA</span>
                            </div>
                            <div class="order-details">
                                <strong>Détails :</strong> <?= e($commande['details'] ?? '') ?>
                            </div>
                        </li>
                    <?php endforeach; ?>
                <?php else: ?>
                    <li>Aucune commande trouvée.</li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
    <details>
        <summary>Mes postes</summary>
        <div class="posts">
            <?php if ($posts): ?>
                <?php foreach ($posts as $post): ?>
                    <div class="post">
                        <h2><?= e($post['titre']) ?></h2>
                        <p class="date">Posté le <?= e($post['date_poste']) ?></p>
                        <p class="sender">De <?= e($post['expediteur'] ?? 'Administrateur') ?></p>
                        <p><?= nl2br(e($post['contenu'])) ?></p>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <p>Aucun post trouvé.</p>
            <?php endif; ?>
        </div>
    </details>
</body>
</html>
