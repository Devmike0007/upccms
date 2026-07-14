<?php 
require_once 'config/db.php';
require_once 'controller/functions.php';
//insertion categorie
if (isset($_POST['enregistrer_cat'])){
    enregistrer_categorie();
}
//suppression categorie


if(isset($_GET['supprimer'])){
    supprimer_categorie();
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
                    <h1 class="h3 mb-4 text-gray-800">Categories</h1>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Nouvelle categorie</h3></div>
                                    <div class="card-body">
                                        <?php if (!empty($message)): ?>
                                            <div class="alert alert-danger" role="alert">
                                                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        <?php endif; ?>
                                        <form action="" method="POST">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputNomCategorie" type="text" placeholder="Nom de la catégorie" name="nom_categorie" />
                                                <label for="inputNomCategorie">Nom de la catégorie</label>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                 <input type="submit" class="btn btn-primary" name="enregistrer_cat" value="Ajouter la catégorie"> 
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br><br><br>


                    <?php
                    if (isset($_POST['modifier_cat'])){
                        modifier_categorie();
    
                    }?>
                    <?php 
                        if(isset($_GET['modifier'])){
                           recuperer_categorie_modif();
                            ?>

                        <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-5">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Modifier la categorie</h3></div>
                                    <div class="card-body">
                                        <?php if (!empty($message)): ?>
                                            <div class="alert alert-danger" role="alert">
                                                <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        <?php endif; ?>
                                        <form action="" method="POST">
                                            <div class="form-floating mb-3">
                                                <input class="form-control" id="inputNomCategorie" type="text" placeholder="Nom de la catégorie" name="nom_categorie_modif"  value="<?= htmlspecialchars($data['nom_categorie'], ENT_QUOTES, 'UTF-8') ?>"/>
                                                <label for="inputNomCategorie">Nom de la catégorie</label>
                                                <input type="hidden" name="id_categorie_modif" value="<?= (int) $id_categorie_modif ?>"/>
                                            </div>
                                            <div class="d-flex align-items-center justify-content-between mt-4 mb-0">
                                                 <input type="submit" class="btn btn-primary" name="modifier_cat" value="Modifier la catégorie"> 
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                        <?php }?>
                    <!-- DataTales Example -->
                <?php if(isset($message2)) echo  '<center style = "color:bleu;">'.$message2.'</center> <br><br>';?>
                <div class="col-lg-8">
                
                    <div class="card shadow mb-4">
                        <div class="card-header py-3">
                            <h6 class="m-0 font-weight-bold text-primary">Categories</h6>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">
                                    <thead>
                                        <tr>
                                            <th>Nom de la categorie</th>
                                            <th>Supprimer la categorie</th>
                                            <th>Modifier la categorie</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        afficher_Categories();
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