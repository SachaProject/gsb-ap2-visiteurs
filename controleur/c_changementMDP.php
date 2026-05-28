<?php
/*
 * Description de c_changementMDP.php
 * Page pour changer de mot de passe
 * @author Sacha
 * Creation 04/2024
 * Derniere MAJ 13/05/2025
 */

if ($_SERVER["SCRIPT_FILENAME"] == __FILE__) {
    $racine = "..";
}

// Inclusion des fichiers nécessaires
include_once "$racine/modele/bd.visiteur.inc.php";
include_once "$racine/fonctions/fonctions.inc.php";

// Génération du menu
$menuGSB = menu();

// Initialisation du message d'erreur
$msgErreur = "";

// Traitement du formulaire de changement de mot de passe
if (isset($_POST["ancien_mdp"]) && isset($_POST["nouveau_mdp"]) && isset($_POST["confirmation_nouveau_mdp"])) {
    
    // Vérifie que tous les champs sont remplis
    if (!empty($_POST["ancien_mdp"]) && !empty($_POST["nouveau_mdp"]) && !empty($_POST["confirmation_nouveau_mdp"])) {
        
        // Vérifie la validité de l'ancien mot de passe
        $ancien_mdp_securise = securisation_mdp($_POST["ancien_mdp"]);
        $ancien_MDP_correct = verifierIdentification($_SESSION["IDV"], $ancien_mdp_securise);
        if ($ancien_MDP_correct) {
            
            // Vérifie que le nouveau mot de passe est différent de l'ancien
            if ($_POST["ancien_mdp"] !== $_POST["nouveau_mdp"]) {
                //Regex permettant de vérifier si le mot de passe est robuste
                $formeNouveauMot = preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[-_=+?<#!@$%^&*()]).{12,}$/", $_POST["nouveau_mdp"]);
                if ($formeNouveauMot){
                    // Vérifie que le nouveau mot de passe est bien confirmé
                    if ($_POST["nouveau_mdp"] === $_POST["confirmation_nouveau_mdp"]) {
                        // Mise à jour du mot de passe
                        $nouveau_mdp = securisation_mdp($_POST["nouveau_mdp"]);
                        setMDP($_SESSION["IDV"], $nouveau_mdp);
                    } else {
                        $msgErreur = "Confirmation du nouveau mot de passe et nouveau mot de passe non identique.";
                    }
                } else {
                    $msgErreur = "Veuillez choisir un mot de passe robuste avec au moins 12 caractères et des minuscules, majuscules, chiffres et caractères spéciaux (-_#!@$%^&*() et espace)";
                }

            } else {
                $msgErreur = "Le nouveau mot de passe est identique à l'ancien.";
            }

        } else {
            $msgErreur = "L'ancien mot de passe n'est pas valide.";
        }

    } else {
        $msgErreur = "Veuillez remplir tous les champs.";
    }
}

// Affichage de la page
$titre = "Changer de mot de passe";
include_once "$racine/vue/entete.html.php";
include_once "$racine/vue/vueChangementMDP.php";
include_once "$racine/vue/pied.html.php";
