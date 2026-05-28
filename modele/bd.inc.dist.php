<?php
/*
 * Description de bd.inc.php
 * Fonction de connexion à la base de données.
 *
 * Renommer ce fichier en bd.inc.php et remplir les valeurs reelles.
 * bd.inc.php est gitignore et ne sera jamais commit.
 */

function connexionPDO() {
    $login   = 'CHANGE_ME';
    $mdp     = 'CHANGE_ME';
    $bd      = 'CHANGE_ME';
    $serveur = 'localhost';

    try {
        $conn = new PDO(
            "mysql:host=$serveur;dbname=$bd",
            $login,
            $mdp,
            [PDO::MYSQL_ATTR_INIT_COMMAND => "SET NAMES 'UTF8'"]
        );
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $conn;
    } catch (PDOException $e) {
        print 'Erreur de connexion PDO';
        die();
    }
}
