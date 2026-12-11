<?php
require_once __DIR__ . '/../../includes/security.php';
require_admin();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Produits</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        form {
            max-width: 500px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f9f9f9;
        }

        form label {
            display: block;
            margin-bottom: 5px;
            font-weight: bold;
        }

        form input[type="text"],
        form input[type="number"],
        form textarea {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form select {
            width: 100%;
            padding: 8px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        form button {
            display: block;
            width: 100%;
            padding: 10px;
            border: none;
            border-radius: 4px;
            background-color: #007bff;
            color: #fff;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        form button:hover {
            background-color: #0056b3;
        }

        .error-message {
            color: #dc3545;
            margin-top: 5px;
        }

        .success-message {
            color: #28a745;
            margin-top: 5px;
        }
    </style>
     <style>
            a{
                display: inline-block;
                padding: 10px;
                font-size: 1em;
                border-radius: 5px;
                text-align: center;
                transition: background-color 0.3s ease, transform 0.3s ease;
                color: white;
                text-decoration: none;
            }
            .edit {
                color: #17B81F;
            }
            .edit:hover {
                color: #0F750F;
                transform: scale(1.05);
            }
            .view {
                color: #007bff;
            }
            .view:hover {
                color: #0056b3;
                transform: scale(1.05);
            }
            .delete {
                color: #dc3545;
            }
            .delete:hover {
                color: #c82333;
                transform: scale(1.05);
            }
            .m-1 {
                margin: 5px;
            }
        
            /* Responsivité */
            @media (max-width: 768px) {
                a {
                    font-size: 0.9em;
                    padding: 8px;
                }
            }
            @media (max-width: 480px) {
                a {
                    width: 100%;
                    margin-bottom: 5px;
                }
                a {
                    margin-right: 8px;
                }
            }
        </style>
</head>
<body>
    <div class="container mt-4">
        <h2>Liste des produits</h2>
        <table class="table table-striped">
            <thead class="thead-dark">
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">Nom</th>
                    <th scope="col">Prix</th>
                    <th scope="col">Catégorie</th>
                    <th scope="col">Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                require_once '../../loginpage/db_connect.php';

                if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['ajouter_produit'])) {
                    csrf_check();
                    $nom_produit = htmlspecialchars($_POST['nom_produit']);
                    $description = htmlspecialchars($_POST['description']);
                    $prix = floatval($_POST['prix']);
                    $categorie_id = intval($_POST['categorie']);
                    $image_url = htmlspecialchars($_POST['image_url']);
                    $stock = isset($_POST['Stock']) ? intval($_POST['Stock']) : 0; // Vérification du champ Stock

                    if (!empty($nom_produit) && !empty($description) && $prix > 0 && $categorie_id > 0 && !empty($image_url) && $stock > 0) {
                        try {
                            $sql = "INSERT INTO produits (nom, description, prix, categorie_id, image_url, stock) VALUES (:nom, :description, :prix, :categorie_id, :image_url, :stock)";
                            $stmt = $db->prepare($sql);
                            $stmt->bindParam(':nom', $nom_produit, PDO::PARAM_STR);
                            $stmt->bindParam(':description', $description, PDO::PARAM_STR);
                            $stmt->bindParam(':prix', $prix, PDO::PARAM_STR);
                            $stmt->bindParam(':categorie_id', $categorie_id, PDO::PARAM_INT);
                            $stmt->bindParam(':image_url', $image_url, PDO::PARAM_STR);
                            $stmt->bindParam(':stock', $stock, PDO::PARAM_INT);

                            if ($stmt->execute()) {
                                echo "<div class='success-message'>Produit ajouté avec succès.</div>";
                            } else {
                                echo "<div class='error-message'>Erreur lors de l'ajout du produit.</div>";
                            }
                        } catch (PDOException $e) {
                            echo "<div class='error-message'>Erreur de connexion à la base de données: " . $e->getMessage() . "</div>";
                        }
                    } else {
                        echo "<div class='error-message'>Veuillez remplir tous les champs correctement.</div>";
                    }
                }

                $sql = "SELECT produits.*, categories.nom AS categorie FROM produits 
                        LEFT JOIN categories ON produits.categorie_id = categories.id";
                $stmt = $db->query($sql);

                if ($stmt->rowCount() > 0) {
                    while ($produit = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        ?>
                        <tr>
                            <th scope="row"><?php echo $produit['id']; ?></th>
                            <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                            <td><?php echo htmlspecialchars($produit['prix']); ?> €</td>
                            <td><?php echo htmlspecialchars($produit['categorie']); ?></td>
                            <td>
    <a href="../backend/view_admin_product.php?id=<?php echo $produit['id']; ?>" class="view" title="Voir le produit">
        <i class="fas fa-eye"></i>
    </a>
    <a href="../backend/edit_admin_product.php?id=<?php echo $produit['id']; ?>" class="edit" title="Modifier le produit">
        <i class="fas fa-edit"></i>
    </a>
    <form action="<?= e(url('site/backend/delete_admin_product.php')) ?>" method="post" style="display:inline" onsubmit="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">
        <?= csrf_field() ?>
        <input type="hidden" name="id" value="<?= (int) $produit['id'] ?>">
        <button type="submit" class="delete" title="Supprimer le produit" aria-label="Supprimer le produit" style="border:0;background:none;padding:0;cursor:pointer">
            <i class="fas fa-trash-alt"></i>
        </button>
    </form>
</td>

                        </tr>
                        <?php
                    }
                } else {
                    echo "<tr><td colspan='5'>Aucun produit trouvé.</td></tr>";
                }
                ?>
            </tbody>
        </table>
    </div>

    <section>
        <form action="" method="post">
            <?= csrf_field() ?>
            <label for="nom_produit">Nom du produit:</label>
            <input type="text" name="nom_produit" id="nom_produit" required>
            <label for="description">Description:</label>
            <textarea name="description" id="description" rows="4" required></textarea>
            <label for="prix">Prix:</label>
            <input type="number" name="prix" id="prix" step="0.01" required>
            <label for="categorie">Catégorie:</label>
            <select name="categorie" id="categorie" required>
                <option value="">Sélectionnez une catégorie</option>
                <?php
                $sql = "SELECT * FROM categories";
                $stmt = $db->query($sql);
                if ($stmt->rowCount() > 0) {
                    while ($categorie = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo '<option value="'.$categorie['id'].'">'.htmlspecialchars($categorie['nom']).'</option>';
                    }
                } else {
                    echo '<option value="">Aucune catégorie disponible</option>';
                }
                ?>
            </select>
            <label for="image_url">URL de l'image:</label>
            <input type="text" name="image_url" id="image_url" required>
            <label for="Stock">Stock</label>
            <input type="number" name="Stock" id="Stock" required>
            <button type="submit" name="ajouter_produit" class="btn btn-success">Ajouter le produit</button>
        </form>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
