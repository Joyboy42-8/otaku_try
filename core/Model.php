<?php

require "autoloader.php";

class Model extends Database {

    public static function afficher($table, $user_id) {
        $requete = self::$pdo->prepare("SELECT * FROM $table WHERE user_id = ?");
        $requete->execute([$user_id]);
        return $requete->fetchAll();
    }

    public static function supprimer($table, $id) {
        $requete = self::$pdo->prepare("DELETE FROM $table WHERE id = ?");
        return $requete->execute([$id]);
    } 
}
