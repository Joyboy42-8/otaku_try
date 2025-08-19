<?php

require "autoloader.php";
UtilisateurController::partir();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>...Otaku Se Déconnecte</title>
    <link rel="stylesheet" href="output.css">
</head>

<body class="flex justify-center items-center h-screen bg-main-bg">

    <main class="bg-nav-bg rounded-xl p-5 border border-primary text-white w-md text-center flex flex-col justify-center items-center gap-5">
        <span class="fa-solid fa-cry text-8xl"></span>
        <h1 class="text-5xl font-thin text-tertiary">Sayonara !</h1>
        <p class="text-second-text">
            Merci d'avoir utilisé Otakus Tasks.
        </p>
        <p class="text-second-text">A Bientot 🖐</p>
    </main>

    <script src="https://kit.fontawesome.com/7880d5522c.js" crossorigin="anonymous"></script>
</body>

</html>