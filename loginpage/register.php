<?php
session_start();

// Connexion à la base de données
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "base2";

$conn = new mysqli($servername, $username, $password, $dbname);

// Vérification de la connexion
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fonction pour générer un jeton CSRF
function generateToken() {
    return bin2hex(random_bytes(32));
}

// Fonction pour valider le jeton CSRF
function validateToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Générer un jeton CSRF pour le formulaire
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = generateToken();
}

// Fonction d'inscription
function register($conn) {
    if (isset($_POST['nom'], $_POST['prenom'], $_POST['email'], $_POST['mot_de_passe'], $_POST['csrf_token'])) {
        // Vérifier le jeton CSRF
        if (!validateToken($_POST['csrf_token'])) {
            die("Erreur CSRF.");
        }

        // Validation des données
        $nom = htmlspecialchars(trim($_POST['nom']));
        $prenom = htmlspecialchars(trim($_POST['prenom']));
        $email = filter_var(trim($_POST['email']), FILTER_SANITIZE_EMAIL);
        $mot_de_passe = trim($_POST['mot_de_passe']);

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            die("Adresse email invalide.");
        }

        $mot_de_passe_hash = password_hash($mot_de_passe, PASSWORD_DEFAULT); // Hachage du mot de passe
        $role_id = 1; // Rôle par défaut est 1 (Utilisateur)

        // Préparation de la requête d'insertion
        $stmt = $conn->prepare("INSERT INTO utilisateurs (nom, prenom, email, mot_de_passe, role_id) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $nom, $prenom, $email, $mot_de_passe_hash, $role_id);

        if ($stmt->execute()) {
            // Connexion automatique après l'inscription
            $_SESSION['email'] = $email;
            $_SESSION['nom'] = $nom;
            $_SESSION['prenom'] = $prenom;
            $_SESSION['role_id'] = $role_id;

            // Redirection vers la page d'accueil après inscription réussie avec informations de session dans l'URL
            $url = "../site/frontend/index.php?email=" . urlencode($email) . "&nom=" . urlencode($nom) . "&prenom=" . urlencode($prenom) . "&role_id=" . urlencode($role_id);
            header('Location: ' . $url);
            exit(); // Assurez-vous de mettre fin à l'exécution du script après la redirection
        } else {
            echo "Erreur: " . $stmt->error;
        }

        $stmt->close();
    }
}

// Gestion des requêtes POST
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    register($conn);
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <title>Inscription</title>
</head>
<body>
    <div class="container mt-5">
        <h2>Inscription</h2>
        <form method="post" action="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="mb-3">
                <label for="nom" class="form-label">Nom :</label>
                <input type="text" id="nom" name="nom" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="prenom" class="form-label">Prénom :</label>
                <input type="text" id="prenom" name="prenom" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Adresse Email :</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe :</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required>
            </div>
            <button type="submit" name="register" class="btn btn-primary">S'inscrire</button>
        </form>
        <button type="button" class="btn btn-secondary mt-3" onclick="window.location.href='login.php'">Se connecter</button>
    </div>
</body>
</html>
