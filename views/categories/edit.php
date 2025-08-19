<?php

$title = "Otaku modifie une catégorie...";
ob_start();

?>

<form action="index.php?controller=categorie&action=modifier" method="post" class="bg-nav-bg rounded-xl p-5 border mx-auto mt-15 border-primary text-white w-md">
    <div class="my-3">
        <label for="categorie" class="font-bold mb-1 text-lg">Catégorie</label>
        <input type="text" name="categorie" id="categorie" value="<?= $categorie["categorie"] ?>" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full">
    </div>
    <div class="my-3">
        <label for="color" class="font-bold mb-1 text-lg">Couleur de catégorie</label>
        <input type="color" name="color" id="color" value="<?= $categorie["couleur"] ?>" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full">
    </div>

    <button type="submit" class="bg-tertiary text-white rounded-xl p-3 block w-full my-3 hover:bg-secondary cursor-pointer duration-200">Ajouter</button>
</form>

<?php

$content = ob_get_clean();
require "views/base.php";

?>