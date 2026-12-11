<?php
// Administration : suppression d'un post (POST + CSRF)
require_once __DIR__ . '/../../includes/flash.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();
require_post();
csrf_check();

$stmt = db()->prepare('DELETE FROM poste WHERE id = ?');
$stmt->execute([(int) ($_POST['id'] ?? 0)]);
redirect_with('site/frontend/post.php', $stmt->rowCount() ? 'success' : 'warning',
    $stmt->rowCount() ? 'Post supprimÃ©.' : 'Ce post a dÃ©jÃ  Ã©tÃ© supprimÃ©.');
