<?php
// Déconnexion : vide la session, supprime le cookie puis revient à l'accueil avec un message.
require_once __DIR__ . '/../includes/flash.php';
start_session();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

// Nouvelle session vierge pour le message de confirmation
start_session();
session_regenerate_id(true);
redirect_with('site/frontend/index.php', 'info', 'Vous êtes déconnecté(e). À bientôt !');
