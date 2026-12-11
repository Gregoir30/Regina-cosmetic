<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_POST['id']) && is_numeric($_POST['id'])) {
        try {
            $pdo = new PDO('mysql:host=localhost;dbname=base2', 'root', '');
            $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $postId = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM poste WHERE id = :id");
            $stmt->execute([':id' => $postId]);

            echo "Poste supprimé avec succès.";
        } catch (PDOException $e) {
            echo "Erreur : " . htmlspecialchars($e->getMessage(), ENT_QUOTES, 'UTF-8');
        }
    } else {
        echo "ID invalide.";
    }
} else {
    echo "Méthode non autorisée.";
}
