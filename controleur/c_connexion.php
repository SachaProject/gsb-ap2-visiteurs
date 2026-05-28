<?php

/*
 * Description de c_connexion_id.php
 * Page pour l'idantifiant pour la connexion
 * @author Navaud
 * Creation 04/2024
 * Derniere MAJ 13/05/2025
 */
if ($_SERVER["SCRIPT_FILENAME"] == __FILE__) {
    $racine = "..";
}
include_once "$racine/fonctions/authentification.inc.php";
include_once "$racine/modele/bd.visiteur.inc.php";
include_once "$racine/fonctions/fonctions.inc.php";

// creation du menu 
$menuBanque = array();
$menuBanque[] = Array("url" => "./?action=connexion", "label" => "Connexion");
$cnx = isLoggedOn();
if($cnx){ 
    include_once "c_profil.php";
}else{ //si on est pas connecter alors :
    // recuperation des donnees POST
    if (isset($_POST["idV"]) && isset($_POST["mdpV"])) { //si un formulaire a etais envoyer
        $mdp_secu = securisation_mdp($_POST["mdpV"]); // Salle et hache le mdp
        connecter($_POST["idV"], $mdp_secu); //procédure pour se connecter
        //var_dump($mdp_secu);
        $cnx = isLoggedOn(); //Regarde si on est connecter
        if(!$cnx){
            $message_erreur = "Identifiant ou mot de passe incorrect. Veuillez vérifier vos informations de connexion et réessayer.";
        }
    }

    if($cnx){ //si connecter
        include_once "c_profil.php";
        $_SESSION["IDV"] = $_POST["idV"];
    }else{ //sinnon
        // appel du script de vue 
        $titre = "authentification";
        include_once "$racine/vue/vueConnexion.php";
    }
}
?>