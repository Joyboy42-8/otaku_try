<?php

require "autoloader.php";

class Controller
{
    public static function view($fichier)
    {
        require_once $fichier;
    }

    public static function render($dossier, $fichier, $donnees = [])
    {
        extract($donnees);

        $path = __DIR__ . "/../views/$dossier/$fichier.php";
        if (file_exists($path)) 
        {
            
            include_once $path;
        } 
        else 
        {
            echo "<h1>La vue demandée n'existe pas : $path</h1>";
        }
    }

    public static function redirect($url)
    {
        header("location: $url");
        exit();
    }

    public static function isPost()
    {
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            return true;
        } 
        else {
            return false;
        }
    }

    public static function isGet()
    {
        if ($_SERVER["REQUEST_METHOD"] == "GET") {
            return true;
        } else {
            return false;
        }
    }

    public static function input($key)
    {
        $result = null;
        if (!empty($_POST[$key])) {
            $result = htmlspecialchars($_POST[$key]);
        }
        return $result;
    }

    public static function email($email)
    {
        if (!empty($_POST[$email])) {
            if (filter_var(htmlspecialchars($_POST[$email]), FILTER_VALIDATE_EMAIL)) {
                return htmlspecialchars($_POST[$email]);
            }
        }
    }

    public static function hash($password) {
        return password_hash($password, PASSWORD_DEFAULT);
    }
}
