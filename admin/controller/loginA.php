<?php

require_once('../config/db.php');
require_once('../config/token.php');

if(isset($_POST['connexion'])){
    $email = $_POST['email'];    
    $password = $_POST['password'];

    $req = $bdd->prepare("SELECT * FROM upccms.utilisateurs WHERE email_utilisateur = :email AND LOWER(role_utilisateur) = LOWER(:role_utilisateur)");
    $req->bindValue(':email', $email);
    $req->bindValue(':role_utilisateur', 'admin');
    $req->execute();

    $result = $req->fetch();
    
    if(!$result){
        $message =" Merci de saisir une adresse email valide !";

    } elseif($result['validation_email_utilisateur']== 0){

        $token = token_random_string();
        $_POST['token'] = $token;
        $_POST['nom'] = $result['nom_utilisateur'] ?? '';

        $update = $bdd->prepare('UPDATE upccms.utilisateurs SET token_utilisateur=:token WHERE email_utilisateur=:email');
        $update->bindValue(':token', $token);
        $update->bindValue(':email', $email);
        $update->execute();

        require_once "../config/PHPMailer/sendemail.php";

    }
    else{
        $passwordIsOK = password_verify($_POST['password'],$result['password_utilisateur']);
        if($passwordIsOK){
            session_start();

            $_SESSION['id_utilisateur'] = $result['id_utilisateur'];
            $_SESSION['username'] = $result['username'];
            $_SESSION['photo_utilisateur'] = $result['photo_utilisateur'];
            $_SESSION['email_utilisateur'] = $email;
            $_SESSION['role_utilisateur'] = strtolower((string) $result['role_utilisateur']);

            $rememberMe = isset($_POST['sesouvenir']) && $_POST['sesouvenir'] === 'on';
            $cookieExpiry = time() + 365 * 24 * 3600;

            if($rememberMe){
                setcookie('email_utilisateur', $email, $cookieExpiry, '/', '', false, true);
                setcookie('password_utilisateur', $password, $cookieExpiry, '/', '', false, true);
            }
            else{
                if(isset($_COOKIE['email_utilisateur'])){
                    setcookie('email_utilisateur', '', time() - 3600, '/');
                }
                if(isset($_COOKIE['password_utilisateur'])){
                    setcookie('password_utilisateur', '', time() - 3600, '/');
                }
            }
            header('location:../index.php');
            exit();
        }
        else{
            $message = "Veuillez saisir un mot de passe valide";
        }
    }
    if (!empty($message)) {
            echo $message;
            exit;
        }
    
}