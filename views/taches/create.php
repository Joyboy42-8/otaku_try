<?php

$title = "Otaku crée une tache...";
ob_start();

?>

<form action="index.php?controller=taches&action=ajouter" method="post" class="bg-nav-bg rounded-xl p-5 border mx-auto mt-15 border-primary text-white w-md">
    <div class="my-3">
        <label for="tache" class="font-bold mb-1 text-lg">Tache</label>
        <input type="text" name="tache" id="tache" value="" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full">
    </div>
    <div class="my-3">
        <label for="statut" class="font-bold mb-1 text-lg">Statut</label>
        <select name="statut" id="statut" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full">
            <option value="todo">A Faire</option>
            <option value="pending">En Cours</option>
            <option value="done">Terminés</option>
        </select>
    </div>
    <div class="my-3">
        <label for="categorie" class="font-bold mb-1 text-lg">Categorie</label>
        <select name="categorie" id="categorie" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full">
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= $categorie["id"] ?>"> <?= $categorie["categorie"] ?> </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit" class="bg-tertiary text-white rounded-xl p-3 block w-full my-3 hover:bg-secondary cursor-pointer duration-200">Ajouter</button>
</form>


<?php

$content = ob_get_clean();
require "views/base.php";

?>