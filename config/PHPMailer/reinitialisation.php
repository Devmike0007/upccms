<?php 

require_once "../config/db.php";
require_once "../config/token.php";

// Le token est transmis par le contrôleur de réinitialisation.
$token = $_POST['token'] ?? $_GET['token'] ?? '';
if (empty($token)) {
    echo 'Token manquant pour la réinitialisation.';
    exit;
}

$email = $_POST['email'] ?? $_GET['email'] ?? '';
$nom = $_POST['nom'] ?? 'Utilisateur';
if (empty($email)) {
    echo 'Adresse e-mail manquante.';
    exit;
}


use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'Exception.php';
require 'PHPMailer.php';
require 'SMTP.php';

$mail = new PHPMailer(true);

try {
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'devmike0002@gmail.com';
    $mail->Password = 'csnnjyooxjdmgjjt'; // ⚠️ mot de passe d'application SANS espaces
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port = 587;
    $mail->CharSet = 'UTF-8';

    // ✔ sécurisé
    $mail->setFrom('onligneschool@gmail.com', 'Onligne School');
    $mail->addReplyTo($email, $nom);
    $mail->addAddress($email);

    $emailEncoded = urlencode($email);

    $mail->isHTML(true);
    $mail->Subject = "Réinitialisation de votre mot de passe";

    $mail->Body = "
        Bonjour,<br><br>
        Cliquez sur le lien ci-dessous pour réinitialiser votre mot de passe : <br><br>
        <a href='http://localhost/upc/public/new_password.php?token=$token&email=$emailEncoded'>
            Réinitialiser mon mot de passe
        </a>
    ";

    $mail->send();

} catch (Exception $e) {
    echo "Erreur : " . $mail->ErrorInfo;
}