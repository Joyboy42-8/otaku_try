<?php

$title = "Otaku regarde les catégories...";
ob_start();

?>

<?php if(isset($_GET["message"])):?>
    <p class="rounded-2xl text-second-text font-bold p-3 bg-secondary/10" id="message">
        <?= htmlspecialchars($_GET["message"]) ?>
    </p>
<?php endif; ?>

<table class="table-auto text-center w-full rounded-xl">
    <thead class="bg-secondary/10 font-extrabold hover:bg-secondary hover:text-black duration-300">
        <th class="p-3">Catégorie</th>
        <th class="p-3">Couleur</th>
        <th class="p-3" colspan="2">Actions</th>
    </thead>
    <tbody>
        <?php if($categories) { ?>
            <?php foreach ($categories as $categorie) { ?>
            <tr class="border-y border-second-text">
                <td class="p-3"><?= $categorie["categorie"] ?></td>
                <td class="p-3"><?= $categorie["couleur"] ?></td>
                <td class="p-3"><a href="index.php?controller=categories&action=modifier&id=<?= $categorie["id"] ?>" class="bg-green-300 text-white p-3 rounded-xl"></a></td>
                <td class="p-3"><a href="index.php?controller=categories&action=supprimer&id=<?= $categorie["id"] ?>" class="bg-red-300 text-white p-3 rounded-xl"></a></td>
            </tr>
            <?php } ?>
        <?php } else { ?>
            <tr>
                <p>Aucune catégorie</p>
            </tr>
        <?php } ?>
    </tbody>
</table>

<?php

$content = ob_get_clean();
require "views/base.php";

?>