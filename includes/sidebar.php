  
  
  
  <div class="col-md-4">

                <!-- Blog Search Well -->
                <div class="well">
                    <h4>Recherche</h4>
                    <form method="GET" action="/upc/index.php" class="input-group">
                        <input type="text" name="q" class="form-control" value="<?php echo htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES, 'UTF-8'); ?>" placeholder="Rechercher un article">
                        <?php if (isset($_GET['id_categorie']) && $_GET['id_categorie'] !== ''): ?>
                            <input type="hidden" name="id_categorie" value="<?php echo htmlspecialchars($_GET['id_categorie'], ENT_QUOTES, 'UTF-8'); ?>">
                        <?php endif; ?>
                        <span class="input-group-btn">
                            <button class="btn btn-default" type="submit">
                                <span class="glyphicon glyphicon-search"></span>
                            </button>
                        </span>
                    </form>
                    <!-- /.input-group -->
                </div>

                <!-- Blog Categories Well -->
                <div class="well">
                    <h4>Categories</h4>
                    <div class="row">
                        <div class="col-lg-10">
                            <ul class="list-unstyled">
                               <?php 
                                    $requete = "SELECT * FROM upccms.categories ORDER BY id_categorie ASC";
                                    $result = $bdd->query($requete);
                                    if(!$result){
                                        echo "La recuperation des categories a rencontree un probleme !";
                                    
                                    }else{
                                        while($ligne = $result->fetch(PDO::FETCH_ASSOC)){
                                            
                                            $nom_categorie = $ligne['nom_categorie'];
                                            $id_categorie = $ligne['id_categorie'];

                                            $lien_categorie = "/upc/index.php?id_categorie=$id_categorie";
                                            if(isset($_GET['q']) && trim($_GET['q']) !== ''){
                                                $lien_categorie .= "&q=" . urlencode(trim($_GET['q']));
                                            }

                                            echo "<li><a href='$lien_categorie'>" . htmlspecialchars($nom_categorie, ENT_QUOTES, 'UTF-8') . "</a></li> ";
                                        }
                                    }

                               ?>
                            </ul>
                        </div>
                        <!-- /.col-lg-6 -->
                        <!-- /.col-lg-6 -->
                    </div>
                    <!-- /.row -->
                </div>

            </div>

        </div>
        <!-- /.row -->

        <hr>