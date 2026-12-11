<?php
// Compatibilité : fournit $db aux scripts qui incluent ce fichier.
// Nouveau code : utiliser require_once __DIR__ . '/../includes/db.php'; puis db().
require_once __DIR__ . '/../includes/db.php';

$db = db();
