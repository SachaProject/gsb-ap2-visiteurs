
<!-- 

Description de entete.html.php
entete de tout les pages de lapplication
@author Sacha, JeanJustin
Creation 04/2025
Derniere MAJ 13/05/2025

-->

<!DOCTYPE html PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN" "http://www.w3.org/TR/html4/loose.dtd">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1">
        <title><?php echo $titre ?></title>
        <style type="text/css">
            @import url("css/base.css");
            @import url("css/form.css");
            @import url("css/cgu.css");
            @import url("css/corps.css");
        </style>
        <link href="https://fonts.googleapis.com/css?family=Lobster" rel="stylesheet">
    </head>
    <body>
        <nav>
            <ul id="menuGeneral">
                <?php if(isLoggedOn()){ ?>
                <li><a href="./?action=profil"><img src="images/profil.png" alt="profil"/>Mon Profil</a></li>
                <li></li>
                <li></li>
                <li id="logo"><a href="./?action=accueil"><img src="images/logo.jpg" alt="logo"/></a></li>
                <li></li>
                <li></li>
                <li id="logo"><a href="./?action=deconnexion">Déconnexion</a></li>

                
                <?php } else { ?>
                <li><a href="./?action=connexion"><img src="images/profil.png" alt="loupe" />Connexion</a></li>      
                <?php } ?>
            </ul>
        </nav>
        <div id="bouton">
            <div></div>
            <div></div>
            <div></div>
        </div>
        
        <ul id="menuContextuel">
            <li><img src="images/logo.jpg" alt="logo"/></li>
            <?php if (isset($menuGSB)) { ?>
                <?php for ($i = 0; $i < count($menuGSB); $i++) { ?>
                    <li>
                        <a href="<?php echo $menuGSB[$i]['url']; ?>">
                            <?php echo $menuGSB[$i]['label']; ?>
                        </a>
                    </li>
                <?php } ?>
            <?php } ?>
        </ul>

       <div id="corps">
    </body>
</html>
