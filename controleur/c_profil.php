<?php
/*
 * Description de c_profil.php
 * afficher le profil du conseiller
 * @author navaud, quentin
 * Creation 01/2025
 * Derniere MAJ 13/05/2025
*/
if ( $_SERVER["SCRIPT_FILENAME"] == __FILE__ ){
    $racine="..";
}
include_once "$racine/fonctions/authentification.inc.php";
include_once "$racine/modele/bd.visiteur.inc.php";
include_once "$racine/fonctions/fonctions.inc.php";

$menuGSB = menu();

// appel des fonctions permettant de recuperer les donnees utiles a l'affichage
// vérifie si un visiteur est connecté
if (isLoggedOn()){ //(JJ)

	$message = "";
    $res = getVisiteurByMatricule($_SESSION["IDV"]);
    //récupération des informations du visiteur
    $message = $message ."Nom : ". $res["VIS_NOM"]."<br>";
    $message = $message ."Prenom : ".$res['VIS_PRENOM']."<br>";
    $message = $message ."Adresse : ".$res['VIS_ADRESSE']."<br>";
    $message = $message ."Code Postal : ".$res['VIS_CP']."<br>";
    $message = $message ."Ville : ".$res['VIS_VILLE'];
		
		
	



    // appel du script de vue qui permet de gerer l'affichage des donnees
    $titre = "Mon profil";
    include_once "$racine/vue/entete.html.php";
    include_once "$racine/vue/vueProfil.php";
    include_once "$racine/vue/pied.html.php";
}
else{
    include_once "$racine/controleur/c_connexion.php"; //(JJ)
}

?>