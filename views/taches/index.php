<?php

session_start();

$_SESSION["user_id"] = $user["id"];
$_SESSION["user_email"] = $user["email"];
$_SESSION["user_pseudo"] = $user["pseudo"];

$title = "OTAKUS_TASKS";
ob_start();

?>

<section class="flex justify-between items-center">
    <h1 class="font-titre text-4xl font-bold">
        Konnichiwa
        <span class="text-primary hover:underline duration-300"><?= $_SESSION["user_pseudo"] ?> !</span>
    </h1>

    <!-- Section de recherches -->
    <form action="index.php?controller=taches&action=search" method="post" class="flex gap-5">
        <input type="search" name="search" placeholder="Rechercher une tache..." class="grow font-cursive border rounded-xl p-2 focus:border focus:border-fourth outline-none">
        <button type="submit" class="bg-fourth font-cursive rounded-xl p-2 cursor-pointer hover:border hover:border-fourth hover:bg-main-bg hover:text-fourth duration-300">Rechercher</button>
    </form>
</section>

<!-- Affiche des messages de succès et d'erreur -->
<?php if(isset($_GET["message"])):?>
    <p class="rounded-2xl text-second-text font-bold p-3 bg-secondary/10" id="message">
        <?= htmlspecialchars($_GET["message"]) ?>
    </p>
<?php endif; ?>

<!-- Affichage des taches -->
<ul class="my-10 flex flex-col gap-5 w-full">
    <?php if ($taches) { ?>
        <?php foreach ($taches as $tache): ?>
            <li class="flex p-5 justify-between items-center">
                <a href="index.php?controller=taches&action=terminer&id=<?= $tache["id"] ?>"><input type="checkbox" name="check"></a>
                <div class="flex gap-5">
                    <p><?= $tache["tache"] ?></p>
                    <p><?= $tache["statut"] ?></p>
                    <p><?= $tache["nom categorie"] ?></p>
                </div>
                <div>
                    <a href="index.php?controller=taches&action=modifier&id=<?= $tache["id"] ?>">
                        <span class="fa-solid fa-pen-to-square"></span>
                    </a>
                    <a href="index.php?controller=taches&action=supprimer&id=<?= $tache["id"] ?>">
                        <span class="fa-solid fa-pen-to-trash"></span>
                    </a>
                </div>
            </li>
        <?php endforeach; ?>
    <?php } else { ?>
        <h2 class="text-second-text text-5xl text-center mt-20 border-second-text p-2.5 rounded-lg font-cursive">Aucune tache ajoutée !</h2>
    <?php } ?>
</ul>

<?php

$content = ob_get_clean();
require "views/base.php";

?>