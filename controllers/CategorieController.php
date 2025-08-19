<?php

class CategorieController extends Controller {
    public static function index($user_id) {
        $categories = Categorie::afficher_tout( $user_id);
        self::render("categories", "index", ["categories" => $categories]);
    }

    public static function afficher_tout_nav($user_id) {
        $categories = Categorie::afficher_tout( $user_id );
        self::render("./", "base", ["categories"=> $categories]);
    }

    public static function ajout() {
        self::render("categories", "create");
    }

    public static function ajouter($categorie, $couleur, $user_id) {
        Categorie::creer($categorie, $couleur, $user_id);
    }

    public static function modification($categorie_id) {
        $categorie = Categorie::afficher_un($categorie_id);
        self::render("categories", "edit", ["categorie" => $categorie]);
    }

    public static function modifier($categorie, $couleur, $categorie_id) {
        Categorie::modifier($categorie, $couleur, $categorie_id);
    }

    public static function supprimer($categorie_id) {
        Categorie::supprimer("categories",$categorie_id);
    }
}