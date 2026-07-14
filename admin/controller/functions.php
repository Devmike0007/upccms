<?php 
require_once '../config/token.php';

function enregistrer_categorie(){

    global $bdd;
    global $message;

    $result = preg_match("/^[a-zA-Z0-9\s]+$/", $_POST['nom_categorie']);
        if (empty($_POST['nom_categorie']) || !$result) {
            $message = "Le nom de la categorie est obligatoire et doit contenir uniquement des lettres, des chiffres et des espaces.";  
        }else{

            $requete = $bdd->prepare('INSERT INTO upccms.categories(nom_categorie) VALUES(:nom_categorie)');
            $requete->bindValue('nom_categorie', $_POST['nom_categorie']);
            $result = $requete->execute();

            if(!$result){
                $message  = "Un problème est survenu lors de l'ajout de la catégorie.";
            }else{
                $message = "La catégorie a été ajoutée avec succès.";
            }
            
        }
}

function supprimer_categorie(){
    global $bdd;
    global $message;

    $id_categ = $_GET['supprimer'];
    $req = "DELETE FROM upccms.categories WHERE id_categorie='$id_categ'";
    $result1 = $bdd->exec($req);

    if(!$result1){
        $message2 = "Un probleme est survenu, la categorie n a pas ete supprimee !";
    }else{
        $message2 = "La categorie a bien ete supprimee";
    }
}

function afficher_Categories(){
    global $bdd;
    $requete = "SELECT * FROM upccms.categories ORDER BY id_categorie ASC";
    $result = $bdd->query($requete);
    if(!$result){
        echo "Erreur lors de l'exécution de la requête : ";
    }else{
        while ($ligne = $result->fetch(PDO::FETCH_ASSOC)) {
            $nom_categorie = $ligne['nom_categorie'];
            $id_categorie = $ligne['id_categorie'];

            echo "
            <tr>
                <td>$nom_categorie</td>
                <td><a href='categorie.php?supprimer=$id_categorie'>Supprimer</a></td>
                <td><a href='categorie.php?modifier=$id_categorie'>Modifier</a></td>
            </tr>";
        }
        }

}
function recuperer_categorie_modif(){
    global $id_categorie_modif;
    global $bdd;
    global $data;

     $id_categorie_modif = $_GET['modifier'];
                            $req2 = "SELECT * FROM upccms.categories WHERE id_categorie = '$id_categorie_modif'";
                            $result2 = $bdd->query($req2);
                            $data = $result2->fetch(PDO::FETCH_ASSOC);
                            $nom_cat_modif = $data['nom_categorie'];
}
function modifier_categorie(){

        global $bdd;
        global $message3;
    
        $result = preg_match("/^[a-zA-Z0-9\s]+$/", $_POST['nom_categorie_modif']);
        $id_categorie_modif = $_POST['id_categorie_modif'] ?? null;
            if (empty($_POST['nom_categorie_modif']) || !$result || empty($id_categorie_modif)) {
                $message = "Le nom de la categorie est obligatoire et doit contenir uniquement des lettres, des chiffres et des espaces.";  
            }else{

                $req3 = $bdd->prepare('UPDATE upccms.categories SET nom_categorie=:nom_categorie_modif WHERE id_categorie =:id_categorie_modif');
                $req3->bindValue('nom_categorie_modif', $_POST['nom_categorie_modif']);
                $req3->bindValue('id_categorie_modif', (int) $_POST['id_categorie_modif'], PDO::PARAM_INT);
                $result = $req3->execute();

                if(!$result){
                    $message  = "Un problème est survenu lors de la modification de la catégorie.";
                }else{
                    $message = "La catégorie a été modifiée avec succès.";
                }
                }
                                    
}
function enregistrer_nouveau_article(){

    global $bdd;
    global $message3;

    if (isset($_POST['ajouter_article'])) {
        $titre_article = trim($_POST['titre_article'] ?? '');
        $mots_cles_articles = trim($_POST['mots_cles_articles'] ?? '');
        $contenu_article = trim($_POST['contenu_article'] ?? '');
        $nom_categorie_article = trim($_POST['nom_categorie_article'] ?? '');

        if (empty($titre_article)) {
            $message3 = "Le titre de l'article doit etre une chaine de carecteres non vide";
        } elseif (empty($mots_cles_articles)) {
            $message3 = "Precisez au moins un mot cles de l'Article !";
        } elseif (empty($contenu_article)) {
            $message3 = "Le contenu de l'Article doit etre une chaine de carecters non vide";
        } elseif (empty($nom_categorie_article)) {
            $message3 = "Choisissez une categorie à votre article";
        } elseif (empty($_FILES['image_article']['name'])) {
            $message3 = "Veuillez selectionner une image pour votre article de type jpeg,jpg ou png !";
        } else {
            $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
            $allowed_extensions = ['jpg', 'jpeg', 'png'];
            $file_type = strtolower($_FILES['image_article']['type'] ?? '');
            $file_extension = strtolower(pathinfo($_FILES['image_article']['name'], PATHINFO_EXTENSION));

            if (!in_array($file_type, $allowed_types, true) && !in_array($file_extension, $allowed_extensions, true)) {
                $message3 = "Le fichier doit etre une image de type jpeg, jpg ou png !";
                return;
            }

            $path = dirname(__DIR__, 2) . '/img/images_articles/';

            if (!is_dir($path) && !mkdir($path, 0777, true) && !is_dir($path)) {
                $message3 = "Le dossier de stockage des images n'est pas accessible.";
                return;
            }

            if (!isset($_FILES['image_article']['error']) || $_FILES['image_article']['error'] !== UPLOAD_ERR_OK) {
                $message3 = match ($_FILES['image_article']['error'] ?? UPLOAD_ERR_NO_FILE) {
                    UPLOAD_ERR_INI_SIZE, UPLOAD_ERR_FORM_SIZE => "L'image est trop volumineuse pour le serveur.",
                    UPLOAD_ERR_PARTIAL => "L'envoi de l'image a été interrompu.",
                    UPLOAD_ERR_NO_FILE => "Aucune image n'a été sélectionnée.",
                    UPLOAD_ERR_NO_TMP_DIR => "Le dossier temporaire du serveur est introuvable.",
                    UPLOAD_ERR_CANT_WRITE => "Le serveur ne peut pas écrire le fichier sur le disque.",
                    default => "Une erreur est survenue lors du téléchargement de l'image."
                };
                return;
            }

            if (!is_uploaded_file($_FILES['image_article']['tmp_name'])) {
                $message3 = "Le fichier envoyé ne provient pas du formulaire d'upload.";
                return;
            }

            $token = token_random_string();
            $ext = strtolower(pathinfo($_FILES['image_article']['name'], PATHINFO_EXTENSION));
            $nom_image = $token . '.' . $ext;
            $destination = $path . $nom_image;

            if (!move_uploaded_file($_FILES['image_article']['tmp_name'], $destination)) {
                $message3 = "Une erreur est survenue lors du téléchargement de l'image.";
                return;
            }

            $requete_categorie = $bdd->prepare('SELECT id_categorie FROM upccms.categories WHERE nom_categorie = :nom_categorie');
            $requete_categorie->bindValue(':nom_categorie', $nom_categorie_article);
            $requete_categorie->execute();
            $data_categorie = $requete_categorie->fetch(PDO::FETCH_ASSOC);

            if (!$data_categorie) {
                $message3 = "La catégorie sélectionnée est introuvable.";
                return;
            }

            $id_categorie = (int) $data_categorie['id_categorie'];
            $aujourdhui = date('Y-m-d');
            $id_auteur = $_SESSION['id_utilisateur'] ?? null;

            $requete = $bdd->prepare('INSERT INTO upccms.articles(titre_article, date_article, contenu_article, tags_article, image_article, id_categorie, id_auteur, statut_article) VALUES(:titre_article, :date_article, :contenu_article, :tags_article, :image_article, :id_categorie, :id_auteur, :statut_article)');
            $requete->bindValue(':titre_article', $titre_article);
            $requete->bindValue(':date_article', $aujourdhui);
            $requete->bindValue(':contenu_article', $contenu_article);
            $requete->bindValue(':tags_article', $mots_cles_articles);
            $requete->bindValue(':image_article', $nom_image);
            $requete->bindValue(':id_categorie', $id_categorie, PDO::PARAM_INT);
            $requete->bindValue(':id_auteur', $id_auteur);
            $requete->bindValue(':statut_article', 'Publie');

            $result = $requete->execute();

            if (!$result) {
                $message3 = "Un probleme est survenu et l'article n'a pas ete soumi a la publication !";
            } else {
                $message3 = "L'article a bien ete soumi pour la publication";
            }
        }
    }
}

function afficher_articles(){
    global $bdd;
    $requete = "SELECT * FROM upccms.articles ORDER BY id_articles ASC";
    $result = $bdd->query($requete);
    if(!$result){
        echo "Erreur lors de l'exécution de la requête : ";
    }else{
        while ($ligne = $result->fetch(PDO::FETCH_ASSOC)) {
            $titre_article = $ligne['titre_article'];
            $id_articles = $ligne['id_articles'];
            $id_auteur = $ligne['id_auteur'];
            $date_article = $ligne['date_article'];
            $id_categorie = $ligne['id_categorie'];
            $tags_article = $ligne['tags_article'];
            $statut_article = $ligne['statut_article'];
            $image_article = $ligne['image_article'];


            //recuperer le nom et prenom de l'autreur 

            $requete2= "SELECT * FROM upccms.utilisateurs WHERE id_utilisateur = $id_auteur";
            $result2 = $bdd->query($requete2);
            $ligne_auteur = $result2->fetch(PDO::FETCH_ASSOC);
            $nom_auteur = $ligne_auteur['nom_utilisateur'];
            $prenom_auteur = $ligne_auteur['prenom_utilisateur'];

            //recuperer la categorie de l'autreur 

            $requete3= "SELECT * FROM upccms.categories WHERE id_categorie = $id_categorie";
            $result3 = $bdd->query($requete3);
            $ligne_categorie = $result3->fetch(PDO::FETCH_ASSOC);
            $nom_categorie = $ligne_categorie['nom_categorie'];

            $date_article = date('d-m-Y',strtotime($date_article));

            echo "
            <tr>
                <td>$titre_article</td>
                
                <td>"; echo $nom_auteur." ". $prenom_auteur; echo "</td>
                <td>$date_article</td>
                <td>$nom_categorie</td>
                <td>$tags_article</td>
                <td>$statut_article</td>";
                echo "<td> <img width='50' src=../img/images_articles/$image_article alt='image'></td>";
                echo"
                <td><a href='articles.php?supprimer=$id_articles'>Supprimer</a></td>
                <td><a href='modifier_article.php?modifier_article=$id_articles'>Modifier</a></td>";
                if ($statut_article !== 'Publie') {
                    echo "<td><a href='articles.php?publier=$id_articles' class='btn btn-sm btn-success'>Publier</a></td>";
                } else {
                    echo "<td></td>";
                }
                echo "</tr>";
        }
        }
}
function supprimer_articles(){
    global $bdd;
    global $message;

    $id_article_supp = $_GET['supprimer'];
    $req = "DELETE FROM upccms.articles WHERE id_articles='$id_article_supp'";
    $result = $bdd->exec($req);

    if(!$result){
        $message2 = "Un probleme est survenu, l'article n a pas ete supprimee !";
    }else{
        $message2 = "L'article a bien ete supprimee";
    }
}

function publier_article(){
    global $bdd;
    global $message2;

    $id_article_pub = (int) ($_GET['publier'] ?? 0);

    if ($id_article_pub > 0) {
        $req = $bdd->prepare("UPDATE upccms.articles SET statut_article = 'Publie' WHERE id_articles = :id_article");
        $req->bindValue(':id_article', $id_article_pub, PDO::PARAM_INT);
        $result = $req->execute();

        if (!$result) {
            $message2 = "Une erreur est survenue lors de la publication de l'article.";
        } else {
            $message2 = "L'article a été publié avec succès.";
        }
    }
}

function modifier_article(){

    global $bdd;
    global $message3;

    if (isset($_POST['Modifier_article'])) {
        $titre_article = trim($_POST['titre_article'] ?? '');
        $mots_cles_articles = trim($_POST['mots_cles_articles'] ?? '');
        $contenu_article = trim($_POST['contenu_article'] ?? '');
        $nom_categorie_article = trim($_POST['nom_categorie_article'] ?? '');
        $statut_article = trim($_POST['statut_article'] ?? '');
        $id_article_modif = (int) ($_POST['id_article_modif'] ?? 0);

        if (empty($titre_article)) {
            $message3 = "Le titre de l'article doit contenir une chaîne de caractères non vide.";
        } elseif (empty($mots_cles_articles)) {
            $message3 = "Précisez au moins un mot clé de l'article !";
        } elseif (empty($contenu_article)) {
            $message3 = "Le contenu de l'article doit contenir une chaîne de caractères non vide.";
        } elseif (empty($nom_categorie_article)) {
            $message3 = "Choisissez une catégorie pour votre article.";
        } elseif (empty($statut_article)) {
            $message3 = "Choisissez un statut pour votre article.";
        } elseif ($id_article_modif <= 0) {
            $message3 = "Aucun article n'a été sélectionné pour la modification.";
        } else {
            $nom_image = '';

            if (!empty($_FILES['image_article']['name'])) {
                $allowed_types = ['image/jpeg', 'image/jpg', 'image/png'];
                $allowed_extensions = ['jpg', 'jpeg', 'png'];
                $file_type = strtolower($_FILES['image_article']['type'] ?? '');
                $file_extension = strtolower(pathinfo($_FILES['image_article']['name'], PATHINFO_EXTENSION));

                if (!in_array($file_type, $allowed_types, true) && !in_array($file_extension, $allowed_extensions, true)) {
                    $message3 = "Le fichier doit être une image de type jpeg, jpg ou png !";
                    return;
                }

                $path = dirname(__DIR__, 2) . '/img/images_articles/';
                $token = token_random_string();
                $ext = strtolower(pathinfo($_FILES['image_article']['name'], PATHINFO_EXTENSION));
                $nom_image = $token . '.' . $ext;
                $destination = $path . $nom_image;

                if (!move_uploaded_file($_FILES['image_article']['tmp_name'], $destination)) {
                    $message3 = "Une erreur est survenue lors du téléchargement de l'image.";
                    return;
                }
            } else {
                $requete_image = $bdd->prepare('SELECT image_article FROM upccms.articles WHERE id_articles = :id_article');
                $requete_image->bindValue(':id_article', $id_article_modif, PDO::PARAM_INT);
                $requete_image->execute();
                $nom_image = (string) $requete_image->fetchColumn();
            }

            $requete_categorie = $bdd->prepare('SELECT id_categorie FROM upccms.categories WHERE nom_categorie = :nom_categorie');
            $requete_categorie->bindValue(':nom_categorie', $nom_categorie_article);
            $requete_categorie->execute();
            $data_categorie = $requete_categorie->fetch(PDO::FETCH_ASSOC);

            if (!$data_categorie) {
                $message3 = "La catégorie sélectionnée est introuvable.";
                return;
            }

            $id_categorie = (int) $data_categorie['id_categorie'];

            $requete_author = $bdd->prepare('SELECT id_auteur, statut_article FROM upccms.articles WHERE id_articles = :id_article_modif');
            $requete_author->bindValue(':id_article_modif', $id_article_modif, PDO::PARAM_INT);
            $requete_author->execute();
            $ancien_article = $requete_author->fetch(PDO::FETCH_ASSOC);

            $id_auteur_modif = $ancien_article['id_auteur'] ?? null;
            $statut_precedent = $ancien_article['statut_article'] ?? '';
            $id_proposeur = $ancien_article['id_auteur'] ?? null;

            if ($statut_article === 'Publie') {
                $id_auteur_modif = $_SESSION['id_utilisateur'] ?? $id_auteur_modif;
            }

            $requete = $bdd->prepare('UPDATE upccms.articles SET titre_article=:titre_article, contenu_article=:contenu_article, tags_article=:tags_article, statut_article=:statut_article, image_article=:image_article, id_categorie=:id_categorie, id_auteur=:id_auteur WHERE id_articles=:id_article_modif');

            $requete->bindValue(':titre_article', $titre_article);
            $requete->bindValue(':contenu_article', $contenu_article);
            $requete->bindValue(':tags_article', $mots_cles_articles);
            $requete->bindValue(':image_article', $nom_image);
            $requete->bindValue(':id_categorie', $id_categorie, PDO::PARAM_INT);
            $requete->bindValue(':statut_article', $statut_article);
            $requete->bindValue(':id_auteur', $id_auteur_modif);
            $requete->bindValue(':id_article_modif', $id_article_modif, PDO::PARAM_INT);

            $result = $requete->execute();

            if (!$result) {
                $message3 = "Un problème est survenu et l'article n'a pas été soumis à la mise à jour !";
            } else {
                if ($statut_article === 'Publie' && $statut_precedent !== 'Publie' && $id_proposeur) {
                    $notification = $bdd->prepare('INSERT INTO upccms.notifications (id_utilisateur, type_notification, message_notification, lien_notification, date_notification) VALUES (:id_utilisateur, :type_notification, :message_notification, :lien_notification, :date_notification)');
                    $notification->execute([
                        ':id_utilisateur' => $id_proposeur,
                        ':type_notification' => 'article_valide',
                        ':message_notification' => 'Votre proposition d\'article "' . $titre_article . '" a été validée.',
                        ':lien_notification' => '/upc/public/article.php?article_id=' . $id_article_modif,
                        ':date_notification' => date('Y-m-d H:i:s')
                    ]);
                }
                $message3 = "L'article a bien été mis à jour.";
            }
        }
    }
}