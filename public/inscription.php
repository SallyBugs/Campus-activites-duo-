<form action="../src/traitement/inscritpiontraitement.php" method="post">

<label for = nom >Nom :</label>
<input type="text" name="nom" id="nom">

<label for="prenom">Prenom :</label>
<input type="text" name="prenom" id="prenom">

<label for="email">Email :</label>
<input type="email" name="email" id="email">

<label for="mdp">Mot de Passe :</label>
<input type="password" name="mdp" id="mdp">

<label for="confirmation">Confirmation mot de passe :</label>
<input type="password" name="confirmation" id="confirmation">

<button type="submit"> Envoyer </button>

<p> Vous avez déja un compte ? Connectez vous ici :  <a href="login.php"> Connexion </a> 
</form>