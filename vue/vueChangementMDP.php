
<!--
 * Description de vueChangementMDP.php
 *
 * @author Sacha
 * Creation 06/05/2025
 * Derniere MAJ 13/05/2025
 -->

<style>
    input[type="password"] {
      padding: 8px;
      margin-bottom: 15px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }

    input[type="submit"] {
      width: 35%;
      padding: 10px;
      background-color: #507EB9;
      color: white;
      border: none;
      border-radius: 4px;
      font-size: 16px;
      cursor: pointer;
    }

    input[type="submit"]:hover {
      background-color: #436A9C;
    }

    .erreur {
      color: red;
      font-size: 25px;
      margin-bottom: 10px;
      text-align: center;
    }
</style>
<br></br>
<h1>Changez votre mot de passe</h1>
<center>
<span class="erreur">
    <?php if (isset($msgErreur)){
        echo $msgErreur;
    }?>
</span>
<br></br>
<form action="./?action=changementMDP" method="POST">
    <label for="ancien_mdp">Mot de passe actuel:</label><br>
    <input type="password" id="ancien_mdp" name="ancien_mdp">
    <br></br>
    <label for="nouveau_mdp">Nouveau mot de passe:</label><br>
    <input type="password" id="nouveau_mdp" name="nouveau_mdp">
    <br>
    <label for="confirmation_nouveau_mdp">Confirmation nouveau mot de passe:</label><br>
    <input type="password" id="confirmation_nouveau_mdp" name="confirmation_nouveau_mdp">
    <br></br>
    <input type="submit" value="Valider">
</form>
</center>