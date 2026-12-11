<?php
$host = 'localhost';
$db = 'base2';
$user = 'root';
$pass = '';

// Connexion à la base de données
try {
    $dsn = "mysql:host=$host;dbname=$db;charset=utf8";
    $pdo = new PDO($dsn, $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    if (isset($_GET['query'])) {
        $query = $_GET['query'];
        $stmt = $pdo->prepare("SELECT * FROM produits WHERE nom LIKE ?");
        $stmt->execute(["%$query%"]);
        $produits = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        echo json_encode($produits);
    }
} catch (PDOException $e) {
    echo "Erreur de connexion : " . $e->getMessage();
}
