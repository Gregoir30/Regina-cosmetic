<?php
require "db_connect.php";

// Informations de connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "base2";

// Démarrage de la session
if (session_status() == PHP_SESSION_NONE) {

    session_start() ;
}

// Vérification des données du formulaire
if (isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mot_de_passe'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    try {
        // Connexion à la base de données avec PDO
        $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparation de la requête SQL pour l'insertion des données
        $sql = "INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe) VALUES (:nom, :prenom, :email, :mot_de_passe)";
        $stmt = $db->prepare($sql);

        // Liaison des valeurs des paramètres avec les données du formulaire
        $stmt->bindParam(':nom', $nom);
        $stmt->bindParam(':prenom', $prenom);
        $stmt->bindParam(':email', $email);
        $stmt->bindParam(':mot_de_passe', $mot_de_passe);

        // Exécution de la requête d'insertion
        $stmt->execute();

        $_SESSION['user_id'] = $db->lastInsertId();

        // Redirection vers la page de confirmation
        header("Location: http://localhost:3000/site/frontend/index2.php");
        exit();
    } catch (PDOException $e) {
        echo "Erreur de connexion à la base de données: " . $e->getMessage();
    }
} else {
    echo "Les données du formulaire sont incomplètes.";
    exit();
}

