<?php 

require "autoloader.php";

class UtilisateurController extends Controller {
    public static function inscription() {
        self::render("users", "inscription");
    }

    public static function enregistrer($pseudo, $email, $password) {
        return Utilisateur::inscrire($pseudo, $email, $password);
    }

    public static function connexion() {
        self::render("users", "connexion");
    }   

    public static function passer($email, $password) {
        $user_id = Utilisateur::connecter($email, $password);
        if($user_id === false) {
            self::redirect("index.php?controller=user&action=connexion");
        } else {
            self::redirect("index.php?controller=taches&action=index&id=$user_id");
        }
    }

    public static function afficher_utilisateur($user_id) {
        $user = Utilisateur::afficher_utilisateur($user_id);
        return $user;
    }

    public static function deconnexion() {
        self::render("users", "deconnexion");
    }

    public static function partir() {
        return Utilisateur::deconnecter();
    }
}