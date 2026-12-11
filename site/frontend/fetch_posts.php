<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();
// Configurations de la base de données
$host = 'localhost';
$dbname = 'base2';
$username = 'root';
$password = '';

try {
    // Connexion à la base de données avec PDO
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Préparation de la requête SQL pour récupérer les posts
    $stmt = $pdo->prepare("SELECT * FROM poste ORDER BY date_poste DESC");
    $stmt->execute();

    // Récupération des résultats
    $posts = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Début du HTML
    echo '<!DOCTYPE html>';
    echo '<html lang="fr">';
    echo '<head>';
    echo '<meta charset="UTF-8">';
    echo '<meta name="viewport" content="width=device-width, initial-scale=1.0">';
    echo '<title>Liste des Postes</title>';
    
    // Inclusion de Font Awesome & CSS personnalisé
    echo '<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;700&display=swap" rel="stylesheet">';
    echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">';
    echo '<style>';
    echo 'body { font-family: "Roboto", sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }';
    echo '.container { width: 90%; max-width: 1200px; margin: 20px auto; padding: 20px; background-color: #fff; box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); border-radius: 8px; }';
    echo 'h1 { text-align: center; color: #333; margin-bottom: 40px; font-size: 2em; }';
    echo '.post { margin-bottom: 30px; padding: 20px; border: 1px solid #e0e0e0; border-radius: 8px; background-color: #f9f9f9; transition: box-shadow 0.3s; }';
    echo '.post:hover { box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15); }';
    echo '.post h2 { margin-top: 0; color: #007bff; font-size: 1.5em; }';
    echo '.post p { color: #555; font-size: 1em; }';
    echo '.post .date { color: #999; font-size: 0.9em; margin-bottom: 10px; }';
    echo '.post .sender, .post .receiver { color: #555; font-weight: bold; }';
    echo '.post .actions { margin-top: 15px; display: flex; gap: 15px; font-size: 1.5em; }';
    echo '.post .actions a { color: #007bff; transition: color 0.3s, transform 0.3s; }';
    echo '.post .actions a:hover { color: #0056b3; transform: scale(1.1); }';
    echo '.post .actions a.delete { color: #dc3545; }';
    echo '.post .actions a.delete:hover { color: #c82333; }';
    echo '.post .actions a.edit { color: #49DC35; }';
    echo '.post .actions a.edit:hover { color: #309117; }';
    
    // Responsivité
    echo '@media (max-width: 768px) {';
    echo '.post { padding: 15px; }';
    echo '.post h2 { font-size: 1.2em; }';
    echo '.post p { font-size: 0.9em; }';
    echo '.post .actions { font-size: 1.2em; }';
    echo '.container { padding: 10px; }';
    echo '}';
    
    echo '@media (max-width: 480px) {';
    echo '.post .actions { flex-direction: column; gap: 10px; }';
    echo '}';
    
    echo '</style>';
    echo '</head>';
    echo '<body>';
    echo '<div class="container">';
    echo '<h1>Liste des Posts</h1>';

    // Vérification si des posts sont trouvés
    if ($posts) {
        // Boucle sur les posts et affichage
        foreach ($posts as $post) {
            echo '<div class="post">';
            echo '<h2>' . htmlspecialchars($post['titre']) . '</h2>';
            echo '<p class="date">Posté le ' . htmlspecialchars($post['date_poste']) . '</p>';

            // Vérification si la clé 'nom_adiministrateurs' existe et n'est pas nulle
            $nomAdministrateurs = isset($post['nom_adiministrateurs']) ? htmlspecialchars($post['nom_adiministrateurs']) : 'Administrateur inconnu';

            // Vérification si la clé 'nom_utilisateurs' existe et n'est pas nulle
            $nomUtilisateurs = isset($post['nom_utilisateurs']) ? htmlspecialchars($post['nom_utilisateurs']) : 'Utilisateur inconnu';

            echo '<p class="sender">De ' . e($nomAdministrateurs) . '</p>';
            echo '<p class="receiver">à ' . e($nomUtilisateurs) . '</p>';
            echo '<p>' . nl2br(htmlspecialchars($post['contenu'])) . '</p>';
            
            // Icônes d'action avec titles
            echo '<div class="actions">';
            echo '<a href="view_post.php?id=' . e($post['id']) . '" class="view" title="Voir le post"><i class="fas fa-eye"></i></a>';
            echo '<a href="edit_post.php?id=' . e($post['id']) . '" class="edit" title="Modifier le post"><i class="fas fa-edit"></i></a>';
            echo '<form action="delete_post.php" method="post" style="display:inline" onsubmit="return confirm(\'Êtes-vous sûr de vouloir supprimer ce post ?\');">'
                . csrf_field()
                . '<input type="hidden" name="id" value="' . (int) $post['id'] . '">'
                . '<button type="submit" class="delete" title="Supprimer le post" aria-label="Supprimer le post" style="border:0;background:none;padding:0;cursor:pointer"><i class="fas fa-trash-alt"></i></button>'
                . '</form>';
            echo '</div>';

            echo '</div>';
        }
    } else {
        // Si aucun post n'est trouvé
        echo '<p>Aucun post trouvé.</p>';
    }

    // Fin du HTML
    echo '</div>';
    echo '</body>';
    echo '</html>';

} catch (PDOException $e) {
    // Gestion des erreurs de la base de données
    echo '<p>Erreur SQL: ' . htmlspecialchars($e->getMessage()) . '</p>';
}
?>
<style>
a{
    display: inline-block;
    padding: 10px;
    font-size: 1em;
    border-radius: 5px;
    text-align: center;
    transition: background-color 0.3s ease, transform 0.3s ease;
    color: white;
    text-decoration: none;
}
.edit {
    color: #17B81F;
}
.edit:hover {
    color: #0F750F;
    transform: scale(1.05);
}
.view {
    color: #007bff;
}
.view:hover {
    color: #0056b3;
    transform: scale(1.05);
}
.delete {
    color: #dc3545;
}
.delete:hover {
    color: #c82333;
    transform: scale(1.05);
}
.m-1 {
    margin: 5px;
}

/* Responsivité */
@media (max-width: 768px) {
    a {
        font-size: 0.9em;
        padding: 8px;
    }
}
@media (max-width: 480px) {
    a {
        width: 100%;
        margin-bottom: 5px;
    }
    a {
        margin-right: 8px;
    }
}
</style>