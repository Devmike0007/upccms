        <ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

            <!-- Sidebar - Brand -->
            <a class="sidebar-brand d-flex align-items-center justify-content-center" href="index.php">
                <div class="sidebar-brand-icon">
                    <i class="fas fa-graduation-cap"></i>
                </div>
                <div class="sidebar-brand-text mx-3">FASI <sup>COM</sup></div>
            </a>

            <!-- Divider -->
            <hr class="sidebar-divider my-0">

            <!-- Nav Item - Dashboard -->
            <li class="nav-item active">
                <a class="nav-link" href="index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Tableau de bord</span></a>
            </li>
            <li class="nav-item active">
                <a class="nav-link" href="../index.php">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Espace Public</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider">


            <!-- Heading -->
            <div class="sidebar-heading">
                Pages
            </div>

            <!-- Nav Item - Pages Collapse Menu -->
            <li class="nav-item">
                <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePages"
                    aria-expanded="true" aria-controls="collapsePages">
                    <i class="fas fa-fw fa-folder"></i>
                    <span>Articles</span>
                </a>
                <div id="collapsePages" class="collapse" aria-labelledby="headingPages" data-parent="#accordionSidebar">
                    <div class="bg-white py-2 collapse-inner rounded">
                        <h6 class="collapse-header">Gestion articles :</h6>
                        <a class="collapse-item" href="ajouter_article.php">Nouveau article</a>
                        <a class="collapse-item" href="articles.php">Tout les articles</a>
                    </div>
                </div>
            </li>

            <!-- Nav Item - Charts -->
            <li class="nav-item">
                <a class="nav-link" href="categorie.php">
                    <i class="fas fa-fw fa-chart-area"></i>
                    <span>Catégories</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="membres.php">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Membres</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="commentaires.php">
                    <i class="fas fa-fw fa-comments"></i>
                    <span>Commentaires</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="propositions.php">
                    <i class="fas fa-fw fa-check"></i>
                    <span>Propositions</span></a>
            </li>

            <li class="nav-item">
                <a class="nav-link" href="notifications_admin.php">
                    <i class="fas fa-fw fa-bell"></i>
                    <span>Notifications</span></a>
            </li>

            <!-- Divider -->
            <hr class="sidebar-divider d-none d-md-block">

            <!-- Sidebar Toggler (Sidebar) -->
            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0" id="sidebarToggle"></button>
            </div>

            <!-- Sidebar Message -->

        </ul>