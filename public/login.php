<?php
session_start();
$titrePage = 'Connexion';

require __DIR__ . '/../src/inclusions/entete.php';
?>
<main class="container py-5">
    <h1 class="mb-4">Connexion</h1>

    <?php if (isset($_GET['erreur']) && $_GET['erreur'] == 'connexion_requise') { ?>
        <div class="alert alert-warning">Veuillez vous connecter pour accéder à cette page.</div>
    <?php } ?>

    <?php if (isset($_GET['erreur']) && $_GET['erreur'] == 'identifiants') { ?>
        <div class="alert alert-danger">Email ou mot de passe incorrect.</div>
    <?php } ?>

    <form action="../src/traitement/login_traitement.php" method="post">
        <div class="mb-3">
            <label for="email" class="form-label">Email :</label>
            <input type="email" class="form-control" name="email" id="email" required>
        </div>

        <div class="mb-3">
            <label for="mot_de_passe" class="form-label">Mot de passe :</label>
            <input type="password" class="form-control" name="mot_de_passe" id="mot_de_passe" required>
        </div>

        <button type="submit" class="btn btn-primary">Se connecter</button>

        <p class="mt-3">Vous n'avez pas encore de compte ? Inscrivez-vous ici : <a href="inscription.php">Inscription</a></p>
    </form>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>