<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Si l'utilisateur n'est pas connecté, rediriger vers la page de login
if (empty($_SESSION['id_utilisateur'])) {
    // Enregistrer la page demandée pour redirection après login (optionnel)
    if (!empty($_SERVER['REQUEST_URI'])) {
        $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
    }
    header('Location: /upc/public/login.php');
    exit;
}
