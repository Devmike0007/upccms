<?php

require_once "../config/db.php";

if (isset($_GET['email']) && !empty($_GET['email']) && isset($_GET['token']) && !empty($_GET['token'])) {

    $email = $_GET['email'];
    $token = $_GET['token'];

    $req = $bdd->prepare("SELECT * FROM upccms.utilisateurs WHERE email_utilisateur = :email AND token_utilisateur = :token");
    $req->bindValue(':email', $email);
    $req->bindValue(':token', $token);
    $req->execute();
    $nombre = $req->rowCount();

    if ($nombre == 1) {
        $update = $bdd->prepare("UPDATE upccms.utilisateurs SET validation_email_utilisateur = :validation, token_utilisateur = :token WHERE email_utilisateur = :email");
        $update->bindValue(':validation', 1);
        $update->bindValue(':token', "Email validé");
        $update->bindValue(':email', $email);
        $update->execute();

        $result = $update->rowCount();
        if ($result == 1) {
            echo "<script>alert('Votre compte a été validé avec succès !'); window.location.href='../public/login.php';</script>";
        } else {
            echo "<script>alert('Une erreur est survenue lors de la validation de votre compte.'); window.location.href='../public/login.php';</script>";
        }
    } else {
        echo "<script>alert('Lien de validation invalide ou expiré.'); window.location.href='../public/login.php';</script>";
    }
} else {
    echo "<script>alert('Lien de validation invalide.'); window.location.href='../public/login.php';</script>";
}


