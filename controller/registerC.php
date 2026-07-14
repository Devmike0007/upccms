<?php
session_start();
require_once "../config/db.php";
require_once "../config/token.php";






if (isset($_POST['modif_profil'])) {
    if (empty($_SESSION['id_utilisateur'])) {
        echo "Utilisateur non connecté";
        exit;
    }

    if (empty($_POST['nom']) || !preg_match('/^[a-zA-Z]+$/', $_POST['nom'])) {
        echo "Nom invalide !";
        exit;
    }

    if (empty($_POST['prenom']) || !preg_match('/^[a-zA-Z]+$/', $_POST['prenom'])) {
        echo "Prénom invalide !";
        exit;
    }

    if (empty($_POST['username']) || !preg_match('/^[a-zA-Z0-9]+$/', $_POST['username'])) {
        echo "Username invalide !";
        exit;
    }

    $id_utilisateur = $_SESSION['id_utilisateur'];
    $req = $bdd->prepare("SELECT id_utilisateur FROM utilisateurs WHERE username = :username AND id_utilisateur != :id");
    $req->bindValue(':username', $_POST['username']);
    $req->bindValue(':id', $id_utilisateur, PDO::PARAM_INT);
    $req->execute();

    if ($req->fetch()) {
        echo "Username déjà utilisé";
        exit;
    }

    $photoName = $_POST['photo_profil'] ?? '';
    $uploadDir = dirname(__DIR__) . '/img/photo_profils/';
    if (!empty($_FILES['photoP']['name'])) {
        $token = token_random_string();
        $ext = strtolower(pathinfo($_FILES['photoP']['name'], PATHINFO_EXTENSION));
        if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
            if (!is_dir($uploadDir)) {
                @mkdir($uploadDir, 0755, true);
            }
            $photoName = $token . "." . $ext;
            if (!is_uploaded_file($_FILES['photoP']['tmp_name']) || !move_uploaded_file($_FILES['photoP']['tmp_name'], $uploadDir . $photoName)) {
                echo "Erreur lors de l'enregistrement de la photo !";
                exit;
            }
        } else {
            echo "Format photo invalide !";
            exit;
        }
    }

    $req2 = $bdd->prepare('UPDATE upccms.utilisateurs SET nom_utilisateur = :nom, prenom_utilisateur = :prenom, username = :username, photo_utilisateur = :photo WHERE id_utilisateur = :id_utilisateur');
    $req2->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
    $req2->bindValue(':nom', $_POST['nom']);
    $req2->bindValue(':prenom', $_POST['prenom']);
    $req2->bindValue(':username', $_POST['username']);
    $req2->bindValue(':photo', $photoName);
    $req2->execute();
    $_SESSION['photo_utilisateur'] = $photoName;

    echo "<script type =\"text/javascript\">
                            alert('Profil mis à jour !');
                            document.location.href='../public/profil.php';
                        </script>";
}

if (isset($_POST['inscription'])) {

    if (empty($_POST['nom']) || !preg_match('/^[a-zA-Z]+$/', $_POST['nom'])) {
        $message = "Nom invalide !";
    }
    elseif (empty($_POST['prenom']) || !preg_match('/^[a-zA-Z]+$/', $_POST['prenom'])) {
        $message = "Prénom invalide !";
    }
    elseif (empty($_POST['email']) || !filter_var($_POST['email'], FILTER_VALIDATE_EMAIL)) {
        $message = "Email invalide !";
    }
    elseif (empty($_POST['username']) || !preg_match('/^[a-zA-Z0-9]+$/', $_POST['username'])) {
        $message = "Username invalide !";
    }
    elseif (empty($_POST['password']) || $_POST['password'] != $_POST['password_confirm']) {
        $message = "Mot de passe invalide !";
    }
        
    else {

        // INSERT
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $token = token_random_string();

        // On passe le token à l'envoi email (sinon sendemail.php le régénère).
        $_POST['token'] = $token;

        // Gestion de la photo de profil


        $photoName = 'avatar_defaut.png';
        $uploadDir = dirname(__DIR__) . '/img/photo_profils/';
        // Vérifier si un fichier a été téléchargé
        if (!empty($_FILES['photoP']['name'])) {

            $ext = strtolower(pathinfo($_FILES['photoP']['name'], PATHINFO_EXTENSION));
            // Vérifier l'extension du fichier
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {
                if (!is_dir($uploadDir)) {
                    @mkdir($uploadDir, 0755, true);
                }

                $photoName = uniqid() . "." . $ext;
                if (!is_uploaded_file($_FILES['photoP']['tmp_name']) || !move_uploaded_file($_FILES['photoP']['tmp_name'], $uploadDir . $photoName)) {
                    $message = "Erreur lors de l'enregistrement de la photo !";
                }
            } else {
                $message = "Format photo invalide !";
            }
        }
        // Vérifier si un message d'erreur a été défini
        if (!empty($message)) {
            echo $message;
            exit;
        }

        // Vérifier username
        $req = $bdd->prepare("SELECT * FROM utilisateurs WHERE username = :username");
        $req->bindValue(':username', $_POST['username']);
        $req->execute();

        if ($req->fetch()) {
            echo "Username déjà utilisé";
            exit;
        }

        // Vérifier email
        $req2 = $bdd->prepare("SELECT * FROM utilisateurs WHERE email_utilisateur = :email");
        $req2->bindValue(':email', $_POST['email']);
        $req2->execute();

        if ($req2->fetch()) {
            echo "Email déjà utilisé";
            exit;
        }



        $requete = $bdd->prepare("
            INSERT INTO utilisateurs 
            (nom_utilisateur, prenom_utilisateur, username, email_utilisateur, password_utilisateur, token_utilisateur, photo_utilisateur)
            VALUES 
            (:nom, :prenom, :username, :email, :password, :token, :photo)
        ");

        $requete->bindValue(':nom', $_POST['nom']);
        $requete->bindValue(':prenom', $_POST['prenom']);
        $requete->bindValue(':username', $_POST['username']);
        $requete->bindValue(':email', $_POST['email']);
        $requete->bindValue(':password', $password);
        $requete->bindValue(':token', $token);
        $requete->bindValue(':photo', $photoName);

        $requete->execute();
        require_once "../config/PHPMailer/sendemail.php";

        echo "<script>
        alert('Inscription réussie !');
        window.location.href = '../public/index.php';
         </script>";
    }
}
