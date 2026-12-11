<?php
session_start(); // Démarrer la session si elle n'est pas déjà démarrée

// Vérifier si l'adresse e-mail du destinataire est disponible dans la session
if (isset($_SESSION['dest_email'])) {
    $dest_email = $_SESSION['dest_email'];
} else {
    echo "Adresse e-mail du destinataire non disponible.";
}
?>