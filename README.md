# FASI COM

FASI COM est une plateforme web de communication universitaire développée pour la Faculté des Sciences Informatiques (FASI). Elle permet la publication d’articles, la gestion des catégories, les commentaires, la validation d’articles proposés par les utilisateurs et un espace d’administration sécurisé.

## Présentation du projet

- Nom du projet : FASI COM
- Auteur : Michee Kayembe Nshimba
- Contexte : projet de monographie / application de communication universitaire
- Objectif : moderniser la communication académique avec une plateforme d’actualités et de partage de contenu

## Fonctionnalités principales

### Rôles utilisateurs

- Visiteur :
  - Interagit en lecture seule.
  - Consulte les articles publiés, les annonces et autres contenus publics.
  - N’a pas de compte ou n’est pas connecté.

- Membre (ou utilisateur connecté) :
  - S’inscrit sur la plateforme.
  - Peut proposer des articles, commenter et gérer son profil.

### Front-end public
- Page d’accueil avec liste des articles publiés
- Recherche par mot-clé dans le titre, le contenu et les tags
- Filtrage par catégorie
- Page d’article détaillée avec publication, auteur et image
- Gestion des commentaires : ajout, modification, suppression
- Page `À propos` présentant le projet
- Proposition d’articles par les utilisateurs connectés
- Notifications utilisateur pour événements importants
- Inscription, connexion, mot de passe oublié et mise à jour de profil

### Administration
- Tableau de bord administratif avec indicateurs clés
- Gestion des articles : création, modification, suppression, publication
- Gestion des catégories : ajout, modification, suppression
- Gestion des membres/utilisateurs
- Gestion des propositions d’articles et validation par l’administrateur
- Gestion des commentaires et des notifications
- Réinitialisation du mot de passe via email

## Architecture du projet

La figure suivante montre l’organisation principale des dossiers (schéma simplifié) :

[DIAGRAMME_2] *Architecture technique du projet (structure des répertoires)*

```text
upc/
├── admin/
│   ├── config/
│   │   └── db.php
│   ├── controller/
│   │   ├── functions.php
│   │   ├── loginA.php
│   │   ├── passwordA.php
│   │   ├── registerC.php
│   │   └── validation.php
│   ├── includes/
│   │   ├── boostrap.php
│   │   ├── footer.php
│   │   ├── header_admin.php
│   │   ├── mode_decon.php
│   │   ├── slidebar_left_admin.php
│   │   └── topbar_admin.php
│   ├── css/
│   ├── js/
│   ├── scss/
│   ├── vendor/
│   └── *.php (articles, categories, commentaires, membres, etc.)
├── config/
│   ├── db.php
│   ├── token.php
│   └── PHPMailer/
├── controller/
│   ├── loginC.php
│   ├── passwordC.php
│   ├── registerC.php
│   └── validation.php
├── includes/
│   ├── footer.php
│   ├── header.php
│   ├── navigation.php
│   ├── require_login.php
│   └── sidebar.php
├── public/
│   ├── apropos.php
│   ├── article.php
│   ├── login.php
│   ├── logout.php
│   ├── modifier_profil.php
│   ├── new_password.php
│   ├── notifications.php
│   ├── password.php
│   ├── profil.php
│   ├── proposition_article.php
│   └── register.php
├── css/
├── fonts/
├── img/
├── js/
├── index.php
├── README.md
├── sql.sql
└── TODO.md
```

### Organisation des dossiers

- `admin/` : interface et pages d’administration
  - `controller/` : contrôleurs admin (loginA, passwordA, registerC, validation, fonctions)
  - `config/` : configuration admin, base de données et PHPMailer
  - `includes/` : en-tête, pied de page, barre latérale, topbar
  - `css/`, `js/`, `scss/` : styles et scripts pour l’espace admin
- `config/` : configuration commune
  - `db.php` : connexion PDO à MySQL
  - `token.php` : génération de token pour email/mot de passe
  - `PHPMailer/` : bibliothèque d’envoi de mails
- `controller/` : contrôleurs publics (inscription, connexion, validation, mot de passe)
- `includes/` : en-têtes, navigation, pied de page, sécurité de session
- `public/` : pages publiques (article, login, register, notifications, profil)
- `css/`, `js/`, `img/` : ressources front-end générales
- `sql.sql` : script de création des tables MySQL

### Principales pages

- `index.php` : page d’accueil et liste des articles
- `public/article.php` : détail d’un article et commentaires
- `public/register.php` : formulaire d’inscription
- `public/login.php` : formulaire de connexion
- `public/proposition_article.php` : soumission d’un nouvel article
- `public/notifications.php` : notifications utilisateur
- `admin/index.php` : tableau de bord administrateur
- `admin/articles.php` : liste et gestion des articles
- `admin/categorie.php` : gestion des catégories
- `admin/commentaires.php` : gestion des commentaires
- `admin/membres.php` : gestion des utilisateurs
- `admin/propositions.php` : validation des articles proposés

## Base de données

Le projet utilise une base MySQL `upccms`.

Tables principales :

- `utilisateurs`
  - `id_utilisateur`
  - `nom_utilisateur`, `prenom_utilisateur`
  - `email_utilisateur`
  - `password_utilisateur`
  - `username`
  - `role_utilisateur` (admin / membre)
  - `photo_utilisateur`
  - `token_utilisateur`
  - `validation_email_utilisateur`

- `categories`
  - `id_categorie`
  - `nom_categorie`

- `articles`
  - `id_articles`
  - `titre_article`
  - `date_article`
  - `contenu_article`
  - `tags_article`
  - `statut_article` (Publie / En attente de validation)
  - `image_article`
  - `id_categorie`
  - `id_auteur`

- `commentaires`
  - `id_commentaire`
  - `contenu_commentaire`
  - `date_coomentaire`
  - `id_articles`
  - `id_utilisateur`

- `notifications`
  - `id_notification`
  - `id_utilisateur`
  - `type_notification`
  - `message_notification`
  - `lien_notification`
  - `est_lue`
  - `date_notification`

## Configuration locale

1. Installer XAMPP ou un serveur PHP/MySQL local.
2. Copier le dossier `upc` dans le répertoire de votre serveur web (`htdocs` pour XAMPP).
3. Importer `sql.sql` dans MySQL pour créer la base `upccms` et les tables.
4. Vérifier la connexion dans `config/db.php` :
   - hôte : `localhost`
   - base : `upccms`
   - utilisateur : `root`
   - mot de passe : ``
5. Lancer le projet depuis `http://localhost/upc/index.php`.

## Flux utilisateurs

### Inscription
- Un nouvel utilisateur remplit le formulaire de `public/register.php`.
- Le contrôleur `controller/registerC.php` enregistre l’utilisateur, stocke un token et envoie un email de validation.

### Connexion
- `controller/loginC.php` vérifie l’email et le mot de passe.
- Si l’email n’est pas encore validé, l’utilisateur reçoit un email de validation.
- Si la connexion réussit, une session est démarrée.

### Proposition d’article
- L’utilisateur connecté peut proposer un article via `public/proposition_article.php`.
- L’article est enregistré avec le statut `En attente de validation`.
- Des notifications sont créées pour les administrateurs.

### Publication
- Dans l’admin, l’administrateur peut valider et publier un article.
- Les articles publiés s’affichent sur la page d’accueil.

## Sécurité et validation

- Utilisation de PDO pour les requêtes MySQL.
- Validation des formulaires côté serveur dans `controller/` et `admin/controller/`.
- Gestion des sessions dans `includes/require_login.php`.
- Protection de l’accès admin via `admin/includes/header_admin.php`.
- Envoi d’emails via PHPMailer pour la validation et la réinitialisation du mot de passe.

## Points importants pour la monographie

- Problématique : amélioration de la communication interne universitaire avec une plateforme collaborative.
- Objectifs : publication d’articles, interaction utilisateurs, administration centralisée.
- Public cible : étudiants, enseignants et administrateurs de la faculté.
- Technologies : PHP natif, MySQL, HTML/CSS/Bootstrap, PHPMailer.
- Résultats attendus : interface utilisateur conviviale, publication sécurisée, validation des contenus.

## Limites et améliorations possibles

- La gestion d’upload d’image mérite une meilleure validation côté serveur et client.
- Le code peut être restructuré avec un modèle MVC plus clair.
- L’UX pourrait être améliorée avec un vrai système de pagination et des filtres plus précis.
- Le token de validation pourrait expirer automatiquement.
- Il faut renforcer la sécurité contre les injections SQL, XSS et CSRF.

## Fichiers utiles pour la monographie

- `sql.sql` : définition du schéma de base de données
- `config/db.php` : configuration de connexion à MySQL
- `controller/registerC.php` : gestion de l’inscription
- `controller/loginC.php` : gestion de la connexion
- `public/index.php` : affichage des articles et recherche
- `public/article.php` : lecture d’un article et commentaires
- `public/proposition_article.php` : proposition d’article utilisateur
- `admin/index.php` : tableau de bord administrateur
- `admin/controller/functions.php` : fonctions de gestion des articles et catégories

---

> Ce README est conçu pour aider à structurer ta monographie : contexte du projet, architecture, flux fonctionnels, données et propositions d’amélioration.