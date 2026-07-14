<?php 
require_once('../config/db.php');
require_once('../config/token.php');


if(isset($_POST['reinitialiser'])){
    if(empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)){
        $message = "Veuillez saisir une adresse e-mail valide.";
    }else{
        $requete = $bdd->prepare("SELECT * FROM upccms.utilisateurs WHERE email_utilisateur = :email AND role_utilisateur = :role_utilisateur");
        $requete->bindvalue(':email', $_POST['email']);
        $requete->bindvalue(':role_utilisateur', 'admin');
        $requete->execute();
        $resultat = $requete->fetch();
        $nombre= $requete->rowCount();

        if($nombre == 0){
            $message = "Aucun compte trouvé avec cette adresse e-mail.";
        }else{
            if($resultat['validation_email_utilisateur']!=1){
                $token =token_random_string();
                $update = $bdd->prepare('UPDATE upccms.utilisateurs SET token_utilisateur=:token WHERE email_utilisateur=:email AND role_utilisateur=:role_utilisateur');
                $update->bindValue(':token', $token);
                $update->bindValue(':email', $_POST['email']);
                $update->bindValue(':role_utilisateur', 'admin');
                $update->execute();
                require_once "../config/PHPMailer/sendemail.php";
            }else{
                $token = token_random_string();
                $update = $bdd->prepare('UPDATE upccms.utilisateurs SET token_utilisateur=:token WHERE email_utilisateur=:email AND role_utilisateur=:role_utilisateur');
                $update->bindValue(':token', $token);
                $update->bindValue(':email', $_POST['email']);
                $update->bindValue(':role_utilisateur', 'admin');
                $update->execute();

                $_POST['token'] = $token;
                $_POST['nom'] = $resultat['nom_utilisateur'] ?? 'Utilisateur';

                require_once "../config/PHPMailer/reinitialisation.php";
            }
        }
        
        }
        if (!empty($message)) {
            echo $message;
            exit;
        }
    }   