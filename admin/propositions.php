<?php
require_once 'config/db.php';
require_once 'includes/header_admin.php';

if (isset($_GET['valider'])) {
    $id_article = (int) $_GET['valider'];
    $req = $bdd->prepare("UPDATE upccms.articles SET statut_article = 'Publie' WHERE id_articles = :id");
    $req->execute([':id' => $id_article]);
}
?>
<body id="page-top">
    <div id="wrapper">
        <?php require_once 'includes/slidebar_left_admin.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php require_once 'includes/topbar_admin.php'; ?>
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Gestion des propositions</h1>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Articles proposés</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Auteur</th>
                                            <th>Date</th>
                                            <th>Statut</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $req = $bdd->query("SELECT a.*, u.username FROM upccms.articles a LEFT JOIN upccms.utilisateurs u ON a.id_auteur = u.id_utilisateur WHERE a.statut_article = 'En attente de validation' ORDER BY a.id_articles DESC");
                                        while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
                                            echo '<tr>';
                                            echo '<td>' . htmlspecialchars($ligne['titre_article'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['username'] ?? 'Inconnu', ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['date_article'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['statut_article'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td><a href="propositions.php?valider=' . (int)$ligne['id_articles'] . '" class="btn btn-sm btn-success">Publier</a></td>';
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
