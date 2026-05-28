<?php
/*
 * Description de bd.visiteur.inc.php
 * propose les fonctions d'accés à la base de données (partie visiteur)
 * @author Sacha, Mael, JeanJustin, Quentin
 * Creation 04/2025
 * Derniere MAJ 13/05/2025
*/

include_once "bd.inc.php";

// (Sacha et mael) Modifie le mot de passe du visiteur
function setMDP(string $matricule, string $mdpHash){
    try {
        $cnx = connexionPDO();
	    $sql = "UPDATE VISITEUR SET VIS_MDP = :mdpHash WHERE VIS_MATRICULE = :matricule";
        $req = $cnx->prepare($sql);
        $req->bindValue(':matricule', $matricule, PDO::PARAM_STR);
        $req->bindValue(':mdpHash', $mdpHash, PDO::PARAM_STR);
        $result = $req->execute();
    } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
    return $result;
}

// (Mael) recupère la date d'embauche a partir du matricule
function getDateEmbauche(string $idVisiteur){
    $resultat = array();

    try {
        // connexion à la BDD
        $cnx = connexionPDO();
        $sql="SELECT VIS_DATEEMBAUCHE FROM VISITEUR where :idVisiteur = VIS_MATRICULE";
        // prépare la requete
        $req = $cnx->prepare($sql);
        $req->bindValue(':idVisiteur', $idVisiteur, PDO::PARAM_STR);
        $req->execute();
        $resultat = $req->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
    return $resultat;
}

//Vérifier si l'identifiant et le mot de passe sont associés (JJ)
function verifierIdentification(string $id, string $mdp) :bool { 
    //var_dump($mdp);
    //var_dump($mdp_hacher);
    try{
        $sql = "SELECT COUNT(`VIS_MATRICULE`) FROM `VISITEUR` WHERE VIS_MATRICULE = :id and VIS_MDP = :mdp";
        $cnx = connexionPDO();
        $req = $cnx->prepare($sql);
        $req->bindValue(':id', $id, PDO::PARAM_STR);
        $req->bindValue(':mdp', $mdp, PDO::PARAM_STR);
        $resultreg = $req->execute();
        $resultat = $req->fetch(PDO::FETCH_COLUMN); //retourne la valeur de la 1er ligne
       } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
    // Es-ce que c'est bon ?
    if($resultat === "1"){ //S'ils sont associés, il renvoie 1
        $result = true;
    }else{
        $result = false;
    }
    return $result;
}

//(quentin)permet de récupérer le visiteur via le matricule 
function getVisiteurByMatricule(string $matricule) {
    $resultat = array();
    try {
        // connexion à la BDD
        $cnx = connexionPDO();
        $sql="select VIS_NOM,VIS_PRENOM,VIS_ADRESSE,VIS_CP,VIS_VILLE from VISITEUR where VIS_MATRICULE = :matricule";
        $req = $cnx->prepare($sql);
        $req->bindValue(':matricule',$matricule,PDO::PARAM_STR);
        $req->execute();
        $resultat= $req->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
    return $resultat;
}
//Cette fonction permet de vérifier si un utilisateur a déjà un mot de passe
function verificationPremiereConnexion($matricule){
    try {
        // connexion à la BDD
        $cnx = connexionPDO();
        $sql="select VIS_MDP from VISITEUR where VIS_MATRICULE = :matricule";
        $req = $cnx->prepare($sql);
        $req->bindValue(':matricule',$matricule,PDO::PARAM_STR);
        $req->execute();
        $resultat= $req->fetch(PDO::FETCH_ASSOC);
        if ($resultat['VIS_MDP'] === Null){
            return True;
        }
        else {
            return false;
        }
    } catch (PDOException $e) {
        print "Erreur !: " . $e->getMessage();
        die();
    }
}
?>