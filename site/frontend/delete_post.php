<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();
require_once __DIR__ . '/../../includes/db.php';
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_check();
    if (isset($_POST['id']) && is_numeric($_POST['id'])) {
        try {
            $pdo = db();

            $postId = intval($_POST['id']);
            $stmt = $pdo->prepare("DELETE FROM poste WHERE id = :id");
            $stmt->execute([':id' => $postId]);

            echo "Poste supprimé avec succès.";
        } catch (PDOException $e) {
            error_log('[Regina] suppression post : ' . $e->getMessage());
            echo "Erreur lors de la suppression du poste.";
        }
    } else {
        echo "ID invalide.";
    }
} else {
    echo "Méthode non autorisée.";
}
