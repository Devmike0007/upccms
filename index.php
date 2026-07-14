
<?php 
require_once "includes/require_login.php";
require_once "config/db.php";
require_once "includes/header.php";

?>

<!--navigation-->

<?php require_once "includes/navigation.php"; ?>

    <section class="fasi-hero" aria-label="Bienvenue sur FASI COM">
        <div class="fasi-hero__panel">
            <div>
                <p class="fasi-hero__brand">FASI <span>COM</span></p>
                <p class="fasi-hero__lead">La plateforme de communication de la Faculté des Sciences Informatiques — actualités, savoirs et partage universitaire.</p>
            </div>
        </div>
    </section>

    <!-- Page Content -->
    <div class="container">

        <div class="row">

            <!-- Blog Entries Column -->
            <div class="col-md-8">

                <h1 class="page-header">
                    Articles récents
                    <?php if(isset($_GET['id_categorie']) && $_GET['id_categorie'] !== ''){ 
                        $categorie_active = $bdd->query("SELECT nom_categorie FROM upccms.categories WHERE id_categorie = " . (int)$_GET['id_categorie']);
                        $ligne_categorie_active = $categorie_active->fetch(PDO::FETCH_ASSOC);
                        if($ligne_categorie_active){
                            echo " - " . htmlspecialchars($ligne_categorie_active['nom_categorie'], ENT_QUOTES, 'UTF-8');
                        }
                    } ?>
                </h1>

                <?php 
                     $requete = "SELECT * FROM upccms.articles WHERE statut_article = 'Publie'";

                     if(isset($_GET['id_categorie']) && $_GET['id_categorie'] !== ''){
                        $id_categorie = (int)$_GET['id_categorie'];
                        $requete .= " AND id_categorie = $id_categorie";
                     }

                     if(isset($_GET['q']) && trim($_GET['q']) !== ''){
                        $search = addslashes(trim($_GET['q']));
                        $requete .= " AND (titre_article LIKE '%$search%' OR contenu_article LIKE '%$search%' OR tags_article LIKE '%$search%')";
                     }

                     $requete .= " ORDER BY id_articles DESC";
                     $result = $bdd->query($requete);

                     $nombre_articles = $result->rowCount();
                     if($nombre_articles == 0){
                        if(isset($_GET['q']) && trim($_GET['q']) !== ''){
                            echo "Aucun article trouvé pour la recherche : <strong>" . htmlspecialchars(trim($_GET['q']), ENT_QUOTES, 'UTF-8') . "</strong>";
                        } else {
                            echo "Il n'y a aucun article pour la categorie choisie !";
                        }
                     }


                        if(!$result){
                            echo "La recuperation des articles a rencontree un probleme !";
                        }else{
                            while($ligne = $result->fetch(PDO::FETCH_ASSOC)){
                                
                            $id_auteur = $ligne['id_auteur'];
                            $requete1 = "SELECT * FROM upccms.utilisateurs WHERE id_utilisateur=$id_auteur  ";
                            $result1 = $bdd->query($requete1);
                            $ligne_auteur = $result1->fetch(PDO::FETCH_ASSOC);

                            $nom_auteur = $ligne_auteur['nom_utilisateur'];
                            $prenom_auteur = $ligne_auteur['prenom_utilisateur'];



                            $id_categorie = $ligne['id_categorie'];
                            $requete2 = "SELECT * FROM upccms.categories WHERE id_categorie=$id_categorie";
                            $result2 = $bdd->query($requete2);
                            $ligne_categorie = $result2->fetch(PDO::FETCH_ASSOC);
                            $nom_categorie = $ligne_categorie['nom_categorie'] ?? '';

//Recuperer les donnees de l'article en question
                            $id_article = $ligne['id_articles'];
                            $titre_article = $ligne['titre_article'];
                            $date_article = $ligne['date_article'];
                            $tags_article = $ligne['tags_article'];
                            $statut_article = $ligne['statut_article'];
                            $image_article = $ligne['image_article'];
                            $contenu_article = $ligne['contenu_article'];

                            if (strlen($contenu_article) > 400) {
                                $contenu_article = substr($contenu_article, 0, 400);
                            }

                            $data_article_fr = date('d-m-Y', strtotime($date_article));

                            
                                
                                ?>

                                <h2>
                                    <?php echo "<a href='/upc/public/article.php?article_id=$id_article'>" . htmlspecialchars($titre_article, ENT_QUOTES, 'UTF-8') . "</a>"; ?>
                                </h2>
                                <p class="lead">
                                    Auteur <a href="index.php"><?php echo $nom_auteur." ".$prenom_auteur; ?></a>
                                </p>
                                <p><span class="glyphicon glyphicon-time"></span> Publie le <?php echo $data_article_fr; ?> | Categorie : <?php echo $nom_categorie; ?></p>
                                <hr>
                                    <?php echo "<img class='img-responsive' src='img/images_articles/$image_article' alt='$titre_article'> "; ?>
                                <hr>
                                <?php echo $contenu_article; ?>
                                <?php echo "<a class='btn btn-primary' href='/upc/public/article.php?article_id=$id_article'>Lire la suite <span
                                        class='glyphicon glyphicon-chevron-right'></span></a>"; ?>

                                <hr>

                  <?php          }
                        }

                ?>
                <!-- First Blog Post -->

               


                <!-- Pager -->
                <ul class="pager">
                    <li class="previous">
                        <a href="#">&larr; Précedent</a>
                    </li>
                    <li class="next">
                        <a href="#">Suivant &rarr;</a>
                    </li>
                </ul>

            </div>


            <!-- Blog Sidebar Widgets Column -->
            <?php require_once "includes/sidebar.php"; ?>


        <!--footer-->

    <?php require_once "includes/footer.php"; ?> 

    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"
        crossorigin="anonymous"></script>
    <script src="js/scripts.js"></script>
</body>

</html>