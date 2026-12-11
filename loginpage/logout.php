<?php
// Déconnexion : vide la session, supprime le cookie puis renvoie vers la connexion.
require_once __DIR__ . '/../includes/security.php';
start_session();

$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $p = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
}
session_destroy();

redirect('loginpage/login.php');
