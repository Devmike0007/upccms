<?php 
require_once 'config/db.php';
require_once 'controller/functions.php';
//insertion categorie
if (isset($_POST['enregistrer_cat'])){
    enregistrer_categorie();

}
//suppression categorie


if(isset($_GET['supprimer'])){
    supprimer_articles();
}

if (isset($_GET['publier'])) {
    publier_article();
}
?>


<?php require_once 'includes/header_admin.php'; ?>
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

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Article</h1>
                       
                    <!-- DataTales Article -->
                <?php if(isset($message2)) echo  '<center style = "color:bleu;">'.$message2.'</center> <br><br>';?>
                <div class="col-lg-12">
                
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Articles</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Titre</th>
                                            <th>Auteur</th>
                                            <th>Date</th>
                                            <th>Categorie</th>
                                            <th>Mots cles</th>
                                            <th>Statut</th>
                                            <th>Image</th>
                                            <th>Supprimer</th>
                                            <th>Modifier</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        afficher_articles();
                                        ?>
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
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