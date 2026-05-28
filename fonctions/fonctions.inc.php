<?php
/*
 * Description de bd.visiteur.inc.php
 * 
 * @author mael
 * Creation 05/2025
 * Derniere MAJ 06/05/2025
*/
//fonction qui permet de saler puis de casher le mot de passe
function securisation_mdp($pmdp){
    $mdp = "L8%k.b4J".$pmdp."ptP92>-P";
    $mdp = hash('sha512', $mdp);
    return $mdp;
}
//fonction qui permet la création du menu latérale gauche
function menu(){
    $menuBanque = array();
    $menuBanque[] = Array("url"=>"./?action=profil","label"=>"Profil du client");
    $menuBanque[] = Array("url"=>"./?action=changementMDP","label"=>"Changez votre mot de passe");
    $menuBanque[] = Array("url"=>"./?action=deconnexion","label"=>"Déconnexion");
    
    return $menuBanque;
}
?>