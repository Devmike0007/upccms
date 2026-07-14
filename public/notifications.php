<?php
require_once "../config/db.php";
require_once "../includes/header.php";

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isset($_SESSION['id_utilisateur'])) {
    header('Location: /upc/public/login.php');
    exit;
}

$id_utilisateur = $_SESSION['id_utilisateur'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['marquer_comme_lu'])) {
    $id_notification = (int)($_POST['id_notification'] ?? 0);
    if ($id_notification > 0) {
        $stmt = $bdd->prepare('UPDATE upccms.notifications SET est_lue = 1 WHERE id_notification = :id_notification AND id_utilisateur = :id_utilisateur');
        $stmt->execute([':id_notification' => $id_notification, ':id_utilisateur' => $id_utilisateur]);
    }
}

$stmt = $bdd->prepare('SELECT * FROM upccms.notifications WHERE id_utilisateur = :id_utilisateur ORDER BY date_notification DESC');
$stmt->execute([':id_utilisateur' => $id_utilisateur]);
$notifications = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!--navigation-->
<?php require_once "../includes/navigation.php"; ?>

<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h2>Notifications</h2>
                </div>
                <div class="card-body">
                    <?php if (empty($notifications)): ?>
                        <p>Aucune notification.</p>
                    <?php else: ?>
                        <ul class="list-group">
                            <?php foreach ($notifications as $notification): ?>
                                <li class="list-group-item <?= $notification['est_lue'] ? 'bg-light' : 'bg-white' ?>">
                                    <div class="d-flex justify-content-between align-items-start">
                                        <div>
                                            <strong><?= htmlspecialchars($notification['type_notification'], ENT_QUOTES, 'UTF-8') ?></strong>
                                            <p class="mb-1"><?= htmlspecialchars($notification['message_notification'], ENT_QUOTES, 'UTF-8') ?></p>
                                            <?php if (!empty($notification['lien_notification'])): ?>
                                                <a href="<?= htmlspecialchars($notification['lien_notification'], ENT_QUOTES, 'UTF-8') ?>">Voir</a>
                                            <?php endif; ?>
                                        </div>
                                        <div class="text-end">
                                            <small class="text-muted"><?= date('d/m/Y H:i', strtotime($notification['date_notification'])) ?></small>
                                            <?php if (!$notification['est_lue']): ?>
                                                <form method="post" class="mt-2">
                                                    <input type="hidden" name="id_notification" value="<?= (int)$notification['id_notification'] ?>">
                                                    <button type="submit" name="marquer_comme_lu" class="btn btn-sm btn-outline-primary">Marquer lu</button>
                                                </form>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once "../includes/footer.php"; ?>

</body>
</html>
