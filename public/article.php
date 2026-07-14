
<?php 
require_once "../config/db.php";
require_once "../includes/header.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$id_utilisateur_connecte = $_SESSION['id_utilisateur'] ?? 0;
$id_utilisateur_role = $_SESSION['role_utilisateur'] ?? '';
$id_article = $_GET['article_id'] ?? 0;

if (isset($_POST['ajoute_commentaire']) && $id_article > 0 && $id_utilisateur_connecte > 0) {
    $contenu_commentaire = trim($_POST['contenu_commentaire'] ?? '');

    if ($contenu_commentaire !== '') {
        $insert_commentaire = $bdd->prepare('INSERT INTO upccms.commentaires (contenu_commentaire, date_coomentaire, id_articles, id_utilisateur) VALUES (:contenu, :date_commentaire, :id_article, :id_utilisateur)');
        $insert_commentaire->execute([
            ':contenu' => $contenu_commentaire,
            ':date_commentaire' => date('Y-m-d'),
            ':id_article' => $id_article,
            ':id_utilisateur' => $id_utilisateur_connecte
        ]);
    }
}

if (isset($_POST['supprimer_commentaire']) && isset($_POST['id_commentaire'])) {
    $id_commentaire = (int)$_POST['id_commentaire'];
    $commentaire_a_supprimer = $bdd->prepare('SELECT id_utilisateur FROM upccms.commentaires WHERE id_commentaire = :id_commentaire');
    $commentaire_a_supprimer->execute([':id_commentaire' => $id_commentaire]);
    $commentaire = $commentaire_a_supprimer->fetch(PDO::FETCH_ASSOC);

    if ($commentaire && (($commentaire['id_utilisateur'] == $id_utilisateur_connecte) || $id_utilisateur_role === 'admin')) {
        $delete_commentaire = $bdd->prepare('DELETE FROM upccms.commentaires WHERE id_commentaire = :id_commentaire');
        $delete_commentaire->execute([':id_commentaire' => $id_commentaire]);
    }
}

if (isset($_POST['modifier_commentaire']) && isset($_POST['id_commentaire'])) {
    $id_commentaire = (int)$_POST['id_commentaire'];
    $nouveau_contenu = trim($_POST['contenu_commentaire_modifie'] ?? '');

    if ($nouveau_contenu !== '') {
        $commentaire_a_modifier = $bdd->prepare('SELECT id_utilisateur FROM upccms.commentaires WHERE id_commentaire = :id_commentaire');
        $commentaire_a_modifier->execute([':id_commentaire' => $id_commentaire]);
        $commentaire = $commentaire_a_modifier->fetch(PDO::FETCH_ASSOC);

        if ($commentaire && (($commentaire['id_utilisateur'] == $id_utilisateur_connecte) || $id_utilisateur_role === 'admin')) {
            $update_commentaire = $bdd->prepare('UPDATE upccms.commentaires SET contenu_commentaire = :contenu WHERE id_commentaire = :id_commentaire');
            $update_commentaire->execute([
                ':contenu' => $nouveau_contenu,
                ':id_commentaire' => $id_commentaire
            ]);
        }
    }
}

?>

<!--navigation-->

<?php require_once "../includes/navigation.php"; ?>

    <!-- Page Content -->
    <div class="container">

        <div class="row">

            <!-- Blog Post Content Column -->
            <div class="col-lg-8">

                <!-- Blog Post -->
                <?php
                $id_article = $_GET['article_id'] ?? 0;

                if ($id_article > 0) {
                    $requete_article = $bdd->prepare('SELECT * FROM upccms.articles WHERE id_articles = :id_article AND statut_article = :statut');
                    $requete_article->bindValue(':id_article', $id_article, PDO::PARAM_INT);
                    $requete_article->bindValue(':statut', 'Publie');
                    $requete_article->execute();
                    $article = $requete_article->fetch(PDO::FETCH_ASSOC);

                    if ($article) {
                        $id_auteur = $article['id_auteur'];
                        $requete_auteur = $bdd->prepare('SELECT * FROM upccms.utilisateurs WHERE id_utilisateur = :id_auteur');
                        $requete_auteur->bindValue(':id_auteur', $id_auteur, PDO::PARAM_INT);
                        $requete_auteur->execute();
                        $auteur = $requete_auteur->fetch(PDO::FETCH_ASSOC);

                        $id_categorie = $article['id_categorie'];
                        $requete_categorie = $bdd->prepare('SELECT * FROM upccms.categories WHERE id_categorie = :id_categorie');
                        $requete_categorie->bindValue(':id_categorie', $id_categorie, PDO::PARAM_INT);
                        $requete_categorie->execute();
                        $categorie = $requete_categorie->fetch(PDO::FETCH_ASSOC);

                        $date_article = date('d-m-Y', strtotime($article['date_article']));
                        ?>
                        <!-- Title -->
                        <h1><?= htmlspecialchars($article['titre_article'], ENT_QUOTES, 'UTF-8') ?></h1>

                        <!-- Author -->
                        <p class="lead">
                            par <a href="#"><?= htmlspecialchars(($auteur['prenom_utilisateur'] ?? '') . ' ' . ($auteur['nom_utilisateur'] ?? ''), ENT_QUOTES, 'UTF-8') ?></a>
                        </p>

                        <hr>

                        <!-- Date/Time -->
                        <p><span class="glyphicon glyphicon-time"></span> Publié le <?= $date_article ?> | Catégorie : <?= htmlspecialchars($categorie['nom_categorie'] ?? '', ENT_QUOTES, 'UTF-8') ?></p>

                        <hr>

                        <!-- Preview Image -->
                        <img class="img-responsive" src="../img/images_articles/<?= htmlspecialchars($article['image_article'], ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars($article['titre_article'], ENT_QUOTES, 'UTF-8') ?>">

                        <hr>

                        <!-- Post Content -->
                        <?= $article['contenu_article'] ?>

                        <hr>
                    <?php } else { ?>
                        <div class="alert alert-warning">Cet article est introuvable.</div>
                    <?php }
                } else { ?>
                    <div class="alert alert-warning">Aucun article sélectionné.</div>
                <?php } ?>

                <!-- Blog Comments -->
                <div class="well">
                    <h4>Laisser un commentaire :</h4>
                    <?php if ($id_utilisateur_connecte > 0) : ?>
                        <form role="form" action="" method="post">
                            <input type="hidden" name="article_id" value="<?= htmlspecialchars($id_article, ENT_QUOTES, 'UTF-8') ?>">
                            <div class="form-group">
                                <textarea class="form-control" rows="3" name="contenu_commentaire" required></textarea>
                            </div>
                            <button type="submit" name="ajoute_commentaire" class="btn btn-primary">Enregistrer</button>
                        </form>
                    <?php else : ?>
                        <p class="text-muted">Connectez-vous pour ajouter un commentaire.</p>
                    <?php endif; ?>
                </div>

                <hr>

                <!-- Posted Comments -->
                <?php
                $requete_commentaires = $bdd->prepare('SELECT c.*, u.nom_utilisateur, u.prenom_utilisateur, u.username FROM upccms.commentaires c LEFT JOIN upccms.utilisateurs u ON c.id_utilisateur = u.id_utilisateur WHERE c.id_articles = :id_article ORDER BY c.id_commentaire DESC');
                $requete_commentaires->execute([':id_article' => $id_article]);
                $commentaires = $requete_commentaires->fetchAll(PDO::FETCH_ASSOC);

                if (!empty($commentaires)) {
                    foreach ($commentaires as $commentaire) {
                        $nom_commentateur = trim(($commentaire['prenom_utilisateur'] ?? '') . ' ' . ($commentaire['nom_utilisateur'] ?? ''));
                        if ($nom_commentateur === '') {
                            $nom_commentateur = $commentaire['username'] ?? 'Utilisateur';
                        }
                        ?>
                        <div class="media">
                            <div class="media-body">
                                <h4 class="media-heading">
                                    <?= htmlspecialchars($nom_commentateur, ENT_QUOTES, 'UTF-8') ?>
                                    <small><?= htmlspecialchars($commentaire['date_coomentaire'], ENT_QUOTES, 'UTF-8') ?></small>
                                </h4>
                                <?= nl2br(htmlspecialchars($commentaire['contenu_commentaire'], ENT_QUOTES, 'UTF-8')) ?>
                                <?php if ($id_utilisateur_connecte > 0 && (($commentaire['id_utilisateur'] ?? 0) == $id_utilisateur_connecte || $id_utilisateur_role === 'admin')) : ?>
                                    <div style="margin-top:10px;">
                                        <form method="post" style="display:inline-block;">
                                            <input type="hidden" name="id_commentaire" value="<?= (int)$commentaire['id_commentaire'] ?>">
                                            <button type="submit" name="supprimer_commentaire" class="btn btn-danger btn-sm">Supprimer</button>
                                        </form>
                                        <button type="button" class="btn btn-warning btn-sm" data-toggle="collapse" data-target="#edit-comment-<?= (int)$commentaire['id_commentaire'] ?>">Modifier</button>
                                    </div>
                                    <div id="edit-comment-<?= (int)$commentaire['id_commentaire'] ?>" class="collapse" style="margin-top:10px;">
                                        <form method="post">
                                            <input type="hidden" name="id_commentaire" value="<?= (int)$commentaire['id_commentaire'] ?>">
                                            <textarea class="form-control" name="contenu_commentaire_modifie" rows="3" required><?= htmlspecialchars($commentaire['contenu_commentaire'], ENT_QUOTES, 'UTF-8') ?></textarea>
                                            <button type="submit" name="modifier_commentaire" class="btn btn-primary btn-sm" style="margin-top:5px;">Enregistrer</button>
                                        </form>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <?php
                    }
                } else {
                    echo '<p class="text-muted">Aucun commentaire pour le moment.</p>';
                }
                ?>

            </div>

            <!-- Blog Sidebar Widgets Column -->
            <?php require_once "../includes/sidebar.php"; ?>

        </div>
        <!-- /.row -->

        <hr>

        <!-- Footer -->

            <?php require_once "../includes/footer.php"; ?>

    </div>
    <!-- /.container -->


</body>

</html>
