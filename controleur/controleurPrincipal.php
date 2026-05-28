<?php
/*
 * Description de controleurPrincipal.php
 * 
 * @author Navaud
 * Creation 04/2025
 * Derniere MAJ 12/05/2025
*/

include_once "$racine/fonctions/authentification.inc.php";

// (JJ)
function controleurPrincipal(string $action){
    if(isLoggedOn()){
        //liste des actions possibles
        $lesActions = array();
        $lesActions["defaut"] = "c_connexion.php";
        $lesActions["connexion"] = "c_connexion.php";
        $lesActions["deconnexion"] = "c_deconnexion.php";
        $lesActions["1er_connexion"] = "c_1er_connexion.php";
        $lesActions["profil"] = "c_profil.php";
        $lesActions["changementMDP"] = "c_changementMDP.php";
    
        if (array_key_exists ( $action , $lesActions )){
            $resultat= $lesActions[$action];
        }
        else{
            $resultat= $lesActions["defaut"];
        }
    }else{
        $lesActions = array();
        $lesActions["defaut"] = "c_connexion.php";
        $lesActions["1er_connexion"] = "c_1er_connexion.php";
    
        if (array_key_exists ( $action , $lesActions )){
            $resultat= $lesActions[$action];
        }
        else{
            $resultat= $lesActions["defaut"];
        }
    }

    return $resultat;

}

?>