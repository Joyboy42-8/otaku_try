<?php

class Categorie extends Model {
    public static function creer($categorie, $couleur, $user_id)
    {
        $requete = self::connectToDB()->prepare("INSERT INTO categories (categorie, couleur, user_id) VALUES (?, ?, ?)");
        return $requete->execute([$categorie, $couleur, $user_id]);
    }

    public static function afficher_tout($user_id) {
        $requete = self::connectToDB()->prepare("SELECT * FROM categories WHERE user_id = ?");
        $requete->execute([$user_id]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function afficher_un($categorie_id) {
        $requete = self::connectToDB()->prepare("SELECT * FROM categories WHERE id = ?");
        $requete->execute([$categorie_id]);

        return $requete->fetch(PDO::FETCH_ASSOC);
    }

    public static function searchByCategorieName($name) {
        if(empty($name)) return [];
        $requete = self::connectToDB()->prepare("SELECT * FROM categories LIKE ?");
        $requete->execute(["%$name%"]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function searchByColor($color) {
        if (empty($color)) return [];

        $requete = self::connectToDB()->prepare("SELECT * FROM categories LIKE ?");
        $requete->execute(["%$color%"]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function modifier($categorie, $color, $categorie_id) {
        $requete = self::connectToDB()->prepare("UPDATE tasks SET categorie = ?, couleur = ? WHERE id = ?");
        return $requete->execute([$categorie, $color, $categorie_id]);
    }
}