<?php
session_start();
if (!isset($_SESSION["utilisateur_id"])) {
header("Location: login.php?erreur=connexion_requise");
exit;
}
$prenom = $_SESSION["prenom"];
echo "Bienvenue " . htmlspecialchars(
$prenom, ENT_QUOTES, "UTF-8"
);

$titrePage = 'Catalogue';
$activites = require __DIR__ . '/../src/donnees/demo.php';
require __DIR__ . '/../src/inclusions/entete.php';
require_once __DIR__ . '/../src/bdd/connexion.php';
$sql = "SELECT * FROM activite WHERE date > CURDATE() ORDER BY date ASC;";
$requete = $pdo->query($sql);
$activites = $requete->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="container py-5">
    <h1>Catalogue des activités</h1>
    <p class="text-secondary">Données de démonstration</p>
    <div class="catalogue row g-3">
        <?php foreach ($activites as $valeur): ?>
            <article class="col-md-6 col-lg-4">
                <div class="card h-100">
                    <div class="card-body">
                        <h2 class="h5"> <a href="rencontre.php?id_activite=<?= (int) $valeur['id_activite'] ?>"> <?= ($valeur['titre']) ?></a></h2>
                        <p><?= ($valeur['description']) ?></p>
                        <p class="mb-0"><strong><?= date('d/m/Y à H\hi', strtotime($valeur['date'])) ?></strong></p>
                        <p class="mb-0"><?= ($valeur['lieu']) ?> · <?= (int) $valeur['capacite'] ?> places</p>
                    </div>
                </div>
            </article>
        <?php endforeach; ?>
    </div>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>
