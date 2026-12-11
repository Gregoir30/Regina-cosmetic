<?php
// Informations de connexion à la base de données
$hostname = "localhost"; // Nom du serveur MySQL
$username = "root"; // Nom d'utilisateur MySQL
$password = ""; // Mot de passe MySQL (laissez vide si vous n'en avez pas défini)
$database = "base2"; // Nom de la base de données

// Connexion à la base de données
$conn = new mysqli($hostname, $username, $password, $database);

// Vérifier la connexion
if ($conn->connect_error) {
    die("La connexion à la base de données a échoué : " . $conn->connect_error);
}

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Récupérer les données du formulaire
    $name = $_POST["name"];
    $email = $_POST["email"];
    $message = $_POST["message"];

    // Préparer la requête SQL d'insertion
    $sql = "INSERT INTO messages (name, email, message) VALUES (?, ?, ?)";

    // Préparer la déclaration
    $stmt = $conn->prepare($sql);

    // Vérifier si la préparation de la requête a réussi
    if ($stmt === false) {
        die("Erreur de préparation de la requête : " . $conn->error);
    }

    // Binder les paramètres à la requête
    $stmt->bind_param("sss", $name, $email, $message);

    // Exécuter la requête
    if ($stmt->execute()) {
        // Rediriger vers section5.php avec un paramètre pour indiquer le succès de l'envoi
        header("Location: ../frontend/section5.php?success=true");
        exit();
    } else {
        // Afficher une alerte en cas d'erreur
        error_log('[Regina] message de contact : ' . $stmt->error);
        echo "<script>alert('Une erreur s\'est produite lors de l\'envoi du message. Veuillez réessayer.');</script>";
    }

    // Fermer la déclaration
    $stmt->close();
}

// Fermer la connexion à la base de données
$conn->close();
?>
