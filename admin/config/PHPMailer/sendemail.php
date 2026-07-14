<?php 

require_once "../config/db.php";
require_once "../config/token.php";

// Le token doit venir de l'inscription (sinon il ne matche jamais en validation).
// On le récupère depuis le POST.
$token = $_POST['token'] ?? ''; // token inséré côté registerC.php
if (empty($token)) {
    throw new Exception('Token manquant pour la validation.');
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
    $mail->addReplyTo($_POST['email'], $_POST['nom']);
    $mail->addAddress($_POST['email']);

    $email = urlencode($_POST['email']);

    $mail->isHTML(true);
    $mail->Subject = "Validation de votre compte";

    $mail->Body = "
        Cliquez pour valider votre compte : <br><br>
        <a href='http://localhost/upc/controller/validation.php?token=$token&email=$email'>
            Valider mon compte
        </a>
    ";

    $mail->send();

} catch (Exception $e) {
    echo "Erreur : " . $mail->ErrorInfo;
}