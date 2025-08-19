<?php

require "autoloader.php";

class Utilisateur extends Model {
    public static function inscrire($pseudo, $email, $password) {
        $requete = self::connectToDB()->prepare("INSERT INTO users(pseudo, email, password) VALUES (?, ?, ?)");
        return $requete->execute([$pseudo, $email, $password]);
    }

    public static function connecter($email, $password) {
        $requete = self::connectToDB()->prepare("SELECT * FROM users WHERE email = ?");
        $requete->execute([$email]);
        $user = $requete->fetch(PDO::FETCH_ASSOC);

        if($user["email"] == $email && password_verify($password, $user["password"])) {
            return $user["id"];
        } else {
            return false;
        }
    }

    public static function modifier($pseudo, $email, $password, $id) {
        $requete = self::connectToDB()->prepare("UPDATE users SET pseudo = ?, email = ?, passsword = ? WHERE id = ?");
        return $requete->execute([$pseudo, $email, password_hash($password, PASSWORD_DEFAULT), $id]);
    }

    public static function chercher($key) {
        $requete = self::connectToDB()->prepare("SELECT * FROM users WHERE pseudo LIKE ?");
        $requete->execute(["%$key%"]);
        return $requete->fetch(PDO::FETCH_ASSOC);
    }

    public static function afficher_utilisateur($user_id) {
        $requete = self::connectToDB()->prepare("SELECT * FROM users WHERE id = ?");
        $requete->execute([$user_id]);
        return $requete->fetch();
    }

    public static function deconnecter() {
        if(session_status() == PHP_SESSION_NONE) {
            session_start();
        }
        session_unset();
        session_destroy();
    }
}