# GSB AP2 — Authentification visiteurs médicaux

Application web PHP en architecture **MVC** pour la gestion de l'authentification des visiteurs médicaux du laboratoire fictif **GSB** (Galaxy Swiss Bourdin). Atelier Professionnel 2, **BTS SIO 1ère année** SLAM, projet de groupe (G02).

## Fonctionnalités

- **Connexion** : authentification par matricule visiteur + mot de passe haché
- **Première connexion** : pour un visiteur qui n'a jamais défini son mot de passe, le système demande la date d'embauche comme mot de passe temporaire, puis impose la création d'un mot de passe robuste (12 caractères min, majuscules, minuscules, chiffres et caractères spéciaux)
- **Changement de mot de passe** : un visiteur connecté peut modifier son mot de passe, avec vérification de l'ancien, contrôle de robustesse et confirmation
- **Profil** : affichage des informations du visiteur connecté
- **Déconnexion** : destruction sécurisée de la session
- **Hash + sel** des mots de passe via la fonction `securisation_mdp()` (jamais en clair en base)

## Architecture (MVC)

```
gsb-ap2-auth/
├── index.php                # Routeur principal (?action=...)
├── getRacine.php
├── controleur/
│   ├── controleurPrincipal.php
│   ├── c_connexion.php       # Login
│   ├── c_deconnexion.php     # Logout
│   ├── c_1er_connexion.php   # Premiere connexion (1er mot de passe)
│   ├── c_changementMDP.php   # Changement de mot de passe ◀ Sacha
│   └── c_profil.php          # Profil visiteur
├── vue/
│   ├── entete.html.php, pied.html.php
│   ├── vueConnexion.php
│   ├── vuePremierMotDePasse.php
│   ├── vueChangementMDP.php  ◀ Sacha
│   └── vueProfil.php
├── modele/
│   ├── bd.inc.dist.php       # Template a renommer en bd.inc.php
│   ├── bd.inc.php            # (gitignored)
│   └── bd.visiteur.inc.php
├── fonctions/
│   ├── authentification.inc.php   # isLoggedOn, connecter, verifierIdentification
│   └── fonctions.inc.php          # securisation_mdp, menu, etc.
└── css/, images/
```

## Ma contribution (Sacha Pedenon)

D'après les `@author` du code source, mes parties :

### En auteur principal
- **`controleur/c_changementMDP.php`** — toute la logique de changement de mot de passe pour un utilisateur connecté : vérif de l'ancien MDP via la session, regex de robustesse (`^(?=.*[a-z])(?=.*[A-Z])(?=.*[0-9])(?=.*[-_=+?<#!@$%^&*()]).{12,}$`), comparaison nouveau/confirmation, hash + persistance via `setMDP`
- **`vue/vueChangementMDP.php`** — formulaire associé (ancien MDP / nouveau / confirmation)

### En co-auteur
- **`modele/bd.inc.php`** (avec JeanJustin) — connexion PDO mutualisée
- **`modele/bd.visiteur.inc.php`** (avec Mael, JeanJustin, Quentin) — fonctions d'accès à la table VISITEUR (`setMDP`, `verifierIdentification`, `getDateEmbauche`, `verificationPremiereConnexion`)
- **`vue/entete.html.php`** (avec JeanJustin) — entête HTML partagé entre toutes les pages

## Stack

- **PHP 7.4+** avec **PDO** (MySQL/MariaDB)
- Pattern **MVC** strict (séparation controleurs / vues / modèle / fonctions)
- Routing par paramètre GET `?action=...`
- Sessions PHP pour la persistance de l'authentification
- Hash sécurisé des mots de passe (jamais en clair)

## Installation

```bash
git clone https://github.com/SachaProject/gsb-ap2-visiteurs.git
cd gsb-ap2-visiteurs
cp modele/bd.inc.dist.php modele/bd.inc.php
# Editer modele/bd.inc.php avec tes credentials BD
# Importer la table VISITEUR sur ton serveur MariaDB/MySQL
# Servir avec Apache + PHP 7.4+
```

## Auteurs

Projet groupe, BTS SIO 1ère année AP2 G02 :
- **Sacha Pedenon** — changement de MDP, modèles partagés — [github.com/SachaProject](https://github.com/SachaProject)
- Maël Labrunie — première connexion, `fonctions.inc.php`
- Jean-Justin — connexion, vues partagées
- Quentin — profil, déconnexion
- Navaud — contrôleur principal, authentification
