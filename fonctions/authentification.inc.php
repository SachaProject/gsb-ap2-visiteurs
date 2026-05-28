<?php
/*
 * Description de authentification.inc.php
 * fonctions gérant la partie authentification du visiteur (utilisateur)
 * @author navaud
 * Creation 04/2025
 * Derniere MAJ 13/05/2025
*/
include_once $racine."/modele/bd.visiteur.inc.php";
// verifie la validité du mot de passe vis à vis de l'adresse mail et
// memoriser qu'on est connecter
function connecter(string $idV, string $mdpV) { //(JJ)
    if (!isset($_SESSION)) {
        session_start();
    }
    //Vérifie si les identifiants sont corrects
    if(verifierIdentification($idV, $mdpV)){
        //Mets en variable session les identifiants
        $_SESSION["IDV"] = $idV;
        $_SESSION["MDPV"] = $mdpV;
    }else{
        //Mets en variable session pour les identifiants du vide, en cas de donnée déjà dans ses variables.
        $_SESSION["IDV"] = "";
        $_SESSION["MDPV"] = "";
    }
}

// deconnecte en supprimant les variables de session
function deconnexion() {
    if (!isset($_SESSION)) {
        session_start();
    }
    unset($_SESSION["IDV"]);
    unset($_SESSION["MDPV"]);
}

// fournit l'adresse mail memorisé en session
function getMailCLoggedOn(){
    if (isLoggedOn()){
        $ret = $_SESSION["mailC"];
    }
    else {
        $ret = "";
    }
    return $ret;
        
}

// vérifie si un utilisateur est connecté et si les infos (id , mdp) sont compatibles 
function isLoggedOn() { //(JJ)
    $ret = false;
    if (!isset($_SESSION)) { //si pas de session alors pas connecter
        session_start();
    }
    if (isset($_SESSION["IDV"])&&isset($_SESSION["MDPV"])) {
        if (verifierIdentification($_SESSION["IDV"],$_SESSION["MDPV"])) {//regarde si le couple est compatible
            $ret = true;
        }
    }
    
    return $ret;
}

?>