<?php
require_once __DIR__ . '/../src/bdd/connexion.php';
$id = (int) ($_GET['id_activite'] ?? 0);

$requete = $pdo->query("SELECT * FROM activite WHERE id_activite = $id");
$activite = $requete->fetch();

if ($activite) {
    echo "Ok mais j'y travaille encore" ;
} else {
    echo "Ta Mentit il existe pas cet ID" ;
}