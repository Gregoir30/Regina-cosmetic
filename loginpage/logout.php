<?php
session_start(); // Démarrer la session si ce n'est pas déjà fait

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['delete']) && !empty($_POST['delete'])) {
    // Récupérer l'ID de l'utilisateur à supprimer depuis le formulaire
    $id_utilisateur = $_POST['delete'];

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

        // Vérifiez le nombre de lignes affectées (doit être 1 si la suppression est réussie)
        if ($stmt->rowCount() > 0) {
            echo "Utilisateur supprimé avec succès.";
            // Redirection vers une page de confirmation ou une autre page
            header("Location: confirmation.php");
            exit();
        } else {
            echo "Aucun utilisateur trouvé avec cet ID.";
        }
    } catch (PDOException $e) {
        echo "Erreur de connexion à la base de données: " . $e->getMessage();
    }
} else {
    echo "ID d'utilisateur non spécifié.";
}
 
// Détruire la session
session_start();
session_unset();
session_destroy();

// Rediriger vers la page de connexion
header("Location: login.php");
exit();
 
