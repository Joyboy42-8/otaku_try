<?php

$title = "OTAKUS_TASKS";
ob_start();

?>

<form action="index.php?controller=taches&action=modifier" method="post">
    <div>
        <label for="tache">Tache</label>
        <input type="text" name="tache" id="tache" value="<?= $tache["tache"] ?>">
    </div>
    <div>
        <label for="statut">Statut</label>
        <select name="statut" id="statut" value="<?= $tache["statut"] ?>">
            <option value="todo">A Faire</option>
            <option value="pending">En Cours</option>
            <option value="done">Terminés</option>
        </select>
    </div>
    <div>
        <label for="categorie">Categorie</label>
        <select name="categorie" id="categorie">
            <?php foreach ($categories as $categorie): ?>
                <option value="<?= $categorie["id"] ?>"> <?= $categorie["categorie"] ?> </option>
            <?php endforeach; ?>
        </select>
    </div>
    <button type="submit">Modifier</button>
</form>

<?php

$content = ob_get_clean();
require "../base.php";

?>