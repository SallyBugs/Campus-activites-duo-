<?php
session_start();
require_once __DIR__ . '/../bdd/connexion.php';

if (!isset($_SESSION['utilisateur_id'])) {
    header('Location: ../../public/login.php?erreur=connexion_requise');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ../../public/activites.php');
    exit;
}

$idActivite = (int) ($_POST['id_activite'] ?? 0);
$idCompte = (int) $_SESSION['utilisateur_id'];

if ($idActivite <= 0) {
    header('Location: ../../public/activites.php');
    exit;
}

if (isset($_POST['desinscrire'])) {
    $sqlDelete = "DELETE FROM inscription WHERE ref_compte = :compte AND ref_activite = :activite";
    $reqDelete = $pdo->prepare($sqlDelete);
    $reqDelete->execute([
        'compte' => $idCompte,
        'activite' => $idActivite
    ]);

    header('Location: ../../public/rencontre.php?id_activite=' . $idActivite . '&message=desinscrit');
    exit;
}

if (isset($_POST['inscrire'])) {
    $sqlVerif = "SELECT COUNT(*) FROM inscription WHERE ref_compte = :compte AND ref_activite = :activite";
    $reqVerif = $pdo->prepare($sqlVerif);
    $reqVerif->execute([
        'compte' => $idCompte,
        'activite' => $idActivite
    ]);

    if ($reqVerif->fetchColumn() > 0) {
        header('Location: ../../public/rencontre.php?id_activite=' . $idActivite . '&message=deja_inscrit');
        exit;
    }

    $sqlInsert = "INSERT INTO inscription (ref_compte, ref_activite, Date_inscription) VALUES (:compte, :activite, NOW())";
    $reqInsert = $pdo->prepare($sqlInsert);
    $reqInsert->execute([
        'compte' => $idCompte,
        'activite' => $idActivite
    ]);

    header('Location: ../../public/rencontre.php?id_activite=' . $idActivite . '&message=inscrit');
    exit;
}

header('Location: ../../public/activites.php');
exit;