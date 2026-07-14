<?php
require_once 'config/db.php';
require_once 'includes/header_admin.php';

if (isset($_GET['supprimer'])) {
    $id_membre = (int) $_GET['supprimer'];
    $req = $bdd->prepare('DELETE FROM upccms.utilisateurs WHERE id_utilisateur = :id');
    $req->execute([':id' => $id_membre]);
}
?>
<body id="page-top">
    <div id="wrapper">
        <?php require_once 'includes/slidebar_left_admin.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php require_once 'includes/topbar_admin.php'; ?>
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Gestion des membres</h1>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Membres</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Photo</th>
                                            <th>Nom</th>
                                            <th>Prénom</th>
                                            <th>Email</th>
                                            <th>Nom d'utilisateur</th>
                                            <th>Rôle</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $req = $bdd->query('SELECT * FROM upccms.utilisateurs ORDER BY id_utilisateur DESC');
                                        while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
                                            $photo = !empty($ligne['photo_utilisateur']) ? '../img/photo_profils/' . htmlspecialchars($ligne['photo_utilisateur'], ENT_QUOTES, 'UTF-8') : '../img/profile.png';
                                            echo '<tr>';
                                            echo '<td><img src="' . $photo . '" alt="photo" width="40" height="40" class="rounded-circle"></td>';
                                            echo '<td>' . htmlspecialchars($ligne['nom_utilisateur'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['prenom_utilisateur'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['email_utilisateur'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['username'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['role_utilisateur'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td><a href="membres.php?supprimer=' . (int)$ligne['id_utilisateur'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Supprimer ce membre ?\')">Supprimer</a></td>';
                                            echo '</tr>';
                                        }
                                        ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php require_once 'includes/footer.php'; ?>
        </div>
    </div>
    <?php require_once 'includes/mode_decon.php'; ?>
    <?php require_once 'includes/boostrap.php'; ?>
</body>
</html>
