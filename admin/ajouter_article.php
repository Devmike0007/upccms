<?php require_once 'includes/header_admin.php'; ?>
<?php 
require_once 'config/db.php';
require_once 'controller/functions.php';

enregistrer_nouveau_article();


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

                    <!-- Page Heading -->
                    <h1 class="h3 mb-4 text-gray-800">Article</h1>
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-lg-10">
                                <div class="card shadow-lg border-0 rounded-lg mt-5">
                                    <div class="card-header"><h3 class="text-center font-weight-light my-4">Nouveau article</h3></div>
                                    <div class="card-body">
                                        <?php if (!empty($message3)): ?>
                                            <div class="alert alert-danger" role="alert">
                                                <?= htmlspecialchars($message3, ENT_QUOTES, 'UTF-8') ?>
                                            </div>
                                        <?php endif; ?>
                                        <form action=" " method="POST" enctype="multipart/form-data">
                                            <div class="row mb-3">
                                                <div class="col-md-6">
                                                    <div class="form-floating mb-3 mb-md-0">
                                                        <label for="inputTitre">Titre</label>
                                                        <input class="form-control" id="inputTitre" type="text" name="titre_article" placeholder="Entrez votre titre" />
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-md-6">
                                                    <div class="form-floating">
                                                        <label for="inputTags">Mots clés</label>
                                                        <input class="form-control" id="inputTags" type="text" name="mots_cles_articles" placeholder="Entre votre prénom" />
                                                        
                                                    </div>
                                                </div>
                                            </div>
                                        <div class="mb-3">
                                            <label for="summernote">Contenu de l'article</label>
                                            <textarea class="form-control" id="summernote" name="contenu_article" rows="10"><p>Bonjour Summernote</p></textarea>
                                        </div>

                                        <script>
                                            $(document).ready(function () {
                                                $('#summernote').summernote({
                                                    height: 300
                                                });
                                            });
                                        </script>                                        
                                            <div class="row mb-3">
                                                <div class="col-md-6">                                                    
                                                        <label for="categorie">Categories</label>
                                                        <select class="form-control" id="categorie" name="nom_categorie_article">
                                                            <option value="">Choisir une categorie</option>
                                                            <?php 
                                                            $requete = "SELECT * FROM upccms.categories ORDER BY id_categorie ASC";
                                                            $result = $bdd->query($requete);
                                                            if(!$result){
                                                                echo "Erreur lors de l'exécution de la requête : ";
                                                            }else{
                                                                while ($ligne = $result->fetch(PDO::FETCH_ASSOC)) {
                                                                    $nom_categorie = $ligne['nom_categorie'];
                                                                    $id_categorie = $ligne['id_categorie'];
                                                                    echo "<option>$nom_categorie</option>";

                                                                    }
                                                                }
                                                                ?>
                                                        </select>
                                                    </div>                                                
                                                <div class="col-md-6">
                                                        <label for="image_article">image article</label>
                                                        <input type="hidden" name="MAX_FILE_SIZE" value="1000000" />
                                                        <input class="form-control" id="image_article" type="file" name="image_article" placeholder="image article" />
                                                        
                                                 
                                                </div>
                                            </div>
                                            <div class="mt-4 mb-0">
                                                <div class="d-grid"><input type="submit" class="btn btn-primary btn-block" value="Soumettre l'article" name="ajouter_article"/></div>
                                            </div>
                                        </form>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <br><br><br>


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
<link href="css/bootstrap.min.css" rel="stylesheet">

<!-- Summernote CSS -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.9.1/dist/summernote-bs5.min.css" rel="stylesheet">

<!-- jQuery -->
<script src="js/jquery-3.7.1.min.js"></script>

<!-- Bootstrap JS -->
<script src="js/bundle.min.js"></script>

<!-- Summernote JS -->
<script src="js/summernote-bs5.min.js"></script>
</html>