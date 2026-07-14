CREATE TABLE `upccms`.`utilisateurs` (`
id_utilisateur` INT NOT NULL AUTO_INCREMENT , 
`nom_utilisateur` VARCHAR(100) NOT NULL , 
`prenom_utilisateur` VARCHAR(100) NOT NULL ,
 `email_utilisateur` VARCHAR(150) NOT NULL , 
 `password_utilisateur` VARCHAR(250) NOT NULL , 
 `username` VARCHAR(100) NOT NULL ,
  `role_utilisateur` VARCHAR(50) NOT NULL DEFAULT 'Membre' ,
   `photo_utilisateur` TEXT NULL DEFAULT NULL ,
    `token_utilisateur` VARCHAR(100) NOT NULL ,
     `validation_email_utilisateur` INT(1) NOT NULL DEFAULT '0' , 
     PRIMARY KEY (`id_utilisateur`)) ENGINE = InnoDB;

CREATE TABLE `upccms`.`categories` (`
id_categorie` 
INT NOT NULL AUTO_INCREMENT , 
`nom_categorie` VARCHAR(250) NOT NULL , 
PRIMARY KEY (`id_categorie`)) 
ENGINE = InnoDB;

CREATE TABLE `upccms`.`articles` (`id_articles` INT NOT NULL AUTO_INCREMENT ,
 `titre_article` VARCHAR(255) NOT NULL , 
 `date_article` DATE NOT NULL , 
 `contenu_article` TEXT NOT NULL , 
 `tags_article` VARCHAR(255) NOT NULL , 
 `statut_article` VARCHAR(60) NOT NULL , 
 `image_article` VARCHAR(255) NOT NULL , 
 `id_categorie` INT NOT NULL ,
 `id_auteur` INT NOT NULL ,
  PRIMARY KEY (`id_articles`)) ENGINE = InnoDB;

  CREATE TABLE `upccms`.`commentaires` (`id_commentaire` INT NOT NULL AUTO_INCREMENT ,
   `contenu_commentaire` TEXT NOT NULL , 
   `date_coomentaire` DATE NOT NULL , 
   `id_articles` INT NOT NULL ,
   `id_utilisateur` INT NOT NULL , 
   PRIMARY KEY (`id_commentaire`)) ENGINE = InnoDB;

CREATE TABLE `upccms`.`notifications` (
  `id_notification` INT NOT NULL AUTO_INCREMENT,
  `id_utilisateur` INT NOT NULL,
  `type_notification` VARCHAR(100) NOT NULL,
  `message_notification` VARCHAR(255) NOT NULL,
  `lien_notification` VARCHAR(255) DEFAULT NULL,
  `est_lue` TINYINT(1) NOT NULL DEFAULT 0,
  `date_notification` DATETIME NOT NULL,
  PRIMARY KEY (`id_notification`)
) ENGINE = InnoDB;