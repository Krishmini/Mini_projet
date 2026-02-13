                           📝Projet MINI BLOG

Un blog complet développé avec Symfony, intégrant un système de rôles, une gestion des articles, des commentaires, des utilisateurs, et une interface basée sur Bootstrap.

## Fonctionnalités
Rôles et permissions
   Administrateur - Gérer les articles (CRUD), gérer les utilisateurs (validation/désactivation), gérer les commentaires

   Utilisateur - Voir les articles, commenter, modifier et supprimer

   Visiteur - Voir la page d'accueil, la liste des articles et les commentaires


## Technologies utilisées
Symfony
Php
Twig
Bootstrap
Git et Github



## Installation du projet
## Créer le projet
symfony new td-ipssi-paris --version="7.4.*" --webapp

## Configurer le fchier .env

DATABASE_URL="mysql://root:@127.0.0.1:3306/mini_projet?serverVersion=8.0.32&charset=utf8mb4"

(pour ne pas avoir l'erreur metastorage)
DATABASE_URL="mysql://root:@127.0.0.1:3306/mini_projet?"


## Créer la base de données
symfony console make:entity

Migrations :
php bin/console doctrine:database:create
php bin/console doctrine:migrations:migrate

## Formulaire + crud
form -> php bin/console make:registration-form
curd -> php bin/console make:crud Category
        php bin/console make:crud Post
php bin/console make:controller HomeController   
php bin/console make:controller CommentController
php bin/console make:controller AdminUserController

## Lancer le serveur
symfony serve



## Structure des entités
User
- id
- email
- password
- roles
- firstName
- lastName
- profilePicture (facultatif)
- createdAt
- updatedAt (facultatif)
- Relations :
- OneToMany → Post
- OneToMany → Comment

Post
- id
- title
- content
- publishedAt
- picture
- Relations :
- ManyToOne → User
- ManyToOne → Category
- OneToMany → Comment


Category
- id
- name
- description (facultatif)
- Relations :
- OneToMany → Post


Comment
- id
- content
- createdAt
- status (validé / en attente / supprimé)
- Relations :
- ManyToOne → User
- ManyToOne → Post



## INTERFACE UTILISATEUR

template -> Bootstrap

Pages : 
- Accueil
- Liste des articles
- Détail d’un article
- Gestion des articles (CRUD)
- Gestion des utilisateurs (CRUD)
- Gestion des commentaires (CRUD)


## Git & Github



git add .
git commit -m"mini_projet"
git push