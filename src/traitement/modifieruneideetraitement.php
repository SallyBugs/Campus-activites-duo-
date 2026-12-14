<?php
session_start();
if (!isset($_SESSION["utilisateur_id"])) {
header("Location: ../../public/login.php?erreur=connexion_requise");
exit;
}

require_once __DIR__ . '/../bdd/connexion.php';

if (isset($_POST['id_activite']) && isset($_POST['titre'])) {
    $id = (int) $_POST['id_activite'];
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $lieu = $_POST['lieu'];
    $capacite = (int) $_POST['capacite'];
    $ref_categorie = (int) $_POST['ref_categorie'];
    $utilisateur_id = (int) $_SESSION['utilisateur_id'];

    $sql = "UPDATE activite SET titre = :titre, description = :description, date = :date, lieu = :lieu, capacite = :capacite, ref_categorie = :ref_categorie WHERE id_activite = :id AND ref_compte = :ref_compte";
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'titre' => $titre,
        'description' => $description,
        'date' => $date,
        'lieu' => $lieu,
        'capacite' => $capacite,
        'ref_categorie' => $ref_categorie,
        'id' => $id,
        'ref_compte' => $utilisateur_id
    ]);
}

header("Location: ../../public/activites.php");
exit;