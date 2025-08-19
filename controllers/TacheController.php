<?php

class TacheController extends Controller {
    public static function index($user_id) {
        $taches = Tache::afficher_tout($user_id);
        $categories = Tache::afficher("categories", $user_id);
        $user = Utilisateur::afficher_utilisateur($user_id);
        self::render("taches", "index", ["taches" => $taches, "categories" => $categories, "user" => $user]);
    }

    public static function ajout() {
        self::render("taches", "create");
    }

    public static function ajouter($tache, $statut, $categorie, $user_id) {
        return Tache::creer($tache, $statut, $categorie, $user_id);
    }

    public static function modification($task_id) {
        $tache = Tache::afficher_un($task_id);
        self::render("taches", "edit", ["tache" => $tache]);
    }

    public static function modifier($tache, $statut, $categorie, $task_id) {
        Tache::modifier($tache, $statut, $categorie, $task_id);
    }

    public static function supprimer($task_id) {
        return Tache::supprimer("taches",$task_id);
    }
}