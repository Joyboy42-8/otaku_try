<?php

class Tache extends Model {
    public static function creer($tache, $statut, $categorie_id, $user_id)
    {
        $requete = self::connectToDB()->prepare("
        INSERT INTO tasks (tache, statut, categorie_id, user_id)
        VALUES (?, ?, ?, ?)
        ");
        return $requete->execute([$tache, $statut, $categorie_id, $user_id]);
    }

    public static function afficher_tout($user_id) {
        $requete = self::connectToDB()->prepare("
        SELECT tasks.*, categories.categorie AS nom_categorie
        FROM tasks
        JOIN categories ON tasks.categorie_id = categories.id
        WHERE tasks.user_id = ?
        ");
        $requete->execute([$user_id]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }

    public static function afficher_un($task_id) {
        $requete = self::connectToDB()->prepare("
        SELECT tasks.*, categories.categorie AS nom_categorie
        FROM tasks
        JOIN categories ON tasks.categorie_id = categories.id
        WHERE tasks.id = ?
        ");
        $requete->execute([$task_id]);

        return $requete->fetch();
    }

    public static function searchByTaskName($name) {
        if(empty($name)) return [];

        $requete = self::connectToDB()->prepare("
        SELECT tasks.*, categories.categorie AS nom_categorie
        FROM tasks
        JOIN categories ON tasks.categorie_id = categories.id
        WHERE tasks.tache LIKE ?
    ");
        $requete->execute(["%$name%"]);

        return $requete->fetchAll();
    }

    public static function searchByCategorie($categorie) {
        if (empty($categorie)) return [];

        $requete = self::connectToDB()->prepare(
        "SELECT tasks.*, categories.categorie AS nom_categorie
        FROM tasks
        JOIN categories ON tasks.categorie_id = categories.id
        WHERE categories.categorie LIKE ?
    ");
        $requete->execute(["%$categorie%"]);

        return $requete->fetchAll();
    }

    public static function searchByStatut($statut)
    {
        if (empty($statut)) return [];

        $requete = self::connectToDB()->prepare("
        SELECT tasks.*, categories.categorie AS nom_categorie
        FROM tasks
        JOIN categories ON tasks.categorie_id = categories.id
        WHERE tasks.statut = ?
    ");

        $requete->execute([$statut]);

        return $requete->fetchAll(PDO::FETCH_ASSOC);
    }


    public static function modifier($tache, $statut, $categorie_id, $task_id) {
        $requete = self::connectToDB()->prepare("UPDATE tasks SET tache = ?, statut = ?, categorie_id = ? WHERE id = ?");
        
        return $requete->execute([$tache, $statut, $categorie_id, $task_id]);
    }
}