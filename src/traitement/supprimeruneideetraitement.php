<?php
session_start();
if (!isset($_SESSION["utilisateur_id"])) {
header("Location: ../../public/login.php?erreur=connexion_requise");
exit;
}

require_once __DIR__ . '/../bdd/connexion.php';

if (isset($_POST['id_activite'])) {
    $id = (int) $_POST['id_activite'];
    $utilisateur_id = (int) $_SESSION['utilisateur_id'];

    $sqlVerif = "SELECT * FROM activite WHERE id_activite = :id AND ref_compte = :ref_compte";
    $requeteVerif = $pdo->prepare($sqlVerif);
    $requeteVerif->execute([
        'id' => $id,
        'ref_compte' => $utilisateur_id
    ]);

    if ($requeteVerif->fetch()) {
        $sqlInscriptions = "DELETE FROM inscription WHERE ref_activite = :id";
        $requeteInscriptions = $pdo->prepare($sqlInscriptions);
        $requeteInscriptions->execute(['id' => $id]);

        $sqlDelete = "DELETE FROM activite WHERE id_activite = :id AND ref_compte = :ref_compte";
        $requeteDelete = $pdo->prepare($sqlDelete);
        $requeteDelete->execute([
            'id' => $id,
            'ref_compte' => $utilisateur_id
        ]);
    }
}

header("Location: ../../public/activites.php");
exit;