<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();

// Vérifier si le formulaire d'ajout de produit a été soumis
if (isset($_POST['ajouter_produit'])) {
    csrf_check();
    // Récupérer les données du formulaire
    $nomProduit = $_POST['nom_produit'];
    $description = $_POST['description'];
    $prix = $_POST['prix'];
    $imageURL = $_POST['image_url'];

    // Vérifier si les données sont valides (vous pouvez ajouter plus de validations selon vos besoins)
    if (!empty($nomProduit) && !empty($description) && is_numeric($prix) && !empty($imageURL)) {
        // Connexion à la base de données
        $servername = "localhost";
        $username = "root";
        $password = "";
        $dbname = "base2";

        $conn = new mysqli($servername, $username, $password, $dbname);

        // Vérifier la connexion
        if ($conn->connect_error) {
            die("La connexion a échoué : " . $conn->connect_error);
        }

        // Préparer la requête d'insertion
        $sql = "INSERT INTO produits (nom_produit, description, prix, image_url) VALUES (?, ?, ?, ?)";
        $stmt = $conn->prepare($sql);

        // Vérifier si la préparation de la requête a réussi
        if ($stmt) {
            // Liaison des paramètres et exécution de la requête
            $stmt->bind_param("ssds", $nomProduit, $description, $prix, $imageURL);
            $stmt->execute();

            // Vérifier si l'insertion a réussi
            if ($stmt->affected_rows > 0) {
                echo "Le produit a été ajouté avec succès.";
            } else {
                echo "Erreur lors de l'ajout du produit.";
            }

            // Fermer le statement
            $stmt->close();
        } else {
            echo "Erreur de préparation de la requête.";
        }

        // Fermer la connexion à la base de données
        $conn->close();
    } else {
        echo "Veuillez remplir tous les champs du formulaire avec des données valides.";
    }
} else {
    // Si la page est accédée directement sans soumission du formulaire, rediriger vers une autre page par exemple
    header("Location: admin.php");
    exit();
}
?>

<?php
// Informations de connexion à la base de données
$servername = "localhost"; // Nom du serveur MySQL
$username = "root"; // Nom d'utilisateur MySQL
$password = ""; // Mot de passe MySQL (laissez vide si vous n'avez pas de mot de passe)
$dbname = "base2"; // Nom de la base de données que vous utilisez

try {
    // Connexion à la base de données avec PDO
    $conn = new PDO("mysql:host=$servername;dbname=$dbname;charset=utf8", $username, $password);
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    // En cas d'erreur de connexion, afficher un message d'erreur
    echo "Erreur de connexion à la base de données: " . $e->getMessage();
    exit(); // Arrêter l'exécution du script
}

// Vérifier si l'ID du produit à supprimer est présent dans l'URL
if (isset($_GET['id_produit']) && is_numeric($_GET['id_produit'])) {
    $id_produit = $_GET['id_produit'];

    // Préparer la requête SQL de suppression
    $sql = "DELETE FROM produits WHERE id = ?";

    try {
        // Préparer la déclaration
        $stmt = $conn->prepare($sql);

        // Binder l'ID du produit à la requête
        $stmt->bindParam(1, $id_produit, PDO::PARAM_INT);

        // Exécuter la requête
        if ($stmt->execute()) {
            // Rediriger vers une page de succès ou de confirmation
            header("Location: ../frontend/section3.php?success=1");
            exit();
        } else {
            // En cas d'échec, afficher un message d'erreur
            error_log('[Regina] suppression produit : ' . $stmt->errorInfo()[2]);
            echo "Erreur lors de la suppression du produit.";
        }
    } catch (PDOException $e) {
        // En cas d'erreur lors de la préparation ou de l'exécution de la requête
        echo "Erreur lors de la suppression du produit : " . $e->getMessage();
    }
} else {
    // Si l'ID du produit n'est pas valide ou absent, rediriger vers une page d'erreur
    header("Location: ../frontend/error_delete.php");
    exit();
}
?>
