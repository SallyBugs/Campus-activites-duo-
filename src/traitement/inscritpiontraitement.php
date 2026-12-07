<?php
require_once("../bdd/connexion.php") ;

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (isset($_POST["nom"], $_POST["prenom"], $_POST["email"], $_POST["mdp"], $_POST["confirmation"])) {
        $nom = trim($_POST["nom"]);
        $prenom = trim($_POST["prenom"]);
        $email = trim($_POST["email"]);
        $mdp = trim($_POST["mdp"]);
        $confirmation = trim($_POST["confirmation"]);

        if ($nom == "" || $prenom == "" || $email == "" || $mdp == "" || $confirmation == "") {
            echo "Certains champs sont vides";
        } elseif ($mdp !== $confirmation) {
            echo "Les mots de passe ne se correspondent pas";
        } else {
            $hachage = password_hash($mdp, PASSWORD_DEFAULT);
            $sql = "INSERT INTO compte (nom, prenom, email, mdp) VALUES (:nom , :prenom , :email , :mdp)";
            $requete = $pdo->prepare($sql);
            $requete->execute([':nom' => $nom,':prenom' => $prenom, ':email' => $email,':mdp' => $hachage]);

            header("Location: ../../public/login.php") ;
            exit();
        }
    } else {
        echo "Certains champs ne sont pas renseigné";
    }
} else {
    echo "Formulaire non Soumis";
}
