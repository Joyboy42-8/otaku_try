<?php 

class Database {
    protected static $pdo;

    protected static function connectToDB() {
        try {
            self::$pdo = new PDO("mysql:host=localhost;dbname=otakus;charset=utf8", "root", "");
            self::$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        }
        catch(PDOException $e) {
            die("Erreur : " . $e->getMessage());
        }

        return self::$pdo;
    }

}