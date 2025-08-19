<?php

require "autoloader.php";

if(isset($_GET["controller"]) && isset($_GET["action"])) {
    $controller = htmlspecialchars($_GET["controller"]);
    $action = htmlspecialchars($_GET["action"]);

    switch ($controller) {
        case 'users':
            switch ($action) {
                // Affichage des vues
                case 'inscription':
                    UtilisateurController::inscription();
                    break;
                case 'connexion':
                    UtilisateurController::connexion();
                    break;
                case 'deconnexion':
                    UtilisateurController::deconnexion();
                    break;
                // Appel des méthodes
                case 'inscrire':
                    if(UtilisateurController::isPost()) {
                        $pseudo = UtilisateurController::input("pseudo");
                        $email = UtilisateurController::email("email");
                        $password = UtilisateurController::input("password");
                        $confirm = UtilisateurController::input("confirm");

                        if($confirm != $password) {
                            UtilisateurController::redirect("index.php?controller=users&action=inscription&error&message=Les mots de passe ne sont pas identiques");
                        }

                        UtilisateurController::enregistrer($pseudo, $email, UtilisateurController::hash($password));
                        UtilisateurController::redirect("index.php?controller=users&action=connexion");
                    }
                    break;
                case 'connecter':
                    if (UtilisateurController::isPost()) {
                        $email = UtilisateurController::email("email");
                        $password = UtilisateurController::input("password"); 

                        UtilisateurController::passer($email, $password);
                    }
                    break;
                case 'compte':
                    // AFFICHER TOUS LES INFOS DE L'OTAKU ET LE LAISSER MODIFIER 
                    break;
                default;
                    echo ("Cet action n'existe pas");
                    break;
            }
            break;

        case 'taches':
            switch ($action) {
                case 'index':
                    TacheController::index($_SESSION["user_id"]);
                    break;
                case 'add':
                    TacheController::ajout();
                    break;
                case 'modify':
                    TacheController::modification($GET["id"]);
                    break;
                case 'ajouter':
                    if(TacheController::isPost()) {
                        $titre = TacheController::input("titre");
                        $statut = TacheController::input("statut");
                        $categorie = TacheController::input("categorie");

                        if(TacheController::ajouter($titre, $statut, $categorie, $_SESSION["user_id"])) {
                            TacheController::redirect("index.php?controller=taches&action=index&message=Tache ajoutée avec succès !");
                        } else {
                            TacheController::redirect("index.php?controller=taches&action=index&message=Echec de l'ajout !");
                        }
                    }
                    break;
                case 'modifier':
                    if(TacheController::isPost()) {
                        $titre = TacheController::input("titre");
                        $statut = TacheController::input("statut");
                        $categorie = TacheController::input("categorie");
                        $task_id = htmlspecialchars($_GET["id"]);

                        if(TacheController::modifier($titre, $statut, $categorie, $task_id)) {
                            TacheController::redirect("index.php?controller=taches&action=index&message=Tache modifiée avec succès !");
                        } else {
                            TacheController::redirect("index.php?controller=taches&action=index&message=Echec de la modification !");
                        }
                    }
                    break;
                case 'supprimer':
                    // TacheController::supprimer($_SESSION["user_id"]);
                    if(TacheController::supprimer(htmlspecialchars($_GET["id"]))) {
                        TacheController::redirect("index.php?controller=taches&action=index&message=Tache supprimée avec succès !");
                    } else {
                        TacheController::redirect("index.php?controller=taches&action=index&message=Erreur lors de la suppression !");
                    }
                    break;
                default:
                    echo "Cette action n'existe pas";
                    break;
            }
            break;

        case 'categories':
            switch ($action) {
                case 'index':
                    CategorieController::index($_SESSION["user_id"]);
                    break;
                case 'add':
                    CategorieController::ajout();
                    break;
                case 'modify':
                    CategorieController::modification($_GET["id"]);
                    break;
                case 'ajouter':
                    if(CategorieController::isPost()) {
                        $categorie = CategorieController::input("categorie");
                        $color = CategorieController::input("color");

                        if(CategorieController::ajouter($categorie, $color, $_SESSION["user_id"])) {
                            CategorieController::redirect("index.php?controller=categories&action=index&message=Catégorie ajoutée avec succès !");
                        } else {
                            CategorieController::redirect("index.php?controller=categories&action=index&message=Echec de l'ajout !");
                        }
                    }
                    break;
                case 'modifier':
                    if(CategorieController::isPost()) {
                        $categorie = CategorieController::input("categorie");
                        $color = CategorieController::input("color");
                        $id = htmlspecialchars($_GET["id"]);

                        if(CategorieController::modifier($categorie, $color, $id)) {
                            CategorieController::redirect("index.php?controller=categories&action=index&message=Catégorie modifiée avec succès !");
                        } else {
                            CategorieController::redirect("index.php?controller=categories&action=index&message=Echec de la modification !");
                        }
                    }
                    break;
                    case 'supprimer':
                    if(CategorieController::supprimer(htmlspecialchars($_GET['id']))) {
                        CategorieController::redirect("index.php?controller=categories&action=index&message=Catégorie ajoutée avec succès !");
                    } else {
                        CategorieController::redirect("index.php?controller=categories&action=index&message=Echec de la modification !");
                    }
                    break;
                default:
                    # code...
                    break;
            }
            break;

        case 'admin':
            switch ($action) {
                case 'all':
                    # code...
                    break;
                case 'one':
                    # code...
                    break;
                case 'delete':
                    # code...
                    break;
                case 'deconnect':
                    # code...
                    break;
                
                default:
                    echo "Cette action n'existe pas !";
                    break;
            }
            break;

        default:
            echo("Ce controller n'existe pas");
            break;
    }
} else {
    Controller::view("views/home.php");
}
