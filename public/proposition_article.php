<?php
require_once "../config/db.php";
require_once "../includes/header.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$id_utilisateur_connecte = $_SESSION['id_utilisateur'] ?? 0;
$message = '';
$titre_article = trim($_POST['titre_article'] ?? '');
$contenu_article = trim($_POST['contenu_article'] ?? '');
$tags_article = trim($_POST['tags_article'] ?? '');
$nom_categorie_article = trim($_POST['nom_categorie_article'] ?? '');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['soumettre_article']) && $id_utilisateur_connecte > 0) {
    $date_article = date('Y-m-d');

    if ($titre_article === '' || $contenu_article === '' || $tags_article === '' || $nom_categorie_article === '') {
        $message = 'Tous les champs doivent être remplis.';
    } elseif (empty($_FILES['image_article']['name'])) {
        $message = 'Veuillez sélectionner une image pour l’article.';
    } else {
        $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
        $file_type = strtolower($_FILES['image_article']['type'] ?? '');
        $file_extension = strtolower(pathinfo($_FILES['image_article']['name'], PATHINFO_EXTENSION));
        $allowed_extensions = ['jpg', 'jpeg', 'png'];
        $isValidImage = (in_array($file_type, $allowed_types, true) || in_array($file_extension, $allowed_extensions, true)) && is_uploaded_file($_FILES['image_article']['tmp_name'] ?? '');

        if (!$isValidImage) {
            $message = 'Le fichier doit être une image JPG ou PNG.';
        } else {
            $path = dirname(__DIR__) . '/img/images_articles/';
            $token = bin2hex(random_bytes(8));
            $nom_image = $token . '.' . $file_extension;
            $destination = $path . $nom_image;

            if (!move_uploaded_file($_FILES['image_article']['tmp_name'], $destination)) {
                $message = 'Impossible de téléverser l’image.';
            } else {
                $requete_categorie = $bdd->prepare('SELECT id_categorie FROM upccms.categories WHERE nom_categorie = :nom_categorie');
                $requete_categorie->execute([':nom_categorie' => $nom_categorie_article]);
                $data_categorie = $requete_categorie->fetch(PDO::FETCH_ASSOC);

                if (!$data_categorie) {
                    $message = 'La catégorie sélectionnée est introuvable.';
                } else {
                    $id_categorie = (int) $data_categorie['id_categorie'];
                    $requete = $bdd->prepare('INSERT INTO upccms.articles (titre_article, date_article, contenu_article, tags_article, image_article, id_categorie, id_auteur, statut_article) VALUES (:titre_article, :date_article, :contenu_article, :tags_article, :image_article, :id_categorie, :id_auteur, :statut_article)');
                    $result = $requete->execute([
                        ':titre_article' => $titre_article,
                        ':date_article' => $date_article,
                        ':contenu_article' => $contenu_article,
                        ':tags_article' => $tags_article,
                        ':image_article' => $nom_image,
                        ':id_categorie' => $id_categorie,
                        ':id_auteur' => $id_utilisateur_connecte,
                        ':statut_article' => 'En attente de validation'
                    ]);

                    if ($result) {
                        $titre_soumis = $titre_article;
                        $message = 'Votre article a été soumis. Il sera publié après validation par l’administrateur.';
                        $titre_article = $contenu_article = $tags_article = '';
                        $nom_categorie_article = '';

                        $admins = $bdd->query("SELECT id_utilisateur FROM upccms.utilisateurs WHERE role_utilisateur = 'admin'");
                        if ($admins) {
                            $notification = $bdd->prepare('INSERT INTO upccms.notifications (id_utilisateur, type_notification, message_notification, lien_notification, date_notification) VALUES (:id_utilisateur, :type_notification, :message_notification, :lien_notification, :date_notification)');
                            while ($admin = $admins->fetch(PDO::FETCH_ASSOC)) {
                                $notification->execute([
                                    ':id_utilisateur' => $admin['id_utilisateur'],
                                    ':type_notification' => 'article_propose',
                                    ':message_notification' => 'Nouvelle proposition d\'article : ' . $titre_soumis,
                                    ':lien_notification' => '/upc/admin/articles.php',
                                    ':date_notification' => date('Y-m-d H:i:s')
                                ]);
                            }
                        }
                    } else {
                        $message = 'Une erreur est survenue lors de la soumission de votre article.';
                    }
                }
            }
        }
    }
}

$categories = [];
$requete_categories = $bdd->query('SELECT nom_categorie FROM upccms.categories ORDER BY id_categorie ASC');
if ($requete_categories) {
    while ($ligne = $requete_categories->fetch(PDO::FETCH_ASSOC)) {
        $categories[] = $ligne['nom_categorie'];
    }
}
?>

<!--navigation-->
<?php require_once "../includes/navigation.php"; ?>

    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <h2>Proposer un article</h2>
                    </div>
                    <div class="card-body">
                        <?php if ($id_utilisateur_connecte <= 0) : ?>
                            <div class="alert alert-warning">Vous devez être connecté pour proposer un article.</div>
                        <?php else : ?>
                            <?php if ($message !== ''): ?>
                                <div class="alert alert-info"><?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?></div>
                            <?php endif; ?>
                            <form action="" method="post" enctype="multipart/form-data">
                                <div class="mb-3">
                                    <label for="titre_article" class="form-label">Titre</label>
                                    <input type="text" class="form-control" id="titre_article" name="titre_article" value="<?= htmlspecialchars($titre_article ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="tags_article" class="form-label">Mots clés</label>
                                    <input type="text" class="form-control" id="tags_article" name="tags_article" value="<?= htmlspecialchars($tags_article ?? '', ENT_QUOTES, 'UTF-8') ?>" required>
                                </div>
                                <div class="mb-3">
                                    <label for="nom_categorie_article" class="form-label">Catégorie</label>
                                    <select class="form-control" id="nom_categorie_article" name="nom_categorie_article" required>
                                        <option value="">Choisissez une catégorie</option>
                                        <?php foreach ($categories as $categorie): ?>
                                            <option value="<?= htmlspecialchars($categorie, ENT_QUOTES, 'UTF-8') ?>" <?= isset($nom_categorie_article) && $nom_categorie_article === $categorie ? 'selected' : '' ?>><?= htmlspecialchars($categorie, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="contenu_article" class="form-label">Contenu</label>
                                    <textarea class="form-control" id="contenu_article" name="contenu_article" rows="8" required><?= htmlspecialchars($contenu_article ?? '', ENT_QUOTES, 'UTF-8') ?></textarea>
                                </div>
                                <div class="mb-3">
                                    <label for="image_article" class="form-label">Image de l’article</label>
                                    <input class="form-control" type="file" id="image_article" name="image_article" accept="image/png, image/jpeg, image/jpg" required>
                                </div>
                                <button type="submit" name="soumettre_article" class="btn btn-primary">Soumettre la proposition</button>
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require_once "../includes/footer.php"; ?>

</body>
</html>
