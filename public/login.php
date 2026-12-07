<?php
session_start();
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Formulaire de connexion</title>
</head>
<body>
<?php
if (isset($_GET["erreur"]) && $_GET["erreur"] === "connexion_requise") {
    echo "Vous devez être connecté pour accéder à cette page.";
}
if (isset($_GET["erreur"]) && $_GET["erreur"] === "identifiants") {
    echo "Email ou mot de passe incorrect.";
}
?>
<form action="../src/traitement/login_traitement.php" method="post">
    <label for="email">Email : </label>
    <input type="email" id="email" name="email" required>
    <label for="mot_de_passe">Mot de passe : </label>
    <input type="password" id="mot_de_passe" name="mot_de_passe" required>
    <button type="submit">Se connecter</button>
</form>
<a href="inscription.php">Créer un compte</a>
</body>
</html>