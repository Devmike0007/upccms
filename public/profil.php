<?php 
session_start();
require_once('../config/db.php');

$id_utilisateur = $_SESSION['id_utilisateur'] ?? null;
$nom_utilisateur = '';
$prenom_utilisateur = '';
$email_utilisateur = '';
$username = '';
$photo_profil = '';
$avatar_src = '../img/photo_profils/user.png';

if (!empty($id_utilisateur)) {
    $requete = $bdd->prepare("SELECT * FROM upccms.utilisateurs WHERE id_utilisateur = :id_utilisateur");
    $requete->bindValue(':id_utilisateur', $id_utilisateur, PDO::PARAM_INT);
    $requete->execute();
    $ligne = $requete->fetch(PDO::FETCH_ASSOC);

    if ($ligne) {
        $nom_utilisateur = $ligne['nom_utilisateur'] ?? '';
        $prenom_utilisateur = $ligne['prenom_utilisateur'] ?? '';
        $email_utilisateur = $ligne['email_utilisateur'] ?? '';
        $username = $ligne['username'] ?? '';
        $photo_profil = $ligne['photo_utilisateur'] ?? '';

        if (!empty($photo_profil) && file_exists(__DIR__ . '/../img/photo_profils/' . $photo_profil)) {
            $avatar_src = '../img/photo_profils/' . htmlspecialchars($photo_profil, ENT_QUOTES, 'UTF-8');
        }
    }

    if (isset($_POST['valider_supp_compte'])) {
        $requete = $bdd->prepare("DELETE FROM upccms.utilisateurs WHERE id_utilisateur =:id_utilisateur");
        $requete->bindValue(':id_utilisateur', $id_utilisateur);
        $result = $requete->execute();

        if ($result) {
            if ($_SESSION) {
                session_unset();
                session_destroy();
            }
            echo "<script type =\"text/javascript\">
                alert('Votre compte a bien été supprimé !');
                document.location.href='../index.php';
                </script>";
        } else {
            echo "<script type =\"text/javascript\">
                alert('Une erreur est survenue lors de la suppression de votre compte !');
                document.location.href='profil.php';
                </script>";
        }
    }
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
        <title>Login - SB Admin</title>
        <link href="../css/styles.css" rel="stylesheet" />
        <script src="https://use.fontawesome.com/releases/v6.1.0/js/all.js" crossorigin="anonymous"></script>
    </head>
    <body class="bg-primary">
        <div id="layoutAuthentication">
            <div id="layoutAuthentication_content">
                <main>
                    <div class="container">
                        <?php    
                         require_once "../controller/loginC.php";   ?>
                        <div class="row justify-content-center">
                     
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Profil</h3></div>

                                    <?php if (empty($id_utilisateur)) : ?>
                                        <div class="card-header text-center">
                                            <img
                                                src="<?= htmlspecialchars($avatar_src, ENT_QUOTES, 'UTF-8') ?>"
                                                alt="Photo de profil par défaut"
                                                class="img-fluid rounded-circle"
                                                width="150"
                                                height="150"
                                            >
                                        </div>
                                        <div class="card-body text-center">
                                            <p class="mb-3">Aucune photo de profil. Vous devez être connecté pour accéder à votre profil.</p>
                                            <a href="login.php" class="btn btn-primary">Se connecter</a>
                                        </div>
                                    <?php else : ?>
                                        <div class="card-header text-center">
                                            <img
                                                src="<?= htmlspecialchars($avatar_src, ENT_QUOTES, 'UTF-8') ?>"
                                                alt="Photo de profil"
                                                class="img-fluid rounded-circle"
                                                width="150"
                                                height="150"
                                            >
                                        </div>
                                        <div class="card-body">
                                            <?php if(isset($nom_utilisateur)) echo "<p>Nom : $nom_utilisateur</p>"; ?>
                                            <?php if(isset($prenom_utilisateur)) echo "<p>Prénom : $prenom_utilisateur</p>"; ?>
                                            <?php if(isset($email_utilisateur)) echo "<p>Email : $email_utilisateur</p>"; ?>
                                            <?php if(isset($username)) echo "<p>Username : $username</p>"; ?>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <?php if(isset($id_utilisateur)){
                                                    echo "<a class='small' href='profil.php?supprimer_compte=$id_utilisateur'>Supprimer mon compte</a>"; 
                                                    echo "<a class='small' href='modifier_profil.php?modifier_profil=$id_utilisateur'>Modifier compte</a>";
                                                }?>
                                             </div>
                                        </div>
                                        <div class="card-footer text-center py-3">
                                            <?php if(isset($_GET['supprimer_compte']) AND isset($_SESSION['id_utilisateur']) AND $_GET['supprimer_compte']==$_SESSION['id_utilisateur']){
                                                    echo "Voulez=vous vraiment supprimer votre compte ?";
                                                    echo '<form action="" method="post">
                                                        <div class="d-grid"> <input type = "submit" name="valider_supp_compte" class="btn btn-primary btn-block" value="Oui supprimer mon compte"></div>
                                                    </form>';
                                            }
                                            ?>
                                        </div>
                                    <?php endif; ?>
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
