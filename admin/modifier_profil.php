<?php 
session_start();
require_once('../config/db.php');

if (isset($_GET['modifier_profil'], $_SESSION['id_utilisateur']) && $_GET['modifier_profil'] == $_SESSION['id_utilisateur']) {
    $id_utilisateur = $_SESSION['id_utilisateur'];
    $stmt = $bdd->prepare('SELECT nom_utilisateur, prenom_utilisateur, username, email_utilisateur, photo_utilisateur FROM upccms.utilisateurs WHERE id_utilisateur = :id');
    $stmt->execute([':id' => $id_utilisateur]);
    $ligne = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($ligne) {
        $nom_utilisateur = htmlspecialchars($ligne['nom_utilisateur'] ?? '', ENT_QUOTES, 'UTF-8');
        $prenom_utilisateur = htmlspecialchars($ligne['prenom_utilisateur'] ?? '', ENT_QUOTES, 'UTF-8');
        $username = htmlspecialchars($ligne['username'] ?? '', ENT_QUOTES, 'UTF-8');
        $email_utilisateur = htmlspecialchars($ligne['email_utilisateur'] ?? '', ENT_QUOTES, 'UTF-8');
        $photo_profil = htmlspecialchars($ligne['photo_utilisateur'] ?? '', ENT_QUOTES, 'UTF-8');
    }
}
if(isset($_POST['modif_profil'])){
     if (empty($_POST['nom']) || !preg_match('/^[a-zA-Z]+$/', $_POST['nom'])) {
        $message = "Nom invalide !";
    } elseif (empty($_POST['prenom']) || !preg_match('/^[a-zA-Z]+$/', $_POST['prenom'])) {
        $message = "Prénom invalide !";
    }elseif (empty($_POST['username']) || !preg_match('/^[a-zA-Z0-9]+$/', $_POST['username'])) {
        $message = "Username invalide !";
    }else{
               // Vérifier username
        $req = $bdd->prepare("SELECT * FROM utilisateurs WHERE username = :username");
        $req->bindValue(':username', $_POST['username']);
        $req->execute();

        if ($req->fetch()) {
            echo "Username déjà utilisé";
            exit;
        }else{
            $req2=$bdd->prepare('UPDATE upccms.utilisateurs SET nom_utilisateur =:nom, prenom_utilisateur=:prenom, username=:username, photo_utilisateur=:photo_profil WHERE id_utilisateur=:id_utilisateur AND role_utilisateur=:role_utilisateur');
            $req2->bindvalue(':id_utilisateur',$id_utilisateur);
            $req2->bindvalue(':nom',$_POST['nom']);
            $req2->bindvalue(':prenom',$_POST['prenom']);
            $req2->bindvalue(':username',$_POST['username']);
            $req2->bindvalue(':role_utilisateur', 'admin');
            
            if(empty($_FILES['photoP'] ['name'])){
                    $req2->bindvalue(':photo_utilisateur',$_POST['photo_profil']);

            }else{

                $ext = strtolower(pathinfo($_FILES['photoP']['name'], PATHINFO_EXTENSION));
            // Vérifier l'extension du fichier
            if (in_array($ext, ['jpg', 'jpeg', 'png'])) {

                $photoName = uniqid() . "." . $ext;
                move_uploaded_file($_FILES['photoP']['tmp_name'], $path . $photoName);
            } else {
                $message = "Format photo invalide !";
            }
            }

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
        <title>Modifier mon profil</title>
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
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Modifier mon profil</h3></div>
                                    <div class="card-header">
                                        <?php if (!empty($photo_profil) && file_exists(__DIR__ . '/../img/photo_profils/' . $photo_profil)): ?>
                                            <div class="text-center">
                                                <img src="../img/photo_profils/<?= htmlspecialchars($photo_profil, ENT_QUOTES, 'UTF-8') ?>" alt="Photo de profil" width="150" class="img-fluid rounded-circle">
                                            </div>
                                        <?php else: ?>
                                            <p class="text-center mb-0">Aucune photo de profil</p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="card-body">
                                        <?php if (!empty($message)) : ?>
                                            <div class="alert alert-danger" role="alert">
                                                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        <?php endif; ?>

                                        <form action="" method="POST" enctype="multipart/form-data">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="inputFirstName" type="text" name="nom" value="<?= htmlspecialchars($nom_utilisateur ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                                        <label for="inputFirstName">Nom</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <input class="form-control" id="inputLastName" type="text" name="prenom" value="<?= htmlspecialchars($prenom_utilisateur ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                                        <label for="inputLastName">Prénom</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="inputUsername" type="text" name="username" value="<?= htmlspecialchars($username ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                                        <label for="inputUsername">Nom d'utilisateur</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <input class="form-control" id="inputEmail" type="email" name="email" value="<?= htmlspecialchars($email_utilisateur ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                                        <label for="inputEmail">Adresse e-mail</label>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mb-3">
                                                <label for="photo">Photo de profil</label>
                                                <input type="hidden" name="photo_profil" value="<?= htmlspecialchars($photo_profil ?? '', ENT_QUOTES, 'UTF-8') ?>" />
                                                <input type="hidden" name="MAX_FILE_SIZE" value="1000000" />
                                                <input class="form-control" id="photo" type="file" name="photoP" />
                                            </div>
                                            <div class="mt-4 mb-0">
                                                <div class="d-grid">
                                                    <input type="submit" class="btn btn-primary btn-block" value="Enregistrer les modifications" name="modif_profil" />
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <div id="layoutAuthentication_footer">
                <?php include_once '../includes/footer.php'; ?>
            </div>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <script src="js/scripts.js"></script>
    </body>
</html>
