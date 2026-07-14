<?php 
    
    require_once('../config/db.php');

    $token = isset($_POST['token']) && !empty($_POST['token']) ? $_POST['token'] : (isset($_GET['token']) ? $_GET['token'] : '');
    $email = isset($_POST['email']) && !empty($_POST['email']) ? $_POST['email'] : (isset($_GET['email']) ? $_GET['email'] : '');

    if(!empty($token) && !empty($email)){
        $requete = $bdd->prepare('SELECT * FROM upccms.utilisateurs WHERE email_utilisateur=:email AND token_utilisateur=:token');
        $requete->bindvalue(':email',$email);
        $requete->bindvalue(':token',$token);

        $requete->execute();
        $nombre = $requete->rowCount();

        if($nombre!=1){
            header('Location:login.php');
        }else{
            if(isset($_POST['changer_mot_de_passe'])){
                if(empty($_POST['new_password']) || $_POST['new_password'] != $_POST['confirm_password']){
                    $message =  "Rentrer un mot de passe valide !";
                }else{
                    $password = password_hash($_POST['new_password'], PASSWORD_DEFAULT);
                    $req = $bdd->prepare('UPDATE upccms.utilisateurs SET password_utilisateur=:password WHERE email_utilisateur=:email');
                    $req->bindvalue(':email',$email);
                    $req->bindvalue(':password',$password);

                    $result = $req->execute();

                    if($result){
                        echo "<script type =\"text/javascript\">
                            alert('Votre mot de passe a bien été réinitialisé !');
                            document.location.href='login.php';
                        </script>";
                    }else{
                        header('location:password.php');
                    }

                }
            }
        }

    } else{
        header('location:register.php');
    }
?>


<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta http-equiv="X-UA-Compatible" content="IE=edge" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <title>Réinitialisation du mot de passe - SB Admin</title>
        <link href="../css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Nouveau mot de passe</h3></div>
                                    <div class="card-body">
                                        <div class="small mb-3 text-muted">Définissez votre nouveau mot de passe ci-dessous.</div>
                                        <form action="new_password.php" method="POST">
                                            <input type="hidden" name="token" value="<?php echo htmlspecialchars($_GET['token'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" />
                                            <input type="hidden" name="email" value="<?php echo htmlspecialchars($_GET['email'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" />
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputPassword" type="password" name="new_password" placeholder="Nouveau mot de passe" />
                                                <label for="inputPassword">Nouveau mot de passe</label>
                                            </div>
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputPasswordConfirm" type="password" name="confirm_password" placeholder="Confirmer le mot de passe" />
                                                <label for="inputPasswordConfirm">Confirmer le mot de passe</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small" href="login.php">Retour à la connexion</a>
                                                <input type="submit" name="changer_mot_de_passe" class="btn btn-primary" value="Enregistrer le mot de passe">
                                            </div>
                                        </form>
                                    </div>
                                    <div class="card-footer text-center py-3">
                                        <div class="small"><a href="register.php">Besoin d'un compte ? Inscrivez-vous !</a></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
                <?php require_once '../includes/footer.php'; ?>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
