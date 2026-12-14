<?php
session_start();
if (!isset($_SESSION["utilisateur_id"])) {
header("Location: login.php?erreur=connexion_requise");
exit;
}

$titrePage = 'Ajouter une idée';
require __DIR__ . '/../src/inclusions/entete.php';
require_once __DIR__ . '/../src/bdd/connexion.php';

$sqlCategories = "SELECT * FROM categorie ORDER BY libelle ASC;";
$requeteCategories = $pdo->query($sqlCategories);
$categories = $requeteCategories->fetchAll(PDO::FETCH_ASSOC);
?>
<main class="container py-5">
    <h1>Ajouter une idée</h1>
    <form action="../src/traitement/ajouterideetraitement.php" method="POST">
        <div class="mb-3">
            <label for="titre" class="form-label">Titre</label>
            <input type="text" class="form-control" id="titre" name="titre" required>
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea class="form-control" id="description" name="description" rows="3" required></textarea>
        </div>
        <div class="mb-3">
            <label for="date" class="form-label">Date et heure</label>
            <input type="datetime-local" class="form-control" id="date" name="date" required>
        </div>
        <div class="mb-3">
            <label for="lieu" class="form-label">Lieu</label>
            <input type="text" class="form-control" id="lieu" name="lieu" required>
        </div>
        <div class="mb-3">
            <label for="capacite" class="form-label">Capacité</label>
            <input type="number" class="form-control" id="capacite" name="capacite" required>
        </div>
        <div class="mb-3">
            <label for="ref_categorie" class="form-label">Catégorie</label>
            <select class="form-select" id="ref_categorie" name="ref_categorie" required>
                <?php foreach ($categories as $categorie): ?>
                    <option value="<?= (int) $categorie['id_categorie'] ?>"><?= htmlspecialchars($categorie['libelle'], ENT_QUOTES, 'UTF-8') ?></option>
                <?php endforeach; ?>
            </select>
        </div>
        <button type="submit" class="btn btn-primary">Ajouter</button>
    </form>
</main>
<?php require __DIR__ . '/../src/inclusions/pied.php'; ?>