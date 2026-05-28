<?php
/*
 * Description de c_deconnexion.php
 *
 * @author quentin
 * Creation 05/2025
 * Derniere MAJ 06/05/2025
*/
if ( $_SERVER["SCRIPT_FILENAME"] == __FILE__ ){
    $racine="..";
}
include_once "$racine/fonctions/authentification.inc.php";

// traitement si necessaire des donnees recuperees
deconnexion();

                

// appel du script de vue qui permet de gerer l'affichage des donnees
$titre = "authentification";
include_once "$racine/vue/vueConnexion.php";


?>