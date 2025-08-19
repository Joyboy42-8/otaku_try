<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Otaku S'inscrit...</title>
    <link rel="stylesheet" href="output.css">
</head>

<body class="flex justify-center items-center h-screen bg-bg">

    <form action="index.php?controller=users&action=inscrire" method="post" class="bg-nav-bg rounded-xl p-5 border border-primary text-white w-md">
        <?php if (isset($_GET["error"]) && !empty($_GET["message"])) { ?>
            <p class="bg-red-400 p-3 rounded-xl my-3 text-center text-white font-bold">
                <?= $_GET["message"] ?>
            </p>
        <?php } ?>


        <h1 class="text-tertiary text-4xl text-center font-bold">Welcome <span class="fa-solid fa-smile"></span></h1>

        <div class="my-3">
            <label for="pseudo" class="font-bold mb-1 text-lg">Pseudo</label>
            <input type="text" name="pseudo" id="pseudo" placeholder="Ex: Luffy" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full" required>
        </div>
        <div class="my-3">
            <label for="email" class="font-bold mb-1 text-lg">Email</label>
            <input type="email" name="email" id="email" placeholder="Ex: naruto@example.com" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full" required>
        </div>
        <div class="my-3">
            <label for="password" class="font-bold mb-1 text-lg">Mot de passe</label>
            <input type="password" name="password" id="password" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full" required>
        </div>
        <div class="my-3">
            <label for="confirm" class="font-bold mb-1 text-lg">Confirmer Mot de passe</label>
            <input type="password" name="confirm" id="confirm" class="bg-bg block rounded-xl p-2 border border-secondary outline-none font-titre w-full" required>
        </div>
        <button type="submit" class="bg-tertiary text-white rounded-xl p-3 block w-full my-3 hover:bg-secondary cursor-pointer duration-200">S'inscrire</button>

        <p class="text-center">
            Vous avez déja un compte ? <a href="index.php?controller=users&action=connexion" class="text-primary hover:underline">Se Connecter</a>
        </p>

    </form>

    <script src="https://kit.fontawesome.com/7880d5522c.js" crossorigin="anonymous"></script>
</body>

</html>