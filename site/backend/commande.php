<?php
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/commandes.php';
require_login();

// Gestion des actions (validation, modification, suppression)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (isset($_POST['valider_commande'])) {
        if (empty($_SESSION['panier'])) {
            header("Location: ../frontend/section3.php?erreur=2");
            exit;
        }
        try {
            creer_commande((int) $_SESSION['user_id'], $_SESSION['panier']);
            unset($_SESSION['panier']);
            // Suite de la commande sur WhatsApp (comportement d'origine)
            header("Location: https://wa.me/message/KSKZCGZPXVSPN1");
            exit;
        } catch (Throwable $e) {
            log_error($e);
            header("Location: ../frontend/section3.php?erreur=1");
            exit;
        }
    } elseif (isset($_POST['modifier_produit'], $_POST['quantite'], $_POST['id'])) {
        $quantite = (int) $_POST['quantite'];
        $idProduit = (int) $_POST['id'];
        if (isset($_SESSION['panier'][$idProduit])) {
            if ($quantite > 0) {
                $_SESSION['panier'][$idProduit]['quantite'] = min($quantite, 99);
            } else {
                unset($_SESSION['panier'][$idProduit]);
            }
        }
    } elseif (isset($_POST['supprimer_produit'], $_POST['id'])) {
        unset($_SESSION['panier'][(int) $_POST['id']]);
    }
    // Post/Redirect/Get : évite le renvoi du formulaire au rafraîchissement
    header("Location: commande.php");
    exit;
}

// Commandes de l'utilisateur connecté uniquement
$commandes = commandes_utilisateur((int) $_SESSION['user_id']);
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion du Panier</title>
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        .btn-retour {
            background-color: red;
            color: white;
        }
    </style>
</head>
<body>
    <h1>Gestion du Panier</h1>

    <?php if (!empty($_SESSION['panier'])): ?>
        <h2>Votre Panier</h2>
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Quantité</th>
                    <th>Prix</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($_SESSION['panier'] as $key => $produit): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($produit['nom']); ?></td>
                        <td><?php echo htmlspecialchars($produit['quantite']); ?></td>
                        <td><?php echo htmlspecialchars($produit['prix']); ?> FCFA</td>
                        <td>
                            <form method="post" style="display:inline;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= e($key) ?>">
                                <input type="number" name="quantite" value="<?php echo htmlspecialchars($produit['quantite']); ?>" min="0">
                                <button type="submit" name="modifier_produit">Modifier</button>
                            </form>
                            <form method="post" style="display:inline;">
                                <?= csrf_field() ?>
                                <input type="hidden" name="id" value="<?= e($key) ?>">
                                <button type="submit" name="supprimer_produit" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce produit ?');">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <form method="post">
            <?= csrf_field() ?>
            <button type="submit" name="valider_commande">Valider la commande</button>
        </form>
    <?php else: ?>
        <p>Votre panier est vide.</p>
    <?php endif; ?>

    <h2>Mes commandes</h2>
    <?php if (!empty($commandes)): ?>
        <table>
            <thead>
                <tr>
                    <th>N° commande</th>
                    <th>Date</th>
                    <th>Articles</th>
                    <th>Statut</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($commandes as $commande): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($commande['id']); ?></td>
                        <td><?php echo htmlspecialchars($commande['date_commande']); ?></td>
                        <td><?= e($commande['details']) ?></td>
                        <td><?= e($commande['statut']) ?></td>
                        <td><?php echo htmlspecialchars($commande['montant_total']); ?> FCFA</td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune commande trouvée.</p>
    <?php endif; ?>

    <button class="btn-retour" onclick="window.history.back();">X</button>
</body>
</html>
