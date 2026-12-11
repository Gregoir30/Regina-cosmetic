<?php
// Informations de connexion à la base de données
$servername = "localhost"; // Nom du serveur MySQL
$username = "root"; // Nom d'utilisateur MySQL
$password = ""; // Mot de passe MySQL (laissez vide si vous n'avez pas de mot de passe)
$dbname = "base2"; // Nom de la base de données que vous utilisez

try {
    // Connexion à la base de données avec PDO
    $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // En cas d'erreur de connexion, afficher un message d'erreur
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
    exit(); // Arrêter l'exécution du script
}
?>