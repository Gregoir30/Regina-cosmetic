<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();
require_post();
csrf_check();

// Vérifie si l'ID du produit à supprimer est présent et numérique
if (isset($_POST['id']) && ctype_digit((string) $_POST['id'])) {
    $id_produit = (int) $_POST['id'];

    // Informations de connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "base2";

    try {
        // Connexion à la base de données avec PDO
        $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparation de la requête SQL de suppression
        $sql = "DELETE FROM produits WHERE id = :id";
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':id', $id_produit, PDO::PARAM_INT);

        // Exécution de la requête
        if ($stmt->execute()) {
            // Redirection vers la page de succès avec un message en paramètre d'URL
            header("Location: ../frontend/admin.php?success=1&message=Le produit a été supprimé avec succès.");
            exit();
        } else {
            // En cas d'échec de la suppression
            header("Location: ../frontend/admin.php?success=0&message=Une erreur est survenue lors de la suppression du produit.");
            exit();
        }
    } catch (PDOException $e) {
        // En cas d'erreur de connexion ou d'exécution de la requête
        error_log('[Regina] suppression produit : ' . $e->getMessage());
        header("Location: ../frontend/admin.php?success=0&message=" . urlencode("Erreur lors de la suppression du produit."));
        exit();
    }
} else {
    // Si l'ID du produit n'est pas valide ou absent, redirige vers une page d'erreur
    header("Location: ../frontend/admin.php?success=0&message=L'ID du produit n'est pas valide ou absent.");
    exit();
}
