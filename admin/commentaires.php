<?php
require_once 'config/db.php';
require_once 'includes/header_admin.php';

if (isset($_GET['supprimer'])) {
    $id_commentaire = (int) $_GET['supprimer'];
    $req = $bdd->prepare('DELETE FROM upccms.commentaires WHERE id_commentaire = :id');
    $req->execute([':id' => $id_commentaire]);
}
?>
<body id="page-top">
    <div id="wrapper">
        <?php require_once 'includes/slidebar_left_admin.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php require_once 'includes/topbar_admin.php'; ?>
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Gestion des commentaires</h1>

                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Commentaires</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Article</th>
                                            <th>Utilisateur</th>
                                            <th>Commentaire</th>
                                            <th>Date</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $req = $bdd->query('SELECT c.*, u.username, a.titre_article FROM upccms.commentaires c LEFT JOIN upccms.utilisateurs u ON c.id_utilisateur = u.id_utilisateur LEFT JOIN upccms.articles a ON c.id_articles = a.id_articles ORDER BY c.id_commentaire DESC');
                                        while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
                                            echo '<tr>';
                                            echo '<td>' . htmlspecialchars($ligne['titre_article'] ?? 'Article inconnu', ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['username'] ?? 'Inconnu', ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['contenu_commentaire'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td>' . htmlspecialchars($ligne['date_coomentaire'], ENT_QUOTES, 'UTF-8') . '</td>';
                                            echo '<td><a href="commentaires.php?supprimer=' . (int)$ligne['id_commentaire'] . '" class="btn btn-sm btn-danger" onclick="return confirm(\'Supprimer ce commentaire ?\')">Supprimer</a></td>';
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
