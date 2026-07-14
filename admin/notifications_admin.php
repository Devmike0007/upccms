<?php
require_once 'config/db.php';
require_once 'includes/header_admin.php';
?>
<body id="page-top">
    <div id="wrapper">
        <?php require_once 'includes/slidebar_left_admin.php'; ?>
        <div id="content-wrapper" class="d-flex flex-column">
            <div id="content">
                <?php require_once 'includes/topbar_admin.php'; ?>
                <div class="container-fluid">
                    <h1 class="h3 mb-4 text-gray-800">Notifications admin</h1>
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Historique</h6>
                        </div>
                        <div class="card-body">
                            <ul class="list-group">
                                <?php
                                $req = $bdd->query("SELECT * FROM upccms.notifications ORDER BY date_notification DESC LIMIT 50");
                                while ($ligne = $req->fetch(PDO::FETCH_ASSOC)) {
                                    echo '<li class="list-group-item">' . htmlspecialchars($ligne['message_notification'], ENT_QUOTES, 'UTF-8') . ' <small class="text-muted">(' . htmlspecialchars($ligne['date_notification'], ENT_QUOTES, 'UTF-8') . ')</small></li>';
                                }
                                ?>
                            </ul>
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
