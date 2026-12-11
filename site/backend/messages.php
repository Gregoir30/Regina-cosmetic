<?php
// Traitement du formulaire de contact (section5.php)
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/db.php';
start_session();
require_post();
csrf_check();

$name = trim((string) ($_POST["name"] ?? ''));
$email = trim((string) ($_POST["email"] ?? ''));
$message = trim((string) ($_POST["message"] ?? ''));

if ($name === '' || $message === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: ../frontend/section5.php?success=false");
    exit();
}

try {
    $stmt = db()->prepare("INSERT INTO messages (name, email, message) VALUES (?, ?, ?)");
    $stmt->execute([$name, $email, $message]);
    // Rediriger vers section5.php avec un paramètre pour indiquer le succès de l'envoi
    header("Location: ../frontend/section5.php?success=true");
} catch (PDOException $e) {
    error_log('[Regina] message de contact : ' . $e->getMessage());
    header("Location: ../frontend/section5.php?success=false");
}
exit();
