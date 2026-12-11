<?php
// L'ancienne connexion admin comparait le mot de passe en clair.
// La connexion est désormais unique (clients et administrateurs) : login.php.
require_once __DIR__ . '/../includes/bootstrap.php';
redirect('loginpage/login.php');
