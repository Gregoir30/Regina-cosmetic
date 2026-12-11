<?php
require_once __DIR__ . '/../includes/security.php';
require_admin();
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "base2";

try {
    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Requête pour récupérer tous les utilisateurs
    $sql = "SELECT * FROM utilisateurs";
    $stmt = $db->prepare($sql);
    $stmt->execute();

    // Vérification s'il y a des utilisateurs
    if ($stmt->rowCount() > 0) {
        $utilisateurs = $stmt->fetchAll(PDO::FETCH_ASSOC);
        ?>
        <!DOCTYPE html>
        <html lang="fr">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <!-- <link rel="stylesheet" href="styles.css"> -->

            <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
 
            <title>Liste des utilisateurs</title>
            <style>
                table {
                    border-collapse: collapse;
                    width: 100%;
                }
                th, td {
                    border: 1px solid #ddd;
                    padding: 8px;
                    text-align: left;
                }
                th {
                    background-color: #f2f2f2;
                }
                button[type="button"] {
    display: block;
    width: 200px;
    margin: 20px auto;
    padding: 10px;
    background-color: #28a745;
    color: #fff;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s ease;
}

            </style>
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
        </head>
        <body>

<h2>Liste des utilisateurs</h2>
<table class="table table-striped">
    <thead class="thead-dark">
        <tr>
            <th>ID</th>
            <th>Nom</th>
            <th>Prénom</th>
            <th>Adresse Email</th>
            <th>Date d'inscription</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($utilisateurs as $utilisateur): ?>
            <tr>
                <td><?php echo $utilisateur['id']; ?></td>
                <td><?php echo $utilisateur['nom']; ?></td>
                <td><?php echo $utilisateur['prenom']; ?></td>
                <td><?php echo $utilisateur['email']; ?></td>
                <td><?php echo $utilisateur['date_inscription']; ?></td>
                <td>
    <a href="../../loginpage/u_view.php?id=<?php echo $utilisateur['id']; ?>" class="view" title="Détails">
        <i class="fas fa-eye"></i>
    </a>
    <a href="../../loginpage/edit.php?id=<?php echo $utilisateur['id']; ?>" class="edit" title="Modifier">
        <i class="fas fa-pencil-alt"></i>
    </a>
    <form action="<?= e(url('loginpage/delete.php')) ?>" method="post" style="display:inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer cet utilisateur ?');">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $utilisateur['id'] ?>">
        <button type="submit" class="delete" title="Supprimer" aria-label="Supprimer l'utilisateur" style="border:0;background:none;padding:0;cursor:pointer">
            <i class="fas fa-trash-alt"></i>
        </button>
    </form>
</td>

            </tr>
        <?php endforeach; ?>
    </tbody>
</table>

            <button type="button" onclick="window.location.href='login.php'">Retour</button>

        </body>
        </html>
        <?php
    } else {
        echo "Aucun utilisateur inscrit.";
    }
} catch (PDOException $e) {
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
}
?>






