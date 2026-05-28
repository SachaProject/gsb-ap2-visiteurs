<!--
 * Description de vueConnexion.php
 *
 * @author Jean-Justin
 * Creation 05/2025
 * Derniere MAJ 13/05/2025
 -->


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
    <h2>Identifiez vous</h2>
    <!-- Affichage du message derreur PHP -->
    <?php if (isset($message_erreur)) echo "<div class='erreur'>$message_erreur</div>"; ?>
    <form action="./?action=connexion" method="POST">
      <p>Identifiant</p>
      <input type="text" name="idV" placeholder="Identifiant" /><br />
      
      <p>Mot de passe</p>
      <input type="password" name="mdpV" placeholder="Mot de passe" /><br />
      
      <input type="submit" value="Connecter" />
    </form>
    <div class="link">
      <a href="./?action=1er_connexion">Première connexion</a>
    </div>
  </div>

</body>
</html>
