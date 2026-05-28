<?php
/*
 * Description de vuePremierMotDePasse.php
 *
 * @author mael
 * Creation 05/2025
 * Derniere MAJ 13/05/2025"
 */
if ( $_SERVER["SCRIPT_FILENAME"] == __FILE__ ){
    $racine="..";
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <style type="text/css">
    @import url("css/connexion.css");
  </style>
  <title>Connexion GSB</title>
</head>
<body>

  <div class="logo">
    <img src="images/logo.jpg" alt="Logo GSB" />
    <!-- Remplace "gsb_logo.png" par le vrai nom de ton fichier image -->
  </div>

  <div class="box">
    <h2>Nouveau mot de passe :</h2>
  <span id="alerte" class='erreur'>
    <?php if (isset($msgErreur)){
            echo $msgErreur."</br></br>";
    }?>
  </span>

<form  method="POST">
    <label>Matricule :</label><input type="text" name="matricule" size="30" placeholder="Matricule"/><br ><br >
    <label>Mot de passe :</label><input type="password" name="motDePasse" size="30" placeholder="Ancien mot de passe"/><br ><br >
    <label>Nouveau mot de passe :</label><input type="password" name="nouveauMotDePasse" size="30" placeholder="Nouveau mot de passe"/><br ><br>
    <label>Confirmée le mot de passe :</label><input type="password" name="confirmation" size="30" placeholder="Confirmation"/><br ><br >
    <br /><input type="submit" value="Créer" name="Valider"/>
</form>

</body>
</html>