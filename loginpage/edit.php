<?php
require_once __DIR__ . '/../includes/security.php';
require_admin();
// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "base2";

// Initialisation des variables
$nom = $prenom = $email = $mot_de_passe = "";
$errors = array();

// Vérification si l'ID de l'utilisateur est défini dans l'URL
if ($_SERVER["REQUEST_METHOD"] == "GET" && isset($_GET["id"])) {
    $id_utilisateur = $_GET["id"];

    try {
        $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Requête pour récupérer les informations de l'utilisateur
        $sql = "SELECT * FROM utilisateurs WHERE id = :id";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':id', $id_utilisateur, PDO::PARAM_INT);
        $stmt->execute();

        // Vérification si l'utilisateur existe
        if ($stmt->rowCount() > 0) {
            $utilisateur = $stmt->fetch(PDO::FETCH_ASSOC);
            $nom = $utilisateur["nom"];
            $prenom = $utilisateur["prenom"];
            $email = $utilisateur["email"];
            // Ne pas remplir le mot de passe pour des raisons de sécurité
        } else {
            echo "Utilisateur non trouvé.";
            exit(); // Arrêter l'exécution du script
        }
    } catch (PDOException $e) {
        echo "Erreur de connexion à la base de données: " . $e->getMessage();
        exit(); // Arrêter l'exécution du script
    }
}

// Traitement du formulaire de modification
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    csrf_check();
    // Récupération des données du formulaire
    $id_utilisateur = $_POST["id"];
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];

    // Validation des données
    if (empty($nom)) {
        $errors[] = "Le nom est requis.";
    }
    if (empty($prenom)) {
        $errors[] = "Le prénom est requis.";
    }
    if (empty($email)) {
        $errors[] = "L'adresse email est requise.";
    }

    // Si aucune erreur, mise à jour des informations dans la base de données
    if (empty($errors)) {
        try {
            $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
            $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

            $sql = "UPDATE utilisateurs SET nom = :nom, prenom = :prenom, email = :email WHERE id = :id";
            $stmt = $db->prepare($sql);
            $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
            $stmt->bindParam(':prenom', $prenom, PDO::PARAM_STR);
            $stmt->bindParam(':email', $email, PDO::PARAM_STR);
            $stmt->bindParam(':id', $id_utilisateur, PDO::PARAM_INT);
            $stmt->execute();

            echo "Informations de l'utilisateur mises à jour avec succès.";
        } catch (PDOException $e) {
            echo "Erreur de connexion à la base de données: " . $e->getMessage();
        }
    } else {
        // Affichage des erreurs
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">

    <title>Modifier l'utilisateur</title>
</head>
<body>
<button class="btn-retour" onclick="window.history.back();"> Retour</button>
    <h1>Modifier l'utilisateur</h1>
    <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?php echo $id_utilisateur; ?>">
        <div>
            <label for="nom">Nom :</label>
            <input type="text" id="nom" name="nom" value="<?php echo $nom; ?>" required>
        </div>
        <div>
            <label for="prenom">Prénom :</label>
            <input type="text" id="prenom" name="prenom" value="<?php echo $prenom; ?>" required>
        </div>
        <div>
            <label for="email">Adresse Email :</label>
            <input type="email" id="email" name="email" value="<?php echo $email; ?>" required>
        </div>
        <button type="submit">Enregistrer les modifications</button>
    </form>
    <button type="button" onclick="window.location.href='view.php'">Voir les utilisateurs</button>

</body>
</html>
