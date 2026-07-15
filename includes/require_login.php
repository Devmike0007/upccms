<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Les visiteurs peuvent consulter les pages publiques.
// On garde uniquement l'info de la page demandée pour une redirection possible après connexion.
if (empty($_SESSION['id_utilisateur']) && !empty($_SERVER['REQUEST_URI'])) {
    $_SESSION['redirect_after_login'] = $_SERVER['REQUEST_URI'];
}
