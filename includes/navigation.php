<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$baseUrl = '/upc';
$currentPage = basename($_SERVER['PHP_SELF'] ?? 'index.php');

$photo_utilisateur = $baseUrl . '/img/photo_profils/user.png';
if (!empty($_SESSION['photo_utilisateur'])) {
    $photo_utilisateur = $baseUrl . '/img/photo_profils/' . htmlspecialchars($_SESSION['photo_utilisateur'], ENT_QUOTES, 'UTF-8');
}
?>

<body class="sb-nav-fixed<?= $currentPage === 'index.php' ? ' page-home' : '' ?>">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark" aria-label="Navigation principale FASI COM">
        <a class="navbar-brand ps-5" href="/upc/index.php"><img src="/upc/img/logo.png" width="120" height="30"
                alt="FASI COM"></a>
       
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <div class="navbar-nav">
                <a class="nav-item nav-link <?= $currentPage === 'index.php' ? 'active' : '' ?>" href="<?= $baseUrl ?>/index.php">Accueil <span class="sr-only">(current)</span></a>
                <a class="nav-item nav-link <?= $currentPage === 'proposition_article.php' ? 'active' : '' ?>" href="<?= $baseUrl ?>/public/proposition_article.php">Proposition</a>
                <a class="nav-item nav-link <?= $currentPage === 'apropos.php' ? 'active' : '' ?>" href="<?= $baseUrl ?>/public/apropos.php">A propos</a>
                <a class="nav-item nav-link <?= $currentPage === 'notifications.php' ? 'active' : '' ?>" href="<?= $baseUrl ?>/public/notifications.php">Notification</a>
            </div>
        </div>


        <!-- Navbar-->
        <!--Right menu -->

        <ul class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle d-flex align-items-center" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    <img src="<?= $photo_utilisateur ?>" class="rounded-circle" width="32" height="32" alt="Photo utilisateur">
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">

                    <?php if (isset($_SESSION['id_utilisateur']) && ($_SESSION['role_utilisateur'] ?? '') === 'admin') : ?>
                        <li><a class="dropdown-item" href="/upc/admin/index.php">Espace Admin</a></li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['id_utilisateur'])) : ?>
                        <li><a class="dropdown-item" href="/upc/public/profil.php">Profil</a></li>
                    <?php endif; ?>

                    <?php if (isset($_SESSION['id_utilisateur'])) : ?>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li><a class="dropdown-item" href="/upc/public/logout.php">Logout</a></li>
                    <?php else : ?>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li><a class="dropdown-item" href="/upc/public/login.php">Se connecter</a></li>
                    <?php endif; ?>

                </ul>
            </li>
        </ul>
    </nav>