<?php
session_start();
if (!isset($_SESSION["utilisateur_id"])) {
header("Location: login.php?erreur=connexion_requise");
exit;
}

require_once("../bdd/connexion.php") ;

if (isset($_POST['titre'])) {
    $titre = $_POST['titre'];
    $description = $_POST['description'];
    $date = $_POST['date'];
    $lieu = $_POST['lieu'];
    $capacite = (int) $_POST['capacite'];
    $ref_categorie = (int) $_POST['ref_categorie'];
    $ref_etat = 1;
    $utilisateur_id = (int) $_SESSION['utilisateur_id'];

    $sql = "INSERT INTO activite (titre, description, date, lieu, capacite, ref_categorie, ref_etat, ref_compte) VALUES (:titre, :description, :date, :lieu, :capacite, :ref_categorie, :ref_etat, :ref_compte)";
    $requete = $pdo->prepare($sql);
    $requete->execute([
        'titre' => $titre,
        'description' => $description,
        'date' => $date,
        'lieu' => $lieu,
        'capacite' => $capacite,
        'ref_categorie' => $ref_categorie,
        'ref_etat' => $ref_etat,
        'ref_compte' => $utilisateur_id
    ]);
}

header("Location: ../../public/index.php");
exit;