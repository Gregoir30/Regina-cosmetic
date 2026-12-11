<?php
require_once __DIR__ . '/../../includes/security.php';
require_once __DIR__ . '/../../includes/db.php';
require_admin();
?>
<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Envoyer un Message</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
    <style>
        .was-validated {
            display: flex;
            flex-direction: column;
            border: 1px solid #ced4da;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }
        .container {
            max-width: 800px;
            margin-top: 20px;
        }
        .form-control:invalid {
            border-color: #dc3545;
        }
        .form-control:valid {
            border-color: #198754;
        }
        .alert {
            display: none;
        }
        .list-group-item {
            position: relative;
            padding: 1rem;
            margin-bottom: -1px;
            background-color: #fff;
            border: 1px solid #ddd;
        }
        .list-group-item .btn-group {
            position: absolute;
            right: 0;
            top: 0;
            margin: 5px;
        }
    </style>
</head>
<body>
<div class="container mt-5">
    <!-- Formulaire d'envoi de message -->
    <div class="was-validated">
        <h1 class="mb-4">Envoyer un Poste</h1>
        <div id="messageAlert" class="alert alert-success mb-3" role="alert"></div>
        <div class="mb-3">
            <label for="recipient" class="form-label">Sélectionner l'utilisateur</label>
            <select class="form-control" id="recipient" name="recipient[]" multiple required>
                <option value="all">Tous les utilisateurs</option>
                <?php
                // Connexion à la base de données avec PDO
                try {
                    $pdo = db();

                    // Récupérer la liste des utilisateurs
                    $stmt = $pdo->query("SELECT id, nom, prenom FROM utilisateurs");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        echo "<option value='" . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . "'>" . htmlspecialchars($row['prenom'], ENT_QUOTES, 'UTF-8') . " " . htmlspecialchars($row['nom'], ENT_QUOTES, 'UTF-8') . "</option>";
                    }
                } catch (PDOException $e) {
                    echo "<option disabled>Échec de la connexion : " . log_error($e) . "</option>";
                }
                ?>
            </select>
        </div>
        <div class="mb-3">
            <label for="title" class="form-label">Titre</label>
            <input type="text" class="form-control" id="title" name="title" placeholder="Titre du message" required>
        </div>
        <div class="mb-3">
            <label for="content" class="form-label">Message</label>
            <textarea class="form-control" id="content" name="content" rows="3" required></textarea>
        </div>
        <button id="submit" class="btn btn-primary">Envoyer</button>
        <button type="reset" class="btn btn-danger">Réinitialiser</button>
    </div>

    <!-- Liste des postes -->
    <h2 class="mt-5">Liste des Postes</h2>
    <div id="postList" class="list-group">
        <!-- Les postes seront affichés ici -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
$(document).ready(function() {
    // Initialiser Select2
    $('#recipient').select2({
        placeholder: 'Sélectionnez les utilisateurs',
        width: '100%',
        allowClear: true
    });

    // Fonction pour envoyer le message
    document.getElementById('submit').addEventListener('click', function() {
        var formData = new FormData();
        var recipients = Array.from(document.getElementById('recipient').selectedOptions).map(option => option.value);
        var title = document.getElementById('title').value.trim();
        var content = document.getElementById('content').value.trim();

        if (!title || !content || (recipients.length === 0)) {
            alert('Veuillez remplir tous les champs.');
            return;
        }

        formData.append('recipient', JSON.stringify(recipients));
        formData.append('title', title);
        formData.append('content', content);
        formData.append('csrf_token', <?= json_encode(csrf_token()) ?>);

        fetch(<?= json_encode(url('site/backend/envoyer_poste.php')) ?>, {
            method: 'POST',
            body: formData
        })
        .then(response => response.text().then(text => ({ ok: response.ok, text })))
        .then(({ ok, text }) => {
            const alertBox = document.getElementById('messageAlert');
            alertBox.innerText = text;
            alertBox.classList.remove('alert-success', 'alert-danger');
            alertBox.classList.add(ok ? 'alert-success' : 'alert-danger');
            alertBox.style.display = 'block';
            setTimeout(() => { alertBox.style.display = 'none'; }, 5000);
            if (ok) {
                document.getElementById('title').value = '';
                document.getElementById('content').value = '';
                $('#recipient').val(null).trigger('change');
                loadPosts(); // Recharger les postes après l'envoi
            }
        })
        .catch(error => {
            console.error('Erreur:', error);
            document.getElementById('messageAlert').innerText = 'Une erreur est survenue. Veuillez réessayer.';
            document.getElementById('messageAlert').classList.add('alert-danger');
            document.getElementById('messageAlert').style.display = 'block';
        });
    });

    // Fonction pour charger les postes
    function loadPosts() {
        fetch(<?= json_encode(url('site/frontend/fetch_posts.php')) ?>)
        .then(response => response.text())
        .then(result => {
            document.getElementById('postList').innerHTML = result;
        })
        .catch(error => {
            console.error('Erreur:', error);
        });
    }

    // Charger les postes lors du chargement de la page
    loadPosts();
});

// Fonction pour voir plus de détails du poste
function viewPost(postId) {
    // Vous pouvez afficher une modal avec plus de détails ici
    alert('Voir plus pour le poste ID: ' + postId);
}

// Fonction pour modifier un poste
function editPost(postId) {
    // Vous pouvez rediriger vers une page de modification ou afficher un formulaire pour modifier le poste
    alert('Modifier le poste ID: ' + postId);
}

// Fonction pour supprimer un poste
function deletePost(postId) {
    if (confirm('Êtes-vous sûr de vouloir supprimer ce poste ?')) {
        // Envoyer une requête pour supprimer le poste via AJAX
        fetch(<?= json_encode(url('site/frontend/delete_post.php')) ?>, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'id=' + encodeURIComponent(postId)
                + '&csrf_token=' + encodeURIComponent(<?= json_encode(csrf_token()) ?>)
        })
        .then(response => response.text())
        .then(result => {
            alert(result);
            location.reload(); // Recharger la page pour voir les modifications
        })
        .catch(error => {
            console.error('Erreur:', error);
            alert('Une erreur est survenue lors de la suppression.');
        });
    }
}
</script>
</body>
</html>
