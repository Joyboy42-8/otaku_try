<?php

session_start();

?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title> <?= $title ?> </title>
    <link rel="stylesheet" href="output.css?v=<?= time() ?>">
</head>

<body class="flex flex-col w-full h-screen text-text-color font-texte overflow-hidden">

    <header class="flex justify-between items-center px-10 py-5 w-full bg-bg">
        <h1 class="text-tertiary font-titre text-4xl hover:opacity-80 duration-300">OTAKUS<span class="text-primary">TASKS</span></h1>
        <nav class="flex items-center gap-5">
            <a href="index.php?controller=categories&action=index" class="bg-secondary size-10 rounded-full flex justify-center items-center cursor-pointer hover:scale-110 duration-300" title="Afficher tous les catégories">
                <span class="fa-solid fa-layer"></span>
            </a>
            <a href="index.php?controller=taches&action=index" class="bg-secondary size-10 rounded-full flex justify-center items-center cursor-pointer hover:scale-110 duration-300" title="Afficher tous les taches">
                <span class="fa-solid fa-home"></span>
            </a>
            <a href="index.php?controller=taches&action=add" class="bg-secondary size-10 rounded-full flex justify-center items-center cursor-pointer hover:scale-110 duration-300" title="Ajouter une tache">
                <span class="fa-solid fa-plus"></span>
            </a>
            <a href="index.php?controller=categories&action=add" class="bg-secondary size-10 rounded-full flex justify-center items-center cursor-pointer hover:scale-110 duration-300" title="Ajouter une catégorie">
                <span class="fa-solid fa-layer"></span>
            </a>
            <a href="index.php?controller=users&action=compte" class="bg-secondary size-10 rounded-full flex justify-center items-center cursor-pointer hover:scale-110 duration-300" title="Compte">
                <span class="fa-solid fa-user"></span>
            </a>
            <a href="index.php?controller=users&action=deconnexion" class="bg-secondary size-10 rounded-full flex justify-center items-center cursor-pointer hover:scale-110 duration-300" title="Déconnexion">
                <span class="fa-solid fa-door"></span>
            </a>
        </nav>
    </header>


    <main class="flex w-full h-screen grow bg-main-bg text-white font-texte">

        <nav class="overflow-y-auto bg-nav-bg w-1/4 flex flex-col items-stretch text-center justify-stretch gap-8 p-7 font-texte">
            <h2 class="text-2xl font-titre"><?= $_SESSION["user_pseudo"] ?></h2>

            <ul class="flex flex-col justify-center items-center gap-5">
                <p class="text-second-text font-cursive self-start text-xs">STATUT</p>
                <li class="w-full bg-secondary/10 rounded-xl hover:bg-primary hover:font-bold duration-300"><a href="index.php?controller=taches&action=todo" class="p-2.5 cursor-pointer block">A Faire</a></li>
                <li class="w-full bg-secondary/10 rounded-xl hover:bg-primary hover:font-bold duration-300"><a href="index.php?controller=taches&action=pending" class="p-2.5 cursor-pointer block">En Cours</a></li>
                <li class="w-full bg-secondary/10 rounded-xl hover:bg-primary hover:font-bold duration-300"><a href="index.php?controller=taches&action=done" class="p-2.5 cursor-pointer block">Terminés</a></li>
            </ul>

            <ul class="flex flex-col justify-center items-center gap-5">
                <p class="text-second-text font-cursive self-start text-xs">CATÉGORIES</p>
                <?php if ($categories) { ?>
                    <?php foreach ($categories as $categorie): ?>
                        <li class="w-full bg-secondary/10 rounded-xl hover:bg-primary hover:font-bold duration-300">
                            <a href="index.php?controller=categories&action=<?= $categorie["categorie"] ?>">
                                <?= $categorie["categorie"] ?>bla
                            </a>
                        </li>
                    <?php endforeach; ?>
                <?php } else { ?>
                    <p class="text-second-text font-cursive border border-second-text p-2.5 rounded-lg">Aucune catégorie</p>
                <?php } ?>
            </ul>
        </nav>

        <section class="p-8 w-full overflow-y-auto">
            <?= $content ?>
        </section>

    </main>

    <script>
        let message = document.getElementById("message");
        function hide() {
            message.style.display = "none";
        }
        setTimeout(hide, 2000);
    </script>
</body>

</html>