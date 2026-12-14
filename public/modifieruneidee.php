<?php
session_start();
if (!isset($_SESSION["utilisateur_id"])) {
header("Location: login.php?erreur=connexion_requise");
exit;
}

$titrePage = 'Modifier une idée';
require __DIR__ . '/../src/inclusions/entete.php';
require_once __DIR__ . '/../src/bdd/connexion.php';

$id = (int) ($_GET['id_activite'] ?? 0);
$utilisateur_id = (int) $_SESSION['utilisateur_id'];

$sql = "SELECT * FROM activite WHERE id_activite = :id AND ref_compte = :ref_compte";
$requete = $pdo->prepare($sql);
$requete->execute([
    'id' => $id,
    'ref_compte' => $utilisateur_id
]);
$activite = $requete->fetch(PDO::FETCH_ASSOC);

$sqlCategories = "SELECT * FROM categorie ORDER BY libelle ASC;";
$requeteCategories = $pdo->query($sqlCategories);
$categories = $requeteCategories->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="container py-5">
    <?php if ($activite) { ?>
        <h1>Modifier mon idée</h1>
        <form action="../src/traitement/modifieruneideetraitement.php" method="POST">
            <input type="hidden" name="id_activite" value="<?= (int) $activite['id_activite'] ?>">

            <div class="mb-3">
                <label for="titre" class="form-label">Titre</label>
                <input type="text" class="form-control" id="titre" name="titre" value="<?= htmlspecialchars($activite['titre'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
                <label for="description" class="form-label">Description</label>
                <textarea class="form-control" id="description" name="description" rows="3" required><?= htmlspecialchars($activite['description'], ENT_QUOTES, 'UTF-8') ?></textarea>
            </div>
            <div class="mb-3">
                <label for="date" class="form-label">Date et heure</label>
                <input type="datetime-local" class="form-control" id="date" name="date" value="<?= date('Y-m-d\TH:i', strtotime($activite['date'])) ?>" required>
            </div>
            <div class="mb-3">
                <label for="lieu" class="form-label">Lieu</label>
                <input type="text" class="form-control" id="lieu" name="lieu" value="<?= htmlspecialchars($activite['lieu'], ENT_QUOTES, 'UTF-8') ?>" required>
            </div>
            <div class="mb-3">
                <label for="capacite" class="form-label">Capacité</label>
                <input type="number" class="form-control" id="capacite" name="capacite" value="<?= (int) $activite['capacite'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="ref_categorie" class="form-label">Catégorie</label>
                <select class="form-select" id="ref_categorie" name="ref_categorie" required>
                    <?php foreach ($categories as $categorie) { ?>
                        <option value="<?= (int) $categorie['id_categorie'] ?>" <?php if ($categorie['id_categorie'] == $activite['ref_categorie']) { echo 'selected'; } ?>>
                            <?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php } ?>
                </select>
            </div>
            <button type="submit" class="btn btn-primary">Enregistrer les modifications</button>
            <a href="activites.php" class="btn btn-secondary">Annuler</a>
        </form>
    <?php } else { ?>
        <p>Vous n'avez pas l'autorisation de modifier cette idée ou elle n'existe pas.</p>
        <a href="activites.php">Retour au catalogue</a>
    <?php } ?>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>