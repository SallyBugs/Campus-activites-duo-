<?php
session_start();
require_once "../bdd/connexion.php";
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: ../../public/login.php");
    exit;
}
if (!isset($_POST["email"], $_POST["mot_de_passe"])
    || !is_string($_POST["email"])
    || !is_string($_POST["mot_de_passe"])) {
    header("Location: ../../public/login.php?erreur=identifiants");
    exit;
}
$email = trim($_POST["email"]);
$motDePasse = $_POST["mot_de_passe"];
$sql = "SELECT id_compte, prenom, mdp FROM compte 
WHERE email = :email";
$requete = $pdo->prepare($sql);
$requete->execute(["email" => $email]);
$utilisateur = $requete->fetch(PDO::FETCH_ASSOC);
if ($utilisateur === false) {
    header("Location: ../../public/login.php?erreur=identifiants");
    exit;
}
if (!password_verify($motDePasse, $utilisateur["mdp"])) {
    header("Location: ../../public/login.php?erreur=identifiants");
    exit;
}
session_regenerate_id(true);
$_SESSION["utilisateur_id"] = $utilisateur["id_compte"];
$_SESSION["prenom"] = $utilisateur["prenom"];
header("Location: ../../public/index.php", true, 303);
exit;



