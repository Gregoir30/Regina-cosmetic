document.getElementById('myAccountBtn').addEventListener('click', function() {
    window.location.href = '../loginpage/mycount.php';
});

document.getElementById('logoutBtn').addEventListener('click', function() {
    // Effacez la session côté serveur
    <?php session_destroy(); ?>

    // Redirigez l'utilisateur vers la page de login
    window.location.href = 'login.php';
});