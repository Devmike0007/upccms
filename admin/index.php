<?php
require_once __DIR__ . '/../config/db.php';

try {
    $countArticles = $bdd->query("SELECT COUNT(*) FROM articles WHERE statut_article = 'Publie'")->fetchColumn();
    $countArticlesEnAttente = $bdd->query("SELECT COUNT(*) FROM articles WHERE statut_article = 'En attente de validation'")->fetchColumn();
    $countCategories = $bdd->query("SELECT COUNT(*) FROM categories")->fetchColumn();
    $countCommentaires = $bdd->query("SELECT COUNT(*) FROM commentaires")->fetchColumn();
    $countUtilisateurs = $bdd->query("SELECT COUNT(*) FROM utilisateurs")->fetchColumn();
} catch (PDOException $e) {
    $countArticles = 0;
    $countArticlesEnAttente = 0;
    $countCategories = 0;
    $countCommentaires = 0;
    $countUtilisateurs = 0;
}
?>

<?php require_once 'includes/header_admin.php'; ?>
<?php
$usernameAdmin = isset($_SESSION['username']) ? htmlspecialchars((string) $_SESSION['username'], ENT_QUOTES, 'UTF-8') : 'Admin';
?>
<body id="page-top">

    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
        <?php require_once 'includes/slidebar_left_admin.php'; ?>
        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <?php require_once 'includes/topbar_admin.php'; ?>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">

                    <section class="fasi-dash-hero">
                        <div>
                            <h1 class="fasi-dash-hero__title">Bonjour, <?= $usernameAdmin ?></h1>
                            <p class="fasi-dash-hero__sub">Tableau de bord FASI COM — suivez l’activité de la plateforme.</p>
                        </div>
                        <div class="fasi-dash-hero__actions">
                            <a href="ajouter_article.php" class="btn btn-primary"><i class="fas fa-plus fa-sm"></i> Nouvel article</a>
                            <a href="propositions.php" class="btn btn-outline-fasi"><i class="fas fa-check fa-sm"></i> Propositions</a>
                        </div>
                    </section>

                    <div class="fasi-stat-grid">
                        <a href="articles.php" class="fasi-stat fasi-stat--orange">
                            <div>
                                <p class="fasi-stat__label">Articles publiés</p>
                                <p class="fasi-stat__value"><?= (int) $countArticles ?></p>
                            </div>
                            <div class="fasi-stat__icon"><i class="fas fa-newspaper"></i></div>
                        </a>

                        <a href="categorie.php" class="fasi-stat fasi-stat--green">
                            <div>
                                <p class="fasi-stat__label">Catégories</p>
                                <p class="fasi-stat__value"><?= (int) $countCategories ?></p>
                            </div>
                            <div class="fasi-stat__icon"><i class="fas fa-list"></i></div>
                        </a>

                        <a href="commentaires.php" class="fasi-stat fasi-stat--blue">
                            <div>
                                <p class="fasi-stat__label">Commentaires</p>
                                <p class="fasi-stat__value"><?= (int) $countCommentaires ?></p>
                            </div>
                            <div class="fasi-stat__icon"><i class="fas fa-comments"></i></div>
                        </a>

                        <a href="membres.php" class="fasi-stat fasi-stat--amber">
                            <div>
                                <p class="fasi-stat__label">Utilisateurs</p>
                                <p class="fasi-stat__value"><?= (int) $countUtilisateurs ?></p>
                            </div>
                            <div class="fasi-stat__icon"><i class="fas fa-users"></i></div>
                        </a>

                        <a href="propositions.php" class="fasi-stat fasi-stat--red">
                            <div>
                                <p class="fasi-stat__label">En attente</p>
                                <p class="fasi-stat__value"><?= (int) $countArticlesEnAttente ?></p>
                            </div>
                            <div class="fasi-stat__icon"><i class="fas fa-hourglass-half"></i></div>
                        </a>
                    </div>

                    <div class="fasi-panel">
                        <div class="fasi-panel__head">
                            <h2 class="fasi-panel__title">Articles en attente</h2>
                            <?php if ((int) $countArticlesEnAttente > 0) : ?>
                                <span class="fasi-badge"><i class="fas fa-clock"></i> <?= (int) $countArticlesEnAttente ?> à traiter</span>
                            <?php endif; ?>
                        </div>
                        <div class="fasi-panel__body">
                            <?php
                            try {
                                $stmtPending = $bdd->query("SELECT id_articles, titre_article, date_article FROM articles WHERE statut_article = 'En attente de validation' ORDER BY date_article DESC, id_articles DESC");
                                $pendingArticles = $stmtPending->fetchAll(PDO::FETCH_ASSOC);
                            } catch (PDOException $e) {
                                $pendingArticles = [];
                            }
                            ?>
                            <?php if (!empty($pendingArticles)) : ?>
                                <div class="table-responsive">
                                    <table class="fasi-table table" width="100%" cellspacing="0">
                                        <thead>
                                            <tr>
                                                <th>Titre</th>
                                                <th>Date</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($pendingArticles as $article) : ?>
                                                <tr>
                                                    <td data-label="Titre"><?= htmlspecialchars($article['titre_article'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td data-label="Date"><?= htmlspecialchars($article['date_article'], ENT_QUOTES, 'UTF-8') ?></td>
                                                    <td data-label="Action">
                                                        <a href="modifier_article.php?modifier_article=<?= (int) $article['id_articles'] ?>" class="btn btn-sm btn-primary">Voir / modifier</a>
                                                    </td>
                                                </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                            <?php else : ?>
                                <p class="fasi-empty">Aucun article en attente. Tout est à jour.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>
                <!-- /.container-fluid -->

            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <?php require_once 'includes/footer.php'; ?>
            <!-- End of Footer -->

        </div>
        <!-- End of Content Wrapper -->

    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <?php require_once 'includes/mode_decon.php'; ?>

    <!-- Bootstrap core JavaScript-->
<?php require_once 'includes/boostrap.php'; ?>

</body>

</html>
