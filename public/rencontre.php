<?php
session_start();
if (!isset($_SESSION["utilisateur_id"])) {
    header("Location: login.php?erreur=connexion_requise");
    exit;
}

$titrePage = 'Détail de l\'activité';
require __DIR__ . '/../src/inclusions/entete.php';
require_once __DIR__ . '/../src/bdd/connexion.php';

$id = (int) ($_GET['id_activite'] ?? 0);

$sql = "SELECT activite.*, categorie.libelle FROM activite, categorie WHERE activite.ref_categorie = categorie.id_categorie AND activite.id_activite = :id";
$requete = $pdo->prepare($sql);
$requete->execute(['id' => $id]);
$activite = $requete->fetch(PDO::FETCH_ASSOC);

$estInscrit = false;

if ($activite) {
    $sqlVerif = "SELECT COUNT(*) FROM inscription WHERE ref_activite = :id AND ref_compte = :compte";
    $reqVerif = $pdo->prepare($sqlVerif);
    $reqVerif->execute([
        'id' => $id,
        'compte' => $_SESSION['utilisateur_id']
    ]);
    if ($reqVerif->fetchColumn() > 0) {
        $estInscrit = true;
    }
}
?>
<main class="container py-5">
    <?php if ($activite) { ?>
        <a href="activites.php">Retour au catalogue</a><br><br>

        <?php if (isset($_GET['message']) && $_GET['message'] == 'deja_inscrit') { ?>
            <div class="alert alert-warning">Tu es déjà inscrit à cette activité.</div>
        <?php } ?>

        <?php if (isset($_GET['message']) && $_GET['message'] == 'inscrit') { ?>
            <div class="alert alert-success">Ton inscription est confirmée !</div>
        <?php } ?>

        <?php if (isset($_GET['message']) && $_GET['message'] == 'desinscrit') { ?>
            <div class="alert alert-info">Tu as bien été désinscrit de cette activité.</div>
        <?php } ?>

        <div class="card">
            <div class="card-body">
                <span class="badge bg-secondary mb-2"><?= htmlspecialchars($activite['libelle'], ENT_QUOTES, 'UTF-8') ?></span>
                <h1><?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?></h1>
                <p><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="mb-1"><strong>Date :</strong> <?= date('d/m/Y à H\hi', strtotime($activite['date'])) ?></p>
                <p class="mb-1"><strong>Lieu :</strong> <?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?></p>
                <p class="mb-3"><strong>Capacité :</strong> <?= (int) $activite['capacite'] ?> places</p>

                <?php if ($estInscrit) { ?>
                    <form action="../src/traitement/afficherideetraitement.php" method="POST">
                        <input type="hidden" name="id_activite" value="<?= (int) $activite['id_activite'] ?>">
                        <button type="submit" name="desinscrire" class="btn btn-danger">Se désinscrire</button>
                    </form>
                <?php } else { ?>
                    <form action="../src/traitement/afficherideetraitement.php" method="POST">
                        <input type="hidden" name="id_activite" value="<?= (int) $activite['id_activite'] ?>">
                        <button type="submit" name="inscrire" class="btn btn-primary">S'inscrire à cette activité</button>
                    </form>
                <?php } ?>
            </div>
        </div>
    <?php } else { ?>
        <p>Activité non trouvée</p>
        <a href="activites.php">Retour au catalogue</a>
    <?php } ?>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>