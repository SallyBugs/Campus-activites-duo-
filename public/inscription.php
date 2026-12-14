<?php 
$titrePage = 'Modifier une idée';
require __DIR__ . '/../src/inclusions/entete.php';
require_once __DIR__ . '/../src/bdd/connexion.php';

?>


<main class="container py-5">
    
    <h1 class="mb-4">Inscription</h1>

    <form action="../src/traitement/inscritpiontraitement.php" method="post">
        <div class="mb-3">
            <label for="nom" class="form-label">Nom :</label>
            <input type="text" class="form-control" name="nom" id="nom" required>
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom :</label>
            <input type="text" class="form-control" name="prenom" id="prenom" required>
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email :</label>
            <input type="email" class="form-control" name="email" id="email" required>
        </div>

        <div class="mb-3">
            <label for="mdp" class="form-label">Mot de passe :</label>
            <input type="password" class="form-control" name="mdp" id="mdp" required>
        </div>

        <div class="mb-3">
            <label for="confirmation" class="form-label">Confirmation mot de passe :</label>
            <input type="password" class="form-control" name="confirmation" id="confirmation" required>
        </div>

        <button type="submit" class="btn btn-primary">Envoyer</button>

        <p class="mt-3">Vous avez déjà un compte ? Connectez-vous ici : <a href="login.php">Connexion</a></p>
    </form>
</main>