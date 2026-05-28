<?php

/*
 * Description de c_1er_connexion.php
 *
 * @author mael
 * Creation 5/2025
 * Derniere MAJ 06/05/2025
 * partie controleur du premier changement de mot de passe
 */
if ($_SERVER["SCRIPT_FILENAME"] == __FILE__) {
    $racine = "..";
}



include_once "$racine/modele/bd.visiteur.inc.php";
include_once "$racine/fonctions/fonctions.inc.php";
if (!isset($_SESSION)) {
        session_start();
}




$msgErreur="";
//Test qui vérifie si les champs existent et ont été remplis
if (isset($_POST["matricule"]) && isset($_POST["motDePasse"]) && isset($_POST["nouveauMotDePasse"]) && isset($_POST["confirmation"])) {
    if ($_POST["matricule"] !== ''  && $_POST["motDePasse"] !== '' && $_POST["nouveauMotDePasse"] !== ''  && $_POST["confirmation"] !== ''){
        //Création des variables contenant les valeurs des postes
        $matricule = $_POST["matricule"];
        $motDePasse = $_POST["motDePasse"];
        $nouveauMotDePasse = $_POST["nouveauMotDePasse"];
        $confirmation = $_POST["confirmation"];
        //Regex permettant la vérification des informations (matricule et ancien mot de passe)
        $formeMat = preg_match("/^[a-z][0-9]+$/", $matricule);
        $formeMot = preg_match("/^[0-9]{4}(\-[0-9]{2}){2}$/", $motDePasse);
        //Vérifie si les regex sont respectés
        if ($formeMat && $formeMot){
            //Permet de vérifier si c'est bien la première connexion de l'utilisateur
            $premiereConnection = verificationPremiereConnexion($matricule);
            if ($premiereConnection){
                //Regex permettant de vérifier si le mot de passe est robuste
                $formeNouveauMot = preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[-_=+?<#!@$%^&*()]).{12,}$/", $nouveauMotDePasse);
                if ($formeNouveauMot){
                    //Vérifie si le nouveau mot de passe et la confirmation sont les mêmes
                    if ($nouveauMotDePasse === $confirmation){
                        //Permet d'affecter à la variable $date la partie date du datetime VIS_DATEEMBAUCHE
                        $date = explode(" ", getDateEmbauche($matricule)['VIS_DATEEMBAUCHE']);
                        //Vérifie si la date d'embauche est la même que celle renseignée par le visiteur
                        if ($date[0] === $motDePasse){
                            //Rentre le mot de passe dans la base de données en le sécurisant avec la fonction
                            setMDP($matricule, securisation_mdp($nouveauMotDePasse));
                            header("Location: ./?action=connexion");
                        }else{
                            $msgErreur = "Identifiant ou mot de passe invalide";
                        }
                    }
                    else {
                        $msgErreur = "Le mot de passe et la confirmation ne correspondent pas entre eux";
                    }
                }           
                else {
                    $msgErreur = "Veuillez choisir un mot de passe robuste avec au moins 12 caractères et des minuscules, majuscules, chiffres et caractères spéciaux (-_#!@$%^&*() et espace)";
                }
            }else{
                $msgErreur = "Ce n'est pas votre première connexion";
            }
        }
        else {
            $msgErreur = "Identifiant ou mot de passe invalide";
        }
    }
    else {
        $msgErreur="Renseigner tous les champs";
    }
}



$titre = "Premier mot de passe";
include_once "$racine/vue/vuePremierMotDePasse.php";
?>