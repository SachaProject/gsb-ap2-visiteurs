<?php
/*
 * Description de index.php
 * fichier demarrage de l'application
 * @author joel
 * Creation 01/2024
 * Derniere MAJ 05/01/2024
*/
include_once "getRacine.php";
include_once "$racine/controleur/controleurPrincipal.php";
include_once "$racine/fonctions/authentification.inc.php"; // pour pouvoir utiliser isLoggedOn()



if (isset($_GET["action"])){
    $action = $_GET["action"];
}
else{
    
    $action = "defaut";
}

$fichier = controleurPrincipal($action);
include_once "$racine/controleur/$fichier";


?>
     