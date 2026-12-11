<!-- //connexion -->

<?php
session_start();
require "../vendor/autoload.php";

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

// Vérifier si le formulaire a été soumis
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Vérifier le jeton CSRF
    if (!isset($_POST['csrf_token']) || !validateToken($_POST['csrf_token'])) {
        die("Erreur CSRF.");
    }

    // Récupérer les données du formulaire
    $email = $_POST['email'];
    $mot_de_passe = $_POST['mot_de_passe'];

    // Connexion à la base de données
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "base2";

    try {
        $db = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
        $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

        // Préparer la requête pour vérifier les informations d'identification dans les deux tables
        $sql = "
            SELECT id, nom, prenom, mot_de_passe, role_id, 'utilisateur' AS type FROM utilisateurs WHERE email = :email
            UNION
            SELECT id, nom, prenom, mot_de_passe, role_id, 'administrateur' AS type FROM administrateurs WHERE email = :email
        ";
        $stmt = $db->prepare($sql);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            // Utilisateur ou administrateur trouvé, vérifier le mot de passe
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($mot_de_passe, $row['mot_de_passe'])) {
                // Connexion réussie
                $_SESSION['user_id'] = $row['id']; // Stocker l'ID utilisateur dans la session
                $_SESSION['email'] = $email;
                $_SESSION['nom'] = $row['nom'];
                $_SESSION['prenom'] = $row['prenom'];
                $_SESSION['role_id'] = $row['role_id'];
                $_SESSION['user_type'] = $row['type']; // Ajouter le type d'utilisateur (utilisateur ou administrateur)

                // Régénérer l'ID de session pour sécuriser la connexion
                session_regenerate_id(true);

                header("Location: /site/frontend/index.php"); // Rediriger vers la page sécurisée
                exit(); // Arrêter l'exécution du script après la redirection
            } else {
                $error_message = "Email ou Mot de passe incorrect.";
            }
        } else {
            $error_message = "Email ou Mot de passe incorrect.";
        }

    } catch (PDOException $e) {
        // Afficher un message d'erreur générique
        $error_message = "Erreur de connexion à la base de données.";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Connexion</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
</head>
<body>
    <div class="container mt-5">
        <h2>Connexion</h2>
        <?php if (isset($error_message)): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error_message, ENT_QUOTES, 'UTF-8'); ?></div>
        <?php endif; ?>
        <form method="post" action="">
            <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION['csrf_token'], ENT_QUOTES, 'UTF-8'); ?>">
            <div class="mb-3">
                <label for="email" class="form-label">Adresse Email :</label>
                <input type="email" id="email" name="email" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="mot_de_passe" class="form-label">Mot de passe :</label>
                <input type="password" id="mot_de_passe" name="mot_de_passe" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary">Se connecter</button>
        </form>
        <button type="button" class="btn btn-secondary mt-3" onclick="window.location.href='register.php'">S'inscrire</button>
    </div>
</body>
</html>
